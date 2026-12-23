<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Layanan') — SIPANDU SOSIAL Kab. Cirebon</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    
    <style>
        /* ── NEO-BRUTALISM FORMAL GOVERNMENT EDITION DESIGN TOKENS ── */
        :root {
            --gov-navy: #0f2647;
            --gov-navy-dark: #0a192f;
            --gov-navy-light: #1e3a8a;
            --gov-blue: #1d4ed8;
            --gov-blue-subtle: #eff6ff;
            --gov-gold: #f59e0b;
            --gov-gold-hover: #d97706;
            --gov-gold-light: #fef3c7;
            --gov-gold-dark: #92400e;
            --gov-red: #dc2626;
            --gov-red-light: #fee2e2;
            --gov-red-dark: #991b1b;
            --gov-green: #059669;
            --gov-green-light: #d1fae5;
            --gov-green-dark: #065f46;
            --gov-border: #0f172a;
            --gov-bg: #f8fafc;
            --gov-surface: #ffffff;
            --gov-text: #0f172a;
            --gov-muted: #475569;
            --shadow-hard: 3px 3px 0px #0f172a;
            --shadow-hard-lg: 5px 5px 0px #0f172a;
            --shadow-hard-sm: 2px 2px 0px #0f172a;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--gov-bg);
            color: var(--gov-text);
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
            /* Extra bottom padding on mobile so content is not obscured by bottom bar */
            padding-bottom: 78px;
        }

        @media (min-width: 992px) {
            body {
                padding-bottom: 0;
            }
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* ── TOP GOVERNMENT RIBBON ── */
        .gov-top-ribbon {
            background-color: var(--gov-navy-dark);
            color: #e2e8f0;
            font-size: 0.72rem;
            padding: 6px 16px;
            font-weight: 600;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--gov-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .gov-ribbon-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .gov-ribbon-left span.flag {
            display: inline-block;
            width: 14px;
            height: 10px;
            background: linear-gradient(to bottom, #ef4444 50%, #ffffff 50%);
            border: 1px solid #64748b;
        }

        .gov-ribbon-right {
            display: none;
            color: #94a3b8;
        }
        @media (min-width: 768px) {
            .gov-ribbon-right { display: block; }
        }

        /* ── MAIN HEADER / NAVBAR ── */
        .portal-header {
            background-color: #ffffff;
            border-bottom: 2.5px solid var(--gov-border);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 0 rgba(15, 23, 42, 0.05);
        }

        .portal-header-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 10px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .brand-link {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .brand-logo-img {
            width: 42px;
            height: 42px;
            object-fit: contain;
            border: 2px solid var(--gov-border);
            border-radius: 4px;
            background: #fff;
            padding: 2px;
            box-shadow: var(--shadow-hard-sm);
        }

        .brand-text h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--gov-navy);
            line-height: 1.1;
            letter-spacing: -0.5px;
            margin: 0;
        }

        .brand-text p {
            font-size: 0.72rem;
            color: var(--gov-muted);
            font-weight: 600;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* Desktop Nav Items */
        .desktop-nav {
            display: none;
            align-items: center;
            gap: 6px;
        }

        @media (min-width: 992px) {
            .desktop-nav {
                display: flex;
            }
        }

        .nav-item-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--gov-navy);
            background: transparent;
            border: 2px solid transparent;
            border-radius: 4px;
            transition: all 0.15s ease;
        }

        .nav-item-btn:hover {
            background: var(--gov-blue-subtle);
            border-color: var(--gov-border);
            box-shadow: var(--shadow-hard-sm);
            transform: translate(-1px, -1px);
        }

        .nav-item-btn.active {
            background: var(--gov-navy);
            color: #ffffff;
            border-color: var(--gov-border);
            box-shadow: var(--shadow-hard-sm);
        }

        .nav-item-btn.btn-cta {
            background: var(--gov-gold);
            color: var(--gov-navy-dark);
            border: 2px solid var(--gov-border);
            box-shadow: var(--shadow-hard-sm);
        }
        .nav-item-btn.btn-cta:hover {
            background: var(--gov-gold-hover);
            color: #ffffff;
        }

        /* User Profile / Logout Dropdown */
        .user-action-area {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--gov-bg);
            border: 2px solid var(--gov-border);
            padding: 5px 10px;
            border-radius: 4px;
            box-shadow: var(--shadow-hard-sm);
        }

        .user-avatar-circle {
            width: 28px;
            height: 28px;
            background: var(--gov-navy);
            color: #ffffff;
            font-weight: 800;
            font-size: 0.8rem;
            border-radius: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid var(--gov-border);
        }

        .user-name-text {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--gov-navy);
            max-width: 130px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .btn-logout {
            background: #ffffff;
            border: 2px solid var(--gov-border);
            color: var(--gov-red);
            padding: 6px 12px;
            font-size: 0.78rem;
            font-weight: 700;
            border-radius: 4px;
            cursor: pointer;
            box-shadow: var(--shadow-hard-sm);
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.15s ease;
        }

        .btn-logout:hover {
            background: var(--gov-red);
            color: #ffffff;
            transform: translate(-1px, -1px);
        }

        @media (max-width: 640px) {
            .gov-top-ribbon {
                padding: 5px 10px;
                font-size: 0.65rem;
            }
            .portal-header-inner {
                padding: 8px 10px;
                gap: 8px;
            }
            .brand-link {
                gap: 8px;
                min-width: 0;
            }
            .brand-logo-img {
                width: 34px;
                height: 34px;
                flex-shrink: 0;
            }
            .brand-text h1 {
                font-size: 0.92rem;
                white-space: nowrap;
            }
            .brand-text p {
                font-size: 0.62rem;
                white-space: nowrap;
            }
            .user-action-area {
                gap: 6px;
                flex-shrink: 0;
            }
            .user-chip {
                padding: 3px 6px;
                gap: 5px;
            }
            .user-avatar-circle {
                width: 24px;
                height: 24px;
                font-size: 0.72rem;
            }
            .user-name-text {
                display: none;
            }
            .btn-logout {
                padding: 5px 8px;
                font-size: 0.72rem;
                gap: 4px;
                white-space: nowrap;
            }
        }

        /* ── MOBILE BOTTOM NAVIGATION BAR ── */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 68px;
            background: #ffffff;
            border-top: 2.5px solid var(--gov-border);
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            z-index: 999;
            box-shadow: 0 -4px 12px rgba(15, 23, 42, 0.08);
        }

        @media (min-width: 992px) {
            .mobile-bottom-nav {
                display: none;
            }
        }

        .mobile-nav-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            color: var(--gov-muted);
            text-decoration: none;
            font-size: 0.68rem;
            font-weight: 700;
            transition: all 0.15s ease;
            position: relative;
            padding: 6px 2px;
        }

        .mobile-nav-link svg {
            width: 22px;
            height: 22px;
            stroke-width: 2.2;
            transition: transform 0.15s;
        }

        .mobile-nav-link.active {
            color: var(--gov-navy);
            background: var(--gov-blue-subtle);
        }

        .mobile-nav-link.active::before {
            content: '';
            position: absolute;
            top: 0;
            left: 15%;
            right: 15%;
            height: 3px;
            background: var(--gov-navy);
            border-radius: 0 0 2px 2px;
        }

        .mobile-nav-link.action-cta {
            background: var(--gov-gold);
            color: var(--gov-navy);
            border-left: 2px solid var(--gov-border);
            border-right: 2px solid var(--gov-border);
        }

        .mobile-nav-link.action-cta.active {
            background: var(--gov-gold-hover);
            color: #ffffff;
        }

        /* ── MAIN CONTENT CONTAINER ── */
        .main-wrapper {
            flex: 1;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            padding: 20px 16px 40px;
        }

        @media (min-width: 768px) {
            .main-wrapper {
                padding: 28px 24px 50px;
            }
        }

        /* ── FLASH ALERTS (NEO-BRUTALISM) ── */
        .alert-box {
            border: 2px solid var(--gov-border);
            border-radius: 4px;
            padding: 14px 18px;
            margin-bottom: 20px;
            box-shadow: var(--shadow-hard);
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 0.88rem;
            line-height: 1.45;
        }

        .alert-box.success {
            background-color: var(--gov-green-light);
            border-left: 6px solid var(--gov-green);
            color: var(--gov-green-dark);
        }

        .alert-box.error {
            background-color: var(--gov-red-light);
            border-left: 6px solid var(--gov-red);
            color: var(--gov-red-dark);
        }

        .alert-box.warning {
            background-color: var(--gov-gold-light);
            border-left: 6px solid var(--gov-gold-hover);
            color: var(--gov-gold-dark);
        }

        .alert-box.info {
            background-color: var(--gov-blue-subtle);
            border-left: 6px solid var(--gov-blue);
            color: var(--gov-navy);
        }

        .alert-icon {
            font-size: 1.25rem;
            flex-shrink: 0;
            line-height: 1;
        }

        .alert-content {
            flex: 1;
        }

        .alert-content strong {
            display: block;
            margin-bottom: 2px;
            font-weight: 700;
        }

        /* ── GENERAL UTILITY & CARDS ── */
        .neo-card {
            background: #ffffff;
            border: 2.5px solid var(--gov-border);
            border-radius: 4px;
            padding: 20px;
            box-shadow: var(--shadow-hard);
            margin-bottom: 24px;
            position: relative;
        }

        @media (min-width: 768px) {
            .neo-card {
                padding: 24px;
            }
        }

        .neo-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 14px;
            margin-bottom: 18px;
            border-bottom: 2px solid #e2e8f0;
        }

        .neo-card-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--gov-navy);
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
        }

        /* ── BUTTONS ── */
        .btn-neo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            font-size: 0.88rem;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            border: 2px solid var(--gov-border);
            border-radius: 4px;
            cursor: pointer;
            box-shadow: var(--shadow-hard);
            transition: all 0.15s ease;
            text-decoration: none;
            line-height: 1.2;
            min-height: 44px; /* Mobile touch friendly target */
        }

        .btn-neo:hover {
            transform: translate(-1.5px, -1.5px);
            box-shadow: var(--shadow-hard-lg);
        }

        .btn-neo:active {
            transform: translate(1px, 1px);
            box-shadow: var(--shadow-hard-sm);
        }

        .btn-neo-primary {
            background: var(--gov-navy);
            color: #ffffff;
        }
        .btn-neo-primary:hover {
            background: var(--gov-navy-light);
            color: #ffffff;
        }

        .btn-neo-gold {
            background: var(--gov-gold);
            color: var(--gov-navy-dark);
        }
        .btn-neo-gold:hover {
            background: var(--gov-gold-hover);
            color: #ffffff;
        }

        .btn-neo-white {
            background: #ffffff;
            color: var(--gov-navy);
        }
        .btn-neo-white:hover {
            background: #f1f5f9;
        }

        .btn-neo-danger {
            background: var(--gov-red);
            color: #ffffff;
        }
        .btn-neo-danger:hover {
            background: #b91c1c;
            color: #ffffff;
        }

        .btn-neo-sm {
            padding: 6px 12px;
            font-size: 0.78rem;
            min-height: 34px;
            box-shadow: var(--shadow-hard-sm);
        }

        .btn-neo-block {
            width: 100%;
        }

        /* ── STATUS BADGES ── */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 4px;
            border: 1.5px solid var(--gov-border);
            font-size: 0.75rem;
            font-weight: 700;
            box-shadow: 1px 1px 0px var(--gov-border);
            letter-spacing: 0.2px;
            white-space: nowrap;
        }

        .status-draft { background: #f1f5f9; color: #475569; }
        .status-info { background: #dbeafe; color: #1e40af; }
        .status-warning { background: #fef3c7; color: #92400e; }
        .status-success { background: #d1fae5; color: #065f46; }
        .status-danger { background: #fee2e2; color: #991b1b; }

        /* ── FORM STYLING ── */
        .neo-form-group {
            margin-bottom: 18px;
            min-width: 0;
        }

        .neo-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--gov-navy);
            margin-bottom: 6px;
        }

        .neo-label .req {
            color: var(--gov-red);
            margin-left: 2px;
        }

        .neo-input, .neo-select, .neo-textarea {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            padding: 11px 14px;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--gov-text);
            background: #ffffff;
            border: 2px solid var(--gov-border);
            border-radius: 4px;
            box-shadow: var(--shadow-hard-sm);
            transition: all 0.15s ease;
        }

        input.neo-input:not([type="file"]),
        select.neo-select {
            height: 44px;
            line-height: 1.3;
        }

        input[type="date"].neo-input {
            display: block;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            height: 44px;
        }

        .neo-input:focus, .neo-select:focus, .neo-textarea:focus {
            outline: none;
            border-color: var(--gov-blue);
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.15), var(--shadow-hard-sm);
        }

        .neo-hint {
            font-size: 0.75rem;
            color: var(--gov-muted);
            margin-top: 4px;
            line-height: 1.35;
        }

        .neo-error {
            color: var(--gov-red);
            font-size: 0.78rem;
            font-weight: 600;
            margin-top: 4px;
        }

        /* ── NEO-BRUTALIST PAGINATION ── */
        .sipandu-pagination-container,
        nav[role="navigation"] {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            padding: 16px 4px 8px;
            font-size: 0.85rem;
            width: 100%;
        }

        .sipandu-pagination-info {
            font-size: 0.82rem;
            color: var(--gov-muted);
            font-weight: 600;
        }

        .sipandu-pagination-info strong {
            color: var(--gov-navy);
            font-weight: 800;
        }

        .sipandu-pagination-list {
            display: flex;
            align-items: center;
            gap: 6px;
            list-style: none;
            padding: 0;
            margin: 0;
            flex-wrap: wrap;
        }

        .sipandu-pagination-list .page-item {
            list-style: none;
        }

        .sipandu-pagination-list .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-width: 36px;
            height: 36px;
            padding: 4px 12px;
            font-size: 0.82rem;
            font-weight: 700;
            border-radius: 4px;
            background: #ffffff;
            border: 2px solid var(--gov-border);
            color: var(--gov-navy);
            text-decoration: none;
            transition: all 0.15s ease;
            box-shadow: var(--shadow-hard-sm);
            cursor: pointer;
        }

        .sipandu-pagination-list .page-link svg {
            width: 14px !important;
            height: 14px !important;
            stroke-width: 2.5;
            flex-shrink: 0;
        }

        .sipandu-pagination-list .page-link:hover:not(.current) {
            background: var(--gov-gold);
            color: var(--gov-navy-dark);
            transform: translate(-1px, -1px);
            box-shadow: 2px 2px 0px var(--gov-border);
        }

        .sipandu-pagination-list .page-item.active .page-link,
        .sipandu-pagination-list .page-link.current {
            background: var(--gov-navy);
            border-color: var(--gov-border);
            color: #ffffff;
            box-shadow: var(--shadow-hard-sm);
            cursor: default;
        }

        .sipandu-pagination-list .page-item.disabled .page-link {
            opacity: 0.45;
            cursor: not-allowed;
            background: #f1f5f9;
            box-shadow: none;
            color: var(--gov-muted);
        }

        .sipandu-pagination-list .page-link.dots {
            border: none;
            background: transparent;
            box-shadow: none;
            cursor: default;
            color: var(--gov-muted);
            min-width: 24px;
            padding: 0 4px;
        }

        /* ── FOOTER ── */
        .portal-footer {
            background-color: #ffffff;
            border-top: 2.5px solid var(--gov-border);
            padding: 24px 16px;
            margin-top: auto;
        }

        .portal-footer-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: center;
            text-align: center;
            font-size: 0.8rem;
            color: var(--gov-muted);
        }

        @media (min-width: 768px) {
            .portal-footer-inner {
                flex-direction: row;
                justify-content: space-between;
                text-align: left;
            }
        }

        .footer-tagline {
            font-weight: 600;
            color: var(--gov-navy);
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Top Ribbon -->
    <header class="gov-top-ribbon">
        <div class="gov-ribbon-left">
            <span class="flag" aria-hidden="true"></span>
            <span>PEMERINTAH KABUPATEN CIREBON • DINAS SOSIAL</span>
        </div>
        <div class="gov-ribbon-right">
            Sistem Pelayanan & Pendataan Sosial Terpadu (SIPANDU)
        </div>
    </header>

    <!-- Header Navbar -->
    <div class="portal-header">
        <div class="portal-header-inner">
            <a href="{{ route('masyarakat.dashboard') }}" class="brand-link" title="Beranda SIPANDU SOSIAL">
                <img src="{{ asset('assets/img/logo-dinsos.jpg') }}" alt="Logo Dinas Sosial Kab. Cirebon" class="brand-logo-img">
                <div class="brand-text">
                    <h1>SIPANDU SOSIAL</h1>
                    <p>Layanan JAMKESDA</p>
                </div>
            </a>

            <!-- Desktop Nav Items -->
            <nav class="desktop-nav" aria-label="Menu Utama">
                <a href="{{ route('masyarakat.dashboard') }}" class="nav-item-btn {{ request()->routeIs('masyarakat.dashboard') ? 'active' : '' }}">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('masyarakat.pengajuan.create') }}" class="nav-item-btn btn-cta {{ request()->routeIs('masyarakat.pengajuan.create') ? 'active' : '' }}">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Ajukan JAMKESDA</span>
                </a>
                <a href="{{ route('masyarakat.pengajuan.index') }}" class="nav-item-btn {{ request()->routeIs('masyarakat.pengajuan.index') || request()->routeIs('masyarakat.pengajuan.show') || request()->routeIs('masyarakat.pengajuan.edit') ? 'active' : '' }}">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span>Pengajuan Saya</span>
                </a>
                <a href="{{ route('masyarakat.profil.index') }}" class="nav-item-btn {{ request()->routeIs('masyarakat.profil.index') ? 'active' : '' }}">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Profil</span>
                </a>
                <a href="{{ route('masyarakat.bantuan.index') }}" class="nav-item-btn {{ request()->routeIs('masyarakat.bantuan.index') ? 'active' : '' }}">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Bantuan</span>
                </a>
            </nav>

            <!-- User Chip & Logout Form -->
            <div class="user-action-area">
                <a href="{{ route('masyarakat.profil.index') }}" class="user-chip" title="Profil Akun">
                    <div class="user-avatar-circle">
                        {{ strtoupper(substr(auth()->user()->name ?? 'M', 0, 1)) }}
                    </div>
                    <span class="user-name-text">{{ auth()->user()->name ?? 'Masyarakat' }}</span>
                </a>

                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-logout" title="Keluar dari akun" onclick="return confirm('Apakah Anda yakin ingin keluar dari SIPANDU SOSIAL?')">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Mobile Bottom Navigation (Sticky Thumb Access) -->
    <nav class="mobile-bottom-nav" aria-label="Navigasi Bawah Ponsel">
        <a href="{{ route('masyarakat.dashboard') }}" class="mobile-nav-link {{ request()->routeIs('masyarakat.dashboard') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span>Beranda</span>
        </a>
        <a href="{{ route('masyarakat.pengajuan.create') }}" class="mobile-nav-link action-cta {{ request()->routeIs('masyarakat.pengajuan.create') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>Ajukan</span>
        </a>
        <a href="{{ route('masyarakat.pengajuan.index') }}" class="mobile-nav-link {{ request()->routeIs('masyarakat.pengajuan.index') || request()->routeIs('masyarakat.pengajuan.show') || request()->routeIs('masyarakat.pengajuan.edit') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <span>Pengajuan</span>
        </a>
        <a href="{{ route('masyarakat.profil.index') }}" class="mobile-nav-link {{ request()->routeIs('masyarakat.profil.index') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span>Profil</span>
        </a>
        <a href="{{ route('masyarakat.bantuan.index') }}" class="mobile-nav-link {{ request()->routeIs('masyarakat.bantuan.index') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Bantuan</span>
        </a>
    </nav>

    <!-- Main Wrapper -->
    <main class="main-wrapper">
        <!-- Flash Messages -->
        @if (session('success'))
            <div class="alert-box success" role="alert">
                <div class="alert-icon">✓</div>
                <div class="alert-content">
                    <strong>Berhasil!</strong>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert-box error" role="alert">
                <div class="alert-icon">⚠</div>
                <div class="alert-content">
                    <strong>Perhatian!</strong>
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @if (session('warning'))
            <div class="alert-box warning" role="alert">
                <div class="alert-icon">⚡</div>
                <div class="alert-content">
                    <strong>Catatan:</strong>
                    {{ session('warning') }}
                </div>
            </div>
        @endif

        @if (session('info'))
            <div class="alert-box info" role="alert">
                <div class="alert-icon">ℹ</div>
                <div class="alert-content">
                    <strong>Informasi:</strong>
                    {{ session('info') }}
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-box error" role="alert">
                <div class="alert-icon">✕</div>
                <div class="alert-content">
                    <strong>Terdapat beberapa data yang perlu diperiksa kembali:</strong>
                    <ul style="margin: 6px 0 0 16px; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Formal Footer -->
    <footer class="portal-footer">
        <div class="portal-footer-inner">
            <div>
                <span class="footer-tagline">SIPANDU SOSIAL KABUPATEN CIREBON</span>
                <p style="margin: 2px 0 0;">Dinas Sosial Kabupaten Cirebon — Jl. Sunan Drajat No. 10 Sumber</p>
            </div>
            <div>
                &copy; {{ date('Y') }} Pemerintah Kabupaten Cirebon. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>