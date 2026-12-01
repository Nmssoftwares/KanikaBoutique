@props(['title' => 'Admin'])
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title }} · Kanika Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body class="adm">
  <aside class="side">
    <div class="brand">Kanika<span>Admin panel</span></div>
    <nav>
      <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}">Dashboard</a>
      @if (auth()->user()->is_admin)
        <a href="{{ route('admin.items.index') }}" class="{{ request()->routeIs('admin.items.*') ? 'on' : '' }}">Photos</a>
        <a href="{{ route('admin.analytics') }}" class="{{ request()->routeIs('admin.analytics') ? 'on' : '' }}">Analytics</a>
        <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'on' : '' }}">Site Settings</a>
      @endif
      <a href="{{ route('home') }}" target="_blank">View website ↗</a>
      <a href="{{ route('profile.edit') }}">My profile</a>
    </nav>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button class="logout" type="submit">Log out</button>
    </form>
  </aside>

  <main class="main">
    <div class="top">
      <h1>{{ $title }}</h1>
      <div class="who">{{ auth()->user()->name }}</div>
    </div>

    @if (session('status') && ! in_array(session('status'), ['profile-updated', 'password-updated']))
      <div class="flash">{{ session('status') }}</div>
    @endif

    {{ $slot }}
  </main>
</body>
</html>