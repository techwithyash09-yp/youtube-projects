<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page not found · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
</head>
<body class="error-page">
    <div class="error-box">
        <span class="error-code">404</span>
        <h1>Page not found</h1>
        <p>The page you are looking for does not exist.</p>
        <a class="btn btn-primary" href="{{ auth()->check() ? route('dashboard') : route('login') }}">{{ auth()->check() ? 'Back to dashboard' : 'Go to login' }}</a>
    </div>
</body>
</html>
