<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * LOGIN and LOGOUT.
 */
class AuthenticatedSessionController extends Controller
{
    /** GET /login  -> show the login form. */
    public function create(): View
    {
        return view('auth.login');
    }

    /** POST /login -> check the credentials and start the session. */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Validate + check e-mail/password (throws a validation error when wrong).
        $request->authenticate();

        // 2. Create a brand new session id. This stops "session fixation" attacks
        //    (an attacker who knew the old id can no longer use it).
        $request->session()->regenerate();

        // 3. Go to the page the user originally wanted, or to the dashboard.
        return redirect()->intended(route('dashboard', absolute: false));
    }

    /** POST /logout -> end the session. */
    public function destroy(Request $request): RedirectResponse
    {
        // 1. Forget who the user is.
        Auth::guard('web')->logout();

        // 2. Delete the session data and create a fresh CSRF token.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
