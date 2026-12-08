<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page expired · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
</head>
<body class="error-page">
    <div class="error-box">
        <span class="error-code">419</span>
        <h1>Page expired</h1>
        <p>Your session timed out. Please go back and try again.</p>
        <a class="btn btn-primary" href="{{ auth()->check() ? route('dashboard') : route('login') }}">{{ auth()->check() ? 'Back to dashboard' : 'Go to login' }}</a>
    </div>
</body>
</html>
