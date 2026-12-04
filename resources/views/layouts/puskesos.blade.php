<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Puskesos Desa') — SIPANDU SOSIAL Kab. Cirebon</title>

    <!-- Google Fonts: Space Grotesk & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

    <style>
        /* ══════════════════════════════════════════════════════════════════════
           NEO-GLASSMORPHISM (COLLAB NEO-BRUTALISM & FROSTED GLASSMORPHISM)
           Modul Puskesos Desa SIPANDU SOSIAL Kab. Cirebon
           ══════════════════════════════════════════════════════════════════════ */
        :root {
            /* Neo-Brutalist Frame & Shadows */
            --neo-border: #0f172a;
            --neo-border-sm: #1e293b;
            --neo-shadow: 4px 4px 0px #0f172a;
            --neo-shadow-lg: 6px 6px 0px #0f172a;
            --neo-shadow-sm: 2px 2px 0px #0f172a;
            --neo-shadow-pressed: 1px 1px 0px #0f172a;

            /* Frosted Translucent Glass Surfaces */
            --glass-canvas: radial-gradient(130% 100% at 50% 0%, #e0f2fe 0%, #f8fafc 40%, #eef2ff 100%);
            --glass-surface: rgba(255, 255, 255, 0.82);
            --glass-surface-solid: #ffffff;
            --glass-surface-hover: rgba(255, 255, 255, 0.95);
            --glass-blur: blur(18px) saturate(170%);

            /* High Contrast Inks */
            --ink-navy: #0f2647;
            --ink-dark: #0a1b33;
            --ink-charcoal: #0f172a;
            --ink-muted: #475569;
            --ink-light: #64748b;
            --ink-white: #ffffff;

            /* Vibrant Neo-Brutalist Color Accents */
            --accent-cyan: #0284c7;
            --accent-cyan-light: rgba(224, 242, 254, 0.85);
            --accent-green: #10b981;
            --accent-green-dark: #059669;
            --accent-green-light: rgba(209, 250, 229, 0.85);
            --accent-amber: #f59e0b;
            --accent-amber-dark: #d97706;
            --accent-amber-light: rgba(254, 243, 199, 0.85);
            --accent-rose: #ef4444;
            --accent-rose-dark: #dc2626;
            --accent-rose-light: rgba(254, 226, 226, 0.85);
            --accent-purple: #8b5cf6;
            --accent-purple-light: rgba(237, 233, 254, 0.85);

            --sidebar-width: 275px;
            --header-height: 72px;
            --radius-card: 16px;
            --radius-btn: 10px;
            --radius-pill: 30px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--glass-canvas);
            background-attachment: fixed;
            color: var(--ink-charcoal);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* ── Core Neo-Glassmorphism Cards ── */
        .glass-card {
            background: var(--glass-surface);
            backdrop-filter: var(--glass-blur);
            -webkit-backdrop-filter: var(--glass-blur);
            border: 2px solid var(--neo-border);
            border-radius: var(--radius-card);
            box-shadow: var(--neo-shadow);
            position: relative;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .glass-card-interactive:hover {
            transform: translate(-2px, -2px);
            box-shadow: var(--neo-shadow-lg);
        }

        .glass-card-sm {
            background: var(--glass-surface);
            backdrop-filter: var(--glass-blur);
            -webkit-backdrop-filter: var(--glass-blur);
            border: 2px solid var(--neo-border);
            border-radius: var(--radius-btn);
            box-shadow: var(--neo-shadow-sm);
        }

        /* ── Top Government Ribbon ── */
        .gov-top-ribbon {
            background: #0a192f;
            color: #f1f5f9;
            font-size: 0.74rem;
            padding: 8px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--neo-border);
            position: relative;
            z-index: 50;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .gov-ribbon-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .flag-box {
            display: inline-block;
            width: 15px;
            height: 11px;
            background: linear-gradient(to bottom, #ef4444 50%, #ffffff 50%);
            border: 1.5px solid #ffffff;
            border-radius: 2px;
        }

        .gov-ribbon-right {
            display: flex;
            align-items: center;
            gap: 16px;
            color: #94a3b8;
            font-size: 0.72rem;
            font-family: 'JetBrains Mono', monospace;
        }

        /* ── Layout Shell ── */
        .app-shell {
            display: flex;
            min-height: calc(100vh - 33px);
        }

        /* ── Neo-Glass Sidebar ── */
        .app-sidebar {
            width: var(--sidebar-width);
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 2.5px solid var(--neo-border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: calc(100vh - 33px);
            z-index: 40;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .sidebar-brand {
            padding: 22px 20px 18px;
            border-bottom: 2px solid var(--neo-border);
            display: flex;
            align-items: center;
            gap: 14px;
            background: rgba(255, 255, 255, 0.6);
        }

        .brand-emblem {
            width: 44px;
            height: 44px;
            background: var(--accent-cyan);
            border: 2px solid var(--neo-border);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--neo-shadow-sm);
            flex-shrink: 0;
            color: #ffffff;
        }

        .brand-emblem svg {
            width: 24px;
            height: 24px;
        }

        .brand-info h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--ink-navy);
            line-height: 1.1;
            letter-spacing: -0.5px;
        }

        .brand-info span {
            display: inline-block;
            font-size: 0.68rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #0284c7;
            background: #e0f2fe;
            border: 1px solid var(--neo-border);
            padding: 1px 6px;
            border-radius: 4px;
            margin-top: 3px;
        }

        /* Wilayah Badge in Sidebar */
        .sidebar-wilayah {
            margin: 16px 16px 8px;
            padding: 12px 14px;
            background: rgba(224, 242, 254, 0.7);
            border: 2px solid var(--neo-border);
            border-radius: 12px;
            box-shadow: var(--neo-shadow-sm);
        }

        .wilayah-label {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.66rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0369a1;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .wilayah-name {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1rem;
            font-weight: 800;
            color: var(--ink-navy);
            margin-top: 3px;
            line-height: 1.2;
        }

        .wilayah-sub {
            font-size: 0.75rem;
            color: var(--ink-muted);
            font-weight: 600;
            margin-top: 2px;
        }

        /* Sidebar Navigation */
        .sidebar-nav {
            flex: 1;
            padding: 14px 16px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-section-title {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--ink-light);
            padding: 14px 10px 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: var(--radius-btn);
            color: var(--ink-charcoal);
            font-size: 0.88rem;
            font-weight: 700;
            border: 2px solid transparent;
            transition: all 0.15s ease;
            position: relative;
        }

        .nav-link svg {
            width: 19px;
            height: 19px;
            color: var(--ink-muted);
            transition: color 0.15s ease;
            flex-shrink: 0;
        }

        .nav-link:hover {
            background: #ffffff;
            border-color: var(--neo-border);
            color: var(--ink-navy);
            box-shadow: var(--neo-shadow-sm);
            transform: translate(-1px, -1px);
        }

        .nav-link:hover svg {
            color: var(--accent-cyan);
        }

        .nav-link.active {
            background: var(--accent-cyan);
            color: #ffffff;
            border-color: var(--neo-border);
            box-shadow: var(--neo-shadow-sm);
            font-weight: 800;
        }

        .nav-link.active svg {
            color: #ffffff;
        }

        .nav-badge {
            margin-left: auto;
            background: #ffffff;
            color: var(--neo-border);
            border: 1.5px solid var(--neo-border);
            font-size: 0.7rem;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 20px;
        }

        /* Sidebar Footer / User Profile */
        .sidebar-user {
            padding: 16px 18px;
            border-top: 2px solid var(--neo-border);
            background: rgba(255, 255, 255, 0.7);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .user-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            overflow: hidden;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #0284c7;
            border: 1.5px solid var(--neo-border);
            color: #ffffff;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--neo-shadow-sm);
            flex-shrink: 0;
        }

        .user-text {
            overflow: hidden;
        }

        .user-name {
            font-size: 0.84rem;
            font-weight: 800;
            color: var(--ink-navy);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            font-size: 0.7rem;
            color: var(--ink-muted);
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .btn-logout {
            background: #ffffff;
            border: 2px solid var(--neo-border);
            cursor: pointer;
            padding: 7px;
            border-radius: 8px;
            color: var(--accent-rose-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--neo-shadow-sm);
            transition: all 0.15s ease;
        }

        .btn-logout:hover {
            background: var(--accent-rose);
            color: #ffffff;
            transform: translate(-1px, -1px);
        }

        /* ── Main Content Area ── */
        .app-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow-x: hidden;
        }

        /* Top Header Navbar */
        .app-topbar {
            height: var(--header-height);
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: var(--glass-blur);
            -webkit-backdrop-filter: var(--glass-blur);
            border-bottom: 2.5px solid var(--neo-border);
            padding: 0 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .topbar-toggle {
            display: none;
            background: #ffffff;
            border: 2px solid var(--neo-border);
            cursor: pointer;
            padding: 6px;
            border-radius: 8px;
            color: var(--ink-charcoal);
            box-shadow: var(--neo-shadow-sm);
        }

        .page-header-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--ink-navy);
            line-height: 1.2;
            letter-spacing: -0.4px;
        }

        .page-header-sub {
            font-size: 0.78rem;
            color: var(--ink-muted);
            font-weight: 600;
            margin-top: 1px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar-badge-info {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid var(--neo-border);
            border-radius: var(--radius-pill);
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--ink-navy);
            box-shadow: var(--neo-shadow-sm);
        }

        .status-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: var(--accent-green);
            border: 1px solid var(--neo-border);
        }

        /* Content Container with Generous Breathing Room */
        .app-content {
            flex: 1;
            padding: 32px 36px 48px;
            max-width: 1480px;
            width: 100%;
            margin: 0 auto;
        }

        /* ── Neo-Glass Notifications / Alerts ── */
        .glass-alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            font-size: 0.88rem;
            border: 2px solid var(--neo-border);
            box-shadow: var(--neo-shadow);
            line-height: 1.5;
            font-weight: 600;
        }

        .glass-alert-success {
            background: var(--accent-green-light);
            color: #065f46;
        }

        .glass-alert-danger {
            background: var(--accent-rose-light);
            color: #991b1b;
        }

        .glass-alert-warning {
            background: var(--accent-amber-light);
            color: #92400e;
        }

        .glass-alert-info {
            background: var(--accent-cyan-light);
            color: #0369a1;
        }

        /* ── Neo-Brutalist Frosted Status Badges ── */
        .badge-glass {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.74rem;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: 0.2px;
            border: 1.5px solid var(--neo-border);
            box-shadow: 2px 2px 0px var(--neo-border);
            white-space: nowrap;
        }

        .badge-cyan {
            background: #e0f2fe;
            color: #0369a1;
        }

        .badge-green {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-amber {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-rose {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-slate {
            background: #f1f5f9;
            color: var(--ink-charcoal);
        }

        .badge-purple {
            background: #ede9fe;
            color: #5b21b6;
        }

        /* ── Tactile Neo-Brutalist Buttons ── */
        .btn-glass {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: var(--radius-btn);
            font-size: 0.86rem;
            font-weight: 800;
            border: 2px solid var(--neo-border);
            box-shadow: var(--neo-shadow);
            cursor: pointer;
            transition: all 0.15s ease;
            text-decoration: none;
            line-height: 1.2;
        }

        .btn-glass:hover {
            transform: translate(-1.5px, -1.5px);
            box-shadow: var(--neo-shadow-lg);
        }

        .btn-glass:active {
            transform: translate(1.5px, 1.5px);
            box-shadow: var(--neo-shadow-pressed);
        }

        .btn-glass-primary {
            background: var(--accent-cyan);
            color: #ffffff;
        }
        .btn-glass-primary:hover {
            background: #0369a1;
            color: #ffffff;
        }

        .btn-glass-secondary {
            background: #ffffff;
            color: var(--ink-charcoal);
        }
        .btn-glass-secondary:hover {
            background: #f8fafc;
            color: var(--ink-navy);
        }

        .btn-glass-success {
            background: var(--accent-green);
            color: #ffffff;
        }
        .btn-glass-success:hover {
            background: var(--accent-green-dark);
            color: #ffffff;
        }

        .btn-glass-danger {
            background: var(--accent-rose);
            color: #ffffff;
        }
        .btn-glass-danger:hover {
            background: var(--accent-rose-dark);
            color: #ffffff;
        }

        .btn-glass-warning {
            background: var(--accent-amber);
            color: var(--ink-navy);
        }
        .btn-glass-warning:hover {
            background: var(--accent-amber-dark);
            color: #ffffff;
        }

        .btn-glass-sm {
            padding: 6px 14px;
            font-size: 0.78rem;
            box-shadow: var(--neo-shadow-sm);
        }

        /* ── Neo-Brutalist Form Controls ── */
        .glass-input, .glass-select, .glass-textarea {
            width: 100%;
            padding: 11px 15px;
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid var(--neo-border);
            border-radius: var(--radius-btn);
            font-size: 0.88rem;
            font-family: inherit;
            font-weight: 600;
            color: var(--ink-charcoal);
            box-shadow: var(--neo-shadow-sm);
            transition: all 0.15s ease;
        }

        .glass-input:focus, .glass-select:focus, .glass-textarea:focus {
            outline: none;
            background: #ffffff;
            border-color: var(--accent-cyan);
            box-shadow: 3px 3px 0px var(--neo-border), 0 0 0 3px rgba(2, 132, 199, 0.2);
        }

        /* ── Responsive Mobile ── */
        @media (max-width: 991px) {
            .app-sidebar {
                position: fixed;
                left: -100%;
                top: 33px;
                height: calc(100vh - 33px);
                box-shadow: var(--neo-shadow-lg);
            }

            .app-sidebar.show {
                left: 0;
            }

            .topbar-toggle {
                display: flex;
            }

            .app-content {
                padding: 20px 16px;
            }

            .app-topbar {
                padding: 0 16px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $user = auth()->user();
        $adminPuskesos = $user?->adminPuskesos;
        $desa = $adminPuskesos?->desaKelurahan;
    @endphp

    <!-- ── Top Government Ribbon ── -->
    <div class="gov-top-ribbon">
        <div class="gov-ribbon-left">
            <span class="flag-box"></span>
            <span>PEMERINTAH KABUPATEN CIREBON &bull; DINAS SOSIAL</span>
        </div>
        <div class="gov-ribbon-right">
            <span>PORTAL VERIFIKASI PUSKESOS DESA / KELURAHAN</span>
            <span>&bull;</span>
            <span id="live-clock">{{ date('d M Y') }}</span>
        </div>
    </div>

    <!-- ── Layout Shell ── -->
    <div class="app-shell">
        <!-- ── Sidebar ── -->
        <aside class="app-sidebar" id="appSidebar">
            <!-- Brand -->
            <div class="sidebar-brand">
                <div class="brand-emblem">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </div>
                <div class="brand-info">
                    <h1>SIPANDU</h1>
                    <span>PUSKESOS DESA</span>
                </div>
            </div>

            <!-- Wilayah Tugas Info -->
            <div class="sidebar-wilayah">
                <div class="wilayah-label">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    Wilayah Tugas
                </div>
                <div class="wilayah-name">{{ $desa?->nama_desa ?? 'Desa Belum Diatur' }}</div>
                <div class="wilayah-sub">Kec. {{ $desa?->kecamatan ?? '-' }}</div>
            </div>

            <!-- Nav Links -->
            <nav class="sidebar-nav">
                <div class="nav-section-title">Menu Utama</div>

                <a href="{{ route('puskesos.dashboard') }}" class="nav-link {{ request()->routeIs('puskesos.dashboard') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('puskesos.pengajuan.index') }}" class="nav-link {{ request()->routeIs('puskesos.pengajuan.*') && !request()->routeIs('puskesos.bantuan.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                    </svg>
                    <span>Daftar Pengajuan</span>
                </a>

                <a href="{{ route('puskesos.bantuan.create') }}" class="nav-link {{ request()->routeIs('puskesos.bantuan.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <line x1="20" y1="8" x2="20" y2="14"></line>
                        <line x1="23" y1="11" x2="17" y2="11"></line>
                    </svg>
                    <span>Daftarkan Warga</span>
                </a>

                <div class="nav-section-title">Dokumentasi & Profil</div>

                <a href="{{ route('puskesos.riwayat.index') }}" class="nav-link {{ request()->routeIs('puskesos.riwayat.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <span>Riwayat & Audit Trail</span>
                </a>

                <a href="{{ route('puskesos.profil.index') }}" class="nav-link {{ request()->routeIs('puskesos.profil.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>Profil & Data Desa</span>
                </a>
            </nav>

            <!-- User Info & Logout -->
            <div class="sidebar-user">
                <div class="user-meta">
                    <div class="user-avatar">
                        {{ strtoupper(substr($user->name ?? 'P', 0, 1)) }}
                    </div>
                    <div class="user-text">
                        <div class="user-name">{{ $user->name ?? 'Admin Puskesos' }}</div>
                        <div class="user-role">{{ $desa?->nama_desa ?? 'Puskesos Desa' }}</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout" title="Keluar dari Sistem">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                    </button>
                </form>
            </div>
        </aside>

        <!-- ── Main Area ── -->
        <main class="app-main">
            <!-- Topbar -->
            <header class="app-topbar">
                <div class="topbar-left">
                    <button class="topbar-toggle" id="sidebarToggle" aria-label="Toggle Menu">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <div>
                        <div class="page-header-title">@yield('page-title', 'Dashboard Puskesos')</div>
                        <div class="page-header-sub">@yield('page-subtitle', 'Sistem Pelayanan dan Pendataan Sosial Terpadu (SIPANDU SOSIAL)')</div>
                    </div>
                </div>

                <div class="topbar-right">
                    <div class="topbar-badge-info">
                        <span class="status-dot"></span>
                        <span>Kuwu/Lurah: <strong>{{ $desa?->nama_kuwu_lurah ?? '-' }}</strong></span>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="app-content">
                {{-- Flash Notifications --}}
                @if (session('success'))
                    <div class="glass-alert glass-alert-success">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="glass-alert glass-alert-danger">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                        </svg>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="glass-alert glass-alert-warning">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                            <line x1="12" y1="9" x2="12" y2="13"></line>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                        <div>{{ session('warning') }}</div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="glass-alert glass-alert-danger">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <div>
                            <strong>Terdapat kesalahan pada isian formulir:</strong>
                            <ul style="margin: 4px 0 0 16px;">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const appSidebar = document.getElementById('appSidebar');

        if (sidebarToggle && appSidebar) {
            sidebarToggle.addEventListener('click', () => {
                appSidebar.classList.toggle('show');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
