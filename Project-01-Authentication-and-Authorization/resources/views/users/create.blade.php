<x-layouts.app title="Add user">
    <x-slot:subtitle>Create an account and choose its role.</x-slot:subtitle>
    <x-slot:actions>
        <a href="{{ route('users.index') }}" class="btn btn-light"><x-icon name="back" /> Back</a>
    </x-slot:actions>

    <div class="card">
        <form method="POST" action="{{ route('users.store') }}" class="form">
            @csrf

            <div class="field">
                <label class="label" for="name">Name</label>
                <input id="name" class="input" type="text" name="name" value="{{ old('name') }}" required autofocus>
                @error('name')<p class="error-text">{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label class="label" for="email">Email</label>
                <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" required>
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

            @include('users._roles')
            @error('roles')<p class="error-text">{{ $message }}</p>@enderror

            <div class="form-actions"><button type="submit" class="btn btn-primary">Create user</button></div>
        </form>
    </div>
</x-layouts.app>
