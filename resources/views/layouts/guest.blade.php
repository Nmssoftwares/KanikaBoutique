<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kanika Admin · Sign in</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v={{ filemtime(public_path('css/auth.css')) }}">
</head>
<body class="auth">
    <div class="auth-wrap">
        <div class="auth-brand">Kanika<span>Ladies Tailors</span></div>

        <div class="auth-card">
            {{ $slot }}
        </div>

        <div class="auth-foot">
            <a href="{{ route('home') }}">&larr; Back to website</a>
            <div>
                <span class="pw"><span>Powered by</span><img src="{{ asset('images/nms-logo.png') }}" alt="NMS Software"><span>NMS Software</span></span>
            </div>
        </div>
    </div>
</body>
</html>