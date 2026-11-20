<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Armada Operasional') — Inventaris Armada</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @vite(['resources/js/app.js'])
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark">IA</span>
                <span class="brand-copy"><strong>Inventaris</strong><small>Armada Operasional</small></span>
            </a>

            <div class="nav-label">MENU UTAMA</div>
            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                <span class="nav-icon">▦</span><span>Dashboard Armada</span>
            </a>
            <a class="nav-link {{ request()->routeIs('perawatan.*') ? 'active' : '' }}" href="{{ route('perawatan.index') }}">
                <span class="nav-icon">⚙</span><span>Jadwal Perawatan</span>
            </a>

            <div class="sidebar-note">
                <span class="note-dot"></span>
                <div><strong>Database terhubung</strong><small>MySQL · db_armada</small></div>
            </div>
            <div class="sidebar-footer">Sistem Informasi Inventaris<br><span>Modul D · Armada Operasional</span></div>
        </aside>

        <main class="main-area">
            <header class="topbar">
                <div class="breadcrumb">Inventaris <span>/</span> <strong>@yield('page_title', 'Armada Operasional')</strong></div>
                <div class="topbar-right">
                    <span class="status-indicator"></span>
                    <span>Sistem aktif</span>
                    <span class="user-divider" aria-hidden="true"></span>
                    @auth
                        <span class="user-identity">
                            <strong>{{ ucfirst(auth()->user()->username) }}</strong>
                            <small class="role-label role-{{ auth()->user()->role }}">{{ strtoupper(auth()->user()->role) }}</small>
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="logout-form">
                            @csrf
                            <button type="submit" class="logout-button">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="logout-button">Login</a>
                    @endauth
                </div>
            </header>

            <div class="page-content">
                @if (session('success'))
                    <div class="alert alert-success" role="status"><span class="alert-symbol">✓</span>{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-error" role="alert">{{ session('error') }}</div>
                @endif
                @yield('content')
            </div>
            <footer class="page-footer">Inventaris Armada <span>•</span> Aplikasi pengelolaan kendaraan operasional gudang</footer>
        </main>
    </div>
    @stack('scripts')
</body>
</html>
