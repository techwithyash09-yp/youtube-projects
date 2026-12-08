<x-layouts.guest title="Register">
    <h1 class="auth-title">Create your account</h1>
    <p class="auth-sub">New accounts start with the <strong>User</strong> role.</p>

    <form method="POST" action="{{ route('register') }}" class="form">
        @csrf

        <div class="field">
            <label class="label" for="name">Name</label>
            <input id="name" class="input" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name')<p class="error-text">{{ $message }}</p>@enderror
        </div>

        <div class="field">
            <label class="label" for="email">Email</label>
            <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            @error('email')<p class="error-text">{{ $message }}</p>@enderror
        </div>

        <div class="field">
            <label class="label" for="password">Password</label>
            <input id="password" class="input" type="password" name="password" required autocomplete="new-password">
            <p class="hint">At least 8 characters.</p>
            @error('password')<p class="error-text">{{ $message }}</p>@enderror
        </div>

        <div class="field">
            <label class="label" for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" class="input" type="password" name="password_confirmation" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-primary btn-block">Register</button>
    </form>

    <p class="auth-switch">Already registered? <a href="{{ route('login') }}">Log in</a></p>
</x-layouts.guest>
