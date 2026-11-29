<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Katalog Barang Gudang')</title>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --bg-page: #f8fafc;
            --surface: #ffffff;
            --border-color: #e2e8f0;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --accent: #2563eb;
            --accent-hover: #1d4ed8;
            --danger: #dc2626;
            --sidebar-bg: #111827;
            --sidebar-border: rgba(255, 255, 255, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-page);
            color: var(--text-primary);
            margin: 0;
            min-height: 100vh;
            display: flex;
        }

        /* --- Sidebar Kiri (Sesuai Gambar Referensi) --- */
        .app-sidebar {
            width: 260px;
            background-color: var(--sidebar-bg);
            color: #f8fafc;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            min-height: 100vh;
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 1.25rem 1rem;
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.25rem 0.5rem 1.25rem;
            border-bottom: 1px solid var(--sidebar-border);
            text-decoration: none;
            color: #ffffff;
        }
        .brand-badge {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            color: #ffffff;
            flex-shrink: 0;
        }
        .brand-title {
            font-size: 0.98rem;
            font-weight: 700;
            line-height: 1.2;
        }
        .brand-subtitle {
            font-size: 0.72rem;
            color: #94a3b8;
        }

        .sidebar-section-label {
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #64748b;
            padding: 1.25rem 0.65rem 0.5rem;
        }
        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.65rem 0.85rem;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 500;
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .sidebar-link:hover {
            background-color: rgba(255, 255, 255, 0.06);
            color: #ffffff;
        }
        .sidebar-link.active {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
        }

        /* Kartu Status Database di Sidebar */
        .sidebar-db-card {
            margin-top: 1.25rem;
            background-color: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--sidebar-border);
            border-radius: 10px;
            padding: 0.75rem 0.85rem;
        }
        .sidebar-db-status {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.76rem;
            font-weight: 600;
            color: #e2e8f0;
        }
        .sidebar-db-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: #10b981;
        }
        .sidebar-db-meta {
            font-size: 0.7rem;
            color: #64748b;
            margin-top: 0.2rem;
            padding-left: 0.9rem;
        }

        /* Footer Identitas di Bawah Sidebar */
        .sidebar-footer {
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid var(--sidebar-border);
            font-size: 0.72rem;
            color: #94a3b8;
            line-height: 1.45;
        }
        .sidebar-footer strong {
            color: #e2e8f0;
            display: block;
            margin-bottom: 0.15rem;
        }

        /* --- Area Kanan (Topbar + Konten Utama) --- */
        .app-content-wrapper {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* --- Top Header Bar --- */
        .topbar {
            background-color: var(--surface);
            border-bottom: 1px solid var(--border-color);
            padding: 0.75rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .topbar-breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.84rem;
            color: var(--text-muted);
        }
        .topbar-breadcrumb a {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
        }
        .topbar-breadcrumb a:hover {
            color: var(--text-primary);
        }
        .topbar-breadcrumb .current-crumb {
            color: var(--text-primary);
            font-weight: 600;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            flex-wrap: wrap;
        }
        .status-live {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--text-secondary);
        }
        .status-live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: #10b981;
        }
        .user-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background-color: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 0.3rem 0.65rem;
            font-size: 0.8rem;
        }
        .user-chip-name {
            font-weight: 600;
            color: var(--text-primary);
        }
        .user-chip-role {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            background-color: #eff6ff;
            color: var(--accent);
            padding: 0.12rem 0.45rem;
            border-radius: 6px;
        }
        .btn-logout-top {
            background-color: var(--surface);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.35rem 0.75rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .btn-logout-top:hover {
            background-color: #f1f5f9;
            color: var(--text-primary);
        }

        main.app-main {
            flex: 1;
            width: 100%;
            padding: 2rem 1.75rem 3.5rem;
        }

        /* --- Page Heading & Eyebrow --- */
        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 1rem;
            margin-bottom: 1.75rem;
            flex-wrap: wrap;
        }
        .page-heading.compact-heading {
            margin-bottom: 1.5rem;
        }
        .eyebrow {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--accent);
            margin: 0 0 0.35rem;
        }
        .eyebrow span {
            color: #cbd5e1;
            margin: 0 0.25rem;
        }
        .page-heading h1 {
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text-primary);
            margin: 0 0 0.35rem;
        }
        .page-description {
            font-size: 0.92rem;
            color: var(--text-muted);
            margin: 0;
        }

        /* --- Buttons --- */
        .btn-custom {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.6rem 1.1rem;
            border-radius: 10px;
            border: 1px solid transparent;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .btn-custom-primary {
            background-color: var(--accent);
            color: #ffffff;
        }
        .btn-custom-primary:hover {
            background-color: var(--accent-hover);
            color: #ffffff;
        }
        .btn-custom-secondary {
            background-color: var(--surface);
            border-color: var(--border-color);
            color: var(--text-secondary);
        }
        .btn-custom-secondary:hover {
            background-color: #f1f5f9;
            color: var(--text-primary);
        }

        /* --- Stats Grid & Cards --- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 1.25rem 1.4rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        }
        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.65rem;
        }
        .stat-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-muted);
        }
        .stat-icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }
        .icon-blue { background: #eff6ff; color: #2563eb; }
        .icon-green { background: #ecfdf5; color: #10b981; }
        .icon-orange { background: #fff7ed; color: #f59e0b; }
        .stat-value {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.2;
            margin-bottom: 0.25rem;
        }
        .stat-foot {
            font-size: 0.78rem;
            color: #94a3b8;
        }

        /* --- Badge Status / Stok --- */
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.76rem;
            font-weight: 600;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
        }
        .status-active {
            background: #ecfdf5;
            color: #059669;
        }
        .status-warning {
            background: #fffbeb;
            color: #d97706;
        }
        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        /* --- Panel & Table --- */
        .panel {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }
        .panel-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .panel-header h2 {
            font-size: 1.05rem;
            font-weight: 700;
            margin: 0 0 0.15rem;
            color: var(--text-primary);
        }
        .panel-header p {
            font-size: 0.84rem;
            color: var(--text-muted);
            margin: 0;
        }
        .record-count {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-secondary);
            background: #f1f5f9;
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
        }

        /* --- Filter Bar --- */
        .filter-bar {
            display: flex;
            gap: 0.75rem;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
            background: #fcfcfd;
            flex-wrap: wrap;
            align-items: center;
        }
        .search-box {
            flex: 1;
            min-width: 240px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 0 0.85rem;
            margin: 0;
        }
        .search-box span {
            color: var(--text-muted);
            font-size: 1rem;
        }
        .search-box input {
            border: none;
            outline: none;
            width: 100%;
            padding: 0.55rem 0;
            font-size: 0.875rem;
            background: transparent;
            color: var(--text-primary);
        }
        .filter-select {
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 0.55rem 0.9rem;
            font-size: 0.875rem;
            background: var(--surface);
            color: var(--text-primary);
            outline: none;
        }
        .clear-filter {
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--text-muted);
            text-decoration: none;
            padding: 0.4rem 0.6rem;
        }
        .clear-filter:hover {
            color: var(--text-primary);
        }

        /* --- Data Table --- */
        .table-wrap {
            overflow-x: auto;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.88rem;
        }
        .data-table thead th {
            text-align: left;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--text-muted);
            background: #f8fafc;
            padding: 0.85rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }
        .data-table thead th.actions-heading {
            text-align: right;
        }
        .data-table tbody td {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .data-table tbody tr:last-child td {
            border-bottom: none;
        }
        .data-table tbody tr:hover {
            background-color: #f8fafc;
        }
        .type-pill {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 600;
            color: #334155;
            background: #f1f5f9;
            padding: 0.28rem 0.7rem;
            border-radius: 999px;
        }
        .table-actions {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.75rem;
        }
        .action-link {
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--accent);
            text-decoration: none;
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
        }
        .action-link:hover {
            text-decoration: underline;
        }
        .action-link.action-delete {
            color: var(--danger);
        }

        /* --- Form Panel & Form Grid --- */
        .form-panel {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 1.75rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .form-section-heading {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            margin-bottom: 1.25rem;
        }
        .section-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #eff6ff;
            color: var(--accent);
            font-size: 0.78rem;
            font-weight: 700;
            flex-shrink: 0;
        }
        .form-section-heading h2 {
            font-size: 1rem;
            font-weight: 700;
            margin: 0;
            color: var(--text-primary);
        }
        .form-section-heading p {
            font-size: 0.82rem;
            color: var(--text-muted);
            margin: 0;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.1rem;
        }
        .form-field {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }
        .form-field-full {
            grid-column: 1 / -1;
        }
        .form-field label {
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--text-primary);
        }
        .form-field label span {
            color: var(--danger);
        }
        .form-field input,
        .form-field select {
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 0.6rem 0.85rem;
            font-size: 0.88rem;
            color: var(--text-primary);
            background: var(--surface);
            outline: none;
            transition: border-color 0.15s ease;
        }
        .form-field input:focus,
        .form-field select:focus {
            border-color: var(--accent);
        }
        .field-error {
            color: var(--danger);
            font-size: 0.78rem;
        }
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--border-color);
        }

        /* --- Alerts & Empty State --- */
        .alert-custom {
            padding: 0.9rem 1.2rem;
            border-radius: 10px;
            font-size: 0.88rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .alert-custom-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }
        .alert-custom-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.2rem;
        }
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--text-muted);
        }
        .empty-icon {
            display: inline-block;
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
            opacity: 0.5;
        }
        .empty-state strong {
            display: block;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }
        .empty-state p {
            font-size: 0.86rem;
            margin: 0;
        }

        @media (max-width: 900px) {
            body {
                flex-direction: column;
            }
            .app-sidebar {
                width: 100%;
                height: auto;
                min-height: auto;
                position: static;
            }
            .stats-grid,
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar Kiri (Sesuai Referensi Gambar) -->
    <aside class="app-sidebar">
        <a href="{{ route('katalog.index') }}" class="sidebar-brand">
            <span class="brand-badge">GK</span>
            <div>
                <div class="brand-title">GudangKu</div>
                <div class="brand-subtitle">Inventaris Barang</div>
            </div>
        </a>

        <div class="sidebar-section-label">Menu Utama</div>
        <nav class="sidebar-nav">
            <a href="{{ route('katalog.index') }}" class="sidebar-link {{ request()->routeIs('katalog.index') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i> Dashboard Katalog
            </a>
            <a href="{{ route('katalog.index') }}" class="sidebar-link {{ request()->routeIs('katalog.edit') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> Master Data Barang
            </a>
        </nav>

        <div class="sidebar-db-card">
            <div class="sidebar-db-status">
                <span class="sidebar-db-dot"></span> Database terhubung
            </div>
            <div class="sidebar-db-meta">MySQL • {{ config('database.connections.mysql.database', 'katalog') }}</div>
        </div>

        <div class="sidebar-footer">
            <strong>Sistem Informasi Inventaris</strong>
            <div>Studi Kasus 04 • Kelompok 4</div>
            <div>Akhdan Kian Ramah Al-Rozi</div>
            <div>102022500083 • SI-49-07</div>
        </div>
    </aside>

    <!-- Area Konten Kanan -->
    <div class="app-content-wrapper">
        <!-- Top Header Bar -->
        <header class="topbar">
            <div class="topbar-breadcrumb">
                <a href="{{ route('katalog.index') }}">Inventaris</a>
                <span>/</span>
                <span class="current-crumb">@yield('page_title', 'Master Data Barang')</span>
            </div>

            <div class="topbar-right">
                <span class="status-live">
                    <span class="status-live-dot"></span> Sistem aktif
                </span>

                @auth
                    <div class="user-chip">
                        <span class="user-chip-name">{{ Auth::user()->name }}</span>
                        <span class="user-chip-role">{{ Auth::user()->role ?? 'user' }}</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn-logout-top">Logout</button>
                    </form>
                @endauth
            </div>
        </header>

        <!-- Konten Dinamis Halaman Lain akan Masuk di Sini -->
        <main class="app-main">
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>