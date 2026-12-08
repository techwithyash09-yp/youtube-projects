<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * The ONLY place where the three ways of storing a password differ.
 * Read this file in class: it is short on purpose.
 */
class PasswordService
{
    public const MODES = [
        'plain'  => 'lab_plain_users',   // Server 1: wrong way
        'sha'    => 'lab_sha_users',     // Server 2: hash, but no salt
        'salted' => 'lab_salted_users',  // Server 3: bcrypt (hash + salt + slow)
    ];

    public static function table(string $mode): string
    {
        return self::MODES[$mode] ?? abort(404, 'Unknown mode');
    }

    /** What we SAVE in the database for a password. */
    public static function store(string $mode, string $plain): string
    {
        return match ($mode) {
            // Anyone who reads the database reads the password.
            'plain' => $plain,

            // One-way, but the same password always gives the same hash.
            // (SHA-256 is fast and fine for files, but NOT recommended for passwords.)
            'sha' => hash('sha256', $plain),

            // bcrypt: adds a random salt, and is deliberately slow.
            // The salt is stored inside the result string, so we do not need a separate column.
            'salted' => Hash::driver('bcrypt')->make($plain, ['rounds' => (int) config('passwordlab.bcrypt_rounds', 10)]),
        };
    }

    /** Check a typed password against what is saved. */
    public static function verify(string $mode, string $plain, string $stored): bool
    {
        return match ($mode) {
            'plain'  => hash_equals($stored, $plain),
            'sha'    => hash_equals($stored, hash('sha256', $plain)),
            'salted' => Hash::driver('bcrypt')->check($plain, $stored),
        };
    }

    /** Reset all three tables with the demo users. */
    public static function seed(): void
    {
        foreach (self::MODES as $mode => $table) {
            DB::table($table)->truncate();

            foreach (config('passwordlab.users') as $u) {
                DB::table($table)->insert([
                    'name'       => $u['name'],
                    'email'      => $u['email'],
                    'password'   => self::store($mode, $u['password']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
