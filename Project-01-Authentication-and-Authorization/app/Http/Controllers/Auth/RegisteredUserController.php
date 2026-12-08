<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Access;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

/**
 * REGISTER a new account.
 */
class RegisteredUserController extends Controller
{
    /** GET /register -> show the form. */
    public function create(): View
    {
        return view('auth.register');
    }

    /** POST /register -> create the user, give the default role, log them in. */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            // "confirmed" means the form must also send a matching `password_confirmation` field.
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        // The 'hashed' cast on the User model turns the plain password into a bcrypt hash.
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password,
        ]);

        // AUTHORIZATION starts here: a new account is given the lowest role ("User").
        // It has no permissions, so it can open the dashboard and nothing else
        // until an administrator assigns a bigger role.
        // (findOrCreate makes sure registration still works even if the seeder was not run.)
        $user->assignRole(Role::findOrCreate(Access::DEFAULT_ROLE, 'web'));

        event(new Registered($user));

        // Log the new user in right away.
        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
