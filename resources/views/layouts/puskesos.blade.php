<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Puskesos Desa') — SIPANDU SOSIAL Kab. Cirebon</title>

    <!-- Google Fonts: Plus Jakarta Sans & Space Grotesk -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <style>
        /* ══════════════════════════════════════════════════════════════════════
           TRANSPARENT FROSTED GLASSMORPHISM (TACTILE GOVERNMENT INTERFACE)
           PRD Section 2.1 - Modul Puskesos Desa SIPANDU SOSIAL Kab. Cirebon
           ══════════════════════════════════════════════════════════════════════ */
        :root {
            /* Palette Glass & Sky */
            --glass-bg-canvas: linear-gradient(135deg, #eaf3fa 0%, #dbe9f4 50%, #e2eff8 100%);
            --glass-surface: rgba(255, 255, 255, 0.82);
            --glass-surface-solid: #ffffff;
            --glass-surface-subtle: rgba(255, 255, 255, 0.65);
            --glass-surface-hover: rgba(255, 255, 255, 0.95);
            --glass-border: rgba(255, 255, 255, 0.85);
            --glass-border-subtle: rgba(210, 225, 240, 0.7);
            --glass-bevel: inset 0 1px 1.5px #ffffff;
            --glass-shadow: 0 8px 30px rgba(15, 38, 71, 0.07);
            --glass-shadow-lg: 0 14px 40px rgba(15, 38, 71, 0.12);
            --glass-shadow-sm: 0 4px 14px rgba(15, 38, 71, 0.05);

            /* High-Contrast Legibility Typography */
            --navy-deep: #0f2647;
            --navy-dark: #0a1b33;
            --slate-charcoal: #1e293b;
            --slate-muted: #475569;
            --slate-light: #64748b;
            --slate-faint: #94a3b8;

            /* Functional Accents */
            --accent-cyan: #0284c7;
            --accent-cyan-light: #e0f2fe;
            --accent-cyan-border: #bae6fd;
            --accent-green: #059669;
            --accent-green-light: #d1fae5;
            --accent-green-border: #a7f3d0;
            --accent-amber: #d97706;
            --accent-amber-light: #fef3c7;
            --accent-amber-border: #fde68a;
            --accent-rose: #e11d48;
            --accent-rose-light: #ffe4e6;
            --accent-rose-border: #fecdd3;
            --accent-indigo: #4f46e5;
            --accent-indigo-light: #e0e7ff;
            --accent-indigo-border: #c7d2fe;

            --sidebar-width: 280px;
            --header-height: 72px;
            --radius-main: 14px;
            --radius-sm: 8px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--glass-bg-canvas);
            background-attachment: fixed;
            color: var(--slate-charcoal);
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* ── Glassmorphism UI Component Primitive ── */
        .glass-card {
            background: var(--glass-surface);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1.5px solid var(--glass-border);
            border-radius: var(--radius-main);
            box-shadow: var(--glass-shadow);
            box-sizing: border-box;
            position: relative;
        }

        .glass-card-sm {
            background: var(--glass-surface);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1.5px solid var(--glass-border);
            border-radius: var(--radius-sm);
            box-shadow: var(--glass-shadow-sm);
        }

        /* ── Top Government Ribbon ── */
        .gov-top-ribbon {
            background: var(--navy-dark);
            color: #e2e8f0;
            font-size: 0.75rem;
            padding: 6px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            z-index: 50;
        }

        .gov-ribbon-left {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .flag-box {
            display: inline-block;
            width: 14px;
            height: 10px;
            background: linear-gradient(to bottom, #ef4444 50%, #ffffff 50%);
            border: 1px solid rgba(255,255,255,0.4);
            border-radius: 1px;
        }

        .gov-ribbon-right {
            display: flex;
            align-items: center;
            gap: 16px;
            color: #94a3b8;
            font-size: 0.72rem;
        }

        /* ── Layout Shell ── */
        .app-shell {
            display: flex;
            min-height: calc(100vh - 31px);
        }

        /* ── Sidebar Desktop ── */
        .app-sidebar {
            width: var(--sidebar-width);
            background: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1.5px solid var(--glass-border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: calc(100vh - 31px);
            z-index: 40;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .sidebar-brand {
            padding: 20px 20px 16px;
            border-bottom: 1px solid var(--glass-border-subtle);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-emblem {
            width: 44px;
            height: 44px;
            background: #ffffff;
            border: 1.5px solid rgba(2, 132, 199, 0.3);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(2, 132, 199, 0.15);
            flex-shrink: 0;
        }

        .brand-emblem svg {
            width: 26px;
            height: 26px;
            color: var(--accent-cyan);
        }

        .brand-info h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--navy-deep);
            line-height: 1.2;
            letter-spacing: -0.3px;
        }

        .brand-info span {
            display: block;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--accent-cyan);
            margin-top: 2px;
        }

        /* Wilayah Badge in Sidebar */
        .sidebar-wilayah {
            margin: 14px 16px 8px;
            padding: 10px 12px;
            background: rgba(2, 132, 199, 0.08);
            border: 1px solid var(--accent-cyan-border);
            border-radius: 10px;
        }

        .wilayah-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--accent-cyan);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .wilayah-name {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--navy-deep);
            margin-top: 2px;
            line-height: 1.3;
        }

        .wilayah-sub {
            font-size: 0.72rem;
            color: var(--slate-muted);
            margin-top: 1px;
        }

        /* Sidebar Navigation */
        .sidebar-nav {
            flex: 1;
            padding: 12px 14px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-section-title {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--slate-light);
            padding: 12px 10px 6px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--slate-charcoal);
            font-size: 0.86rem;
            font-weight: 600;
            transition: all 0.2s ease;
            position: relative;
        }

        .nav-link svg {
            width: 18px;
            height: 18px;
            color: var(--slate-light);
            transition: color 0.2s ease;
            flex-shrink: 0;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.95);
            color: var(--navy-deep);
            box-shadow: 0 2px 8px rgba(15, 38, 71, 0.05);
        }

        .nav-link:hover svg {
            color: var(--accent-cyan);
        }

        .nav-link.active {
            background: #ffffff;
            color: var(--navy-deep);
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.12);
            border: 1px solid rgba(2, 132, 199, 0.2);
        }

        .nav-link.active svg {
            color: var(--accent-cyan);
        }

        .nav-badge {
            margin-left: auto;
            background: var(--accent-cyan);
            color: #ffffff;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
        }

        .nav-badge-urgent {
            background: var(--accent-rose);
        }

        /* Sidebar Footer / User Profile */
        .sidebar-user {
            padding: 14px 16px;
            border-top: 1px solid var(--glass-border-subtle);
            background: rgba(255, 255, 255, 0.6);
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
            border-radius: 50%;
            background: linear-gradient(135deg, #0284c7, #0369a1);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(2, 132, 199, 0.3);
            flex-shrink: 0;
        }

        .user-text {
            overflow: hidden;
        }

        .user-name {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--navy-deep);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            font-size: 0.7rem;
            color: var(--slate-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .btn-logout {
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 6px;
            border-radius: 6px;
            color: var(--slate-light);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .btn-logout:hover {
            background: var(--accent-rose-light);
            color: var(--accent-rose);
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
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1.5px solid var(--glass-border);
            padding: 0 28px;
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
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 6px;
            border-radius: 6px;
            color: var(--slate-charcoal);
        }

        .page-header-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--navy-deep);
            line-height: 1.2;
        }

        .page-header-sub {
            font-size: 0.78rem;
            color: var(--slate-muted);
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
            padding: 6px 14px;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--navy-deep);
            box-shadow: var(--glass-shadow-sm);
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--accent-green);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.2);
        }

        /* Content Container */
        .app-content {
            flex: 1;
            padding: 28px;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
        }

        /* ── Standardized Alert / Flash Notification ── */
        .glass-alert {
            padding: 14px 18px;
            border-radius: var(--radius-sm);
            margin-bottom: 22px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 0.88rem;
            box-shadow: var(--glass-shadow-sm);
        }

        .glass-alert-success {
            background: rgba(209, 250, 229, 0.85);
            border: 1.5px solid var(--accent-green-border);
            color: #065f46;
        }

        .glass-alert-danger {
            background: rgba(254, 226, 226, 0.85);
            border: 1.5px solid var(--accent-rose-border);
            color: #991b1b;
        }

        .glass-alert-warning {
            background: rgba(254, 243, 199, 0.85);
            border: 1.5px solid var(--accent-amber-border);
            color: #92400e;
        }

        .glass-alert-info {
            background: rgba(224, 242, 254, 0.85);
            border: 1.5px solid var(--accent-cyan-border);
            color: #0369a1;
        }

        /* ── Tactical Status Badges ── */
        .badge-glass {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: 0.2px;
        }

        .badge-cyan {
            background: var(--accent-cyan-light);
            color: #0369a1;
            border: 1px solid var(--accent-cyan-border);
        }

        .badge-green {
            background: var(--accent-green-light);
            color: #065f46;
            border: 1px solid var(--accent-green-border);
        }

        .badge-amber {
            background: var(--accent-amber-light);
            color: #92400e;
            border: 1px solid var(--accent-amber-border);
        }

        .badge-rose {
            background: var(--accent-rose-light);
            color: #991b1b;
            border: 1px solid var(--accent-rose-border);
        }

        .badge-slate {
            background: #f1f5f9;
            color: var(--slate-charcoal);
            border: 1px solid #cbd5e1;
        }

        .badge-purple {
            background: var(--accent-indigo-light);
            color: #3730a3;
            border: 1px solid var(--accent-indigo-border);
        }

        /* ── Standard Buttons ── */
        .btn-glass {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1.5px solid transparent;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            text-decoration: none;
        }

        .btn-glass-primary {
            background: linear-gradient(135deg, #0284c7, #0369a1);
            color: #ffffff;
            border-color: #0284c7;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
        }

        .btn-glass-primary:hover {
            background: linear-gradient(135deg, #0369a1, #075985);
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.35);
            transform: translateY(-1px);
        }

        .btn-glass-secondary {
            background: #ffffff;
            color: var(--slate-charcoal);
            border-color: var(--glass-border-subtle);
            box-shadow: var(--glass-shadow-sm);
        }

        .btn-glass-secondary:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: var(--navy-deep);
        }

        .btn-glass-success {
            background: linear-gradient(135deg, #059669, #047857);
            color: #ffffff;
            border-color: #059669;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
        }

        .btn-glass-success:hover {
            background: linear-gradient(135deg, #047857, #065f46);
            transform: translateY(-1px);
        }

        .btn-glass-danger {
            background: linear-gradient(135deg, #e11d48, #be123c);
            color: #ffffff;
            border-color: #e11d48;
            box-shadow: 0 4px 12px rgba(225, 29, 72, 0.25);
        }

        .btn-glass-danger:hover {
            background: linear-gradient(135deg, #be123c, #9f1239);
            transform: translateY(-1px);
        }

        .btn-glass-sm {
            padding: 6px 12px;
            font-size: 0.78rem;
            border-radius: 6px;
        }

        /* ── Glass Form Controls ── */
        .glass-input, .glass-select, .glass-textarea {
            width: 100%;
            padding: 9px 14px;
            background: rgba(255, 255, 255, 0.9);
            border: 1.5px solid var(--glass-border-subtle);
            border-radius: 8px;
            font-size: 0.88rem;
            font-family: inherit;
            color: var(--slate-charcoal);
            transition: all 0.2s ease;
        }

        .glass-input:focus, .glass-select:focus, .glass-textarea:focus {
            outline: none;
            background: #ffffff;
            border-color: var(--accent-cyan);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
        }

        /* ── Glass Table & Urgent Tag (Shared across Puskesos Views) ── */
        .table-responsive {
            overflow-x: auto;
        }

        .glass-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 0.85rem;
        }

        .glass-table th {
            background: rgba(241, 245, 249, 0.78);
            padding: 12px 16px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--navy-deep);
            text-align: left;
            border-bottom: 1.5px solid var(--glass-border-subtle);
            white-space: nowrap;
        }

        .glass-table td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--glass-border-subtle);
            vertical-align: middle;
            background: rgba(255, 255, 255, 0.45);
        }

        .glass-table tr:hover td {
            background: rgba(255, 255, 255, 0.85);
        }

        .badge-urgent-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: var(--accent-rose-light);
            color: var(--accent-rose);
            border: 1px solid var(--accent-rose-border);
            font-size: 0.68rem;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 4px;
            margin-left: 6px;
        }

        /* ── Pagination (Glassmorphism) ── */
        .sipandu-pagination-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding-top: 12px;
        }

        .sipandu-pagination-info {
            font-size: 0.8rem;
            color: var(--slate-muted);
        }

        .sipandu-pagination-list {
            display: flex;
            flex-wrap: wrap;
            list-style: none;
            gap: 6px;
            margin: 0;
            padding: 0;
        }

        .sipandu-pagination-list .page-link {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--navy-deep);
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid var(--glass-border-subtle);
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .sipandu-pagination-list a.page-link:hover {
            background: #ffffff;
            border-color: var(--accent-cyan);
            color: var(--accent-cyan);
        }

        .sipandu-pagination-list .page-item.active .page-link {
            background: var(--navy-deep);
            color: #ffffff;
            border-color: var(--navy-deep);
        }

        .sipandu-pagination-list .page-item.disabled .page-link {
            opacity: 0.55;
            cursor: not-allowed;
        }

        /* ── Responsive Drawer Mobile ── */
        @media (max-width: 991px) {
            .app-sidebar {
                position: fixed;
                left: -100%;
                top: 31px;
                height: calc(100vh - 31px);
                box-shadow: var(--glass-shadow-lg);
            }

            .app-sidebar.show {
                left: 0;
            }

            .topbar-toggle {
                display: flex;
            }

            .app-content {
                padding: 16px;
            }

            .app-topbar {
                height: auto;
                min-height: 60px;
                padding: 10px 16px;
                gap: 10px;
                flex-wrap: wrap;
            }

            .page-header-title {
                font-size: 1.05rem;
            }

            .page-header-sub {
                font-size: 0.72rem;
            }

            .gov-top-ribbon {
                padding: 6px 14px;
                font-size: 0.68rem;
                gap: 8px;
            }

            .gov-ribbon-right {
                display: none;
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
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('puskesos.pengajuan.index') }}" class="nav-link {{ request()->routeIs('puskesos.pengajuan.*') && !request()->routeIs('puskesos.bantuan.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                    <span>Daftar Pengajuan</span>
                </a>

                <a href="{{ route('puskesos.bantuan.create') }}" class="nav-link {{ request()->routeIs('puskesos.bantuan.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <line x1="20" y1="8" x2="20" y2="14"></line>
                        <line x1="23" y1="11" x2="17" y2="11"></line>
                    </svg>
                    <span>Daftarkan Warga</span>
                </a>

                <div class="nav-section-title">Dokumentasi & Profil</div>

                <a href="{{ route('puskesos.riwayat.index') }}" class="nav-link {{ request()->routeIs('puskesos.riwayat.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <span>Riwayat & Audit Trail</span>
                </a>

                <a href="{{ route('puskesos.profil.index') }}" class="nav-link {{ request()->routeIs('puskesos.profil.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="glass-alert glass-alert-danger">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                        </svg>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="glass-alert glass-alert-warning">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                            <line x1="12" y1="9" x2="12" y2="13"></line>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                        <div>{{ session('warning') }}</div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="glass-alert glass-alert-danger">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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
        // Sidebar toggle for mobile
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

