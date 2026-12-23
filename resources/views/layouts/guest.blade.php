<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SIPANDU SOSIAL — Pelayanan JAMKESDA Kabupaten Cirebon')</title>

    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ==========================================================================
           SIPANDU SOSIAL — NEO-BRUTALISM FORMAL GOVERNMENT EDITION
           Dinas Sosial Kabupaten Cirebon — Pelayanan JAMKESDA
           ========================================================================== */

        :root {
            /* Colors */
            --gov-navy: #0f2647;
            --gov-navy-dark: #0a192f;
            --gov-navy-light: #1e3a8a;
            --gov-blue: #1d4ed8;
            --gov-amber: #d97706;
            --gov-amber-light: #fef3c7;
            --gov-amber-dark: #b45309;
            --gov-yellow: #f59e0b;
            --gov-red: #dc2626;
            --gov-red-light: #fee2e2;
            --gov-green: #059669;
            --gov-green-light: #d1fae5;

            /* Neutrals */
            --ink-black: #0f172a;
            --ink-muted: #475569;
            --ink-light: #64748b;
            --surface-bg: #f8fafc;
            --surface-card: #ffffff;
            --surface-subtle: #f1f5f9;
            --border-dark: #0f172a;
            --border-subtle: #cbd5e1;

            /* Neo-Brutalism Shadows */
            --neo-shadow-sm: 2px 2px 0px #0f172a;
            --neo-shadow: 4px 4px 0px #0f172a;
            --neo-shadow-lg: 6px 6px 0px #0f172a;
            --neo-shadow-amber: 4px 4px 0px #d97706;
            --neo-shadow-blue: 4px 4px 0px #0f2647;

            /* Radii - tight, firm geometry */
            --radius-box: 6px;
            --radius-btn: 6px;
            --radius-pill: 9999px;
        }

        /* Reset & Base */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            font-size: 16px;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--surface-bg);
            background-image: 
                radial-gradient(var(--border-subtle) 1px, transparent 1px),
                radial-gradient(var(--border-subtle) 1px, var(--surface-bg) 1px);
            background-size: 28px 28px;
            background-position: 0 0, 14px 14px;
            color: var(--ink-black);
            min-height: 100vh;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
        }

        /* Top Government Bar */
        .gov-topbar {
            background: var(--gov-navy);
            color: #ffffff;
            border-bottom: 2px solid var(--border-dark);
            padding: 8px 16px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .gov-topbar-inner {
            max-width: 1180px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .gov-topbar-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .gov-emblem-small {
            width: 18px;
            height: 18px;
            border-radius: 3px;
            background: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--gov-navy);
            font-weight: 900;
            font-size: 10px;
            border: 1px solid var(--border-dark);
        }

        /* Auth Container Layout */
        .auth-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px 48px;
        }

        .auth-container {
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
        }

        .auth-container.wide {
            max-width: 680px;
        }

        /* Neo-Brutalist Card */
        .neo-card {
            background: var(--surface-card);
            border: 2.5px solid var(--border-dark);
            box-shadow: var(--neo-shadow-lg);
            border-radius: var(--radius-box);
            overflow: hidden;
        }

        .neo-card-header {
            background: var(--surface-subtle);
            border-bottom: 2.5px solid var(--border-dark);
            padding: 24px 24px 20px;
            text-align: center;
            position: relative;
        }

        .neo-card-header-stripe {
            height: 6px;
            background: repeating-linear-gradient(
                45deg,
                var(--gov-amber),
                var(--gov-amber) 12px,
                var(--gov-navy) 12px,
                var(--gov-navy) 24px
            );
            border-bottom: 2px solid var(--border-dark);
        }

        .neo-card-body {
            padding: 28px 24px;
        }

        @media (max-width: 640px) {
            .gov-topbar {
                padding: 6px 12px;
                font-size: 0.68rem;
            }
            .gov-topbar-sub {
                display: none;
            }
            .auth-wrapper {
                padding: 16px 12px 28px;
                align-items: flex-start;
            }
            .neo-card {
                border-width: 2px;
                box-shadow: 3px 3px 0px var(--border-dark);
            }
            .neo-card-header {
                padding: 16px 14px 14px;
            }
            .neo-card-body {
                padding: 16px 14px;
            }
            .auth-brand-badge {
                font-size: 0.66rem;
                padding: 3px 9px;
                margin-bottom: 8px;
            }
            .auth-title {
                font-size: 1.2rem;
                margin-bottom: 4px;
            }
            .auth-subtitle {
                font-size: 0.78rem;
            }
            .form-group {
                margin-bottom: 14px;
            }
            .form-label {
                font-size: 0.8rem;
            }
            .form-control {
                height: 42px;
                font-size: 0.875rem;
                padding: 8px 12px;
            }
            .btn-neo {
                height: 44px;
                font-size: 0.875rem;
            }
            .gov-notice {
                padding: 10px 12px;
                font-size: 0.775rem;
                margin-bottom: 14px;
            }
        }

        /* Brand & Typography */
        .auth-brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--gov-amber-light);
            border: 1.5px solid var(--border-dark);
            padding: 4px 12px;
            border-radius: var(--radius-pill);
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--gov-amber-dark);
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .auth-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--gov-navy);
            letter-spacing: -0.5px;
            line-height: 1.2;
            margin-bottom: 6px;
        }

        .auth-subtitle {
            font-size: 0.875rem;
            color: var(--ink-muted);
            font-weight: 500;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--ink-black);
            margin-bottom: 6px;
        }

        .required-star {
            color: var(--gov-red);
            margin-left: 2px;
        }

        .form-input-wrap {
            position: relative;
        }

        .form-control {
            width: 100%;
            height: 48px;
            padding: 10px 14px;
            font-size: 0.95rem;
            font-family: inherit;
            color: var(--ink-black);
            background: #ffffff;
            border: 2px solid var(--border-dark);
            border-radius: var(--radius-box);
            transition: all 0.15s ease;
        }

        .form-control:focus {
            outline: none;
            background: #ffffff;
            border-color: var(--gov-navy);
            box-shadow: 2px 2px 0px var(--gov-navy);
        }

        .form-control.has-trailing-icon {
            padding-right: 46px;
        }

        .form-control.is-invalid {
            border-color: var(--gov-red);
            background-color: #fffaf0;
        }

        .form-control.is-invalid:focus {
            box-shadow: 2px 2px 0px var(--gov-red);
        }

        .input-hint {
            font-size: 0.775rem;
            color: var(--ink-light);
            margin-top: 5px;
            line-height: 1.4;
        }

        .invalid-feedback {
            display: flex;
            align-items: flex-start;
            gap: 6px;
            margin-top: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--gov-red);
        }

        .btn-toggle-password {
            position: absolute;
            right: 2px;
            top: 2px;
            bottom: 2px;
            width: 44px;
            background: none;
            border: none;
            color: var(--ink-muted);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0 var(--radius-box) var(--radius-box) 0;
            transition: color 0.15s;
        }

        .btn-toggle-password:hover {
            color: var(--ink-black);
        }

        /* Neo-Brutalist Buttons */
        .btn-neo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            height: 48px;
            padding: 0 20px;
            font-size: 0.95rem;
            font-weight: 700;
            text-decoration: none;
            border: 2px solid var(--border-dark);
            border-radius: var(--radius-btn);
            cursor: pointer;
            box-shadow: var(--neo-shadow);
            transition: transform 0.1s ease, box-shadow 0.1s ease;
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
            background: var(--gov-amber);
            color: #ffffff;
        }

        .btn-neo-amber:hover {
            background: var(--gov-amber-dark);
            color: #ffffff;
        }

        .btn-neo-outline {
            background: #ffffff;
            color: var(--ink-black);
        }

        .btn-neo-outline:hover {
            background: var(--surface-subtle);
        }

        /* Notice Boxes */
        .gov-notice {
            background: var(--surface-subtle);
            border: 1.5px solid var(--border-dark);
            border-left: 5px solid var(--gov-navy);
            padding: 12px 14px;
            border-radius: var(--radius-box);
            font-size: 0.825rem;
            color: var(--ink-black);
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .gov-notice.amber {
            background: var(--gov-amber-light);
            border-left-color: var(--gov-amber);
        }

        .gov-notice.green {
            background: var(--gov-green-light);
            border-left-color: var(--gov-green);
        }

        .gov-notice.red {
            background: var(--gov-red-light);
            border-left-color: var(--gov-red);
        }

        /* Checkbox */
        .form-check {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--ink-black);
            cursor: pointer;
            user-select: none;
        }

        .form-check input[type="checkbox"] {
            width: 18px;
            height: 18px;
            border: 2px solid var(--border-dark);
            border-radius: 4px;
            cursor: pointer;
            accent-color: var(--gov-navy);
        }

        /* Text Links */
        .neo-link {
            color: var(--gov-navy);
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: 3px;
            transition: color 0.15s;
        }

        .neo-link:hover {
            color: var(--gov-amber-dark);
        }

        /* Footer */
        .auth-footer {
            text-align: center;
            padding: 16px;
            font-size: 0.775rem;
            color: var(--ink-muted);
            border-top: 1px solid var(--border-subtle);
            background: #ffffff;
        }

        /* Grid form helper */
        .form-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }

        @media (min-width: 640px) {
            .form-row.two-col {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- Top Government Official Strip -->
    <header class="gov-topbar">
        <div class="gov-topbar-inner">
            <div class="gov-topbar-badge">
                <img src="{{ asset('assets/img/logo-dinsos.jpg') }}" alt="Logo Kab Cirebon" style="width: 20px; height: 20px; object-fit: contain; background: #fff; padding: 1px; border-radius: 2px;">
                <span>PEMERINTAH KABUPATEN CIREBON — DINAS SOSIAL</span>
            </div>
            <div class="gov-topbar-sub" style="font-size: 0.75rem; color: #cbd5e1;">
                Sistem Pelayanan & Pendataan Sosial Terpadu (SIPANDU)
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="auth-wrapper">
        @yield('content')
    </main>

    <!-- Simple Government Footer -->
    <footer class="auth-footer">
        <p><strong>SIPANDU SOSIAL</strong> &copy; {{ date('Y') }} Dinas Sosial Kabupaten Cirebon. Hak Cipta Dilindungi Undang-Undang.</p>
        <p style="margin-top: 4px; color: var(--ink-light);">Bidang Perlindungan dan Jaminan Sosial (Linjamsos) — Telepon: (0231) 321053</p>
    </footer>

    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            const svg = btn.querySelector('svg');
            if (!svg) return;

            if (isPassword) {
                // Eye Off icon
                svg.innerHTML = `
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                    <line x1="1" y1="1" x2="23" y2="23"></line>
                `;
                btn.setAttribute('aria-label', 'Sembunyikan password');
                btn.setAttribute('title', 'Sembunyikan password');
            } else {
                // Eye icon
                svg.innerHTML = `
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                `;
                btn.setAttribute('aria-label', 'Tampilkan password');
                btn.setAttribute('title', 'Tampilkan password');
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
