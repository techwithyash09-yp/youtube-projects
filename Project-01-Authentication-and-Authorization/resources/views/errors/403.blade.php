<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Access denied · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
</head>
<body class="error-page">
    <div class="error-box">
        <span class="error-code">403</span>
        <h1>Access denied</h1>
        <p>You do not have permission to open this page. Ask an administrator to give your account the right role.</p>
        <a class="btn btn-primary" href="{{ auth()->check() ? route('dashboard') : route('login') }}">{{ auth()->check() ? 'Back to dashboard' : 'Go to login' }}</a>
    </div>
</body>
</html>
