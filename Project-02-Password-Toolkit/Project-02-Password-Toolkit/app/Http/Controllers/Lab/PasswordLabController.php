<?php

namespace App\Http\Controllers\Lab;

use App\Http\Controllers\Controller;
use App\Services\PasswordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PasswordLabController extends Controller
{
    /** Scene 3: the hash machine. Same input, same output. Change one letter, everything changes. */
    public function hash(Request $request)
    {
        $text = mb_substr((string) $request->input('text'), 0, 200);

        return response()->json(['input' => $text, 'sha256' => hash('sha256', $text)]);
    }

    public function reset()
    {
        PasswordService::seed();

        return response()->json(['message' => 'Demo data reset']);
    }

    /** Scene 1: where does the password go? It goes through PasswordService::store(). */
    public function register(Request $request, string $mode)
    {
        $table = PasswordService::table($mode);
        $name  = trim((string) $request->input('name'));
        $email = strtolower(trim((string) $request->input('email')));
        $plain = (string) $request->input('password');

        if ($name === '' || $email === '' || $plain === '') {
            return response()->json(['error' => 'name, email and password are required'], 422);
        }
        if (DB::table($table)->where('email', $email)->exists()) {
            return response()->json(['error' => 'Email already registered'], 409);
        }

        $stored = PasswordService::store($mode, $plain);

        DB::table($table)->insert([
            'name' => $name, 'email' => $email, 'password' => $stored,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Registered', 'saved_in_database' => $stored]);
    }

    /** Scene 4: how login works. We return the steps so students can SEE them. */
    public function login(Request $request, string $mode)
    {
        $table = PasswordService::table($mode);
        $plain = (string) $request->input('password');
        $row   = DB::table($table)->where('email', strtolower((string) $request->input('email')))->first();

        if (! $row) {
            return response()->json(['ok' => false, 'steps' => ['No user with this email'], 'error' => 'Wrong email or password'], 401);
        }

        $ok = PasswordService::verify($mode, $plain, $row->password);

        $steps = match ($mode) {
            'plain' => [
                "You typed: $plain",
                "Saved in database: {$row->password}",
                'Server compares the two texts',
            ],
            'sha' => [
                "You typed: $plain",
                'Server hashes it: ' . hash('sha256', $plain),
                "Saved hash:      {$row->password}",
            ],
            'salted' => [
                "You typed: $plain",
                'Server reads the salt that is stored inside the saved hash',
                'Server hashes your password again with that same salt',
                "Saved hash: {$row->password}",
            ],
        };
        $steps[] = $ok ? 'Match: login allowed' : 'No match: login refused';

        return response()->json(['ok' => $ok, 'steps' => $steps], $ok ? 200 : 401);
    }

    /** Scene 2, 5, 6: "the database leaked". This is what the hacker sees. */
    public function leak(string $mode)
    {
        $rows = DB::table(PasswordService::table($mode))->orderBy('id')->get(['id', 'name', 'email', 'password']);

        return response()->json(['mode' => $mode, 'rows' => $rows]);
    }

    /**
     * Scene 5 and 6: the hacker tries a list of common passwords against the leaked data.
     * The two methods below show WHY salt and a slow hash matter.
     */
    public function attack(string $mode)
    {
        $rows   = DB::table(PasswordService::table($mode))->orderBy('id')->get(['name', 'password']);
        $common = config('passwordlab.common');
        $start  = microtime(true);

        if ($mode === 'plain') {
            return response()->json([
                'method'  => 'Nothing to crack',
                'note'    => 'The passwords are already readable.',
                'cracked' => $rows->map(fn ($r) => ['name' => $r->name, 'password' => $r->password])->all(),
                'safe'    => [],
                'hash_operations' => 0,
                'time_ms' => 0,
            ]);
        }

        $cracked = [];
        $ops = 0;

        if ($mode === 'sha') {
            // Unsalted: build the hash of every common password ONCE,
            // then look every user up in that table. Work = size of the list.
            $table = [];
            foreach ($common as $pw) {
                $table[hash('sha256', $pw)] = $pw;
                $ops++;
            }
            foreach ($rows as $r) {
                if (isset($table[$r->password])) {
                    $cracked[] = ['name' => $r->name, 'password' => $table[$r->password]];
                }
            }
            $method = 'Ready-made table: hash the list once, match every user';
        } else {
            // Salted + slow: every user has a different salt, so the table is useless.
            // The hacker must try each guess against each user separately.
            foreach ($rows as $r) {
                foreach ($common as $pw) {
                    $ops++;
                    if (PasswordService::verify('salted', $pw, $r->password)) {
                        $cracked[] = ['name' => $r->name, 'password' => $pw];
                        break;
                    }
                }
            }
            $method = 'One user at a time: every guess is a slow bcrypt check';
        }

        $crackedNames = array_column($cracked, 'name');
        $ms = (int) round((microtime(true) - $start) * 1000);

        return response()->json([
            'method'          => $method,
            'hash_operations' => $ops,
            'time_ms'         => $ms,
            'cracked'         => $cracked,
            'safe'            => $rows->pluck('name')->diff($crackedNames)->values()->all(),
        ]);
    }
}
