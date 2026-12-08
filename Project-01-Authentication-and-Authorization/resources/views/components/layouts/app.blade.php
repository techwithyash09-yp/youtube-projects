@props(['title' => 'Dashboard'])
@php($me = auth()->user())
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
<div class="app">

    {{-- ============ SIDEBAR ============ --}}
    <aside class="sidebar">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-mark"><x-icon name="shield" /></span>
            <span class="brand-name">{{ config('app.name') }}</span>
        </a>

        <nav class="nav">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <x-icon name="home" /> Dashboard
            </a>

            {{-- The links appear only when the user has the matching permission. --}}
            @canany(['view roles', 'view permissions', 'view users'])
                <p class="nav-title">Access control</p>
            @endcanany

            @can('view roles')
                <a href="{{ route('roles.index') }}" class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                    <x-icon name="shield" /> Roles
                </a>
            @endcan
            @can('view permissions')
                <a href="{{ route('permissions.index') }}" class="nav-link {{ request()->routeIs('permissions.*') ? 'active' : '' }}">
                    <x-icon name="key" /> Permissions
                </a>
            @endcan
            @can('view users')
                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <x-icon name="users" /> User roles
                </a>
            @endcan
        </nav>

        <div class="sidebar-user">
            <span class="avatar">{{ $me->initials() }}</span>
            <div class="sidebar-user-text">
                <strong>{{ $me->name }}</strong>
                <small>{{ $me->roles->pluck('name')->join(', ') ?: 'No role' }}</small>
            </div>
        </div>
    </aside>
    <div class="sidebar-backdrop" data-sidebar-toggle></div>

    {{-- ============ MAIN ============ --}}
    <div class="main">
        <header class="topbar">
            <button type="button" class="icon-btn menu-btn" data-sidebar-toggle aria-label="Open menu">
                <x-icon name="menu" />
            </button>
            <div class="topbar-spacer"></div>
            <span class="topbar-email">{{ $me->email }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm"><x-icon name="logout" /> Log out</button>
            </form>
        </header>

        <main class="content">
            <div class="page-head">
                <div>
                    <h1>{{ $title }}</h1>
                    @isset($subtitle)<p>{{ $subtitle }}</p>@endisset
                </div>
                @isset($actions)<div class="page-actions">{{ $actions }}</div>@endisset
            </div>

            <x-flash />

            {{ $slot }}
        </main>
    </div>
</div>

{{-- One shared "Are you sure?" box. Any <form data-confirm="..."> uses it (see public/js/app.js). --}}
<dialog id="confirm-dialog" class="dialog">
    <form method="dialog">
        <h3>Please confirm</h3>
        <p data-confirm-message></p>
        <div class="dialog-actions">
            <button value="cancel" class="btn btn-ghost">Cancel</button>
            <button value="confirm" class="btn btn-danger">Yes, continue</button>
        </div>
    </form>
</dialog>

<script src="{{ asset('js/app.js') }}" defer></script>
@stack('scripts')
</body>
</html>
