<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dinas Sosial') — SIPANDU SOSIAL Kab. Cirebon</title>

    <!-- Google Fonts: Newsreader (Editorial Serif), Plus Jakarta Sans (Precision Sans), Space Mono (Official Stamp Monospace) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,600;0,6..72,700;1,6..72,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    <style>
        /* ══════════════════════════════════════════════════════════════════════
           EDITORIAL INK & PAPER (THE HIGH-END NEWSPAPER / OFFICIAL BROADSHEET)
           PRD Section 2.1 - Modul Dinas Sosial SIPANDU SOSIAL Kab. Cirebon
           ══════════════════════════════════════════════════════════════════════ */
        :root {
            /* Warm Linen Newsprint Canvas */
            --paper-bg: #f8f6f0;
            --paper-surface: #ffffff;
            --paper-subtle: #f1eee4;
            --paper-sand: #e6e2d3;
            --paper-rule: #d5d0bf;
            --paper-border: #121316;

            /* Deep Carbon Print Ink */
            --ink-black: #121316;
            --ink-charcoal: #25282d;
            --ink-muted: #52565e;
            --ink-light: #7b8089;
            --ink-faint: #a6abb5;

            /* Editorial Accents */
            --masthead-red: #8b1e1b;
            --masthead-red-dark: #6e1614;
            --masthead-red-subtle: #fdf2f2;
            --masthead-red-border: #f8b4b4;

            --editorial-navy: #182a46;
            --editorial-navy-dark: #0f1c30;
            --editorial-navy-subtle: #edf2f9;

            --stamp-green: #14532d;
            --stamp-green-subtle: #f0fdf4;
            --stamp-green-border: #86efac;

            --stamp-amber: #78350f;
            --stamp-amber-subtle: #fffbeb;
            --stamp-amber-border: #fde68a;

            --font-serif: 'Newsreader', 'Georgia', serif;
            --font-sans: 'Plus Jakarta Sans', -apple-system, sans-serif;
            --font-mono: 'Space Mono', monospace;

            --sidebar-width: 280px;
            --header-height: 72px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--paper-bg);
            color: var(--ink-black);
            line-height: 1.55;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* ── Newspaper Top Masthead ── */
        .editorial-masthead-ribbon {
            background: var(--ink-black);
            color: #e5e3dc;
            font-family: var(--font-mono);
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 7px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #333;
        }

        .masthead-meta-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .masthead-seal {
            color: #eab308;
            font-weight: 700;
        }

        .masthead-meta-right {
            display: flex;
            align-items: center;
            gap: 18px;
            color: #a3a199;
        }

        /* ── Official Broadsheet Header Banner ── */
        .editorial-masthead-banner {
            background: var(--paper-surface);
            border-bottom: 3px double var(--paper-border);
            padding: 16px 28px 14px;
        }

        .masthead-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1500px;
            margin: 0 auto;
        }

        .masthead-title-block {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .masthead-emblem {
            width: 52px;
            height: 52px;
            border: 2px solid var(--ink-black);
            background: var(--paper-bg);
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .masthead-emblem svg {
            width: 32px;
            height: 32px;
            color: var(--masthead-red);
        }

        .masthead-heading h1 {
            font-family: var(--font-serif);
            font-size: 1.45rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--ink-black);
            line-height: 1.15;
            text-transform: uppercase;
        }

        .masthead-heading .sub-gazette {
            font-family: var(--font-mono);
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--masthead-red);
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .masthead-officer-stamp {
            border: 1.5px solid var(--ink-black);
            background: var(--paper-subtle);
            padding: 8px 16px;
            text-align: right;
            font-family: var(--font-mono);
            font-size: 0.75rem;
            line-height: 1.35;
        }

        .officer-badge-role {
            font-weight: 700;
            color: var(--editorial-navy);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .officer-badge-name {
            font-weight: 700;
            color: var(--ink-black);
        }

        /* ── Shell Container ── */
        .editorial-shell {
            display: flex;
            flex: 1;
            min-height: calc(100vh - 120px);
        }

        /* ── Sidebar Desk ── */
        .editorial-sidebar {
            width: var(--sidebar-width);
            background: var(--paper-surface);
            border-right: 1.5px solid var(--paper-border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: calc(100vh - 120px);
            overflow-y: auto;
        }

        .sidebar-desk-title {
            font-family: var(--font-mono);
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            padding: 18px 20px 8px;
            color: var(--ink-muted);
            border-bottom: 1px solid var(--paper-rule);
        }

        .editorial-nav {
            padding: 12px 14px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
        }

        .nav-item-editorial {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border: 1px solid transparent;
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--ink-charcoal);
            transition: all 0.15s ease;
        }

        .nav-item-editorial .stamp-sym {
            font-family: var(--font-mono);
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--ink-muted);
            width: 18px;
            text-align: center;
        }

        .nav-item-editorial:hover {
            background: var(--paper-bg);
            border-color: var(--paper-rule);
            color: var(--ink-black);
        }

        .nav-item-editorial.active {
            background: var(--paper-bg);
            border: 1.5px solid var(--ink-black);
            color: var(--ink-black);
            font-weight: 700;
            box-shadow: 2px 2px 0 var(--ink-black);
        }

        .nav-item-editorial.active .stamp-sym {
            color: var(--masthead-red);
        }

        .nav-badge-count {
            margin-left: auto;
            font-family: var(--font-mono);
            font-size: 0.72rem;
            font-weight: 700;
            padding: 2px 8px;
            border: 1px solid var(--ink-black);
            background: #ffffff;
        }

        .nav-badge-urgent {
            background: var(--masthead-red);
            color: #ffffff;
            border-color: var(--masthead-red);
        }

        /* Sidebar Footer */
        .editorial-sidebar-footer {
            padding: 16px 18px;
            border-top: 2px solid var(--paper-border);
            background: var(--paper-subtle);
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .btn-editorial-logout {
            background: transparent;
            border: 1px solid var(--paper-border);
            padding: 5px 12px;
            font-family: var(--font-mono);
            font-size: 0.72rem;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: all 0.15s ease;
        }

        .btn-editorial-logout:hover {
            background: var(--masthead-red);
            color: #ffffff;
            border-color: var(--masthead-red);
        }

        /* ── Main Desk Area ── */
        .editorial-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background-color: var(--paper-bg);
        }

        .editorial-subbar {
            background: var(--paper-surface);
            border-bottom: 1.5px solid var(--paper-rule);
            padding: 12px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-broadsheet-title {
            font-family: var(--font-serif);
            font-size: 1.55rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--ink-black);
            line-height: 1.2;
        }

        .page-broadsheet-sub {
            font-size: 0.82rem;
            color: var(--ink-muted);
            margin-top: 2px;
        }

        .editorial-content {
            padding: 30px 32px;
            max-width: 1550px;
            width: 100%;
            margin: 0 auto;
            flex: 1;
        }

        /* ── Editorial Paper Panels ── */
        .editorial-box {
            background: var(--paper-surface);
            border: 1.5px solid var(--paper-border);
            box-shadow: 3px 3px 0 var(--paper-border);
            margin-bottom: 24px;
            position: relative;
        }

        .editorial-box-header {
            border-bottom: 1.5px solid var(--paper-border);
            padding: 12px 18px;
            background: var(--paper-subtle);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .editorial-box-title {
            font-family: var(--font-serif);
            font-size: 1.12rem;
            font-weight: 700;
            color: var(--ink-black);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .editorial-box-body {
            padding: 20px;
        }

        /* ── Editorial Alerts ── */
        .editorial-alert {
            border: 1.5px solid var(--paper-border);
            padding: 14px 18px;
            margin-bottom: 22px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 0.88rem;
            box-shadow: 2px 2px 0 var(--paper-border);
        }

        .editorial-alert-success {
            background: var(--stamp-green-subtle);
            border-color: var(--stamp-green);
            color: var(--stamp-green);
        }

        .editorial-alert-danger {
            background: var(--masthead-red-subtle);
            border-color: var(--masthead-red);
            color: var(--masthead-red);
        }

        .editorial-alert-warning {
            background: var(--stamp-amber-subtle);
            border-color: var(--stamp-amber);
            color: var(--stamp-amber);
        }

        .editorial-alert-info {
            background: var(--editorial-navy-subtle);
            border-color: var(--editorial-navy);
            color: var(--editorial-navy);
        }

        /* ── Editorial Buttons ── */
        .btn-editorial {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 8px 16px;
            font-family: var(--font-mono);
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border: 1.5px solid var(--paper-border);
            cursor: pointer;
            box-shadow: 2px 2px 0 var(--paper-border);
            transition: all 0.15s ease;
            text-decoration: none;
        }

        .btn-editorial-primary {
            background: var(--editorial-navy);
            color: #ffffff;
            border-color: var(--paper-border);
        }

        .btn-editorial-primary:hover {
            background: var(--editorial-navy-dark);
            transform: translate(-1px, -1px);
            box-shadow: 3px 3px 0 var(--paper-border);
        }

        .btn-editorial-red {
            background: var(--masthead-red);
            color: #ffffff;
            border-color: var(--paper-border);
        }

        .btn-editorial-red:hover {
            background: var(--masthead-red-dark);
            transform: translate(-1px, -1px);
            box-shadow: 3px 3px 0 var(--paper-border);
        }

        .btn-editorial-default {
            background: var(--paper-surface);
            color: var(--ink-black);
        }

        .btn-editorial-default:hover {
            background: var(--paper-subtle);
            transform: translate(-1px, -1px);
            box-shadow: 3px 3px 0 var(--paper-border);
        }

        .btn-editorial-sm {
            padding: 5px 10px;
            font-size: 0.72rem;
            box-shadow: 1.5px 1.5px 0 var(--paper-border);
        }

        /* ── Editorial Inputs ── */
        .editorial-input, .editorial-select, .editorial-textarea {
            width: 100%;
            padding: 9px 12px;
            background: #ffffff;
            border: 1.5px solid var(--paper-border);
            font-family: var(--font-sans);
            font-size: 0.88rem;
            color: var(--ink-black);
            border-radius: 0;
            transition: border-color 0.15s ease;
        }

        .editorial-input:focus, .editorial-select:focus, .editorial-textarea:focus {
            outline: none;
            border-color: var(--editorial-navy);
            box-shadow: 2px 2px 0 var(--editorial-navy);
        }

        /* ── Editorial Badges ── */
        .stamp-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-family: var(--font-mono);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            padding: 3px 8px;
            border: 1px solid var(--paper-border);
            letter-spacing: 0.05em;
        }

        .stamp-badge-red {
            background: var(--masthead-red-subtle);
            color: var(--masthead-red);
            border-color: var(--masthead-red);
        }

        .stamp-badge-green {
            background: var(--stamp-green-subtle);
            color: var(--stamp-green);
            border-color: var(--stamp-green);
        }

        .stamp-badge-navy {
            background: var(--editorial-navy-subtle);
            color: var(--editorial-navy);
            border-color: var(--editorial-navy);
        }

        .stamp-badge-amber {
            background: var(--stamp-amber-subtle);
            color: var(--stamp-amber);
            border-color: var(--stamp-amber);
        }

        .stamp-badge-mono {
            background: var(--paper-subtle);
            color: var(--ink-black);
            border-color: var(--paper-border);
        }

        /* Responsive Breakpoints */
        @media (max-width: 1024px) {
            .editorial-shell {
                flex-direction: column;
            }
            .editorial-sidebar {
                width: 100%;
                height: auto;
                position: relative;
                border-right: none;
                border-bottom: 2px solid var(--paper-border);
            }
            .editorial-content {
                padding: 18px;
            }
            .masthead-inner {
                flex-direction: column;
                gap: 12px;
                text-align: center;
            }
            .masthead-title-block {
                flex-direction: column;
            }
            .masthead-officer-stamp {
                text-align: center;
            }
            .editorial-masthead-ribbon {
                flex-wrap: wrap;
                gap: 6px 14px;
                padding: 8px 16px;
            }
            .masthead-meta-left,
            .masthead-meta-right {
                flex-wrap: wrap;
                gap: 6px 12px;
            }
            .editorial-masthead-banner {
                padding: 14px 16px;
            }
            .editorial-box-header {
                flex-wrap: wrap;
                gap: 10px;
            }
            .editorial-main,
            .editorial-content {
                max-width: 100%;
                overflow-x: hidden;
            }
        }

        /* ── Shared Editorial Table, Stamps & Pagination (All Dinsos Pages) ── */
        .table-editorial {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.84rem;
        }

        .table-editorial th {
            border-top: 2px solid var(--paper-border);
            border-bottom: 1.5px solid var(--paper-border);
            background: var(--paper-subtle);
            padding: 10px 14px;
            font-family: var(--font-mono);
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--ink-black);
            text-align: left;
        }

        .table-editorial td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--paper-rule);
            vertical-align: middle;
            background: #ffffff;
        }

        .table-editorial tr:hover td {
            background: #faf8f2;
        }

        .reg-stamp {
            font-family: var(--font-mono);
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--editorial-navy);
            text-decoration: none;
        }

        .reg-stamp:hover {
            text-decoration: underline;
        }

        .urgent-flag-stamp {
            display: inline-block;
            font-family: var(--font-mono);
            font-size: 0.65rem;
            font-weight: 700;
            color: #ffffff;
            background: var(--masthead-red);
            padding: 2px 7px;
            border: 1px solid var(--masthead-red);
            margin-left: 6px;
            letter-spacing: 0.05em;
            vertical-align: middle;
        }

        .sipandu-pagination-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 0.82rem;
            width: 100%;
        }

        .sipandu-pagination-info {
            font-family: var(--font-mono);
            font-size: 0.74rem;
            color: var(--ink-muted);
        }

        .sipandu-pagination-info strong {
            color: var(--ink-black);
            font-weight: 700;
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
            gap: 4px;
            min-width: 34px;
            height: 34px;
            padding: 4px 11px;
            font-family: var(--font-mono);
            font-size: 0.76rem;
            font-weight: 700;
            background: #ffffff;
            border: 1.5px solid var(--paper-border);
            color: var(--ink-black);
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .sipandu-pagination-list .page-link svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        .sipandu-pagination-list .page-link:hover:not(.current) {
            background: var(--paper-subtle);
            color: var(--editorial-navy);
        }

        .sipandu-pagination-list .page-item.active .page-link,
        .sipandu-pagination-list .page-link.current {
            background: var(--ink-black);
            border-color: var(--ink-black);
            color: #ffffff;
            cursor: default;
        }

        .sipandu-pagination-list .page-item.disabled .page-link {
            opacity: 0.45;
            cursor: not-allowed;
            background: var(--paper-subtle);
            border-color: var(--paper-rule);
            color: var(--ink-light);
        }

        .sipandu-pagination-list .page-link.dots {
            border: none;
            background: transparent;
            cursor: default;
            color: var(--ink-light);
            min-width: 24px;
            padding: 0 4px;
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $user = auth()->user();
        $adminDinsos = $user?->adminDinsos;
    @endphp

    <!-- ── Masthead Top Strip ── -->
    <div class="editorial-masthead-ribbon">
        <div class="masthead-meta-left">
            <span class="masthead-seal">§ LEMBARAN RESMI DAERAH</span>
            <span>KABUPATEN CIREBON &bull; DINAS SOSIAL</span>
        </div>
        <div class="masthead-meta-right">
            <span>EDISI SISTEM: 2026.04</span>
            <span>&bull;</span>
            <span>BIDANG PERLINDUNGAN & JAMINAN SOSIAL (LINJAMSOS)</span>
            <span>&bull;</span>
            <span>{{ date('d F Y') }}</span>
        </div>
    </div>

    <!-- ── Official Broadsheet Masthead ── -->
    <header class="editorial-masthead-banner">
        <div class="masthead-inner">
            <div class="masthead-title-block">
                <div class="masthead-emblem">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                    </svg>
                </div>
                <div class="masthead-heading">
                    <h1>LEMBARAN KENDALI & AUDIT PELAYANAN JAMKESDA</h1>
                    <div class="sub-gazette">PORTAL OTORITAS VALIDASI FINAL TINGKAT KABUPATEN CIREBON</div>
                </div>
            </div>

            <div class="masthead-officer-stamp">
                <div class="officer-badge-role">VERIFIKATOR LINJAMSOS</div>
                <div class="officer-badge-name">{{ $user->name ?? 'Admin Dinas Sosial' }}</div>
                <div style="font-size: 0.68rem; color: var(--ink-muted);">NIP: {{ $adminDinsos?->nip ?? '-' }}</div>
            </div>
        </div>
    </header>

    <!-- ── Shell ── -->
    <div class="editorial-shell">
        <!-- ── Sidebar Desk ── -->
        <aside class="editorial-sidebar">
            <div class="sidebar-desk-title">§ RUANG KENDALI REDAKSI</div>

            <nav class="editorial-nav">
                <a href="{{ route('dinsos.dashboard') }}" class="nav-item-editorial {{ request()->routeIs('dinsos.dashboard') ? 'active' : '' }}">
                    <span class="stamp-sym">¶</span>
                    <span>Meja Redaksi (Dashboard)</span>
                </a>

                <a href="{{ route('dinsos.pengajuan.index') }}" class="nav-item-editorial {{ request()->routeIs('dinsos.pengajuan.*') && !request()->routeIs('dinsos.rekomendasi.*') ? 'active' : '' }}">
                    <span class="stamp-sym">№</span>
                    <span>Pemeriksaan Berkas Masuk</span>
                </a>

                <a href="{{ route('dinsos.laporan.index') }}" class="nav-item-editorial {{ request()->routeIs('dinsos.laporan.*') ? 'active' : '' }}">
                    <span class="stamp-sym">§</span>
                    <span>Rekapitulasi & Laporan</span>
                </a>

                <a href="{{ route('dinsos.riwayat.index') }}" class="nav-item-editorial {{ request()->routeIs('dinsos.riwayat.*') ? 'active' : '' }}">
                    <span class="stamp-sym">—</span>
                    <span>Risalah Sidang & Audit Trail</span>
                </a>
            </nav>

            <div class="editorial-sidebar-footer">
                <div>
                    <strong style="display: block; font-size: 0.75rem;">Status Meja:</strong>
                    <span style="font-family: var(--font-mono); font-size: 0.7rem; color: var(--stamp-green);">● TERKONEKSI RESMI</span>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-editorial-logout">Keluar</button>
                </form>
            </div>
        </aside>

        <!-- ── Main Area ── -->
        <main class="editorial-main">
            <!-- Subbar -->
            <div class="editorial-subbar">
                <div>
                    <div class="page-broadsheet-title">@yield('page-title', 'Meja Redaksi & Verifikasi Linjamsos')</div>
                    <div class="page-broadsheet-sub">@yield('page-subtitle', 'Warta Kendali Rekomendasi Jaminan Kesehatan Daerah (JAMKESDA) Kab. Cirebon')</div>
                </div>

                <div>
                    @yield('header-actions')
                </div>
            </div>

            <!-- Content -->
            <div class="editorial-content">
                {{-- Flash Notifications --}}
                @if (session('success'))
                    <div class="editorial-alert editorial-alert-success">
                        <strong>[BERITA RESMI]</strong>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="editorial-alert editorial-alert-danger">
                        <strong>[PERINGATAN]</strong>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="editorial-alert editorial-alert-warning">
                        <strong>[CATATAN REDAKSI]</strong>
                        <span>{{ session('warning') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="editorial-alert editorial-alert-danger">
                        <div>
                            <strong>Terdapat koreksi pada berkas telaah:</strong>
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

    @stack('scripts')
</body>
</html>

