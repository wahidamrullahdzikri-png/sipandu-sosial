<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPANDU SOSIAL — Pelayanan JAMKESDA Dinas Sosial Kabupaten Cirebon</title>
    
    <!-- Meta SEO & Favicon -->
    <meta name="description" content="Sistem Pelayanan dan Pendataan Sosial Terpadu (SIPANDU SOSIAL) — Portal Resmi Pengajuan Bantuan JAMKESDA Dinas Sosial Pemerintah Kabupaten Cirebon.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        /* ==========================================================================
           SIPANDU SOSIAL — NEO-BRUTALISM FORMAL GOVERNMENT EDITION
           Dinas Sosial Kabupaten Cirebon — JAMKESDA Landing Page
           ========================================================================== */

        :root {
            /* Palette Instansi Pemerintahan */
            --gov-navy: #0f2647;
            --gov-navy-dark: #0a192f;
            --gov-navy-light: #1e3a8a;
            --gov-blue: #1d4ed8;
            --gov-amber: #d97706;
            --gov-amber-light: #fef3c7;
            --gov-amber-dark: #92400e;
            --gov-yellow: #f59e0b;
            --gov-red: #dc2626;
            --gov-red-light: #fee2e2;
            --gov-green: #047857;
            --gov-green-light: #d1fae5;

            /* Surface Neutrals */
            --ink-black: #0f172a;
            --ink-muted: #475569;
            --ink-light: #64748b;
            --surface-bg: #f8fafc;
            --surface-card: #ffffff;
            --surface-subtle: #f1f5f9;
            --surface-accent: #e2e8f0;
            --border-dark: #0f172a;
            --border-subtle: #cbd5e1;

            /* Neo-Brutalism Shadows */
            --neo-shadow-sm: 2px 2px 0px #0f172a;
            --neo-shadow: 4px 4px 0px #0f172a;
            --neo-shadow-lg: 6px 6px 0px #0f172a;
            --neo-shadow-amber: 4px 4px 0px #b45309;

            /* Geometry */
            --radius-box: 6px;
            --radius-btn: 6px;
            --radius-pill: 9999px;
            --container-max: 1140px;
        }

        /* Reset */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html {
            font-size: 16px;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--surface-bg);
            color: var(--ink-black);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* Container utility */
        .container {
            width: 100%;
            max-width: var(--container-max);
            margin: 0 auto;
            padding: 0 16px;
        }

        @media (min-width: 768px) {
            .container { padding: 0 24px; }
        }

        /* ── Top Official Bar ────────────────────────────── */
        .gov-topbar {
            background: var(--gov-navy);
            color: #ffffff;
            border-bottom: 2px solid var(--border-dark);
            padding: 8px 16px;
            font-size: 0.775rem;
            font-weight: 600;
        }

        .gov-topbar-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .gov-topbar-left {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .gov-badge-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            background: #ffffff;
            color: var(--gov-navy);
            font-weight: 900;
            font-size: 10px;
            border-radius: 3px;
            border: 1px solid var(--border-dark);
        }

        /* ── Navbar ──────────────────────────────────────── */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #ffffff;
            border-bottom: 2.5px solid var(--border-dark);
            box-shadow: 0 2px 0px rgba(15,23,42,0.06);
        }

        .navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 72px;
        }

        .brand-link {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--ink-black);
        }

        .brand-logo-emblem {
            width: 44px;
            height: 44px;
            background: var(--gov-navy);
            border: 2px solid var(--border-dark);
            border-radius: var(--radius-box);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            box-shadow: var(--neo-shadow-sm);
            flex-shrink: 0;
        }

        .brand-text-col {
            display: flex;
            flex-direction: column;
        }

        .brand-name {
            font-size: 1.15rem;
            font-weight: 900;
            letter-spacing: -0.5px;
            color: var(--gov-navy);
            line-height: 1.15;
        }

        .brand-sub {
            font-size: 0.725rem;
            font-weight: 700;
            color: var(--gov-amber-dark);
            letter-spacing: 0.2px;
            text-transform: uppercase;
        }

        .nav-links {
            display: none;
            align-items: center;
            gap: 24px;
            list-style: none;
        }

        @media (min-width: 992px) {
            .nav-links { display: flex; }
        }

        .nav-link {
            color: var(--ink-black);
            font-size: 0.875rem;
            font-weight: 700;
            text-decoration: none;
            padding: 6px 2px;
            border-bottom: 2px solid transparent;
            transition: all 0.15s ease;
        }

        .nav-link:hover {
            color: var(--gov-blue);
            border-bottom-color: var(--gov-navy);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Mobile Hamburger */
        .btn-hamburger {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            background: var(--surface-subtle);
            border: 2px solid var(--border-dark);
            border-radius: var(--radius-btn);
            cursor: pointer;
            box-shadow: var(--neo-shadow-sm);
        }

        @media (min-width: 992px) {
            .btn-hamburger { display: none; }
        }

        /* Mobile Menu Drawer */
        .mobile-menu-drawer {
            display: none;
            position: fixed;
            top: 104px;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15,23,42,0.6);
            z-index: 999;
        }

        .mobile-menu-drawer.open {
            display: block;
        }

        .mobile-menu-content {
            background: #ffffff;
            border-bottom: 3px solid var(--border-dark);
            padding: 20px 24px 28px;
            box-shadow: var(--neo-shadow-lg);
        }

        .mobile-menu-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 20px;
        }

        .mobile-menu-link {
            display: block;
            font-size: 1rem;
            font-weight: 700;
            color: var(--ink-black);
            text-decoration: none;
            padding: 8px 12px;
            border: 1.5px solid transparent;
            border-radius: var(--radius-box);
        }

        .mobile-menu-link:hover {
            background: var(--surface-subtle);
            border-color: var(--border-dark);
        }

        /* Neo-Brutalist Buttons */
        .btn-neo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 46px;
            padding: 0 20px;
            font-size: 0.9rem;
            font-weight: 800;
            font-family: inherit;
            text-decoration: none;
            border: 2px solid var(--border-dark);
            border-radius: var(--radius-btn);
            cursor: pointer;
            box-shadow: var(--neo-shadow);
            transition: transform 0.1s ease, box-shadow 0.1s ease;
            white-space: nowrap;
        }

        .btn-neo:hover {
            transform: translate(-1px, -1px);
            box-shadow: var(--neo-shadow-lg);
        }

        .btn-neo:active {
            transform: translate(2px, 2px);
            box-shadow: 0px 0px 0px transparent;
        }

        .btn-neo-navy {
            background: var(--gov-navy);
            color: #ffffff;
        }

        .btn-neo-navy:hover {
            background: var(--gov-navy-light);
            color: #ffffff;
        }

        .btn-neo-amber {
            background: var(--gov-yellow);
            color: var(--ink-black);
            box-shadow: var(--neo-shadow);
        }

        .btn-neo-amber:hover {
            background: #facc15;
            color: var(--ink-black);
        }

        .btn-neo-outline {
            background: #ffffff;
            color: var(--ink-black);
        }

        .btn-neo-outline:hover {
            background: var(--surface-subtle);
        }

        .btn-neo-sm {
            height: 38px;
            padding: 0 14px;
            font-size: 0.825rem;
            box-shadow: var(--neo-shadow-sm);
        }

        /* ── Hero Section ────────────────────────────────── */
        .hero-section {
            padding: 40px 0 60px;
            background: 
                linear-gradient(180deg, #ffffff 0%, var(--surface-bg) 100%);
            border-bottom: 2.5px solid var(--border-dark);
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 36px;
            align-items: center;
        }

        @media (min-width: 992px) {
            .hero-section { padding: 60px 0 80px; }
            .hero-grid { grid-template-columns: 1.15fr 0.85fr; gap: 48px; }
        }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--gov-amber-light);
            color: var(--gov-amber-dark);
            border: 1.5px solid var(--border-dark);
            padding: 6px 12px;
            border-radius: var(--radius-pill);
            font-size: 0.775rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 18px;
            box-shadow: var(--neo-shadow-sm);
        }

        .hero-title {
            font-size: 2rem;
            font-weight: 900;
            line-height: 1.18;
            letter-spacing: -0.8px;
            color: var(--gov-navy);
            margin-bottom: 16px;
        }

        @media (min-width: 640px) {
            .hero-title { font-size: 2.5rem; }
        }

        @media (min-width: 1024px) {
            .hero-title { font-size: 2.85rem; }
        }

        .hero-title .highlight {
            background: #fef08a;
            padding: 0 6px;
            border: 1.5px solid var(--border-dark);
            box-decoration-break: clone;
            -webkit-box-decoration-break: clone;
            border-radius: 4px;
            display: inline-block;
        }

        .hero-lead {
            font-size: 1rem;
            color: var(--ink-muted);
            line-height: 1.65;
            margin-bottom: 28px;
            font-weight: 500;
        }

        @media (min-width: 768px) {
            .hero-lead { font-size: 1.1rem; }
        }

        .hero-buttons {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 32px;
        }

        @media (min-width: 480px) {
            .hero-buttons {
                flex-direction: row;
                flex-wrap: wrap;
                align-items: center;
            }
        }

        /* Real photo showcase card */
        .hero-image-card {
            background: #ffffff;
            border: 2.5px solid var(--border-dark);
            box-shadow: var(--neo-shadow-lg);
            border-radius: var(--radius-box);
            overflow: hidden;
            position: relative;
        }

        .hero-image-frame {
            position: relative;
            width: 100%;
            height: 280px;
            background: var(--surface-subtle);
            overflow: hidden;
            border-bottom: 2px solid var(--border-dark);
        }

        @media (min-width: 640px) {
            .hero-image-frame { height: 340px; }
        }

        .hero-image-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .hero-image-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            background: var(--gov-navy);
            color: #ffffff;
            border: 1.5px solid var(--border-dark);
            border-radius: 4px;
            padding: 4px 10px;
            font-size: 0.75rem;
            font-weight: 800;
            box-shadow: var(--neo-shadow-sm);
        }

        .hero-image-caption {
            padding: 16px 20px;
            background: #ffffff;
        }

        .hero-image-caption-title {
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--gov-navy);
            margin-bottom: 4px;
        }

        .hero-image-caption-desc {
            font-size: 0.8rem;
            color: var(--ink-muted);
            line-height: 1.45;
        }

        /* Quick Stat Badges */
        .hero-features-bar {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        @media (min-width: 640px) {
            .hero-features-bar {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .hero-feature-item {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #ffffff;
            border: 2px solid var(--border-dark);
            padding: 10px 14px;
            border-radius: var(--radius-box);
            box-shadow: var(--neo-shadow-sm);
        }

        .hero-feature-icon {
            width: 32px;
            height: 32px;
            background: var(--surface-subtle);
            border: 1.5px solid var(--border-dark);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            color: var(--gov-navy);
            flex-shrink: 0;
        }

        .hero-feature-text {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--ink-black);
            line-height: 1.3;
        }

        /* ── Section General ─────────────────────────────── */
        .section {
            padding: 60px 0;
            border-bottom: 2.5px solid var(--border-dark);
        }

        @media (min-width: 768px) {
            .section { padding: 80px 0; }
        }

        .section-header {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 48px;
        }

        .section-tag {
            display: inline-block;
            background: var(--surface-subtle);
            border: 1.5px solid var(--border-dark);
            padding: 4px 12px;
            border-radius: var(--radius-pill);
            font-size: 0.775rem;
            font-weight: 800;
            color: var(--gov-navy);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            box-shadow: var(--neo-shadow-sm);
        }

        .section-title {
            font-size: 1.75rem;
            font-weight: 900;
            color: var(--gov-navy);
            letter-spacing: -0.5px;
            line-height: 1.25;
            margin-bottom: 12px;
        }

        @media (min-width: 640px) {
            .section-title { font-size: 2.15rem; }
        }

        .section-desc {
            font-size: 0.95rem;
            color: var(--ink-muted);
            line-height: 1.6;
        }

        /* ── Section 1: Tentang JAMKESDA ─────────────────── */
        .about-cards-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        @media (min-width: 768px) {
            .about-cards-grid { grid-template-columns: repeat(3, 1fr); }
        }

        .neo-card {
            background: #ffffff;
            border: 2.5px solid var(--border-dark);
            border-radius: var(--radius-box);
            box-shadow: var(--neo-shadow);
            overflow: hidden;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .neo-card:hover {
            transform: translate(-2px, -2px);
            box-shadow: var(--neo-shadow-lg);
        }

        .card-header-bar {
            padding: 16px 20px;
            background: var(--surface-subtle);
            border-bottom: 2px solid var(--border-dark);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-header-title {
            font-size: 1rem;
            font-weight: 800;
            color: var(--gov-navy);
        }

        .card-badge {
            background: var(--gov-navy);
            color: #ffffff;
            font-size: 0.725rem;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 4px;
            border: 1px solid var(--border-dark);
        }

        .neo-card-body {
            padding: 22px 20px;
            font-size: 0.9rem;
            color: var(--ink-muted);
            line-height: 1.6;
        }

        /* ── Section 2: Kriteria Pemohon (Desil 1-5 vs 6-10) ─ */
        .criteria-box-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            margin-bottom: 32px;
        }

        @media (min-width: 768px) {
            .criteria-box-grid { grid-template-columns: 1fr 1fr; }
        }

        .criteria-card {
            border: 2.5px solid var(--border-dark);
            border-radius: var(--radius-box);
            box-shadow: var(--neo-shadow-lg);
            background: #ffffff;
            overflow: hidden;
        }

        .criteria-card.priority {
            border-top: 8px solid var(--gov-green);
        }

        .criteria-card.conditional {
            border-top: 8px solid var(--gov-amber);
        }

        .criteria-card-head {
            padding: 20px 22px;
            border-bottom: 2px solid var(--border-dark);
            background: var(--surface-subtle);
        }

        .criteria-pill {
            display: inline-block;
            font-size: 0.725rem;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: var(--radius-pill);
            border: 1.5px solid var(--border-dark);
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .criteria-pill.green {
            background: var(--gov-green-light);
            color: var(--gov-green);
        }

        .criteria-pill.amber {
            background: var(--gov-amber-light);
            color: var(--gov-amber-dark);
        }

        .criteria-card-title {
            font-size: 1.25rem;
            font-weight: 900;
            color: var(--gov-navy);
            margin-bottom: 4px;
        }

        .criteria-card-subtitle {
            font-size: 0.85rem;
            color: var(--ink-muted);
        }

        .criteria-card-content {
            padding: 22px 20px;
        }

        .criteria-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .criteria-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 0.875rem;
            color: var(--ink-black);
            line-height: 1.5;
        }

        .criteria-check {
            width: 22px;
            height: 22px;
            border-radius: 4px;
            border: 1.5px solid var(--border-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
            font-weight: 800;
            font-size: 12px;
        }

        .criteria-check.green {
            background: var(--gov-green-light);
            color: var(--gov-green);
        }

        .criteria-check.amber {
            background: var(--gov-amber-light);
            color: var(--gov-amber-dark);
        }

        /* 3 Fundamental rules banner */
        .fundamental-rules {
            background: #ffffff;
            border: 2.5px solid var(--border-dark);
            box-shadow: var(--neo-shadow);
            border-radius: var(--radius-box);
            padding: 24px;
            margin-top: 24px;
        }

        .fundamental-rules-title {
            font-size: 1.05rem;
            font-weight: 900;
            color: var(--gov-navy);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .rules-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }

        @media (min-width: 768px) {
            .rules-grid { grid-template-columns: repeat(3, 1fr); }
        }

        .rule-item {
            background: var(--surface-subtle);
            border: 1.5px solid var(--border-dark);
            padding: 16px;
            border-radius: var(--radius-box);
        }

        .rule-num {
            font-size: 0.75rem;
            font-weight: 900;
            background: var(--gov-navy);
            color: #ffffff;
            width: 24px;
            height: 24px;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
        }

        .rule-title {
            font-size: 0.875rem;
            font-weight: 800;
            color: var(--ink-black);
            margin-bottom: 4px;
        }

        .rule-desc {
            font-size: 0.8rem;
            color: var(--ink-muted);
            line-height: 1.45;
        }

        /* ── Section 3: Persyaratan Dokumen & Contoh ──────── */
        .responsibilities-banner {
            display: grid;
            grid-template-columns: 1fr;
            gap: 18px;
            margin-bottom: 32px;
        }

        @media (min-width: 768px) {
            .responsibilities-banner { grid-template-columns: 1fr 1fr; }
        }

        .resp-box {
            border: 2.5px solid var(--border-dark);
            border-radius: var(--radius-box);
            padding: 20px;
            box-shadow: var(--neo-shadow);
        }

        .resp-box.applicant {
            background: #ffffff;
            border-left: 6px solid var(--gov-blue);
        }

        .resp-box.puskesos {
            background: var(--gov-amber-light);
            border-left: 6px solid var(--gov-amber);
        }

        .resp-title {
            font-size: 1rem;
            font-weight: 900;
            color: var(--gov-navy);
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .resp-desc {
            font-size: 0.825rem;
            color: var(--ink-muted);
            line-height: 1.5;
        }

        /* Document cards list */
        .docs-list-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }

        @media (min-width: 640px) {
            .docs-list-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (min-width: 1024px) {
            .docs-list-grid { grid-template-columns: repeat(3, 1fr); }
        }

        .doc-item-card {
            background: #ffffff;
            border: 2px solid var(--border-dark);
            border-radius: var(--radius-box);
            box-shadow: var(--neo-shadow-sm);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 18px;
            transition: all 0.15s ease;
        }

        .doc-item-card:hover {
            transform: translate(-1px, -1px);
            box-shadow: var(--neo-shadow);
        }

        .doc-header-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 10px;
        }

        .doc-number {
            font-size: 0.75rem;
            font-weight: 900;
            background: var(--gov-navy);
            color: #ffffff;
            padding: 2px 7px;
            border-radius: 4px;
            border: 1px solid var(--border-dark);
        }

        .doc-badge-who {
            font-size: 0.675rem;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: var(--radius-pill);
            border: 1px solid var(--border-dark);
            text-transform: uppercase;
        }

        .doc-badge-who.pemohon {
            background: #e0f2fe;
            color: #0369a1;
        }

        .doc-badge-who.puskesos {
            background: var(--gov-amber-light);
            color: var(--gov-amber-dark);
        }

        .doc-badge-who.desil6 {
            background: #fee2e2;
            color: #b91c1c;
        }

        .doc-title {
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--gov-navy);
            line-height: 1.35;
            margin-bottom: 8px;
        }

        .doc-desc {
            font-size: 0.8rem;
            color: var(--ink-muted);
            line-height: 1.45;
            margin-bottom: 16px;
            flex: 1;
        }

        /* ── Section 4: Alur Pengajuan (Timeline) ────────── */
        .timeline-stepper {
            display: flex;
            flex-direction: column;
            gap: 16px;
            position: relative;
            max-width: 860px;
            margin: 0 auto;
        }

        .timeline-step-card {
            background: #ffffff;
            border: 2.5px solid var(--border-dark);
            border-radius: var(--radius-box);
            box-shadow: var(--neo-shadow);
            padding: 20px 22px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            transition: all 0.15s ease;
        }

        @media (min-width: 640px) {
            .timeline-step-card {
                flex-direction: row;
                align-items: center;
                gap: 24px;
            }
        }

        .step-badge-col {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .step-number-circle {
            width: 48px;
            height: 48px;
            background: var(--gov-navy);
            color: #ffffff;
            border: 2px solid var(--border-dark);
            border-radius: var(--radius-box);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            font-weight: 900;
            box-shadow: var(--neo-shadow-sm);
        }

        .step-number-circle.offline {
            background: var(--ink-muted);
        }

        .step-content-col {
            flex: 1;
        }

        .step-category-pill {
            display: inline-block;
            font-size: 0.7rem;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: var(--radius-pill);
            border: 1px solid var(--border-dark);
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        .step-category-pill.online {
            background: #dbeafe;
            color: #1e40af;
        }

        .step-category-pill.offline {
            background: var(--surface-subtle);
            color: var(--ink-muted);
        }

        .step-title {
            font-size: 1.05rem;
            font-weight: 900;
            color: var(--gov-navy);
            margin-bottom: 4px;
        }

        .step-desc {
            font-size: 0.85rem;
            color: var(--ink-muted);
            line-height: 1.5;
        }

        /* ── Section 5: FAQ Accordion ────────────────────── */
        .faq-accordion {
            max-width: 820px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .faq-item {
            background: #ffffff;
            border: 2px solid var(--border-dark);
            border-radius: var(--radius-box);
            box-shadow: var(--neo-shadow-sm);
            overflow: hidden;
            transition: all 0.15s ease;
        }

        .faq-question-btn {
            width: 100%;
            padding: 18px 20px;
            background: #ffffff;
            border: none;
            text-align: left;
            font-family: inherit;
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--gov-navy);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: background 0.15s;
        }

        .faq-question-btn:hover {
            background: var(--surface-subtle);
        }

        .faq-icon-arrow {
            width: 24px;
            height: 24px;
            border: 1.5px solid var(--border-dark);
            border-radius: 4px;
            background: var(--surface-subtle);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: transform 0.2s ease;
        }

        .faq-item.active .faq-icon-arrow {
            transform: rotate(180deg);
            background: var(--gov-yellow);
        }

        .faq-item.active .faq-question-btn {
            border-bottom: 2px solid var(--border-dark);
            background: var(--surface-subtle);
        }

        .faq-answer {
            display: none;
            padding: 18px 20px;
            font-size: 0.875rem;
            color: var(--ink-black);
            line-height: 1.6;
            background: #ffffff;
        }

        .faq-item.active .faq-answer {
            display: block;
        }

        /* ── Section 6: Kontak Layanan & Rumah Sakit ─────── */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
        }

        @media (min-width: 768px) {
            .contact-grid { grid-template-columns: 1.1fr 0.9fr; }
        }

        .contact-info-card {
            background: #ffffff;
            border: 2.5px solid var(--border-dark);
            border-radius: var(--radius-box);
            box-shadow: var(--neo-shadow-lg);
            padding: 28px 24px;
        }

        .contact-info-title {
            font-size: 1.35rem;
            font-weight: 900;
            color: var(--gov-navy);
            margin-bottom: 8px;
        }

        .contact-items-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 18px;
            margin-top: 24px;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .contact-icon-box {
            width: 40px;
            height: 40px;
            background: var(--surface-subtle);
            border: 2px solid var(--border-dark);
            border-radius: var(--radius-box);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gov-navy);
            flex-shrink: 0;
            box-shadow: var(--neo-shadow-sm);
        }

        .contact-label {
            font-size: 0.775rem;
            font-weight: 800;
            text-transform: uppercase;
            color: var(--ink-light);
            margin-bottom: 2px;
        }

        .contact-value {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--ink-black);
            line-height: 1.4;
        }

        .hospitals-card {
            background: #ffffff;
            border: 2.5px solid var(--border-dark);
            border-radius: var(--radius-box);
            box-shadow: var(--neo-shadow-lg);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .hospitals-head {
            background: var(--surface-subtle);
            border-bottom: 2px solid var(--border-dark);
            padding: 16px 20px;
        }

        .hospitals-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .hospital-subcard {
            border: 2px solid var(--border-dark);
            border-radius: var(--radius-box);
            overflow: hidden;
            background: #ffffff;
            box-shadow: var(--neo-shadow-sm);
        }

        .hospital-thumb {
            width: 100%;
            height: 110px;
            object-fit: cover;
            border-bottom: 1.5px solid var(--border-dark);
            display: block;
        }

        .hospital-caption {
            padding: 10px 14px;
        }

        .hospital-name {
            font-size: 0.875rem;
            font-weight: 800;
            color: var(--gov-navy);
        }

        .hospital-desc {
            font-size: 0.75rem;
            color: var(--ink-muted);
        }

        /* ── Footer ──────────────────────────────────────── */
        .footer {
            background: var(--gov-navy);
            color: #ffffff;
            border-top: 3px solid var(--border-dark);
            padding: 48px 0 24px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 32px;
            margin-bottom: 40px;
        }

        @media (min-width: 768px) {
            .footer-grid { grid-template-columns: 1.4fr 1fr 1fr; }
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .footer-emblem {
            width: 44px;
            height: 44px;
            background: #ffffff;
            color: var(--gov-navy);
            border: 2px solid var(--border-dark);
            border-radius: var(--radius-box);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            box-shadow: var(--neo-shadow-sm);
        }

        .footer-title {
            font-size: 1.15rem;
            font-weight: 900;
            color: #ffffff;
        }

        .footer-sub {
            font-size: 0.75rem;
            color: #93c5fd;
            font-weight: 700;
            text-transform: uppercase;
        }

        .footer-desc {
            font-size: 0.85rem;
            color: #cbd5e1;
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .footer-col-title {
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--gov-yellow);
            margin-bottom: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .footer-links a {
            color: #e2e8f0;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: color 0.15s;
        }

        .footer-links a:hover {
            color: var(--gov-yellow);
            text-decoration: underline;
        }

        .footer-bottom {
            padding-top: 24px;
            border-top: 1px solid rgba(255,255,255,0.15);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 0.775rem;
            color: #94a3b8;
            text-align: center;
        }

        @media (min-width: 640px) {
            .footer-bottom { flex-direction: row; text-align: left; }
        }

        /* ── Modal Pratinjau Dokumen ─────────────────────── */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15,23,42,0.75);
            backdrop-filter: blur(4px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 16px;
            overflow-y: auto;
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal-card {
            background: #ffffff;
            border: 3px solid var(--border-dark);
            border-radius: var(--radius-box);
            box-shadow: var(--neo-shadow-lg);
            width: 100%;
            max-width: 640px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            animation: modalPop 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes modalPop {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .modal-header {
            padding: 18px 20px;
            background: var(--gov-navy);
            color: #ffffff;
            border-bottom: 2.5px solid var(--border-dark);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .modal-header-title {
            font-size: 1.05rem;
            font-weight: 800;
        }

        .modal-btn-close {
            background: #ffffff;
            border: 2px solid var(--border-dark);
            width: 32px;
            height: 32px;
            border-radius: var(--radius-box);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--ink-black);
            font-weight: 900;
            box-shadow: var(--neo-shadow-sm);
        }

        .modal-btn-close:hover {
            background: var(--gov-yellow);
        }

        .modal-body {
            padding: 20px;
            overflow-y: auto;
            flex: 1;
        }

        .modal-watermark-badge {
            background: #fffbeb;
            border: 1.5px dashed var(--gov-amber-dark);
            color: var(--gov-amber-dark);
            padding: 8px 12px;
            border-radius: var(--radius-box);
            font-size: 0.775rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 16px;
            line-height: 1.4;
        }

        .modal-doc-preview-sheet {
            background: #fafaf9;
            border: 2px solid var(--border-dark);
            padding: 20px;
            border-radius: var(--radius-box);
            font-family: 'Courier New', Courier, monospace;
            font-size: 0.825rem;
            line-height: 1.5;
            color: #1c1917;
            white-space: pre-wrap;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.04);
            margin-bottom: 16px;
            max-height: 360px;
            overflow-y: auto;
        }

        .modal-footer {
            padding: 14px 20px;
            background: var(--surface-subtle);
            border-top: 2px solid var(--border-dark);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    @php
        $portalUrl = route('login');
        $ajukanUrl = route('login');
        $userRoleLabel = 'Pengguna';
        if (auth()->check()) {
            $u = auth()->user();
            $portalUrl = match ($u->role) {
                'puskesos' => route('puskesos.dashboard'),
                'dinsos' => route('dinsos.dashboard'),
                'superadmin' => route('superadmin.dashboard'),
                default => route('masyarakat.dashboard'),
            };
            $ajukanUrl = match ($u->role) {
                'puskesos' => route('puskesos.bantuan.create'),
                'dinsos' => route('dinsos.dashboard'),
                'superadmin' => route('superadmin.dashboard'),
                default => route('masyarakat.pengajuan.create'),
            };
            $userRoleLabel = match ($u->role) {
                'puskesos' => 'Puskesos Desa',
                'dinsos' => 'Dinas Sosial',
                'superadmin' => 'Super Admin',
                default => 'Masyarakat',
            };
        }
    @endphp

    <!-- Top Government Official Strip -->
    <header class="gov-topbar">
        <div class="container gov-topbar-inner">
            <div class="gov-topbar-left">
                <img src="{{ asset('assets/img/logo-dinsos.jpg') }}" alt="Logo Kab Cirebon" style="width: 20px; height: 20px; object-fit: contain; background: #fff; padding: 1px; border-radius: 2px;">
                <span>PEMERINTAH KABUPATEN CIREBON — DINAS SOSIAL</span>
            </div>
            <div style="font-size: 0.725rem; color: #cbd5e1;">
                Bidang Perlindungan & Jaminan Sosial (Linjamsos) • Telp: (0231) 321053
            </div>
        </div>
    </header>

    <!-- Main Navigation Bar -->
    <nav class="navbar" aria-label="Navigasi Utama">
        <div class="container navbar-inner">
            <!-- Brand Identity -->
            <a href="#beranda" class="brand-link">
                <div class="brand-logo-emblem" style="background: #ffffff; padding: 2px;">
                    <img src="{{ asset('assets/img/logo-dinsos.jpg') }}" alt="Logo Dinas Sosial Kabupaten Cirebon" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                <div class="brand-text-col">
                    <span class="brand-name">SIPANDU SOSIAL</span>
                    <span class="brand-sub">JAMKESDA KABUPATEN CIREBON</span>
                </div>
            </a>

            <!-- Desktop Links -->
            <ul class="nav-links">
                <li><a href="#beranda" class="nav-link">Beranda</a></li>
                <li><a href="#tentang" class="nav-link">Tentang JAMKESDA</a></li>
                <li><a href="#kriteria" class="nav-link">Kriteria</a></li>
                <li><a href="#persyaratan" class="nav-link">Persyaratan</a></li>
                <li><a href="#alur" class="nav-link">Alur Pengajuan</a></li>
                <li><a href="#faq" class="nav-link">FAQ</a></li>
                <li><a href="#kontak" class="nav-link">Kontak</a></li>
            </ul>

            <!-- Single Login / Dashboard Button in Navbar -->
            <div class="nav-actions">
                @auth
                    <a href="{{ $portalUrl }}" class="btn-neo btn-neo-navy btn-neo-sm">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                        </svg>
                        <span>Buka Portal ({{ auth()->user()->name }})</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-neo btn-neo-navy btn-neo-sm">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                            <polyline points="10 17 15 12 10 7"></polyline>
                            <line x1="15" y1="12" x2="3" y2="12"></line>
                        </svg>
                        <span>Masuk</span>
                    </a>
                @endauth

                <!-- Mobile Hamburger Button -->
                <button type="button" class="btn-hamburger" id="hamburger-toggle" aria-label="Buka Menu Navigasi">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Drawer -->
    <div class="mobile-menu-drawer" id="mobile-drawer">
        <div class="mobile-menu-content">
            <ul class="mobile-menu-links">
                <li><a href="#beranda" class="mobile-menu-link" onclick="closeMobileMenu()">Beranda</a></li>
                <li><a href="#tentang" class="mobile-menu-link" onclick="closeMobileMenu()">Tentang JAMKESDA</a></li>
                <li><a href="#kriteria" class="mobile-menu-link" onclick="closeMobileMenu()">Kriteria Pemohon</a></li>
                <li><a href="#persyaratan" class="mobile-menu-link" onclick="closeMobileMenu()">Persyaratan Dokumen</a></li>
                <li><a href="#alur" class="mobile-menu-link" onclick="closeMobileMenu()">Alur Pengajuan</a></li>
                <li><a href="#faq" class="mobile-menu-link" onclick="closeMobileMenu()">Tanya Jawab (FAQ)</a></li>
                <li><a href="#kontak" class="mobile-menu-link" onclick="closeMobileMenu()">Kontak & Rumah Sakit</a></li>
            </ul>
            @auth
                <a href="{{ $portalUrl }}" class="btn-neo btn-neo-navy" style="width: 100%;">
                    <span>Buka Portal ({{ auth()->user()->name }})</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-neo btn-neo-navy" style="width: 100%;">
                    <span>Masuk ke Portal Pengguna</span>
                </a>
            @endauth
        </div>
    </div>

    <!-- ── Hero Section ────────────────────────────────── -->
    <section class="hero-section" id="beranda">
        <div class="container hero-grid">
            <!-- Left: Hero Text & Actions -->
            <div class="hero-content-col">
                <div class="hero-tag">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                    Pelayanan Resmi Dinas Sosial Kabupaten Cirebon
                </div>

                <h1 class="hero-title">
                    Layanan Pengajuan <span class="highlight">JAMKESDA</span> Terpadu & Transparan
                </h1>

                <p class="hero-lead">
                    <strong>SIPANDU SOSIAL</strong> (Sistem Pelayanan dan Pendataan Sosial Terpadu) memfasilitasi pengajuan bantuan biaya kesehatan bagi masyarakat tidak mampu yang sedang menjalani rawat inap di rumah sakit mitra Pemerintah Kabupaten Cirebon.
                </p>

                <!-- Main CTA Buttons -->
                <div class="hero-buttons">
                    <a href="{{ $ajukanUrl }}" class="btn-neo btn-neo-amber" style="padding: 0 24px;">
                        <span>Ajukan Sekarang</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                    <a href="#persyaratan" class="btn-neo btn-neo-outline">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                        </svg>
                        <span>Lihat Persyaratan</span>
                    </a>
                </div>

                <!-- 3 Quick Guarantee Badges -->
                <div class="hero-features-bar">
                    <div class="hero-feature-item">
                        <span class="hero-feature-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                        </span>
                        <span class="hero-feature-text">Gratis & Tanpa Biaya Apapun</span>
                    </div>
                    <div class="hero-feature-item">
                        <span class="hero-feature-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 21h18"></path>
                                <path d="M5 21V7l8-4v18"></path>
                                <path d="M19 21V11l-6-4"></path>
                                <path d="M9 9v.01"></path>
                                <path d="M9 12v.01"></path>
                                <path d="M9 15v.01"></path>
                                <path d="M9 18v.01"></path>
                            </svg>
                        </span>
                        <span class="hero-feature-text">Puskesos Desa Terintegrasi</span>
                    </div>
                    <div class="hero-feature-item">
                        <span class="hero-feature-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </span>
                        <span class="hero-feature-text">Pantau Berkas Real-Time</span>
                    </div>
                </div>
            </div>

            <!-- Right: Authentic Building Photo Showcase -->
            <div class="hero-image-col">
                <div class="hero-image-card">
                    <div class="hero-image-frame">
                        <img src="{{ asset('assets/img/gedung-dinsos.jpg') }}" alt="Gedung Dinas Sosial Kabupaten Cirebon">
                    </div>
                    <div class="hero-image-caption">
                        <div class="hero-image-caption-title">Dinas Sosial Kabupaten Cirebon</div>
                        <div class="hero-image-caption-desc">
                            Jl. Sunan Drajat No. 16 Sumber — Pusat koordinasi, pendataan, dan verifikasi rekomendasi jaminan kesehatan daerah (JAMKESDA).
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Section 1: Tentang JAMKESDA ─────────────────── -->
    <section class="section" id="tentang" style="background: #ffffff;">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Pengenalan Program</span>
                <h2 class="section-title">Apa itu Program JAMKESDA?</h2>
                <p class="section-desc">
                    Jaminan Kesehatan Daerah (JAMKESDA) adalah program jaminan bantuan pembiayaan pelayanan kesehatan rujukan bagi masyarakat miskin dan rentan miskin di Kabupaten Cirebon yang belum terdaftar dalam jaminan kesehatan apapun.
                </p>
            </div>

            <div class="about-cards-grid">
                <!-- Card 1 -->
                <div class="neo-card">
                    <div class="card-header-bar">
                        <span class="card-header-title">1. Tujuan Program</span>
                        <span class="card-badge">Fokus</span>
                    </div>
                    <div class="neo-card-body">
                        Meringankan beban biaya pelayanan kesehatan bagi masyarakat miskin saat mengalami kondisi darurat medis rawat inap di rumah sakit daerah yang bekerja sama dengan Pemkab Cirebon.
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="neo-card">
                    <div class="card-header-bar">
                        <span class="card-header-title">2. Sasaran Penerima</span>
                        <span class="card-badge">Target</span>
                    </div>
                    <div class="neo-card-body">
                        Masyarakat ber-KTP Kabupaten Cirebon, masuk dalam pemeringkatan data sosial DTSEN Desil 1–5 (atau Desil 6–10 yang memenuhi verifikasi khusus), serta berstatus non-aktif JKN/BPJS.
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="neo-card">
                    <div class="card-header-bar">
                        <span class="card-header-title">3. Peran SIPANDU SOSIAL</span>
                        <span class="card-badge">Digital</span>
                    </div>
                    <div class="neo-card-body">
                        Menghubungkan masyarakat pemohon, Puskesos di desa/kelurahan, dan Dinas Sosial agar berkas diverifikasi secara cepat, transparan, dan dapat dipantau langsung dari ponsel.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Section 2: Kriteria Pemohon ──────────────────── -->
    <section class="section" id="kriteria">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Ketentuan Resmi</span>
                <h2 class="section-title">Kriteria Pemohon Bantuan JAMKESDA</h2>
                <p class="section-desc">
                    Pemberian bantuan pembiayaan JAMKESDA wajib memenuhi kriteria perundang-undangan dan pedoman teknis Dinas Sosial Kabupaten Cirebon.
                </p>
            </div>

            <!-- Visual Split: Desil 1-5 vs Desil 6-10 -->
            <div class="criteria-box-grid">
                <!-- Desil 1-5 -->
                <div class="criteria-card priority">
                    <div class="criteria-card-head">
                        <span class="criteria-pill green">Jalur Utama Prioritas</span>
                        <h3 class="criteria-card-title">DTSEN Desil 1 – 5</h3>
                        <p class="criteria-card-subtitle">Keluarga miskin dan rentan miskin prioritas pemerintah daerah</p>
                    </div>
                    <div class="criteria-card-content">
                        <ul class="criteria-list">
                            <li class="criteria-item">
                                <span class="criteria-check green">✓</span>
                                <div><strong>Pasien Rawat Inap:</strong> Sedang dirawat inap di RSUD Waled, RSUD Arjawinangun, atau RS rujukan resmi kerja sama.</div>
                            </li>
                            <li class="criteria-item">
                                <span class="criteria-check green">✓</span>
                                <div><strong>Non-JKN / Non-BPJS Aktif:</strong> Terbukti belum pernah memiliki BPJS Kesehatan atau kepesertaannya berstatus non-aktif.</div>
                            </li>
                            <li class="criteria-item">
                                <span class="criteria-check green">✓</span>
                                <div><strong>Terdaftar di DTSEN Desil 1–5:</strong> Data keluarga terverifikasi tercantum dalam basis data kemiskinan daerah.</div>
                            </li>
                            <li class="criteria-item">
                                <span class="criteria-check green">✓</span>
                                <div><strong>Berkas Desa Lengkap:</strong> Mendapatkan SKTM, SPTJM Kuwu/Lurah, dan Surat Permohonan Desa melalui Puskesos.</div>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Desil 6-10 -->
                <div class="criteria-card conditional">
                    <div class="criteria-card-head">
                        <span class="criteria-pill amber">Jalur Khusus Verifikasi Lanjutan</span>
                        <h3 class="criteria-card-title">DTSEN Desil 6 – 10</h3>
                        <p class="criteria-card-subtitle">Pemohon di luar desil prioritas dengan kondisi ekonomi darurat tidak mampu</p>
                    </div>
                    <div class="criteria-card-content">
                        <ul class="criteria-list">
                            <li class="criteria-item">
                                <span class="criteria-check amber">!</span>
                                <div><strong>Masih Dapat Mengajukan:</strong> Pengajuan tetap dapat dilakukan apabila keluarga benar-benar berada dalam kondisi ekonomi darurat tidak mampu.</div>
                            </li>
                            <li class="criteria-item">
                                <span class="criteria-check amber">!</span>
                                <div><strong>Surat Pernyataan Tambahan:</strong> Wajib melampirkan <em>Surat Pernyataan Tidak Mampu Pribadi</em> bertandatangan pemohon di atas materai Rp10.000.</div>
                            </li>
                            <li class="criteria-item">
                                <span class="criteria-check amber">!</span>
                                <div><strong>Verifikasi Lapangan Ketat:</strong> Tim Puskesos dan Dinas Sosial akan melakukan pemeriksaan faktual foto rumah dan kondisi riil pemohon.</div>
                            </li>
                            <li class="criteria-item">
                                <span class="criteria-check amber">!</span>
                                <div><strong>Rawat Inap Tetap Wajib:</strong> Pasien tetap harus berstatus sedang rawat inap di rumah sakit mitra saat permohonan diajukan.</div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- 3 Pokok Ketentuan Dasar -->
            <div class="fundamental-rules">
                <div class="fundamental-rules-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span>3 Aturan Pokok JAMKESDA yang Wajib Dipahami</span>
                </div>
                <div class="rules-grid">
                    <div class="rule-item">
                        <span class="rule-num">1</span>
                        <div class="rule-title">Wajib Saat Rawat Inap</div>
                        <div class="rule-desc">Pengajuan JAMKESDA tidak dapat diproses jika pasien sudah pulang atau selesai rawat inap dari rumah sakit.</div>
                    </div>
                    <div class="rule-item">
                        <span class="rule-num">2</span>
                        <div class="rule-title">KTP Kabupaten Cirebon</div>
                        <div class="rule-desc">Pasien dan keluarga wajib memiliki identitas Kependudukan (KTP & KK) resmi Kabupaten Cirebon.</div>
                    </div>
                    <div class="rule-item">
                        <span class="rule-num">3</span>
                        <div class="rule-title">Non-Peserta JKN Aktif</div>
                        <div class="rule-desc">Bantuan tidak dapat diberikan kepada peserta BPJS Mandiri/PPU yang masih berstatus kepesertaan aktif.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Section 3: Persyaratan Dokumen & Contoh Dokumen ─ -->
    <section class="section" id="persyaratan" style="background: #ffffff;">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Berkas Pengajuan</span>
                <h2 class="section-title">Persyaratan Dokumen & Pratinjau Format</h2>
                <p class="section-desc">
                    Terdapat 10 dokumen utama yang diperlukan. Perhatikan pembagian tanggung jawab di bawah ini agar masyarakat tidak bingung dalam mengurus berkas.
                </p>
            </div>

            <!-- Pembagian Tanggung Jawab yang Jelas -->
            <div class="responsibilities-banner">
                <div class="resp-box applicant">
                    <div class="resp-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <span>Diunggah oleh Pemohon (Masyarakat)</span>
                    </div>
                    <div class="resp-desc">
                        Masyarakat hanya perlu mengunggah dokumen pribadi: <strong>KTP, KK, Surat Rawat Inap RS, Foto Pasien, Foto Rumah, Bukti DTSEN, dan Bukti Non-JKN</strong> (serta Surat Pernyataan Bermaterai jika Desil 6-10).
                    </div>
                </div>

                <div class="resp-box puskesos">
                    <div class="resp-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        <span>Diterbitkan oleh Admin Puskesos Desa</span>
                    </div>
                    <div class="resp-desc">
                        Masyarakat <strong>TIDAK PERLU</strong> membuat sendiri: <strong>Surat Permohonan Desa, SKTM, dan SPTJM Kuwu/Lurah</strong>. Ketiga dokumen ini akan diproses langsung oleh Admin Puskesos Desa di dalam sistem SIPANDU SOSIAL.
                    </div>
                </div>
            </div>

            <!-- 10 Document Checklist Cards with "Lihat Contoh" Buttons -->
            <div class="docs-list-grid">

                <!-- Doc 1 -->
                <div class="doc-item-card" style="border-color: var(--gov-navy);">
                    <div>
                        <div class="doc-header-row">
                            <span class="doc-number">#1</span>
                            <span class="doc-badge-who puskesos">Admin Puskesos</span>
                        </div>
                        <div class="doc-title">Surat Permohonan Desa/Kelurahan</div>
                        <div class="doc-desc">Surat resmi permohonan rekomendasi JAMKESDA dari Pemerintah Desa/Kelurahan yang ditujukan kepada Kepala Dinas Sosial Kabupaten Cirebon.</div>
                    </div>
                    <button type="button" class="btn-neo btn-neo-navy btn-neo-sm" onclick="openRealDocPreview('permohonan')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <span>Lihat Dokumen Asli</span>
                    </button>
                </div>

                <!-- Doc 2 -->
                <div class="doc-item-card">
                    <div>
                        <div class="doc-header-row">
                            <span class="doc-number">#2</span>
                            <span class="doc-badge-who pemohon">Pemohon / RS</span>
                        </div>
                        <div class="doc-title">Surat Keterangan Rawat Inap RS</div>
                        <div class="doc-desc">Surat keterangan resmi dari Rumah Sakit mitra yang menerangkan pasien sedang aktif dirawat inap, tanggal masuk, ruangan/kelas, dan diagnosa medis.</div>
                    </div>
                    <div style="font-size: 0.75rem; color: var(--ink-light); padding-top: 8px; border-top: 1px dashed var(--border-subtle);">
                        Dikeluarkan oleh pihak loket rawat inap RS.
                    </div>
                </div>

                <!-- Doc 3 -->
                <div class="doc-item-card">
                    <div>
                        <div class="doc-header-row">
                            <span class="doc-number">#3</span>
                            <span class="doc-badge-who puskesos">Admin Puskesos</span>
                        </div>
                        <div class="doc-title">Surat Keterangan Tidak Mampu (SKTM)</div>
                        <div class="doc-desc">SKTM resmi berkop Desa/Kelurahan bertandatangan Kuwu/Lurah yang menyatakan keluarga pasien tergolong keluarga tidak mampu.</div>
                    </div>
                    <div style="font-size: 0.75rem; color: var(--ink-light); padding-top: 8px; border-top: 1px dashed var(--border-subtle);">
                        Diterbitkan langsung oleh Puskesos Desa.
                    </div>
                </div>

                <!-- Doc 4 -->
                <div class="doc-item-card" style="border-color: var(--gov-navy);">
                    <div>
                        <div class="doc-header-row">
                            <span class="doc-number">#4</span>
                            <span class="doc-badge-who puskesos">Admin Puskesos</span>
                        </div>
                        <div class="doc-title">SPTJM Kuwu/Lurah Bermaterai</div>
                        <div class="doc-desc">Surat Pernyataan Tanggung Jawab Mutlak yang ditandatangani Kuwu/Lurah di atas materai Rp10.000 menjamin kebenaran data warganya.</div>
                    </div>
                    <button type="button" class="btn-neo btn-neo-navy btn-neo-sm" onclick="openRealDocPreview('sptjm')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <span>Lihat Dokumen Asli</span>
                    </button>
                </div>

                <!-- Doc 5 -->
                <div class="doc-item-card">
                    <div>
                        <div class="doc-header-row">
                            <span class="doc-number">#5</span>
                            <span class="doc-badge-who pemohon">Pemohon</span>
                        </div>
                        <div class="doc-title">KTP Pasien (Asli / Fotokopi Jelas)</div>
                        <div class="doc-desc">Foto atau scan Kartu Tanda Penduduk pasien yang masih berlaku dengan NIK Kabupaten Cirebon yang terbaca jelas.</div>
                    </div>
                    <div style="font-size: 0.75rem; color: var(--ink-light); padding-top: 8px; border-top: 1px dashed var(--border-subtle);">
                        Unggah foto KTP/KIA asli atau fotokopi jelas.
                    </div>
                </div>

                <!-- Doc 6 -->
                <div class="doc-item-card">
                    <div>
                        <div class="doc-header-row">
                            <span class="doc-number">#6</span>
                            <span class="doc-badge-who pemohon">Pemohon</span>
                        </div>
                        <div class="doc-title">Kartu Keluarga (KK) Pasien</div>
                        <div class="doc-desc">Foto Kartu Keluarga utuh yang memuat nama pasien dan anggota keluarga penanggung jawab domisili Kabupaten Cirebon.</div>
                    </div>
                    <div style="font-size: 0.75rem; color: var(--ink-light); padding-top: 8px; border-top: 1px dashed var(--border-subtle);">
                        Pastikan seluruh bagian lembar KK terbaca.
                    </div>
                </div>

                <!-- Doc 7 -->
                <div class="doc-item-card">
                    <div>
                        <div class="doc-header-row">
                            <span class="doc-number">#7</span>
                            <span class="doc-badge-who pemohon">Pemohon</span>
                        </div>
                        <div class="doc-title">Foto Kondisi Pasien Dirawat</div>
                        <div class="doc-desc">Foto kondisi pasien saat sedang menjalani rawat inap di ranjang rumah sakit dengan tetap menjaga norma kesopanan.</div>
                    </div>
                    <div style="font-size: 0.75rem; color: var(--ink-light); padding-top: 8px; border-top: 1px dashed var(--border-subtle);">
                        Terlihat gelang identitas/infus rawat inap.
                    </div>
                </div>

                <!-- Doc 8 -->
                <div class="doc-item-card">
                    <div>
                        <div class="doc-header-row">
                            <span class="doc-number">#8</span>
                            <span class="doc-badge-who pemohon">Pemohon</span>
                        </div>
                        <div class="doc-title">Foto Rumah Tempat Tinggal</div>
                        <div class="doc-desc">Foto rumah pemohon tampak depan secara menyeluruh (terlihat atap, dinding, dan pintu) sebagai bukti verifikasi kondisi ekonomi.</div>
                    </div>
                    <div style="font-size: 0.75rem; color: var(--ink-light); padding-top: 8px; border-top: 1px dashed var(--border-subtle);">
                        Tampak depan bangunan tempat tinggal riil.
                    </div>
                </div>

                <!-- Doc 9 -->
                <div class="doc-item-card">
                    <div>
                        <div class="doc-header-row">
                            <span class="doc-number">#9</span>
                            <span class="doc-badge-who pemohon">Pemohon / Desa</span>
                        </div>
                        <div class="doc-title">Bukti Data DTSEN (Desil)</div>
                        <div class="doc-desc">Tangkapan layar (screenshot) atau surat keterangan bukti peringkat desil pasien dalam Data Tunggal Sosial Ekonomi Nasional.</div>
                    </div>
                    <div style="font-size: 0.75rem; color: var(--ink-light); padding-top: 8px; border-top: 1px dashed var(--border-subtle);">
                        Dapat dikonfirmasi melalui SIKS-NG desa.
                    </div>
                </div>

                <!-- Doc 10 -->
                <div class="doc-item-card">
                    <div>
                        <div class="doc-header-row">
                            <span class="doc-number">#10</span>
                            <span class="doc-badge-who pemohon">Pemohon</span>
                        </div>
                        <div class="doc-title">Bukti Status Non-JKN / BPJS</div>
                        <div class="doc-desc">Tangkapan layar pengecekan Mobile JKN, surat keterangan BPJS Kesehatan, atau surat pernyataan belum memiliki jaminan kesehatan.</div>
                    </div>
                    <div style="font-size: 0.75rem; color: var(--ink-light); padding-top: 8px; border-top: 1px dashed var(--border-subtle);">
                        Menunjukkan status non-aktif kepesertaan.
                    </div>
                </div>

                <!-- Doc Tambahan Desil 6-10 -->
                <div class="doc-item-card" style="border-color: var(--gov-amber); background: #fffdf5;">
                    <div>
                        <div class="doc-header-row">
                            <span class="doc-number" style="background: var(--gov-amber);">+1</span>
                            <span class="doc-badge-who desil6">Khusus Desil 6–10</span>
                        </div>
                        <div class="doc-title">Surat Pernyataan Tidak Mampu Pribadi</div>
                        <div class="doc-desc">Surat pernyataan bermaterai Rp10.000 yang ditandatangani pemohon menyatakan kondisi ketidakmampuan menanggung biaya rawat inap.</div>
                    </div>
                    <button type="button" class="btn-neo btn-neo-amber btn-neo-sm" onclick="openRealDocPreview('pernyataan_desil')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <span>Lihat Dokumen Asli</span>
                    </button>
                </div>

            </div>
        </div>
    </section>

    <!-- ── Section 4: Alur Pengajuan ────────────────────── -->
    <section class="section" id="alur">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Tahapan Pelayanan</span>
                <h2 class="section-title">Alur Pengajuan JAMKESDA Terpadu</h2>
                <p class="section-desc">
                    Pelayanan JAMKESDA menggabungkan proses di rumah sakit, sistem daring SIPANDU SOSIAL, verifikasi Dinas Sosial, hingga penjaminan Dinas Kesehatan.
                </p>
            </div>

            <!-- Stepper Timeline -->
            <div class="timeline-stepper">

                <!-- Step 1 (Medis) -->
                <div class="timeline-step-card">
                    <div class="step-badge-col">
                        <div class="step-number-circle offline">1</div>
                    </div>
                    <div class="step-content-col">
                        <span class="step-category-pill offline">Tahap Rumah Sakit (Luar Sistem)</span>
                        <div class="step-title">Pasien Masuk & Menjalani Rawat Inap</div>
                        <div class="step-desc">Pasien menjalani rawat inap di rumah sakit mitra kerja sama (RSUD Waled, RSUD Arjawinangun, dll). Minta Surat Keterangan Rawat Inap resmi dari pihak rumah sakit.</div>
                    </div>
                </div>

                <!-- Step 2 (Online SIPANDU) -->
                <div class="timeline-step-card" style="border-left: 6px solid var(--gov-blue);">
                    <div class="step-badge-col">
                        <div class="step-number-circle">2</div>
                    </div>
                    <div class="step-content-col">
                        <span class="step-category-pill online">Fasilitasi SIPANDU SOSIAL</span>
                        <div class="step-title">Masyarakat / Keluarga Mengajukan Permohonan</div>
                        <div class="step-desc">Masyarakat membuat akun, login, mengisi data pasien, dan mengunggah dokumen persyaratan (KTP, KK, Surat Rawat Inap, Foto Pasien, Foto Rumah, Bukti DTSEN, Bukti Non-JKN). Masyarakat juga dapat dibantu oleh Admin Puskesos Desa.</div>
                    </div>
                </div>

                <!-- Step 3 (Online SIPANDU) -->
                <div class="timeline-step-card" style="border-left: 6px solid var(--gov-blue);">
                    <div class="step-badge-col">
                        <div class="step-number-circle">3</div>
                    </div>
                    <div class="step-content-col">
                        <span class="step-category-pill online">Fasilitasi SIPANDU SOSIAL</span>
                        <div class="step-title">Pemeriksaan Puskesos Desa & Penerbitan Surat</div>
                        <div class="step-desc">Admin Puskesos Desa memeriksa keabsahan berkas masyarakat, memvalidasi status kependudukan, lalu membuat secara sistematis: Surat Permohonan Desa, SKTM, dan SPTJM Kuwu/Lurah bermaterai.</div>
                    </div>
                </div>

                <!-- Step 4 (Online SIPANDU) -->
                <div class="timeline-step-card" style="border-left: 6px solid var(--gov-blue);">
                    <div class="step-badge-col">
                        <div class="step-number-circle">4</div>
                    </div>
                    <div class="step-content-col">
                        <span class="step-category-pill online">Fasilitasi SIPANDU SOSIAL</span>
                        <div class="step-title">Penerusan Berkas ke Dinas Sosial</div>
                        <div class="step-desc">Setelah seluruh berkas desa lengkap dan ditandatangani Kuwu/Lurah, pengajuan diteruskan secara digital ke meja verifikasi Dinas Sosial Kabupaten Cirebon.</div>
                    </div>
                </div>

                <!-- Step 5 (Online SIPANDU) -->
                <div class="timeline-step-card" style="border-left: 6px solid var(--gov-blue);">
                    <div class="step-badge-col">
                        <div class="step-number-circle">5</div>
                    </div>
                    <div class="step-content-col">
                        <span class="step-category-pill online">Fasilitasi SIPANDU SOSIAL</span>
                        <div class="step-title">Verifikasi Dinsos & Penerbitan Rekomendasi</div>
                        <div class="step-desc">Tim Dinas Sosial memvalidasi kriteria DTSEN, kepesertaan JKN, serta kelayakan berkas. Apabila disetujui, Dinas Sosial menerbitkan Surat Rekomendasi JAMKESDA resmi.</div>
                    </div>
                </div>

                <!-- Step 6 (Eksternal Dinkes) -->
                <div class="timeline-step-card">
                    <div class="step-badge-col">
                        <div class="step-number-circle offline">6</div>
                    </div>
                    <div class="step-content-col">
                        <span class="step-category-pill offline">Tahap Dinas Kesehatan (Lanjutan)</span>
                        <div class="step-title">Penerusan Rekomendasi ke Dinas Kesehatan</div>
                        <div class="step-desc">Rekomendasi resmi yang telah diterbitkan diteruskan ke Dinas Kesehatan Kabupaten Cirebon untuk proses penjaminan pembiayaan medis sesuai kuota dan regulasi anggaran daerah.</div>
                    </div>
                </div>

                <!-- Step 7 (Penyelesaian RS) -->
                <div class="timeline-step-card">
                    <div class="step-badge-col">
                        <div class="step-number-circle offline">7</div>
                    </div>
                    <div class="step-content-col">
                        <span class="step-category-pill offline">Penyelesaian Akhir</span>
                        <div class="step-title">Klaim Pembiayaan Pasien di Rumah Sakit</div>
                        <div class="step-desc">Pihak rumah sakit mencatatkan jaminan biaya perawatan sesuai surat rekomendasi dan ketentuan JAMKESDA Kabupaten Cirebon.</div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ── Section 5: Pertanyaan yang Sering Diajukan (FAQ) ─ -->
    <section class="section" id="faq" style="background: #ffffff;">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Tanya Jawab</span>
                <h2 class="section-title">Pertanyaan yang Sering Diajukan (FAQ)</h2>
                <p class="section-desc">
                    Penjelasan resmi mengenai prosedur, ketentuan penerima, dan proses verifikasi pelayanan JAMKESDA Kabupaten Cirebon.
                </p>
            </div>

            <div class="faq-accordion">

                <!-- FAQ 1 -->
                <div class="faq-item">
                    <button type="button" class="faq-question-btn" onclick="toggleFaq(this)">
                        <span>1. Apa itu program JAMKESDA Kabupaten Cirebon?</span>
                        <span class="faq-icon-arrow">↓</span>
                    </button>
                    <div class="faq-answer">
                        JAMKESDA (Jaminan Kesehatan Daerah) adalah program bantuan pembiayaan kesehatan bagi masyarakat miskin dan rentan miskin ber-KTP Kabupaten Cirebon yang sedang menjalani rawat inap di rumah sakit mitra dan tidak memiliki jaminan kesehatan aktif lainnya.
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="faq-item">
                    <button type="button" class="faq-question-btn" onclick="toggleFaq(this)">
                        <span>2. Siapa saja yang berhak mengajukan permohonan JAMKESDA?</span>
                        <span class="faq-icon-arrow">↓</span>
                    </button>
                    <div class="faq-answer">
                        Masyarakat yang memenuhi tiga syarat utama: (1) Pasien ber-KTP/KK Kabupaten Cirebon yang sedang menjalani rawat inap di RS mitra, (2) Tidak terdaftar sebagai peserta aktif JKN/BPJS Kesehatan mandiri maupun instansi, dan (3) Terdaftar dalam basis data sosial DTSEN Desil 1 sampai 5.
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="faq-item">
                    <button type="button" class="faq-question-btn" onclick="toggleFaq(this)">
                        <span>3. Apakah pemohon DTSEN Desil 6–10 dapat mengajukan JAMKESDA?</span>
                        <span class="faq-icon-arrow">↓</span>
                    </button>
                    <div class="faq-answer">
                        Dapat mengajukan, dengan ketentuan keluarga benar-benar dalam keadaan ekonomi tidak mampu secara darurat dan wajib melampirkan <strong>Surat Pernyataan Tidak Mampu Pribadi bermaterai Rp10.000</strong>. Pengajuan ini akan melalui verifikasi lapangan yang lebih ketat oleh Puskesos dan Dinas Sosial.
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="faq-item">
                    <button type="button" class="faq-question-btn" onclick="toggleFaq(this)">
                        <span>4. Apakah pengajuan harus dilakukan langsung oleh pasien sendiri?</span>
                        <span class="faq-icon-arrow">↓</span>
                    </button>
                    <div class="faq-answer">
                        Tidak. Pasien yang sedang sakit dan menjalani rawat inap tidak perlu mengurus sendiri. Akun pemohon dapat dibuat dan diajukan oleh keluarga dekat pasien yang terdaftar dalam Kartu Keluarga atau penanggung jawab keluarga yang mendampingi.
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="faq-item">
                    <button type="button" class="faq-question-btn" onclick="toggleFaq(this)">
                        <span>5. Apakah anggota keluarga dapat mengurus pengajuan jika pasien tidak bisa?</span>
                        <span class="faq-icon-arrow">↓</span>
                    </button>
                    <div class="faq-answer">
                        Ya, sangat dianjurkan. Anggota keluarga dapat mendaftar akun SIPANDU SOSIAL atas nama pemohon, kemudian mengisi formulir pengajuan dengan mencantumkan NIK serta nama pasien yang sedang dirawat.
                    </div>
                </div>

                <!-- FAQ 6 -->
                <div class="faq-item">
                    <button type="button" class="faq-question-btn" onclick="toggleFaq(this)">
                        <span>6. Apa yang harus dilakukan jika berkas dinyatakan belum lengkap / perlu perbaikan?</span>
                        <span class="faq-icon-arrow">↓</span>
                    </button>
                    <div class="faq-answer">
                        Jika terdapat berkas yang buram, salah unggah, atau kurang lengkap, Admin Puskesos atau Dinas Sosial akan memberikan catatan perbaikan di dalam sistem. Pemohon cukup login kembali ke SIPANDU SOSIAL, melihat catatan perbaikan, dan mengunggah ulang dokumen yang diminta tanpa perlu membuat pengajuan baru dari awal.
                    </div>
                </div>

                <!-- FAQ 7 -->
                <div class="faq-item">
                    <button type="button" class="faq-question-btn" onclick="toggleFaq(this)">
                        <span>7. Bagaimana cara mengetahui perkembangan atau status pengajuan berkas?</span>
                        <span class="faq-icon-arrow">↓</span>
                    </button>
                    <div class="faq-answer">
                        Status berkas dapat dipantau setiap saat melalui dashboard masyarakat di SIPANDU SOSIAL. Terdapat indikator status yang jelas: Pengajuan Diajukan, Diperiksa Puskesos, Diteruskan ke Dinsos, Diverifikasi Dinsos, hingga Rekomendasi Terbit atau Ditolak beserta alasannya.
                    </div>
                </div>

                <!-- FAQ 8 -->
                <div class="faq-item">
                    <button type="button" class="faq-question-btn" onclick="toggleFaq(this)">
                        <span>8. Apakah pengajuan dapat dilakukan setelah pasien pulang dari rumah sakit?</span>
                        <span class="faq-icon-arrow">↓</span>
                    </button>
                    <div class="faq-answer">
                        <strong>TIDAK DAPAT.</strong> Berdasarkan aturan resmi panduan JAMKESDA Kabupaten Cirebon, pengajuan rekomendasi JAMKESDA wajib dilakukan dan diverifikasi saat pasien masih berstatus rawat inap di rumah sakit. Klaim tidak dapat diproses secara surut (retrospektif) setelah pasien keluar/pulang.
                    </div>
                </div>

                <!-- FAQ 9 -->
                <div class="faq-item">
                    <button type="button" class="faq-question-btn" onclick="toggleFaq(this)">
                        <span>9. Apakah masyarakat perlu membuat Surat Permohonan Desa, SKTM, dan SPTJM sendiri?</span>
                        <span class="faq-icon-arrow">↓</span>
                    </button>
                    <div class="faq-answer">
                        <strong>TIDAK PERLU.</strong> Masyarakat cukup mengunggah data pribadi (KTP, KK, Surat Rawat Inap RS, foto kondisi pasien, foto rumah, bukti DTSEN, dan bukti non-JKN). Surat Permohonan Desa, SKTM, dan SPTJM Kuwu/Lurah akan dibuat dan diterbitkan oleh Admin Puskesos Desa melalui sistem aplikasi SIPANDU SOSIAL.
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ── Section 6: Kontak Layanan & Rumah Sakit Rujukan ── -->
    <section class="section" id="kontak">
        <div class="container contact-grid">
            <!-- Left: Kontak Resmi Dinas Sosial -->
            <div class="contact-info-card">
                <span class="section-tag">Kontak Resmi</span>
                <h3 class="contact-info-title">Dinas Sosial Kabupaten Cirebon</h3>
                <p style="font-size: 0.9rem; color: var(--ink-muted); line-height: 1.5;">
                    Bidang Perlindungan dan Jaminan Sosial (Linjamsos). Silakan menghubungi saluran resmi di bawah ini untuk konsultasi terkait pelayanan JAMKESDA.
                </p>

                <ul class="contact-items-list">
                    <li class="contact-item">
                        <div class="contact-icon-box">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                        </div>
                        <div>
                            <div class="contact-label">Alamat Kantor</div>
                            <div class="contact-value">Jl. Sunan Drajat No. 16, Sumber, Kec. Sumber, Kabupaten Cirebon, Jawa Barat 45611</div>
                        </div>
                    </li>

                    <li class="contact-item">
                        <div class="contact-icon-box">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="contact-label">Telepon Resmi</div>
                            <div class="contact-value">(0231) 321053</div>
                        </div>
                    </li>

                    <li class="contact-item">
                        <div class="contact-icon-box">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                        </div>
                        <div>
                            <div class="contact-label">Instagram Resmi</div>
                            <div class="contact-value">@linjamsoscirebon</div>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Right: Rumah Sakit Mitra Utama -->
            <div class="hospitals-card">
                <div class="hospitals-head">
                    <span class="section-tag" style="margin-bottom: 0;">Fasilitas Kesehatan</span>
                    <h4 style="font-size: 1.1rem; font-weight: 900; color: var(--gov-navy); margin-top: 4px;">Rumah Sakit Daerah Rujukan</h4>
                </div>
                <div class="hospitals-body">
                    <!-- RSUD Waled -->
                    <div class="hospital-subcard">
                        <img src="{{ asset('assets/img/rsud-waled.jpg') }}" alt="RSUD Waled Kabupaten Cirebon" class="hospital-thumb">
                        <div class="hospital-caption">
                            <div class="hospital-name">RSUD Waled Kabupaten Cirebon</div>
                            <div class="hospital-desc">Jl. Prabu Kiansantang No. 4, Waled Kota, Kec. Waled, Kab. Cirebon</div>
                        </div>
                    </div>

                    <!-- RSUD Arjawinangun -->
                    <div class="hospital-subcard">
                        <img src="{{ asset('assets/img/rsud-arjawinangun.jpg') }}" alt="RSUD Arjawinangun Kabupaten Cirebon" class="hospital-thumb">
                        <div class="hospital-caption">
                            <div class="hospital-name">RSUD Arjawinangun Kabupaten Cirebon</div>
                            <div class="hospital-desc">Jl. By Pass Palimanan-Jakarta Km. 2, Jungjang, Kec. Arjawinangun, Kab. Cirebon</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Footer ──────────────────────────────────────── -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <!-- Col 1: Brand -->
                <div>
                    <div class="footer-brand">
                        <div class="footer-emblem" style="background: #ffffff; padding: 3px;">
                            <img src="{{ asset('assets/img/logo-dinsos.jpg') }}" alt="Logo Dinas Sosial" style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <div>
                            <div class="footer-title">SIPANDU SOSIAL</div>
                            <div class="footer-sub">Kabupaten Cirebon</div>
                        </div>
                    </div>
                    <p class="footer-desc">
                        Sistem Pelayanan dan Pendataan Sosial Terpadu merupakan platform digital resmi Dinas Sosial Kabupaten Cirebon untuk pengelolaan pengajuan rekomendasi JAMKESDA yang terintegrasi dari desa hingga dinas.
                    </p>
                </div>

                <!-- Col 2: Navigasi Cepat -->
                <div>
                    <div class="footer-col-title">Navigasi Halaman</div>
                    <ul class="footer-links">
                        <li><a href="#beranda">Beranda Layanan</a></li>
                        <li><a href="#tentang">Tentang JAMKESDA</a></li>
                        <li><a href="#kriteria">Kriteria DTSEN Desil 1–5 & 6–10</a></li>
                        <li><a href="#persyaratan">10 Persyaratan Dokumen</a></li>
                        <li><a href="#alur">Alur 7 Langkah Pengajuan</a></li>
                        <li><a href="#faq">Pertanyaan & Jawaban (FAQ)</a></li>
                    </ul>
                </div>

                <!-- Col 3: Akses Portal -->
                <div>
                    <div class="footer-col-title">Akses Pengguna</div>
                    <p class="footer-desc" style="font-size: 0.8rem;">
                        Akses khusus bagi Masyarakat Pemohon, Operator Puskesos Desa/Kelurahan, dan Petugas Verifikasi Dinas Sosial.
                    </p>
                    @auth
                        <a href="{{ $portalUrl }}" class="btn-neo btn-neo-amber btn-neo-sm" style="width: 100%; margin-bottom: 8px;">
                            <span>Buka Portal Dashboard</span>
                        </a>
                        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="btn-neo btn-neo-outline btn-neo-sm" style="width: 100%; background: #fee2e2; color: #991b1b; border-color: var(--border-dark); cursor: pointer;">
                                <span>Keluar Akun (Logout)</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-neo btn-neo-amber btn-neo-sm" style="width: 100%; margin-bottom: 8px;">
                            <span>Masuk ke Portal Login</span>
                        </a>
                        <a href="{{ route('register') }}" class="btn-neo btn-neo-outline btn-neo-sm" style="width: 100%; background: #ffffff; color: var(--ink-black);">
                            <span>Daftar Akun Masyarakat</span>
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Dinas Sosial Pemerintah Kabupaten Cirebon. Hak Cipta Dilindungi Undang-Undang.</p>
                <p>Bidang Perlindungan dan Jaminan Sosial (Linjamsos)</p>
            </div>
        </div>
    </footer>

    <!-- ── Interactive Document Preview Modal (Real Images from Booklet - HD Quality) ──────────── -->
    <div class="modal-overlay" id="doc-modal" role="dialog" aria-modal="true" aria-labelledby="modal-doc-title">
        <div class="modal-card" style="max-width: 760px; width: 95%;">
            <div class="modal-header">
                <div class="modal-header-title" id="modal-doc-title">Contoh Dokumen Asli Booklet (HD)</div>
                <button type="button" class="modal-btn-close" onclick="closeDocPreview()" aria-label="Tutup Pratinjau">✕</button>
            </div>
            <div class="modal-body" style="background: #f8fafc; padding: 18px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 12px;">
                    <div class="modal-watermark-badge" style="background: #eff6ff; border: 1.5px solid var(--gov-blue); color: var(--gov-navy); margin: 0; padding: 6px 12px;">
                        📄 DOKUMEN RESMI PANDUAN BOOKLET JAMKESDA (RESOLUSI HD)
                    </div>
                    <div style="display: flex; gap: 6px;">
                        <button type="button" class="btn-neo btn-neo-white btn-neo-sm" onclick="zoomDocImage(1.2)" title="Perbesar Teks" style="padding: 4px 10px; font-size: 0.75rem;">
                            <span>🔍 Zoom +</span>
                        </button>
                        <button type="button" class="btn-neo btn-neo-white btn-neo-sm" onclick="zoomDocImage(0.8)" title="Perkecil Teks" style="padding: 4px 10px; font-size: 0.75rem;">
                            <span>Zoom -</span>
                        </button>
                        <button type="button" class="btn-neo btn-neo-white btn-neo-sm" onclick="resetDocZoom()" title="Reset Ukuran" style="padding: 4px 10px; font-size: 0.75rem;">
                            <span>Reset</span>
                        </button>
                    </div>
                </div>

                <div id="modal-doc-container" style="text-align: center; background: #ffffff; padding: 14px; border: 2px solid var(--border-dark); border-radius: var(--radius-box); box-shadow: var(--neo-shadow-sm); max-height: 65vh; overflow: auto; cursor: grab;">
                    <img id="modal-doc-image" src="" alt="Pratinjau Dokumen Asli" 
                         style="max-width: 100%; height: auto; display: block; margin: 0 auto; border: 1px solid var(--border-subtle); image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges; transition: transform 0.2s ease;">
                </div>

                <div id="modal-doc-notes" style="margin-top: 12px; font-size: 0.825rem; color: var(--ink-black); line-height: 1.5; background: #ffffff; padding: 12px 14px; border: 1.5px solid var(--border-dark); border-radius: var(--radius-box);">
                </div>
            </div>
            <div class="modal-footer" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <a id="modal-btn-open-full" href="#" target="_blank" class="btn-neo btn-neo-outline btn-neo-sm">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                        <polyline points="15 3 21 3 21 9"></polyline>
                        <line x1="10" y1="14" x2="21" y2="3"></line>
                    </svg>
                    <span>Buka Resolusi Asli 100% (Tab Baru)</span>
                </a>
                <button type="button" class="btn-neo btn-neo-navy btn-neo-sm" onclick="closeDocPreview()">
                    <span>Tutup Pratinjau</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ── Client Scripts ──────────────────────────────── -->
    <script>
        // Hamburger Drawer Toggle
        const hamburgerBtn = document.getElementById('hamburger-toggle');
        const mobileDrawer = document.getElementById('mobile-drawer');

        if (hamburgerBtn && mobileDrawer) {
            hamburgerBtn.addEventListener('click', () => {
                mobileDrawer.classList.toggle('open');
            });
            mobileDrawer.addEventListener('click', (e) => {
                if (e.target === mobileDrawer) {
                    mobileDrawer.classList.remove('open');
                }
            });
        }

        function closeMobileMenu() {
            if (mobileDrawer) {
                mobileDrawer.classList.remove('open');
            }
        }

        // FAQ Accordion Toggle
        function toggleFaq(btn) {
            const item = btn.closest('.faq-item');
            if (!item) return;
            const isOpen = item.classList.contains('active');

            // Close others
            document.querySelectorAll('.faq-item').forEach(el => {
                if (el !== item) el.classList.remove('active');
            });

            if (isOpen) {
                item.classList.remove('active');
            } else {
                item.classList.add('active');
            }
        }

        // Real Documents Repository (Booklet authentic images)
        const realDocs = {
            permohonan: {
                title: "Surat Permohonan Rekomendasi Desa/Kelurahan",
                img: "{{ asset('assets/img/Surat-Permohonan-DesaKelurahan.png') }}",
                notes: "<strong>Keterangan Resmi Booklet:</strong> Format surat resmi permohonan rekomendasi pembiayaan rumah sakit dari Pemerintah Desa/Kelurahan yang ditujukan kepada Kepala Dinas Sosial Kabupaten Cirebon. Dokumen ini dibuat dan diterbitkan langsung oleh Admin Puskesos Desa."
            },
            sptjm: {
                title: "Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) Kuwu/Lurah",
                img: "{{ asset('assets/img/sptjm.png') }}",
                notes: "<strong>Keterangan Resmi Booklet:</strong> Format Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) bermaterai Rp10.000 yang ditandatangani oleh Kuwu/Lurah untuk menjamin keabsahan data kemiskinan dan kependudukan warganya. Diterbitkan oleh Desa melalui Puskesos."
            },
            pernyataan_desil: {
                title: "Surat Pernyataan Tidak Mampu Pribadi (Khusus Desil 6–10)",
                img: "{{ asset('assets/img/Surat-Pernyataan Tidak-Mampu-Pribadi.png') }}",
                notes: "<strong>Keterangan Resmi Booklet:</strong> Format surat pernyataan tidak mampu bermaterai Rp10.000 bagi keluarga pasien pada DTSEN Desil 6 sampai 10 yang menyatakan dengan sadar kondisi ketidakmampuan membiayai pengobatan rawat inap."
            }
        };

        // Open Real Document Preview Modal
        let currentDocZoom = 1;

        function zoomDocImage(factor) {
            const img = document.getElementById('modal-doc-image');
            currentDocZoom = Math.max(0.6, Math.min(3.0, currentDocZoom * factor));
            img.style.transform = `scale(${currentDocZoom})`;
            img.style.transformOrigin = 'top center';
        }

        function resetDocZoom() {
            currentDocZoom = 1;
            const img = document.getElementById('modal-doc-image');
            img.style.transform = 'scale(1)';
        }

        function openRealDocPreview(docKey) {
            const doc = realDocs[docKey];
            if (!doc) return;

            resetDocZoom();
            document.getElementById('modal-doc-title').textContent = doc.title;
            document.getElementById('modal-doc-image').src = doc.img;
            document.getElementById('modal-btn-open-full').href = doc.img;
            document.getElementById('modal-doc-notes').innerHTML = doc.notes;

            const modal = document.getElementById('doc-modal');
            modal.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        // Close Document Preview Modal
        function closeDocPreview() {
            const modal = document.getElementById('doc-modal');
            modal.classList.remove('open');
            document.body.style.overflow = '';
        }

        // Close modal when clicking outside
        window.addEventListener('click', (e) => {
            const modal = document.getElementById('doc-modal');
            if (e.target === modal) {
                closeDocPreview();
            }
        });

        // Close modal with ESC key
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeDocPreview();
            }
        });
    </script>
</body>
</html>
