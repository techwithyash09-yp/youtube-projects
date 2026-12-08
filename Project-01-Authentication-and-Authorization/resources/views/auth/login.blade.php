<x-layouts.guest title="Log in">
    <h1 class="auth-title">Welcome back</h1>
    <p class="auth-sub">Log in to continue.</p>

    <form method="POST" action="{{ route('login') }}" class="form">
        @csrf

        <div class="field">
            <label class="label" for="email">Email</label>
            <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@example.com">
            @error('email')<p class="error-text">{{ $message }}</p>@enderror
        </div>

        <div class="field">
            <label class="label" for="password">Password</label>
            <input id="password" class="input" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
            @error('password')<p class="error-text">{{ $message }}</p>@enderror
        </div>

        <label class="check">
            <input type="checkbox" name="remember"> <span>Remember me</span>
        </label>

        <button type="submit" class="btn btn-primary btn-block">Log in</button>
    </form>

    <p class="auth-switch">No account yet? <a href="{{ route('register') }}">Register</a></p>

    @if (app()->environment('local'))
        <div class="demo-box">
            <p>Demo accounts <span>(password: <code>password</code>)</span></p>
            <div class="demo-grid">
                @foreach ([['Super Admin', 'superadmin@example.com'], ['Admin', 'admin@example.com'], ['Manager', 'manager@example.com'], ['User', 'user@example.com']] as [$label, $mail])
                    <button type="button" class="demo-chip" data-fill-email="{{ $mail }}">{{ $label }}</button>
                @endforeach
            </div>
        </div>
    @endif
</x-layouts.guest>
