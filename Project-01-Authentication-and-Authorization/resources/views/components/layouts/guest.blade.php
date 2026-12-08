@props(['title' => 'Welcome'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
</head>
<body>
<div class="auth">
    <section class="auth-aside">
        <div class="brand">
            <span class="brand-mark"><x-icon name="shield" /></span>
            <span class="brand-name">{{ config('app.name') }}</span>
        </div>
        <div>
            <h2>Control who can do what.</h2>
            <p>Roles bundle permissions. Users get roles. Every page checks the rules before it opens.</p>
            <ul class="auth-points">
                <li><x-icon name="check" /> Secure login with hashed passwords</li>
                <li><x-icon name="check" /> Roles and permissions you can edit</li>
                <li><x-icon name="check" /> Menus and pages hidden when not allowed</li>
            </ul>
        </div>
        <small>Laravel · Spatie Permission · MySQL</small>
    </section>

    <section class="auth-main">
        <div class="auth-card">
            {{ $slot }}
        </div>
    </section>
</div>

<script src="{{ asset('js/app.js') }}" defer></script>
@stack('scripts')
</body>
</html>
