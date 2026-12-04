<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Super Admin Console') — SIPANDU SOSIAL Kab. Cirebon</title>

    <!-- Google Font: Plus Jakarta Sans, Space Grotesk & Space Mono (Retro Bauhaus / Swiss Typography) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700;800&family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    <style>
        /* ══════════════════════════════════════════════════════════════════════
           RETRO BAUHAUS & SWISS INTERNATIONAL TYPOGRAPHIC STYLE
           Formal Government Edition — SIPANDU SOSIAL Super Admin Console
           Principles:
           1. Rigorous Grid Architecture (Form Follows Function)
           2. Deep Graphic Ink (#121316) on Warm Architectural Paper (#f4f3ed)
           3. Triadic Bauhaus Accents (Ultramarine, Vermilion, Cadmium Yellow, Viridian)
           4. Asymmetric Information Hierarchy & Precise Monospace Micro-labels
           5. Crisp 1.5px-2px Solid Borders with Micro Offset Shadow
           ══════════════════════════════════════════════════════════════════════ */
        :root {
            /* Swiss Architectural Canvas & Ink */
            --swiss-bg: #f4f3ed;
            --swiss-surface: #ffffff;
            --swiss-surface-subtle: #eceae1;
            --swiss-surface-sand: #e3e0d3;
            --swiss-ink: #121316;
            --swiss-ink-muted: #4a4d53;
            --swiss-ink-light: #6e727a;
            --swiss-ink-faint: #9ea2aa;
            --swiss-border: #121316;
            --swiss-border-subtle: #d3d1c5;

            /* Bauhaus Color System */
            --bauhaus-blue: #1b449c;         /* International Ultramarine Blue */
            --bauhaus-blue-dark: #123277;
            --bauhaus-blue-light: #eaf0fb;
            --bauhaus-red: #c92a2a;          /* Bauhaus Vermilion Red */
            --bauhaus-red-dark: #991b1b;
            --bauhaus-red-light: #fde8e8;
            --bauhaus-yellow: #d97706;       /* Cadmium Ochre / Amber */
            --bauhaus-yellow-dark: #b45309;
            --bauhaus-yellow-light: #fef3c7;
            --bauhaus-green: #15803d;        /* Bauhaus Signal Viridian */
            --bauhaus-green-dark: #166534;
            --bauhaus-green-light: #eaf7ef;

            /* Backward-Compatibility Semantic Aliases */
            --gov-navy: var(--swiss-ink);
            --gov-navy-dark: #000000;
            --gov-navy-light: var(--bauhaus-blue);
            --gov-blue-accent: var(--bauhaus-blue);

            --text-pure: var(--swiss-ink);
            --text-subtle: var(--swiss-ink-muted);
            --text-muted: var(--swiss-ink-light);
            --text-dim: var(--swiss-ink-faint);

            --glass-bg: var(--swiss-surface);
            --glass-bg-hover: var(--swiss-surface-subtle);
            --glass-border: var(--swiss-border);
            --glass-border-subtle: var(--swiss-border-subtle);

            --glass-cyan: var(--bauhaus-blue);
            --glass-cyan-bg: var(--bauhaus-blue-light);
            --glass-cyan-border: var(--swiss-border);

            --glass-emerald: var(--bauhaus-green);
            --glass-emerald-bg: var(--bauhaus-green-light);
            --glass-emerald-border: var(--swiss-border);

            --glass-amber: var(--bauhaus-yellow);
            --glass-amber-bg: var(--bauhaus-yellow-light);
            --glass-amber-border: var(--swiss-border);

            --glass-rose: var(--bauhaus-red);
            --glass-rose-bg: var(--bauhaus-red-light);
            --glass-rose-border: var(--swiss-border);

            --glass-purple: #4338ca;
            --glass-purple-bg: #eef2ff;
            --glass-purple-border: var(--swiss-border);

            /* Shadows & Geometry */
            --shadow-hard: 3px 3px 0px var(--swiss-border);
            --shadow-hard-sm: 2px 2px 0px var(--swiss-border);
            --shadow-hard-lg: 5px 5px 0px var(--swiss-border);
            --radius-sharp: 4px;
            --radius-micro: 2px;
            --sidebar-width: 275px;
            --header-height: 68px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--swiss-bg);
            /* Bauhaus Architectural Dot-Grid Background */
            background-image: radial-gradient(var(--swiss-ink) 0.85px, transparent 0.85px);
            background-size: 26px 26px;
            background-position: -13px -13px;
            background-attachment: fixed;
            color: var(--swiss-ink);
            min-height: 100vh;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* Monospace Technical Label Utility */
        .swiss-mono {
            font-family: 'Space Mono', monospace;
            letter-spacing: 0.05em;
        }

        /* ════════════════ RETRO BAUHAUS CARDS & PANELS ════════════════ */
        .glass-panel {
            background: var(--swiss-surface);
            border: 2px solid var(--swiss-border);
            border-radius: var(--radius-sharp);
            box-shadow: var(--shadow-hard);
            position: relative;
            overflow: hidden;
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }

        .glass-panel-sm {
            border: 1.5px solid var(--swiss-border);
            border-radius: var(--radius-sharp);
            box-shadow: var(--shadow-hard-sm);
        }

        /* Clean Architectural Card Top Accent Strip */
        .glass-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--swiss-border);
            pointer-events: none;
        }

        /* ════════════════ RETRO BAUHAUS SIDEBAR ════════════════ */
        .glass-sidebar {
            position: fixed;
            top: 14px;
            left: 14px;
            bottom: 14px;
            width: var(--sidebar-width);
            background: var(--swiss-surface);
            border: 2px solid var(--swiss-border);
            border-radius: var(--radius-sharp);
            box-shadow: var(--shadow-hard-lg);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @media (max-width: 1024px) {
            .glass-sidebar {
                transform: translateX(calc(-100% - 24px));
            }
            .glass-sidebar.show {
                transform: translateX(0);
            }
        }

        .sidebar-brand-box {
            padding: 20px 18px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--swiss-surface-subtle);
            border-bottom: 2px solid var(--swiss-border);
        }

        .sidebar-brand-logo {
            width: 44px;
            height: 44px;
            border-radius: var(--radius-micro);
            border: 2px solid var(--swiss-border);
            background: #ffffff;
            padding: 3px;
            object-fit: contain;
            box-shadow: 2px 2px 0px var(--swiss-border);
            flex-shrink: 0;
        }

        .sidebar-brand-title h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--swiss-ink);
            letter-spacing: -0.5px;
            line-height: 1.15;
            margin: 0;
        }

        .sidebar-brand-title span {
            display: inline-block;
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem;
            font-weight: 700;
            color: var(--bauhaus-blue);
            background: var(--bauhaus-blue-light);
            border: 1px solid var(--bauhaus-blue);
            padding: 1px 6px;
            border-radius: 2px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 4px;
        }

        .sidebar-nav-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .sidebar-section-label {
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--swiss-ink-light);
            padding: 14px 10px 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .sidebar-section-label::before {
            content: '//';
            color: var(--bauhaus-blue);
            font-weight: 800;
        }

        /* Swiss Rectangular Nav Item with Offset Hover */
        .glass-nav-pill {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: var(--radius-sharp);
            color: var(--swiss-ink);
            font-size: 0.84rem;
            font-weight: 700;
            border: 1.5px solid transparent;
            background: transparent;
            transition: all 0.15s ease;
            position: relative;
        }

        .glass-nav-pill svg {
            width: 17px;
            height: 17px;
            stroke-width: 2.2;
            color: var(--swiss-ink-muted);
            transition: all 0.15s ease;
            flex-shrink: 0;
        }

        .glass-nav-pill:hover {
            background: var(--swiss-surface-subtle);
            border-color: var(--swiss-border);
            color: var(--swiss-ink);
            transform: translate(-1px, -1px);
            box-shadow: 2px 2px 0px var(--swiss-border);
        }

        .glass-nav-pill:hover svg {
            color: var(--swiss-ink);
        }

        /* Active Bauhaus Nav Item: Solid Ultramarine with Contrast White */
        .glass-nav-pill.active {
            background: var(--bauhaus-blue);
            color: #ffffff;
            border-color: var(--swiss-border);
            box-shadow: 2.5px 2.5px 0px var(--swiss-border);
            font-weight: 800;
        }

        .glass-nav-pill.active svg {
            color: #ffffff;
        }

        .glass-nav-pill.active::after {
            content: '';
            position: absolute;
            right: -2px;
            top: 25%;
            bottom: 25%;
            width: 4px;
            background: var(--bauhaus-yellow);
            border-radius: 2px;
        }

        /* Sidebar Footer / User area */
        .sidebar-user-footer {
            padding: 12px;
            background: var(--swiss-surface-subtle);
            border-top: 2px solid var(--swiss-border);
        }

        .sidebar-user-card {
            background: #ffffff;
            border: 1.5px solid var(--swiss-border);
            border-radius: var(--radius-sharp);
            padding: 9px 11px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            box-shadow: 1.5px 1.5px 0px var(--swiss-border);
        }

        .sidebar-user-avatar {
            width: 32px;
            height: 32px;
            border-radius: var(--radius-micro);
            background: var(--bauhaus-blue);
            color: #ffffff;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            border: 1.5px solid var(--swiss-border);
            flex-shrink: 0;
        }

        .sidebar-user-info {
            flex: 1;
            min-width: 0;
        }

        .sidebar-user-name {
            font-size: 0.8rem;
            font-weight: 800;
            color: var(--swiss-ink);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.2;
        }

        .sidebar-user-role {
            font-family: 'Space Mono', monospace;
            font-size: 0.64rem;
            color: var(--bauhaus-blue);
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .btn-logout-glass {
            width: 30px;
            height: 30px;
            border-radius: var(--radius-micro);
            background: var(--bauhaus-red-light);
            border: 1.5px solid var(--swiss-border);
            color: var(--bauhaus-red);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 1.5px 1.5px 0px var(--swiss-border);
            transition: all 0.15s ease;
        }

        .btn-logout-glass:hover {
            background: var(--bauhaus-red);
            color: #ffffff;
            transform: translate(-1px, -1px);
            box-shadow: 2px 2px 0px var(--swiss-border);
        }

        /* ════════════════ MAIN LAYOUT CONTAINER ════════════════ */
        .glass-app-layout {
            margin-left: calc(var(--sidebar-width) + 28px);
            padding: 14px 22px 48px 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.25s ease;
        }

        @media (max-width: 1024px) {
            .glass-app-layout {
                margin-left: 0;
                padding: 14px 16px 40px;
            }
        }

        /* ════════════════ RETRO BAUHAUS HEADER ════════════════ */
        .glass-header {
            height: var(--header-height);
            background: var(--swiss-surface);
            border: 2px solid var(--swiss-border);
            border-radius: var(--radius-sharp);
            box-shadow: var(--shadow-hard);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            margin-bottom: 22px;
            position: sticky;
            top: 14px;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .hamburger-btn {
            display: none;
            width: 36px;
            height: 36px;
            border-radius: var(--radius-micro);
            background: var(--swiss-surface);
            border: 1.5px solid var(--swiss-border);
            color: var(--swiss-ink);
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 1.5px 1.5px 0px var(--swiss-border);
        }

        @media (max-width: 1024px) {
            .hamburger-btn {
                display: flex;
            }
        }

        .header-page-title h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--swiss-ink);
            margin: 0;
            letter-spacing: -0.3px;
        }

        .header-page-title p {
            font-family: 'Space Mono', monospace;
            font-size: 0.68rem;
            color: var(--swiss-ink-muted);
            margin: 0;
            letter-spacing: 0.5px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .system-live-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 4px 10px;
            border-radius: var(--radius-micro);
            background: var(--bauhaus-green-light);
            border: 1.5px solid var(--swiss-border);
            color: var(--bauhaus-green);
            font-family: 'Space Mono', monospace;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            box-shadow: 1.5px 1.5px 0px var(--swiss-border);
        }

        .live-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--bauhaus-green);
            border: 1px solid var(--swiss-border);
            animation: livePulse 2s infinite;
        }

        @keyframes livePulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.85); }
        }

        /* ════════════════ RETRO BAUHAUS BUTTONS ════════════════ */
        .glass-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 16px;
            font-family: inherit;
            font-size: 0.84rem;
            font-weight: 800;
            border-radius: var(--radius-sharp);
            background: var(--swiss-surface);
            border: 2px solid var(--swiss-border);
            box-shadow: var(--shadow-hard-sm);
            color: var(--swiss-ink);
            cursor: pointer;
            transition: all 0.15s ease;
            text-decoration: none;
            line-height: 1.2;
            min-height: 40px;
            letter-spacing: 0.2px;
        }

        .glass-btn:hover {
            background: var(--swiss-surface-subtle);
            border-color: var(--swiss-border);
            transform: translate(-1.5px, -1.5px);
            box-shadow: 3.5px 3.5px 0px var(--swiss-border);
            color: var(--swiss-ink);
        }

        .glass-btn:active {
            transform: translate(2px, 2px);
            box-shadow: 0px 0px 0px var(--swiss-border);
        }

        .glass-btn-primary {
            background: var(--bauhaus-blue);
            border-color: var(--swiss-border);
            color: #ffffff;
        }

        .glass-btn-primary:hover {
            background: var(--bauhaus-blue-dark);
            color: #ffffff;
        }

        .glass-btn-emerald {
            background: var(--bauhaus-green);
            border-color: var(--swiss-border);
            color: #ffffff;
        }

        .glass-btn-emerald:hover {
            background: var(--bauhaus-green-dark);
            color: #ffffff;
        }

        .glass-btn-danger {
            background: var(--bauhaus-red);
            border-color: var(--swiss-border);
            color: #ffffff;
        }

        .glass-btn-danger:hover {
            background: var(--bauhaus-red-dark);
            color: #ffffff;
        }

        .glass-btn-sm {
            padding: 5px 12px;
            font-size: 0.76rem;
            min-height: 32px;
            box-shadow: 1.5px 1.5px 0px var(--swiss-border);
        }

        /* ════════════════ RETRO BAUHAUS INPUTS & SEARCH ════════════════ */
        .glass-input, .glass-select, .glass-textarea {
            width: 100%;
            padding: 10px 14px;
            font-family: inherit;
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--swiss-ink);
            background: #ffffff;
            border: 1.5px solid var(--swiss-border);
            border-radius: var(--radius-sharp);
            box-shadow: inset 1px 1px 2px rgba(0, 0, 0, 0.04);
            transition: all 0.15s ease;
            outline: none;
        }

        .glass-input::placeholder, .glass-textarea::placeholder {
            color: var(--swiss-ink-light);
        }

        .glass-input:focus, .glass-select:focus, .glass-textarea:focus {
            background: #ffffff;
            border-color: var(--bauhaus-blue);
            box-shadow: 0 0 0 3px rgba(27, 68, 156, 0.18), var(--shadow-hard-sm);
        }

        .glass-select option {
            background-color: #ffffff;
            color: var(--swiss-ink);
        }

        /* Architectural Swiss Search Bar */
        .glass-search-bar {
            position: relative;
            display: flex;
            align-items: center;
        }

        .glass-search-input {
            width: 100%;
            padding: 10px 42px 10px 42px;
            font-family: inherit;
            font-size: 0.88rem;
            color: var(--swiss-ink);
            background: #ffffff;
            border: 2px solid var(--swiss-border);
            border-radius: var(--radius-sharp);
            box-shadow: var(--shadow-hard-sm);
            outline: none;
            transition: all 0.15s ease;
        }

        .glass-search-input::placeholder {
            color: var(--swiss-ink-light);
        }

        .glass-search-input:focus {
            border-color: var(--bauhaus-blue);
            box-shadow: 3.5px 3.5px 0px var(--swiss-border);
        }

        .glass-search-icon {
            position: absolute;
            left: 14px;
            color: var(--swiss-ink-muted);
            pointer-events: none;
        }

        /* ════════════════ RETRO BAUHAUS STATUS BADGES ════════════════ */
        .glass-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: var(--radius-micro);
            font-family: 'Space Mono', monospace;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1.5px solid var(--swiss-border);
            box-shadow: 1.5px 1.5px 0px var(--swiss-border);
            white-space: nowrap;
        }

        .glass-badge-cyan { background: var(--bauhaus-blue-light); color: var(--bauhaus-blue); }
        .glass-badge-emerald { background: var(--bauhaus-green-light); color: var(--bauhaus-green); }
        .glass-badge-amber { background: var(--bauhaus-yellow-light); color: var(--bauhaus-yellow-dark); }
        .glass-badge-rose { background: var(--bauhaus-red-light); color: var(--bauhaus-red); }
        .glass-badge-purple { background: var(--glass-purple-bg); color: var(--glass-purple); }
        .glass-badge-subtle { background: var(--swiss-surface-subtle); color: var(--swiss-ink-muted); }

        /* ════════════════ RETRO BAUHAUS DATA GRID TABLES ════════════════ */
        .glass-table-wrapper {
            overflow-x: auto;
            border-radius: var(--radius-sharp);
            background: #ffffff;
            border: 2px solid var(--swiss-border);
            box-shadow: var(--shadow-hard-sm);
        }

        .glass-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
            text-align: left;
        }

        .glass-table th {
            padding: 12px 16px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--swiss-ink);
            border-bottom: 2px solid var(--swiss-border);
            border-right: 1px solid var(--swiss-border-subtle);
            background: var(--swiss-surface-subtle);
        }

        .glass-table th:last-child {
            border-right: none;
        }

        .glass-table td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--swiss-border-subtle);
            border-right: 1px solid var(--swiss-border-subtle);
            color: var(--swiss-ink-muted);
            vertical-align: middle;
        }

        .glass-table td:last-child {
            border-right: none;
        }

        .glass-table tr:hover td {
            background: var(--swiss-surface-subtle);
            color: var(--swiss-ink);
        }

        /* ════════════════ RETRO BAUHAUS ALERT BOXES ════════════════ */
        .glass-alert {
            padding: 14px 18px;
            border-radius: var(--radius-sharp);
            border: 2px solid var(--swiss-border);
            box-shadow: var(--shadow-hard);
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 0.88rem;
        }

        .glass-alert.success {
            background: var(--bauhaus-green-light);
            color: var(--bauhaus-green-dark);
        }

        .glass-alert.error {
            background: var(--bauhaus-red-light);
            color: var(--bauhaus-red-dark);
        }

        .glass-alert.warning {
            background: var(--bauhaus-yellow-light);
            color: var(--bauhaus-yellow-dark);
        }

        .glass-alert.info {
            background: var(--bauhaus-blue-light);
            color: var(--bauhaus-blue-dark);
        }

        /* ════════════════ RETRO BAUHAUS PAGINATION ════════════════ */
        .sipandu-pagination-container,
        nav[role="navigation"] {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            padding: 16px 8px 8px;
            font-size: 0.85rem;
            width: 100%;
        }

        .sipandu-pagination-info {
            font-family: 'Space Mono', monospace;
            font-size: 0.78rem;
            color: var(--swiss-ink-muted);
            font-weight: 700;
        }

        .sipandu-pagination-info strong {
            color: var(--swiss-ink);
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
            font-family: 'Space Grotesk', sans-serif;
            font-size: 0.82rem;
            font-weight: 800;
            border-radius: var(--radius-sharp);
            background: #ffffff;
            border: 2px solid var(--swiss-border);
            color: var(--swiss-ink);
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
            background: var(--bauhaus-yellow-light);
            border-color: var(--swiss-border);
            transform: translate(-1.5px, -1.5px);
            box-shadow: 3.5px 3.5px 0px var(--swiss-border);
            color: var(--swiss-ink);
        }

        .sipandu-pagination-list .page-item.active .page-link,
        .sipandu-pagination-list .page-link.current {
            background: var(--swiss-ink);
            border-color: var(--swiss-border);
            color: #ffffff;
            box-shadow: var(--shadow-hard-sm);
            cursor: default;
        }

        .sipandu-pagination-list .page-item.disabled .page-link {
            opacity: 0.45;
            cursor: not-allowed;
            background: var(--swiss-surface-subtle);
            border-color: var(--swiss-border-subtle);
            color: var(--swiss-ink-light);
            box-shadow: none;
        }

        .sipandu-pagination-list .page-link.dots {
            border: none;
            background: transparent;
            box-shadow: none;
            cursor: default;
            color: var(--swiss-ink-light);
            min-width: 24px;
            padding: 0 4px;
        }

        /* Fallback selector jika ada view pagination tailwind bawaan */
        nav[role="navigation"] svg {
            width: 16px !important;
            height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
            display: inline-block !important;
            vertical-align: middle !important;
            flex-shrink: 0 !important;
        }

        /* Backdrop overlay for mobile drawer */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(18, 19, 22, 0.6);
            backdrop-filter: blur(4px);
            z-index: 999;
        }

        .sidebar-overlay.show {
            display: block;
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Mobile Drawer Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Liquid Glass Sidebar -->
    <aside class="glass-sidebar" id="glassSidebar">
        <!-- Brand Header -->
        <div class="sidebar-brand-box">
            <img src="{{ asset('assets/img/logo-dinsos.jpg') }}" alt="Logo Dinas Sosial" class="sidebar-brand-logo">
            <div class="sidebar-brand-title">
                <h1>SIPANDU SOSIAL</h1>
                <span>Super Admin Console</span>
            </div>
        </div>

        <!-- Navigation Scroll -->
        <nav class="sidebar-nav-scroll" aria-label="Menu Utama Super Admin">
            <div class="sidebar-section-label">Pusat Kendali</div>
            <a href="{{ route('superadmin.dashboard') }}" class="glass-nav-pill {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard</span>
            </a>

            <div class="sidebar-section-label">Manajemen Sistem</div>
            <a href="{{ route('superadmin.pengguna.index') }}" class="glass-nav-pill {{ request()->routeIs('superadmin.pengguna.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span>Manajemen Pengguna</span>
            </a>
            <a href="{{ route('superadmin.desa.index') }}" class="glass-nav-pill {{ request()->routeIs('superadmin.desa.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <span>Data Desa & Kuwu</span>
            </a>
            <a href="{{ route('superadmin.template-surat.index') }}" class="glass-nav-pill {{ request()->routeIs('superadmin.template-surat.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Template Surat</span>
            </a>

            <div class="sidebar-section-label">Pengawasan & Log</div>
            <a href="{{ route('superadmin.pengajuan.index') }}" class="glass-nav-pill {{ request()->routeIs('superadmin.pengajuan.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span>Seluruh Pengajuan</span>
            </a>
            <a href="{{ route('superadmin.aktivitas.index') }}" class="glass-nav-pill {{ request()->routeIs('superadmin.aktivitas.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Log Aktivitas Sistem</span>
            </a>
            <a href="{{ route('superadmin.pengaturan.index') }}" class="glass-nav-pill {{ request()->routeIs('superadmin.pengaturan.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Pengaturan Sistem</span>
            </a>
        </nav>

        <!-- User Chip & Logout -->
        <div class="sidebar-user-footer">
            <div class="sidebar-user-card">
                <div class="sidebar-user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}
                </div>
                <div class="sidebar-user-info">
                    <div class="sidebar-user-name">{{ auth()->user()->name ?? 'Super Admin' }}</div>
                    <div class="sidebar-user-role">Super Administrator</div>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-logout-glass" title="Keluar dari Sistem" onclick="return confirm('Keluar dari Super Admin Console?')">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="glass-app-layout">
        <!-- Glass Header -->
        <header class="glass-header">
            <div class="header-left">
                <button type="button" class="hamburger-btn" onclick="toggleSidebar()" aria-label="Toggle Navigation">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="header-page-title">
                    <h2>@yield('page-title', 'Dashboard')</h2>
                    <p>SIPANDU SOSIAL — Kabupaten Cirebon</p>
                </div>
            </div>

            <div class="header-right">
                <div class="system-live-pill">
                    <span class="live-dot"></span>
                    <span>Sistem Aktif</span>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="glass-alert success" role="alert">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <strong style="display:block; margin-bottom: 2px;">Berhasil</strong>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="glass-alert error" role="alert">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <div>
                    <strong style="display:block; margin-bottom: 2px;">Peringatan</strong>
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @if (isset($errors) && $errors->any())
            <div class="glass-alert error" role="alert">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <strong style="display:block; margin-bottom: 2px;">Terdapat Kesalahan Input:</strong>
                    <ul style="margin: 4px 0 0 16px; padding: 0;">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Content Injection -->
        <main>
            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('glassSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }
    </script>
    @yield('scripts')
</body>
</html>