<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="admin">
    <aside class="side noprint">
        <a class="brand" href="{{ route('home') }}">{{ config('app.name') }}</a>
        <a class="nav {{ request()->routeIs('admin.dashboard') ? 'on' : '' }}" href="{{ route('admin.dashboard') }}">Ringkasan</a>
        <a class="nav {{ request()->routeIs('admin.orders.*') ? 'on' : '' }}" href="{{ route('admin.orders.index') }}">Pesanan</a>
        <a class="nav {{ request()->routeIs('admin.services.*') ? 'on' : '' }}" href="{{ route('admin.services.index') }}">Layanan & harga</a>
        <div class="who">{{ auth()->user()->email }}</div>
        <form method="post" action="{{ route('logout') }}">@csrf
            <button class="btn ghost sm" type="submit">Keluar</button>
        </form>
    </aside>
    <main class="main">
        @if (session('ok')) <div class="flash ok noprint">{{ session('ok') }}</div> @endif
        @if (session('err')) <div class="flash err noprint">{{ session('err') }}</div> @endif
        @yield('content')
    </main>
</div>
</body>
</html>
