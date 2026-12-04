<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dinas Sosial') — SIPANDU SOSIAL Kab. Cirebon</title>

    <!-- Google Fonts: Space Grotesk, Plus Jakarta Sans, JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ══════════════════════════════════════════════════════════════════════
           NEO-BRUTALISM + GLASSMORPHISM DESIGN SYSTEM (FROSTED NEO-BRUTALISM)
           Modul Dinas Sosial SIPANDU SOSIAL Kab. Cirebon
           ══════════════════════════════════════════════════════════════════════ */
        :root {
            /* Base Canvas & Atmosphere */
            --bg-canvas: #f0f4f9;
            --border-neo: #0f172a;
            --shadow-neo: 4px 4px 0px #0f172a;
            --shadow-neo-lg: 6px 6px 0px #0f172a;
            --shadow-neo-sm: 2.5px 2.5px 0px #0f172a;
            --glass-bg: rgba(255, 255, 255, 0.88);
            --glass-bevel: inset 0 1px 1.5px rgba(255, 255, 255, 0.95);

            /* Typography Colors */
            --ink-black: #0f172a;
            --ink-charcoal: #1e293b;
            --ink-muted: #475569;
            --ink-light: #64748b;

            /* Vibrant Palette */
            --dinsos-blue: #2563eb;
            --dinsos-blue-dark: #1d4ed8;
            --dinsos-blue-light: #eff6ff;

            --dinsos-emerald: #059669;
            --dinsos-emerald-light: #ecfdf5;

            --dinsos-amber: #d97706;
            --dinsos-amber-light: #fffbeb;

            --dinsos-rose: #dc2626;
            --dinsos-rose-light: #fef2f2;

            --dinsos-indigo: #4f46e5;
            --dinsos-purple: #7c3aed;

            --font-display: 'Space Grotesk', -apple-system, sans-serif;
            --font-sans: 'Plus Jakarta Sans', -apple-system, sans-serif;
            --font-mono: 'JetBrains Mono', monospace;

            --sidebar-width: 280px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--bg-canvas);
            background-image: 
                radial-gradient(circle at 12% 10%, rgba(37, 99, 235, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 88% 85%, rgba(16, 185, 129, 0.07) 0%, transparent 45%),
                radial-gradient(circle at 50% 50%, rgba(217, 119, 6, 0.04) 0%, transparent 50%),
                radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: auto, auto, auto, 24px 24px;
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

        /* ── Top Ribbon (Official Authority Banner) ── */
        .editorial-masthead-ribbon {
            background: #0f172a;
            color: #f8fafc;
            font-family: var(--font-mono);
            font-size: 0.72rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 9px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2.5px solid #2563eb;
        }

        .masthead-meta-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .masthead-seal {
            color: #38bdf8;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .masthead-meta-right {
            display: flex;
            align-items: center;
            gap: 16px;
            color: #cbd5e1;
            font-size: 0.72rem;
            font-weight: 600;
        }

        /* ── Official Header Banner (Neo-Glass) ── */
        .editorial-masthead-banner {
            padding: 18px 32px;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 2.5px solid var(--border-neo);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }

        .masthead-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1540px;
            margin: 0 auto;
        }

        .masthead-title-block {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .masthead-emblem {
            width: 54px;
            height: 54px;
            border: 2.5px solid var(--border-neo);
            background: #ffffff;
            color: #ffffff;
            border-radius: 14px;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 3px 3px 0 var(--border-neo);
            overflow: hidden;
        }

        .masthead-heading h1 {
            font-family: var(--font-display);
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--ink-black);
            letter-spacing: -0.4px;
            line-height: 1.25;
        }

        .sub-gazette {
            font-family: var(--font-mono);
            font-size: 0.72rem;
            color: var(--dinsos-blue);
            font-weight: 800;
            letter-spacing: 0.06em;
            margin-top: 2px;
        }

        .masthead-officer-stamp {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 2px solid var(--border-neo);
            box-shadow: 3px 3px 0 var(--border-neo);
            border-radius: 12px;
            padding: 10px 18px;
            text-align: right;
        }

        .officer-badge-role {
            font-family: var(--font-mono);
            font-size: 0.68rem;
            font-weight: 800;
            text-transform: uppercase;
            color: var(--dinsos-blue);
            letter-spacing: 0.06em;
        }

        .officer-badge-name {
            font-size: 0.94rem;
            font-weight: 800;
            color: var(--ink-black);
            margin-top: 2px;
        }

        /* ── Workspace Shell ── */
        .editorial-shell {
            display: flex;
            flex: 1;
            max-width: 1540px;
            width: 100%;
            margin: 0 auto;
            padding: 24px 32px 48px;
            gap: 28px;
        }

        /* ── Sidebar Desk (Neo-Glass Panel) ── */
        .editorial-sidebar {
            width: var(--sidebar-width);
            flex-shrink: 0;
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 2.5px solid var(--border-neo);
            box-shadow: var(--shadow-neo);
            border-radius: 16px;
            padding: 20px 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-self: flex-start;
            position: sticky;
            top: 24px;
        }

        .sidebar-desk-title {
            font-family: var(--font-mono);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--ink-light);
            padding: 4px 12px 14px;
            border-bottom: 2px dashed rgba(15, 23, 42, 0.15);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .editorial-nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .nav-item-editorial {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 16px;
            border-radius: 12px;
            border: 2px solid transparent;
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--ink-charcoal);
            transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
        }

        .nav-item-editorial:hover {
            background: #ffffff;
            border-color: var(--border-neo);
            box-shadow: 3px 3px 0 var(--border-neo);
            transform: translate(-1.5px, -1.5px);
            color: var(--dinsos-blue);
        }

        .nav-item-editorial.active {
            background: var(--dinsos-blue);
            color: #ffffff;
            border-color: var(--border-neo);
            box-shadow: 3px 3px 0 var(--border-neo);
            transform: translate(0, 0);
        }

        .nav-item-editorial .stamp-sym {
            font-size: 0.84rem;
            width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: rgba(15, 23, 42, 0.06);
            border: 1.5px solid rgba(15, 23, 42, 0.15);
            flex-shrink: 0;
            transition: all 0.15s ease;
        }

        .nav-item-editorial.active .stamp-sym {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.4);
            color: #ffffff;
        }

        .editorial-sidebar-footer {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 2px dashed rgba(15, 23, 42, 0.15);
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn-editorial-logout {
            width: 100%;
            padding: 9px 14px;
            border-radius: 10px;
            border: 2px solid var(--border-neo);
            background: #fee2e2;
            color: #991b1b;
            font-family: var(--font-sans);
            font-size: 0.82rem;
            font-weight: 800;
            box-shadow: 2.5px 2.5px 0 var(--border-neo);
            cursor: pointer;
            transition: all 0.15s ease;
            text-align: center;
        }

        .btn-editorial-logout:hover {
            background: #fecaca;
            transform: translate(-1.5px, -1.5px);
            box-shadow: 4px 4px 0 var(--border-neo);
        }

        /* ── Main Canvas ── */
        .editorial-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .editorial-subbar {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 2.5px solid var(--border-neo);
            box-shadow: var(--shadow-neo);
            border-radius: 16px;
            padding: 20px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        .page-broadsheet-title {
            font-family: var(--font-display);
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--ink-black);
            letter-spacing: -0.3px;
        }

        .page-broadsheet-sub {
            font-size: 0.84rem;
            color: var(--ink-muted);
            margin-top: 3px;
            font-weight: 500;
        }

        /* ── Neo-Glass Card (Box Container) ── */
        .editorial-box {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 2.5px solid var(--border-neo);
            box-shadow: var(--shadow-neo);
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 26px;
        }

        .editorial-box-header {
            padding: 16px 24px;
            border-bottom: 2.5px solid var(--border-neo);
            background: rgba(248, 250, 252, 0.85);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            border-top: 5px solid var(--dinsos-blue);
        }

        .editorial-box-title {
            font-family: var(--font-display);
            font-size: 1.08rem;
            font-weight: 800;
            color: var(--ink-black);
            display: flex;
            align-items: center;
            gap: 8px;
            letter-spacing: -0.2px;
        }

        .editorial-box-body {
            padding: 24px;
        }

        /* ── Tactile Neo-Brutalist Buttons ── */
        .btn-editorial {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 800;
            border: 2px solid var(--border-neo);
            box-shadow: 3px 3px 0 var(--border-neo);
            cursor: pointer;
            transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            line-height: 1.4;
        }

        .btn-editorial:hover {
            transform: translate(-1.5px, -1.5px);
            box-shadow: 4.5px 4.5px 0 var(--border-neo);
        }

        .btn-editorial:active {
            transform: translate(1px, 1px);
            box-shadow: 1px 1px 0 var(--border-neo);
        }

        .btn-editorial-primary {
            background: var(--dinsos-blue);
            color: #ffffff;
        }
        .btn-editorial-primary:hover {
            background: var(--dinsos-blue-dark);
        }

        .btn-editorial-default {
            background: #ffffff;
            color: var(--ink-black);
        }
        .btn-editorial-default:hover {
            background: #f8fafc;
        }

        .btn-editorial-success {
            background: var(--dinsos-emerald);
            color: #ffffff;
        }
        .btn-editorial-success:hover {
            background: #047857;
        }

        .btn-editorial-danger {
            background: var(--dinsos-rose);
            color: #ffffff;
        }
        .btn-editorial-danger:hover {
            background: #b91c1c;
        }

        .btn-editorial-warning {
            background: var(--dinsos-amber);
            color: #ffffff;
        }

        .btn-editorial-sm {
            padding: 6px 13px;
            font-size: 0.76rem;
            border-radius: 8px;
            box-shadow: 2px 2px 0 var(--border-neo);
        }
        .btn-editorial-sm:hover {
            box-shadow: 3.5px 3.5px 0 var(--border-neo);
        }

        /* ── Input Controls ── */
        .editorial-input, .editorial-select, .editorial-textarea {
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid var(--border-neo);
            border-radius: 10px;
            padding: 9px 14px;
            font-family: var(--font-sans);
            font-size: 0.86rem;
            font-weight: 600;
            color: var(--ink-black);
            box-shadow: 2px 2px 0 var(--border-neo);
            outline: none;
            transition: all 0.15s ease;
        }

        .editorial-input:focus, .editorial-select:focus, .editorial-textarea:focus {
            border-color: var(--dinsos-blue);
            box-shadow: 3.5px 3.5px 0 var(--dinsos-blue);
            background: #ffffff;
        }

        /* ── Neo-Glass Badges (Stamps) ── */
        .stamp-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 8px;
            font-family: var(--font-mono);
            font-size: 0.72rem;
            font-weight: 800;
            border: 1.5px solid var(--border-neo);
            box-shadow: 1.5px 1.5px 0 var(--border-neo);
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        .stamp-badge-green {
            background: #d1fae5;
            color: #065f46;
        }
        .stamp-badge-navy {
            background: #dbeafe;
            color: #1e40af;
        }
        .stamp-badge-amber {
            background: #fef3c7;
            color: #92400e;
        }
        .stamp-badge-red {
            background: #fee2e2;
            color: #991b1b;
        }
        .stamp-badge-mono {
            background: #f1f5f9;
            color: #334155;
        }

        /* ── Neo-Glass Alerts ── */
        .editorial-alert {
            padding: 14px 20px;
            border-radius: 12px;
            border: 2px solid var(--border-neo);
            box-shadow: 3px 3px 0 var(--border-neo);
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.88rem;
            font-weight: 700;
        }

        .editorial-alert-success {
            background: #ecfdf5;
            color: #065f46;
            border-color: var(--border-neo);
        }

        .editorial-alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border-color: var(--border-neo);
        }

        .editorial-alert-warning {
            background: #fffbeb;
            color: #92400e;
            border-color: var(--border-neo);
        }

        /* Responsive Layout */
        @media (max-width: 1024px) {
            .editorial-shell {
                flex-direction: column;
                padding: 16px;
            }
            .editorial-sidebar {
                width: 100%;
                position: relative;
                top: 0;
            }
            .masthead-inner {
                flex-direction: column;
                gap: 16px;
                text-align: center;
            }
            .masthead-title-block {
                flex-direction: column;
            }
            .masthead-officer-stamp {
                text-align: center;
            }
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
            <span class="masthead-seal">★ LEMBARAN RESMI DAERAH</span>
            <span>KABUPATEN CIREBON &bull; DINAS SOSIAL</span>
        </div>
        <div class="masthead-meta-right">
            <span>EDISI SISTEM: 2026.04</span>
            <span>&bull;</span>
            <span>BIDANG LINJAMSOS</span>
            <span>&bull;</span>
            <span>{{ date('d F Y') }}</span>
        </div>
    </div>

    <!-- ── Official Header Banner (Neo-Glass) ── -->
    <header class="editorial-masthead-banner">
        <div class="masthead-inner">
            <div class="masthead-title-block">
                <div class="masthead-emblem">
                    <img src="/assets/img/logo-dinsos.jpg" alt="Logo Dinas Sosial" style="width: 100%; height: 100%; object-fit: contain; border-radius: 8px;">
                </div>
                <div class="masthead-heading">
                    <h1>LEMBARAN KENDALI & AUDIT PELAYANAN JAMKESDA</h1>
                    <div class="sub-gazette">PORTAL OTORITAS VALIDASI TINGKAT KABUPATEN CIREBON</div>
                </div>
            </div>

            <div class="masthead-officer-stamp">
                <div class="officer-badge-role">VERIFIKATOR LINJAMSOS</div>
                <div class="officer-badge-name">{{ $user->name ?? 'Admin Dinas Sosial' }}</div>
                <div style="font-size: 0.72rem; color: var(--ink-muted); font-family: 'JetBrains Mono', monospace; font-weight: 700; margin-top: 1px;">
                    NIP: {{ $adminDinsos?->nip ?? '-' }}
                </div>
            </div>
        </div>
    </header>

    <!-- ── Workspace Shell ── -->
    <div class="editorial-shell">
        <!-- ── Sidebar Desk (Neo-Glass Panel) ── -->
        <aside class="editorial-sidebar">
            <div class="sidebar-desk-title">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color: var(--dinsos-blue);"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                <span>MENU UTAMA LINJAMSOS</span>
            </div>

            <nav class="editorial-nav">
                <a href="{{ route('dinsos.dashboard') }}" class="nav-item-editorial {{ request()->routeIs('dinsos.dashboard') ? 'active' : '' }}">
                    <span class="stamp-sym">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="3" width="7" height="9"></rect><rect x="14" y="3" width="7" height="5"></rect><rect x="14" y="12" width="7" height="9"></rect><rect x="3" y="16" width="7" height="5"></rect></svg>
                    </span>
                    <span>Dashboard Linjamsos</span>
                </a>

                <a href="{{ route('dinsos.pengajuan.index') }}" class="nav-item-editorial {{ request()->routeIs('dinsos.pengajuan.*') && !request()->routeIs('dinsos.rekomendasi.*') ? 'active' : '' }}">
                    <span class="stamp-sym">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                    </span>
                    <span>Pemeriksaan Berkas Masuk</span>
                </a>

                <a href="{{ route('dinsos.laporan.index') }}" class="nav-item-editorial {{ request()->routeIs('dinsos.laporan.*') ? 'active' : '' }}">
                    <span class="stamp-sym">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    </span>
                    <span>Rekapitulasi & Laporan</span>
                </a>

                <a href="{{ route('dinsos.riwayat.index') }}" class="nav-item-editorial {{ request()->routeIs('dinsos.riwayat.*') ? 'active' : '' }}">
                    <span class="stamp-sym">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    </span>
                    <span>Risalah Sidang & Audit Trail</span>
                </a>
            </nav>

            <div class="editorial-sidebar-footer">
                <div>
                    <strong style="display: block; font-size: 0.75rem; color: var(--ink-muted);">Status Meja:</strong>
                    <span style="font-family: var(--font-mono); font-size: 0.72rem; color: var(--dinsos-emerald); font-weight: 800;">● TERKONEKSI RESMI</span>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-editorial-logout">Keluar Sistem</button>
                </form>
            </div>
        </aside>

        <!-- ── Main Canvas ── -->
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

            <!-- Content Area -->
            <div>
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
