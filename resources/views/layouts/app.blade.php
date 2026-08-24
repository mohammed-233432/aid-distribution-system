<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b3b32">
    <script>
        (function () {
            try {
                document.documentElement.dataset.theme = localStorage.getItem('aid-theme') || 'light';
            } catch (error) {
                document.documentElement.dataset.theme = 'light';
            }
        })();
    </script>
    <title>@yield('title', 'لوحة التحكم') — نظام توزيع المساعدات</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- Production deployments must run `npm run build`; the UI does not load a runtime CSS framework. --}}
    @endif
    <style>
        :root {
           /* Page / panel variables adjusted for the dark UI */
           --page-bg: linear-gradient(180deg, #071a1c 0%, #0e2b33 40%, #071a1c 100%);
           --panel-bg: rgba(255,255,255,0.02); /* subtle panel surface over dark page */
           --panel-border: rgba(255,255,255,0.04);
           --text-primary: rgba(226,232,240,0.92);
           --text-muted: rgba(226,232,240,0.6);
           --accent: #0f9d58; /* primary green - kept */
           --accent-dark: #0b7d44; /* darker green */
           --secondary: #2563eb;
           --secondary-dark: #1e40af;
           --surface: rgba(255,255,255,0.02);
           --surface-strong: rgba(255,255,255,0.035);
           --light-soft: rgba(255,255,255,0.03);
           --light-mid: rgba(255,255,255,0.04);
           --light-card: rgba(255,255,255,0.02);
           /* chart palette (kept) */
           --chart-blue: #2563eb;
           --chart-orange: #f97316;
           --chart-purple: #8b5cf6;
           --chart-green: #10b981;
           /* dark card skin to match the reference image */
           --card-bg: linear-gradient(180deg, #1f2933 0%, #232a33 100%);
           --card-bg-solid: #232a33;
           --card-head-bg: rgba(13,18,23,0.95);
           --card-text: rgba(226,232,240,0.92);
           /* subtle layout tokens */
           --card-radius: 1.15rem;
           --soft-shadow: 0 12px 30px rgba(2,6,23,0.36);
        }

                * {
           box-sizing: border-box;
                }

                html {
           scroll-behavior: smooth;
                }

                a,
                button,
                .nav-link,
                .btn-primary,
                .btn-secondary,
                .btn-danger,
                .btn-logout-sidebar,
                .btn-logout-top,
                .menu-toggle,
                .kpi-card,
                .meta-pill,
                .dashboard-card,
                .table-card,
                .status-pill,
                .panel-head {
           transition: transform 0.25s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 0.25s ease, border-color 0.25s ease, background 0.25s ease, opacity 0.25s ease;
                }

                body {
           font-family: 'Cairo', sans-serif;
           margin: 0;
           background: var(--page-bg);
           color: var(--text-primary);
           min-height: 100vh;
           -webkit-font-smoothing:antialiased;
           -moz-osx-font-smoothing:grayscale;
                }

         @keyframes floatIn {
           from {
               opacity: 1;
               transform: translateY(10px);
           }
           to {
               opacity: 1;
               transform: translateY(0);
           }
        }

        .app-shell {
           display: flex;
           min-height: 100vh;
          /* Dark, subtle background to match the sidebar and dark card skin */
          background: linear-gradient(180deg, #071a1c 0%, #0e2b33 40%, #071a1c 100%);
        }

        /* ——— الشريط الجانبي ——— */
        .sidebar {
           width: 18rem;
          background: linear-gradient(180deg, #0e2b33 0%, #122a2f 100%); /* dark teal sidebar */
          color: #dbeee6;
          display: flex;
          flex-direction: column;
          flex-shrink: 0;
          z-index: 40;
          transition: transform 0.32s cubic-bezier(0.4, 0, 0.2, 1);
          box-shadow: 0 12px 40px rgba(2, 6, 23, 0.18);
          border-left: 1px solid rgba(255,255,255,0.02);
        }

        .sidebar-brand {
           padding: 1.4rem 1.25rem;
           border-bottom: 1px solid rgba(255,255,255,0.04);
           background: transparent;
        }

        .sidebar-brand h1 {
           font-size: 1.15rem;
           font-weight: 800;
           margin: 0;
           letter-spacing: 0.02em;
           color: #e6faf0; /* light */
        }

        .sidebar-user {
           font-size: 0.75rem;
           color: var(--text-muted);
           margin-top: 0.5rem;
           line-height: 1.5;
           font-weight: 600;
        }

        .sidebar-nav {
           flex: 1;
           padding: 1rem;
           overflow-y: auto;
        }

        .nav-link {
           display: flex;
           align-items: center;
           gap: 0.75rem;
           padding: 0.8rem 0.9rem;
           margin-bottom: 0.35rem;
           border-radius: 0.85rem;
           font-size: 0.9rem;
           color: rgba(230,250,240,0.95);
           text-decoration: none;
           transition: all 0.25s ease;
           position: relative;
           overflow: hidden;
           border: 1px solid transparent;
           font-weight: 600;
        }

        .nav-link::before {
           content: '';
           position: absolute;
           inset: 0;
           background: linear-gradient(135deg, rgba(15, 115, 77, 0.06), rgba(12, 85, 58, 0.04));
           opacity: 0;
           transition: opacity 0.25s ease;
        }

        .nav-link:hover {
           background: rgba(15, 115, 77, 0.08);
           border-color: rgba(15, 115, 77, 0.12);
           transform: translateX(-3px) translateY(-1px);
           box-shadow: 0 8px 18px rgba(2, 6, 23, 0.08);
        }

        .nav-link:hover::before,
        .nav-link.active::before {
           opacity: 1;
        }

        .nav-link.active {
           background: linear-gradient(135deg, rgba(15,115,77,0.12), rgba(12,85,58,0.08));
           color: #e6faf0;
           box-shadow: 0 8px 20px rgba(2, 6, 23, 0.08);
           border-color: rgba(15,115,77,0.14);
        }

        .nav-link svg {
           width: 1.2rem;
           height: 1.2rem;
           flex-shrink: 0;
           position: relative;
           z-index: 1;
        }

        .nav-link span {
           position: relative;
           z-index: 1;
        }

        .sidebar-footer {
           position: sticky;
           bottom: 0;
           margin-top: auto;
           padding: 0.9rem 0.8rem 1rem;
          border-top: 1px solid rgba(255,255,255,0.04);
          background: linear-gradient(180deg, #0e2b33 0%, #122a2f 100%); /* match sidebar skin above */
           backdrop-filter: none;
           z-index: 2;
        }

        .btn-logout-sidebar {
           width: 100%;
           display: flex;
           align-items: center;
           justify-content: center;
           gap: 0.5rem;
           padding: 0.8rem 1rem;
           font-family: inherit;
           font-size: 0.85rem;
           font-weight: 700;
           color: #fff;
           background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
           border: 1px solid rgba(37,99,235,0.12);
           border-radius: 0.85rem;
           cursor: pointer;
           transition: all 0.25s ease;
           box-shadow: 0 6px 18px rgba(37, 99, 235, 0.12);
        }

        .btn-logout-sidebar:hover,
        .btn-logout-sidebar:focus-visible {
           background: linear-gradient(135deg, #4338ca 0%, #1d4ed8 100%);
           transform: translateY(-2px);
           box-shadow: 0 14px 30px rgba(79, 70, 229, 0.25);
        }

        .btn-logout-sidebar svg {
           width: 1rem;
           height: 1rem;
           flex-shrink: 0;
        }

        /* ——— المحتوى الرئيسي ——— */
        .main-area {
           flex: 1;
           display: flex;
           flex-direction: column;
           min-width: 0;
           background: transparent;
           backdrop-filter: none;
        }

        .topbar {
           display: flex;
           align-items: center;
           justify-content: space-between;
           gap: 1rem;
           padding: 1rem 1.5rem;
           background: linear-gradient(135deg, #0b1020 0%, #111b2d 30%, #1f2937 100%);
           position: sticky;
           top: 0;
           z-index: 30;
           backdrop-filter: blur(24px);
           box-shadow: inset 0 -1px 0 rgba(255,255,255,0.08), 0 18px 40px rgba(2, 6, 23, 0.4);
        }

        .menu-toggle {
           display: none;
           align-items: center;
           justify-content: center;
           width: 2.65rem;
           height: 2.65rem;
           padding: 0;
           border: 1px solid rgba(255,255,255,0.25);
           border-radius: 0.9rem;
           background: rgba(255,255,255,0.12);
           cursor: pointer;
           color: #fff;
           transition: transform 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
        }

        .menu-toggle:hover,
        .menu-toggle:focus-visible {
           background: rgba(255,255,255,0.18);
           box-shadow: 0 12px 24px rgba(15, 23, 42, 0.12);
           transform: translateY(-1px);
        }

        .menu-toggle svg {
           width: 1.25rem;
           height: 1.25rem;
        }

        .topbar-title {
           flex: 1;
           font-size: 1.08rem;
           font-weight: 800;
           margin: 0;
           min-width: 0;
           text-align: right;
           white-space: nowrap;
           overflow: hidden;
           text-overflow: ellipsis;
           color: #f8fafc;
        }

        .topbar-actions {
           display: flex;
           align-items: center;
           gap: 0.75rem;
           flex-wrap: wrap;
           justify-content: flex-end;
        }

        .topbar-user {
           display: flex;
           flex-direction: column;
           align-items: flex-end;
           font-size: 0.8rem;
           color: rgba(248, 250, 252, 0.88);
           line-height: 1.2;
           gap: 0.1rem;
        }

        .topbar-user strong {
           display: block;
           font-size: 0.95rem;
           font-weight: 700;
           color: #ffffff;
        }

        .topbar-user span {
           display: block;
           color: rgba(248, 250, 252, 0.8);
           font-size: 0.8rem;
        }

        .btn-logout-top {
           display: inline-flex;
           align-items: center;
           gap: 0.35rem;
           padding: 0.45rem 0.85rem;
           font-family: inherit;
           font-size: 0.8rem;
           font-weight: 600;
           color: #fff;
           background: rgba(255,255,255,0.14);
           border: 1px solid rgba(255,255,255,0.16);
           border-radius: 0.65rem;
           cursor: pointer;
           box-shadow: inset 0 0 0 1px rgba(255,255,255,0.06);
           transition: transform 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
           flex-shrink: 0;
           display: none;
        }

        .btn-logout-top:hover,
        .btn-logout-top:focus-visible {
           background: rgba(255,255,255,0.20);
           transform: translateY(-1px);
           box-shadow: 0 10px 18px rgba(15, 23, 42, 0.12);
        }

        .btn-logout-top svg {
           width: 1rem;
           height: 1rem;
        }

        .page-content {
           flex: 1;
           padding: 1.2rem 1.2rem 1.4rem;
           display: grid;
           gap: 0.75rem;
           max-width: 1380px;
           width: 100%;
           margin: 0 auto;
        }

        @media (min-width: 640px) {
            .page-content {
                padding: 1.25rem 1.5rem;
            }
        }

        .alert {
            margin-bottom: 1rem;
            padding: 0.65rem 0.85rem;
            border-radius: 0.5rem;
            font-size: 0.85rem;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
        }

        .alert-info {
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.3);
            color: #1d4ed8;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
        }

        .error-list {
            margin: 0;
            padding-right: 1.1rem;
            list-style: disc outside;
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.85rem;
            justify-content: flex-end;
            align-items: center;
            margin-top: 1rem;
        }

        .form-actions > * {
            flex-shrink: 0;
        }

        .inline {
            display: inline-block;
        }

        .actions-cell form {
            display: inline-block;
        }

        .sidebar-backdrop {            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 35;
        }

        /* ——— جوال / تابلت ——— */
        @media (max-width: 1023px) {
            .menu-toggle {
                display: flex;
            }

            .topbar-user {
                display: block;
            }

            .sidebar {
                position: fixed;
                top: 0;
                right: 0;
                bottom: 0;
                transform: translateX(100%);
                box-shadow: -4px 0 24px rgba(0, 0, 0, .15);
            }

            .sidebar.is-open {
                transform: translateX(0);
            }

            .sidebar-backdrop.is-visible {
                display: block;
            }

            .btn-logout-top .logout-text {
                display: none;
            }

            .btn-logout-top {
                padding: 0.45rem 0.55rem;
            }
        }

        @media (min-width: 1024px) {
            .topbar-user {
                display: block;
                font-size: 0.75rem;
            }
        }

        @media print {

            .sidebar,
            .topbar,
            .no-print,
            .sidebar-backdrop {
                display: none !important;
            }

            .page-content {
                padding: 0;
            }
        }

        /* ——— جداول responsive ——— */
        .table-card {
            position: relative;
            background: var(--card-bg-solid);
            border: 1px solid rgba(255,255,255,0.03);
            border-radius: 1.2rem;
            box-shadow: 0 12px 30px rgba(2, 6, 23, 0.12);
            overflow: hidden;
            color: var(--card-text);
        }

        /* remove the thin decorative bar at top of cards (user requested) */
        .table-card::after {
            display: none;
        }

        /* remove glossy overlay on cards */
        .table-card::before {
            display: none;
        }

        .table-card.expired {
            border-color: rgba(239, 68, 68, 0.25);
        }

        .table-card.expired .panel-head {
            background: rgba(254, 242, 242, 0.9);
            border-color: rgba(252, 165, 165, 0.25);
        }

        .table-card.expired .panel-head h3 {
            color: #b91c1c;
        }

        .table-scroll-hint {
            display: none;
            font-size: 0.75rem;
            color: #475569;
            text-align: center;
            padding: 0.75rem 0.9rem;
            background: #f8fafc;
            border-bottom: 1px solid rgba(148, 163, 184, 0.4);
        }

        .table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table-wrap table,
        .table-card>table {
            width: 100%;
            min-width: 36rem;
            border-collapse: collapse;
            font-size: 0.96rem;
            color: var(--text-primary);
        }

        .table-wrap th,
        .table-wrap td,
        .table-card th,
        .table-card td {
            padding: 1rem 1rem;
            text-align: right;
            white-space: nowrap;
            vertical-align: middle;
            color: var(--card-text);
        }

        .table-wrap thead th,
        .table-card thead th {
            background: rgba(255,255,255,0.03);
            color: var(--card-text);
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.01em;
            border-bottom: 1px solid rgba(255,255,255,0.04);
        }

        .table-wrap tbody tr,
        .table-card tbody tr {
            border-bottom: 1px solid rgba(255,255,255,0.03);
            transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
            background: transparent;
        }

        .table-wrap tbody tr:last-child,
        .table-card tbody tr:last-child {
            border-bottom: none;
        }

        .table-wrap tbody tr:hover,
        .table-card tbody tr:hover {
            background: rgba(255,255,255,0.03);
            transform: translateY(-1px);
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.02);
        }

        .table-wrap tbody td,
        .table-card tbody td {
            border-top: none;
            border-bottom: 1px solid rgba(255,255,255,0.02);
            color: var(--card-text);
        }

        /* تمييز النص داخل الخلايا المهمة (أسماء، عناوين، إيميلات) */
        .table-wrap tbody td strong,
        .table-wrap tbody td a,
        .table-card tbody td strong,
        .table-card tbody td a {
            color: #ffffff;
            font-weight: 700;
        }

        .table-wrap tbody tr:last-child td,
        .table-card tbody tr:last-child td {
            border-bottom: none;
        }

        .table-wrap tbody td:last-child,
        .table-card tbody td:last-child {
            color: #0f172a;
        }

        .table-pager {
            padding: 0.85rem 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.05);
            color: #e2e8f0;
        }

        .page-toolbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
            padding: 0.9rem 1.15rem;
            background: var(--panel-bg);
            border: 1px solid var(--panel-border);
            border-radius: 0.95rem;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.02);
        }

        .page-toolbar p {
            margin: 0;
            font-size: 0.92rem;
            color: var(--card-text);
        }
 
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.75rem 1.3rem;
            font-size: 0.9rem;
            font-weight: 700;
            color: #fff;
            /* richer green gradient with a soft highlight stop */
            background: linear-gradient(135deg, var(--accent) 0%, #11b46a 55%, var(--accent-dark) 100%);
            border-radius: 999px;
            text-decoration: none;
            white-space: nowrap;
            box-shadow: 0 12px 30px rgba(15,115,77,0.14);
            transition: transform 0.18s cubic-bezier(0.2,0.9,0.3,1), box-shadow 0.18s ease, background 0.18s ease, opacity 0.18s ease;
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            padding: 0.75rem 1.2rem;
            font-size: 0.9rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
            border-radius: 999px;
            text-decoration: none;
            transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, color 0.2s ease;
        }
  
        .btn-primary:hover,
        .btn-primary:focus-visible {
            transform: translateY(-2px) scale(1.01);
            box-shadow: 0 26px 56px rgba(15,115,77,0.18);
            opacity: 0.99;
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            padding: 0.75rem 1.2rem;
            font-size: 0.9rem;
            font-weight: 700;
            color: #f8fafc;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 999px;
            text-decoration: none;
            transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, color 0.2s ease;
        }

        .btn-secondary:hover,
        .btn-secondary:focus-visible {
            background: rgba(255, 255, 255, 0.16);
            border-color: rgba(255, 255, 255, 0.2);
            color: #f8fafc;
            transform: translateY(-1px);
            box-shadow: 0 12px 25px rgba(255, 255, 255, 0.08);
        }

        .btn-danger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.75rem 1.3rem;
            font-size: 0.9rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
            border-radius: 999px;
            text-decoration: none;
            box-shadow: 0 16px 35px rgba(220, 38, 38, 0.18);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .btn-danger:hover,
        .btn-danger:focus-visible {
            transform: translateY(-1px);
            background: linear-gradient(135deg, #b91c1c 0%, #ef4444 100%);
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.82rem;
            border-radius: 0.85rem;
        }

        .text-code {
            font-family: monospace;
            color: #059669;
        }

        .text-purple {
            color: #a78bfa;
        }

        .form-card {
            background: var(--card-bg-solid);
            border: 1px solid rgba(255,255,255,0.04);
            border-radius: 1.5rem;
            box-shadow: 0 18px 40px rgba(2,6,23,0.35);
            padding: 1.75rem;
            color: var(--card-text);
            backdrop-filter: saturate(140%) blur(8px);
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.55rem;
            font-size: 0.95rem;
            font-weight: 700;
            color: #0f172a !important; /* Make labels darker and force if overridden */
        }

        .form-group input,
        .form-group textarea,
        .form-group select,
        input[type="text"],
        input[type="email"],
        input[type="number"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            font-family: inherit;
            font-size: 0.95rem;
            padding: 0.95rem 1rem;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 1rem;
            background: rgba(255,255,255,0.02);
            color: var(--card-text);
            transition: border-color .25s ease, box-shadow .25s ease, transform .25s ease, background .25s ease;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder,
        .form-group select::placeholder,
        .search-field input::placeholder,
        .search-field select::placeholder {
            color: rgba(255,255,255,0.52);
            opacity: 1;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus,
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: rgba(99,102,241,0.9);
            box-shadow: 0 0 0 6px rgba(99, 102, 241, 0.10);
            transform: translateY(-1px);
            background: rgba(255,255,255,0.03);
            color: var(--card-text);
        }

        .search-panel {
            display: grid;
            gap: 0.85rem;
            width: 100%;
        }

        .search-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: flex-end;
        }

        .search-field {
            flex: 1;
            min-width: 10rem;
        }

        .search-field label {
            display: block;
            margin-bottom: 0.35rem;
            font-size: 0.82rem;
            font-weight: 700;
            color: #0f172a !important;
        }

        .search-field input,
        .search-field select {
            width: 100%;
            padding: 0.85rem 1rem;
            border: 1px solid rgba(255,255,255,0.04);
            border-radius: 1rem;
            background: rgba(255,255,255,0.02);
            color: var(--card-text);
            font-size: 0.95rem;
        }

        .search-result-list,
        .pill-list {
            display: grid;
            gap: 0.45rem;
        }

        .result-button,
        .pill-button,
        .chip-remove {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            width: 100%;
            text-align: right;
            padding: 0.8rem 1rem;
            border-radius: 1rem;
            border: 1px solid rgba(255,255,255,0.04);
            background: rgba(255,255,255,0.02);
            color: var(--card-text);
            font-size: 0.9rem;
            cursor: pointer;
            transition: background .2s ease, border-color .2s ease, transform .2s ease;
        }

        .result-button:hover,
        .pill-button:hover,
        .chip-remove:hover {
            background: rgba(255,255,255,0.04);
            border-color: rgba(99, 102, 241, 0.12);
            transform: translateY(-1px);
        }

        /* Was styled for a dark card background (near-white text at low opacity) from an
           earlier design pass — on this app's actual light forms that read as barely
           visible text. Rebuilt to match the rest of the site's light theme + accent
           tokens instead. */
        .chip {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .55rem;
            padding: .6rem .5rem .6rem 1rem;
            border-radius: .85rem;
            background: var(--accent-soft);
            border: 1px solid #bde3d3;
            color: var(--text-primary);
            font-size: .85rem;
        }

        .chip strong {
            font-weight: 800;
            color: var(--accent-dark);
        }

        .chip-remove {
            width: auto;
            min-width: 2rem;
            min-height: 2rem;
            padding: .4rem;
            border-radius: 999px;
            background: #fff;
            color: var(--danger);
            border: 1px solid #f0c9c9;
            font-size: .8rem;
            line-height: 1;
        }
        .chip-remove:hover {
            background: var(--danger);
            color: #fff;
            border-color: var(--danger);
        }

        .detail-grid {
            display: grid;
            gap: 1rem;
        }

        .max-width-lg {
            max-width: 46rem;
            margin: 0 auto;
        }

        .card-intro {
            color: rgba(255,255,255,0.88); /* نص فاتح داخل البطاقات الداكنة */
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 1.35rem;
        }

        .hint-text {
            color: rgba(255,255,255,0.72);
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .low-stock {
            color: #d97706;
            font-weight: 600;
        }

        .result-button {
            text-align: right;
        }

        @media (min-width: 1024px) {
            .detail-grid {
                grid-template-columns: minmax(260px, 1fr) 2fr;
            }
        }

        .detail-card {
            padding: 1.5rem;
            background: var(--card-bg-solid);
            border: 1px solid rgba(255,255,255,0.04);
            border-radius: 1.25rem;
            box-shadow: 0 18px 40px rgba(2,6,23,0.36);
            color: var(--card-text);
        }

        .detail-card h3 {
            margin: 0 0 1rem;
            font-size: 1rem;
            color: var(--card-text);
        }

        .detail-card dl {
            margin: 0;
        }

        .detail-card dt {
            font-size: 0.84rem;
            color: rgba(255,255,255,0.6);
            margin-bottom: 0.25rem;
        }

        .detail-card dd {
            margin: 0 0 1rem;
            font-weight: 700;
            color: var(--card-text);
        }

        .empty-state {
            padding: 1rem;
            color: #475569; /* أغمق لتسهيل القراءة */
            font-size: 0.9rem;
            background: rgba(255, 255, 255, 0.04);
            border-radius: 1rem;
        }

        .section-gap {
            margin-bottom: 1.5rem;
        }

        .section-compact {
            margin-bottom: 0.75rem;
        }


        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .section-heading h1 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 800;
            color: #0f172a;
        }

        .section-heading p {
            margin: 0;
            color: #0f172a;
            font-size: 0.95rem;
        }

        .hint-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.55rem 0.9rem;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.12);
            color: #065f46;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .link-action {
            font-size: 0.8rem;
            text-decoration: none;
            margin-left: 0.5rem;
            color: #0f172a;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .link-action:hover,
        .link-action:focus-visible {
            color: #0f172a;
            transform: translateX(-2px);
        }

        .link-view {
            color: #0f766e;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .link-view:hover,
        .link-view:focus-visible {
            color: #064e3b;
            transform: translateX(-2px);
        }

        .link-edit {
            color: #d97706;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .link-edit:hover,
        .link-edit:focus-visible {
            color: #b45309;
            transform: translateX(-2px);
        }

        .link-delete {
            color: #dc2626;
            background: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
            font-size: 0.8rem;
            padding: 0;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .link-delete:hover,
        .link-delete:focus-visible {
            color: #991b1b;
            transform: translateX(-2px);
        }

        @media (max-width: 767px) {
            .table-scroll-hint {
                display: block;
            }

            .table-wrap table.table-cards,
            .table-card>table.table-cards {
                min-width: 0;
            }

            table.table-cards thead {
                display: none;
            }

            table.table-cards tbody tr {
                display: block;
                margin: 0.5rem;
                padding: 0.25rem 0;
                border: 1px solid rgba(255,255,255,0.04);
                border-radius: 0.5rem;
                background: var(--card-bg-solid);
            }

            table.table-cards tbody tr:hover {
                background: rgba(255,255,255,0.03);
            }

            table.table-cards td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 0.5rem;
                padding: 0.8rem 0.95rem;
                white-space: normal;
                border-bottom: 1px solid rgba(255,255,255,0.02);
                color: var(--card-text);
            }

            table.table-cards tbody tr {
                display: block;
                margin: 0.5rem 0;
                padding: 0.5rem;
                border: 1px solid rgba(255,255,255,0.04);
                border-radius: 0.85rem;
                background: var(--card-bg-solid);
                box-shadow: 0 8px 18px rgba(2,6,23,0.3);
            }

            table.table-cards tbody tr:hover {
                background: rgba(255,255,255,0.03);
                transform: translateY(-0.5px);
            }

            table.table-cards td:last-child {
                border-bottom: none;
            }

            table.table-cards td::before {
                content: attr(data-label);
                font-weight: 700;
                color: rgba(255,255,255,0.8);
                font-size: 0.78rem;
                flex-shrink: 0;
                min-width: 30%;
            }

            table.table-cards td.actions-cell {
                flex-wrap: wrap;
                justify-content: flex-start;
            }

            table.table-cards .empty-row td {
                display: block;
                text-align: center;
            }

            table.table-cards .empty-row td::before {
                display: none;
            }

            .page-toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .page-toolbar .btn-primary {
                text-align: center;
            }
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.65rem;
            margin-bottom: 1.25rem;
        }

        @media (min-width: 640px) {
            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (min-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(6, 1fr);
            }
        }

        .stat-box {
            position: relative;
            background: linear-gradient(180deg, rgba(15,23,42,0.9) 0%, rgba(17,24,39,0.9) 100%);
            border: 1px solid rgba(16, 185, 129, 0.12);
            border-radius: 1rem;
            padding: 1rem;
            box-shadow: 0 12px 30px rgba(2,6,23,0.45);
            overflow: hidden;
            color: var(--card-text);
        }

        .stat-box::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top left, rgba(16, 185, 129, 0.18), transparent 36%);
            opacity: 0.55;
            pointer-events: none;
        }

        .stat-box p,
        .stat-box strong {
            position: relative;
            z-index: 1;
        }

        .stat-box p {
            margin: 0;
            font-size: 0.75rem;
            color: #0f172a;
        }

        .stat-box strong {
            display: block;
            font-size: 1.5rem;
            margin-top: 0.35rem;
            letter-spacing: -0.02em;
            color: #0f172a;
        }

        .dash-grid {
            display: grid;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        @media (min-width: 1024px) {
            .dash-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .panel-head {
            padding: 0.8rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.03);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
            background: var(--card-head-bg);
            color: var(--card-text);
        }

        .panel-head h3 {
            margin: 0;
            font-size: 0.92rem;
            font-weight: 700;
            color: #e5eefb;
        }

        .password-field {
            position: relative;
        }

        .password-field input {
            padding-left: 2.75rem;
        }

        .password-field .password-toggle {
            position: absolute;
            top: 50%;
            left: 0.65rem;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 2rem;
            height: 2rem;
            border: none;
            background: transparent;
            color: #64748b;
            cursor: pointer;
            padding: 0;
            line-height: 1;
            border-radius: 0.5rem;
            transition: color 0.15s ease, background 0.15s ease;
        }

        .password-field .password-toggle:hover {
            color: #059669;
            background: rgba(16, 185, 129, 0.08);
        }

       /* Table links — ensure good contrast */
       .table-wrap td a,
       .table-card td a {
           color: #0f172a;
           font-weight: 700;
           text-decoration: none;
       }

       /* Stronger / more visible edit link */
       .link-edit {
           color: #ea580c;
           font-weight: 700;
           transition: color 0.2s ease, transform 0.2s ease;
       }

       .link-edit:hover,
       .link-edit:focus-visible {
           color: #b45309;
           transform: translateX(-2px);
       }

       /* Confirm modal styling — lighter backdrop and clearer buttons */
       /* Make confirm modal header subtle and remove strong branded bar */
       .dashboard-shell {
           padding: 1.25rem 1rem 1.5rem;
           max-width: 1250px;
           margin: 0 auto;
       }

       .dashboard-alert {
           margin-bottom: 1.25rem;
       }

       .dashboard-banner {
           display: flex;
           justify-content: space-between;
           align-items: center;
           gap: 1rem;
           padding: 1.5rem 1.8rem; /* slightly more breathing room */
           margin-bottom: 1.1rem;
           border-radius: var(--card-radius);
           background: linear-gradient(135deg, rgba(15,115,77,0.95) 0%, rgba(11,125,68,0.95) 100%);
           color: #ecfdf5;
           box-shadow: 0 18px 44px rgba(2, 6, 23, 0.14), inset 0 1px 0 rgba(255,255,255,0.03);
           position: relative;
           overflow: hidden;
           animation: floatIn 0.55s ease both;
       }

       .dashboard-banner::before {
           content: '';
           position: absolute;
           inset: -25% -10% auto auto;
           width: 260px;
           height: 260px;
           border-radius: 50%;
           background: radial-gradient(circle, rgba(96, 165, 250, 0.24), transparent 65%);
           pointer-events: none;
       }

       .dashboard-banner::after {
           content: '';
           position: absolute;
           inset: auto auto -60px -40px;
           width: 220px;
           height: 220px;
           border-radius: 50%;
           background: radial-gradient(circle, rgba(168, 85, 247, 0.18), transparent 60%);
           pointer-events: none;
       }

       .dashboard-eyebrow {
           display: inline-block;
           margin-bottom: 0.2rem;
           font-size: 0.73rem;
           color: rgba(191, 219, 254, 0.9);
           letter-spacing: 0.08em;
           text-transform: uppercase;
           position: relative;
           z-index: 1;
       }

       .dashboard-banner h2 {
           margin: 0;
           font-size: clamp(1.9rem, 2.4vw, 2.8rem);
           font-weight: 800;
           color: #f8fbff;
           position: relative;
           z-index: 1;
       }

       .dashboard-action-btn {
           border: 0;
           border-radius: 999px;
           background: rgba(255, 255, 255, 0.10);
           color: #fff;
           font-size: 0.82rem;
           padding: 0.8rem 1.2rem;
           font-weight: 700;
           box-shadow: inset 0 0 0 1px rgba(255,255,255,0.12);
           position: relative;
           z-index: 1;
           transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
       }

       .dashboard-action-btn:hover,
       .dashboard-action-btn:focus-visible {
           background: rgba(255, 255, 255, 0.15);
           box-shadow: 0 14px 26px rgba(59, 130, 246, 0.18);
           transform: translateY(-2px);
       }

       .dashboard-summary {
           display: grid;
           grid-template-columns: 1.08fr 2fr;
           gap: 1rem;
           padding: 0.9rem 1rem;
           margin-bottom: 0.8rem;
           border-radius: 1.2rem;
           background: var(--panel-bg);
           border: 1px solid var(--panel-border);
           box-shadow: 0 8px 20px rgba(2, 6, 23, 0.06);
       }

       .summary-main {
           display: flex;
           flex-direction: column;
           justify-content: center;
           align-items: center;
           padding: 1.1rem 1.2rem;
           border-radius: 1rem;
           background: linear-gradient(135deg, rgba(59,130,246,0.12), rgba(79,70,229,0.08));
           border: 1px solid rgba(96,165,250,0.14);
       }

       .summary-kicker {
           font-size: 0.7rem;
           color: #bfdbfe;
           margin-bottom: 0.25rem;
       }

       .summary-main strong {
           font-size: clamp(2rem, 3vw, 2.7rem);
           line-height: 1;
           color: #f8fbff;
           letter-spacing: -0.04em;
       }

       .summary-main small {
           color: #d9e7ff;
           margin-top: 0.35rem;
       }

       .summary-meta {
           display: grid;
           grid-template-columns: repeat(3, minmax(0,1fr));
           gap: 0.8rem;
       }

       .meta-pill {
           display: flex;
           flex-direction: column;
           justify-content: center;
           gap: 0.32rem;
           padding: 0.8rem 0.9rem;
           border-radius: 0.9rem;
           background: linear-gradient(180deg, rgba(15,23,42,0.94), rgba(17,24,39,0.9));
           border: 1px solid rgba(148,163,184,0.10);
           color: #dbeafe;
           text-align: center;
       }

       .meta-pill span {
           font-size: 0.72rem;
           color: #bfdbfe;
       }

       .meta-pill b {
           font-size: 1.25rem;
           color: #f8fbff;
       }

       .meta-pill--accent {
           background: linear-gradient(135deg, rgba(37,99,235,0.18), rgba(79,70,229,0.16));
           border-color: rgba(96,165,250,0.16);
       }

       .kpi-grid {
           display: grid;
           grid-template-columns: repeat(2, minmax(0, 1fr));
           gap: 1rem;
           margin-bottom: 1.2rem;
       }

       @media (min-width: 768px) {
           .kpi-grid {
               grid-template-columns: repeat(3, minmax(0, 1fr));
           }
       }

       @media (min-width: 1180px) {
           .kpi-grid {
               grid-template-columns: repeat(6, minmax(0, 1fr));
           }
       }

       .kpi-card {
           position: relative;
           overflow: hidden;
           padding: 1rem 1rem 1.1rem;
           border-radius: var(--card-radius);
           border: 1px solid rgba(255,255,255,0.02);
           background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.03));
           box-shadow: var(--soft-shadow);
           animation: floatIn 0.45s ease both;
       }

       .kpi-card:hover,
       .meta-pill:hover,
       .analytics-panel:hover,
       .performance-panel:hover {
           transform: translateY(-4px);
           box-shadow: 0 22px 42px rgba(59, 130, 246, 0.12);
       }

       /* On-brand hover-lift for the live card components (the rule above is scoped
          to the legacy unused analytics classes only — .dashboard-card/.table-card
          previously inherited its off-brand blue glow by accident). */
       .dashboard-card:hover,
       .table-card:hover {
           transform: translateY(-3px);
           box-shadow: 0 16px 34px rgba(23, 53, 43, .12);
       }

       .kpi-card::before {
           content: '';
           position: absolute;
           inset: 0 auto auto 0;
           width: 100%;
           height: 4px;
           background: linear-gradient(90deg, rgba(15,157,88,0.55), rgba(11,125,68,0.35));
       }

       .kpi-card__label {
           margin: 0 0 0.65rem;
           font-size: 0.72rem;
           color: #bfdbfe;
           font-weight: 600;
       }

       .kpi-card strong {
           display: block;
           font-size: clamp(1.4rem, 2vw, 2rem);
           font-weight: 800;
           color: #f8fbff;
           letter-spacing: -0.04em;
       }

       .kpi-card--blue { background: linear-gradient(180deg, rgba(37,99,235,0.10), rgba(17,24,39,0.92)); border: 1px solid rgba(255,255,255,0.03); color: var(--card-text);} 
       .kpi-card--green { background: linear-gradient(180deg, rgba(16,185,129,0.10), rgba(17,24,39,0.92)); border: 1px solid rgba(255,255,255,0.03); color: var(--card-text);} 
       .kpi-card--amber { background: linear-gradient(180deg, rgba(245,158,11,0.08), rgba(17,24,39,0.92)); border: 1px solid rgba(255,255,255,0.03); color: var(--card-text);} 
       .kpi-card--purple { background: linear-gradient(180deg, rgba(139,92,246,0.10), rgba(17,24,39,0.92)); border: 1px solid rgba(255,255,255,0.03); color: var(--card-text);} 
       .kpi-card--red { background: linear-gradient(180deg, rgba(239,68,68,0.08), rgba(17,24,39,0.92)); border: 1px solid rgba(255,255,255,0.03); color: var(--card-text);} 
       .kpi-card--cyan { background: linear-gradient(180deg, rgba(8,145,178,0.10), rgba(17,24,39,0.92)); border: 1px solid rgba(255,255,255,0.03); color: var(--card-text);}

       .insights-grid {
           display: grid;
           grid-template-columns: 2fr 1fr; /* match the reference layout */
           gap: 1rem;
           margin-bottom: 0.7rem;
       }

       .analytics-panel,
       .performance-panel {
           padding: 1rem;
           border-radius: 1.15rem;
           background: var(--panel-bg);
           border: 1px solid var(--panel-border);
           box-shadow: 0 8px 20px rgba(2, 6, 23, 0.06);
       }

       .analytics-head {
           padding: 0 0 0.8rem;
           border-bottom: 1px solid rgba(148,163,184,0.15);
           margin-bottom: 1rem;
       }

       .tag-live,
       .tag-soft {
           display: inline-flex;
           align-items: center;
           justify-content: center;
           padding: 0.3rem 0.7rem;
           border-radius: 999px;
           font-size: 0.7rem;
           font-weight: 700;
       }

       .tag-live {
           background: rgba(96, 165, 250, 0.14);
           color: #bfdbfe;
       }

       .tag-soft {
           background: rgba(168, 85, 247, 0.12);
           color: #ddd6fe;
       }

       .mini-bars {
           height: 170px;
           display: flex;
           align-items: end;
           justify-content: space-between;
           gap: 0.7rem;
           padding: 0.5rem 0.2rem 0.2rem;
       }

       .mini-bars span {
           flex: 1;
           display: block;
           background: linear-gradient(180deg, #7dd3fc 0%, #60a5fa 35%, #a78bfa 100%);
           border-radius: 0.75rem 0.75rem 0 0;
           box-shadow: inset 0 -4px 12px rgba(255,255,255,0.2);
       }

       .mini-bars span:nth-child(2n) {
           background: linear-gradient(180deg, #c4b5fd 0%, #8b5cf6 35%, #6366f1 100%);
       }

       .progress-ring {
           width: 125px;
           height: 125px;
           margin: 0.5rem auto 1.1rem;
           display: grid;
           place-items: center;
           border-radius: 50%;
           background: conic-gradient(#60a5fa 0 82%, rgba(148,163,184,0.18) 82% 100%);
           position: relative;
       }

       .progress-ring::before {
           content: "";
           position: absolute;
           inset: 15px;
           border-radius: 50%;
           background: #0f172a;
       }

       .progress-ring span {
           position: relative;
           z-index: 1;
           font-weight: 800;
           font-size: 1.1rem;
           color: #f8fbff;
       }

       .progress-list {
           display: grid;
           gap: 0.8rem;
       }

       .progress-list > div {
           display: grid;
           gap: 0.35rem;
       }

       .progress-list span {
           font-size: 0.76rem;
           color: #475569;
       }

       .progress-track {
           width: 100%;
           overflow: hidden;
           height: 10px;
           border-radius: 999px;
           background: #e2e8f0;
       }

       .progress-track i {
           display: block;
           height: 100%;
           border-radius: inherit;
           background: linear-gradient(90deg, #3b82f6 0%, #8b5cf6 100%);
       }

       .status-strip {
           display: flex;
           flex-wrap: wrap;
           gap: 0.7rem;
           margin: 0 0 0.7rem;
       }

       .status-pill {
           display: inline-flex;
           align-items: center;
           justify-content: center;
           padding: 0.55rem 0.9rem;
           border-radius: 999px;
           font-size: 0.8rem;
           font-weight: 700;
           border: 1px solid transparent;
       }

       .status-pill--success {
           background: rgba(16, 185, 129, 0.12);
           color: #065f46;
           border-color: rgba(16,185,129,0.18);
       }

       .status-pill--warning {
           background: rgba(245, 158, 11, 0.12);
           color: #92400e;
           border-color: rgba(245,158,11,0.18);
       }

       .status-pill--danger {
           background: rgba(239, 68, 68, 0.12);
           color: #7f1d1d;
           border-color: rgba(239,68,68,0.18);
       }

       .dashboard-card {
           border-radius: var(--card-radius);
           box-shadow: 0 14px 36px rgba(2, 6, 23, 0.22);
           border: 1px solid rgba(255,255,255,0.04);
           background: var(--card-bg-solid);
           color: var(--card-text);
           transition: transform 0.22s cubic-bezier(0.2,0.9,0.3,1), box-shadow 0.22s ease;
       }

       @media (max-width: 767px) {
           .dashboard-banner {
               flex-direction: column;
               align-items: flex-start;
           }

           .insights-grid {
               grid-template-columns: 1fr;
           }

           .kpi-grid {
               grid-template-columns: 1fr;
           }
       }

   /* Unified application theme */
   :root {
       --page-bg: #f4f7f6;
       --surface: #ffffff;
       --surface-muted: #f8faf9;
       --line: #e4ebe7;
       --text-primary: #18332c;
       --text-muted: #6a7d75;
       --accent: #12715b;
       --accent-dark: #0d5847;
       --accent-soft: #e7f4ee;
       --danger: #bf3b3b;
       --warning: #b86b12;
       --shadow: 0 12px 32px rgba(25, 64, 53, .08);
   }
   body, .app-shell { background: var(--page-bg); color: var(--text-primary); }
   .sidebar { width: 17rem; background: #12372e; border: 0; box-shadow: none; color: #eaf4ef; }
   .sidebar-brand { padding: 1.5rem 1.35rem; border-color: rgba(255,255,255,.12); }
   .sidebar-brand h1 { color: #fff; font-size: 1.15rem; }
   .sidebar-user { color: #b9d1c7; }
   .sidebar-nav { padding: 1rem .75rem; }
   .nav-link { color: #d3e5dc; border-radius: .7rem; margin-bottom: .25rem; padding: .75rem .85rem; }
   .nav-link:hover { color: #fff; background: rgba(255,255,255,.09); transform: none; box-shadow: none; border-color: transparent; }
   .nav-link.active { color: #fff; background: #218066; border-color: transparent; box-shadow: none; }
   .sidebar-footer { background: #12372e; border-color: rgba(255,255,255,.12); padding: 1rem .75rem; }
   .btn-logout-sidebar { min-height: 3.35rem; background: linear-gradient(135deg, #1f8167, #0e614e); border: 1px solid rgba(255,255,255,.18); box-shadow: 0 10px 22px rgba(0,0,0,.17); }
   .btn-logout-sidebar:hover { background: linear-gradient(135deg, #299477, #147059); transform: translateY(-2px); box-shadow: 0 14px 26px rgba(0,0,0,.24); }
   .topbar { min-height: 4.6rem; padding: 1rem 1.75rem; background: linear-gradient(100deg, #152d38, #1d3c47); color: #f4fbf8; box-shadow: 0 2px 10px rgba(15,35,43,.16); backdrop-filter: blur(12px); }
   .topbar-title, .topbar-user strong { color: #fff; }
   .topbar-user, .topbar-user span { color: #c8dbd4; }
   .menu-toggle { color: #fff; background: rgba(255,255,255,.12); border-color: rgba(255,255,255,.18); }
   .page-content { max-width: 1440px; padding: 1.75rem 1.75rem 3rem; gap: 1.25rem; }
   .table-card, .form-card, .dashboard-card { background: var(--surface); color: var(--text-primary); border: 1px solid var(--line); border-radius: 1rem; box-shadow: var(--shadow); }
   .table-card { overflow: hidden; }
   .table-card .panel-head, .dashboard-card .panel-head { padding: 1rem 1.25rem; background: linear-gradient(90deg, #f0f7f3, #fbfdfc); border-bottom: 1px solid #dcebe4; color: var(--text-primary); }
   .table-card .panel-head h3, .dashboard-card .panel-head h3 { color: #153d32; font-size: 1rem; font-weight: 800; }
   .table-card .panel-head .link-view, .dashboard-card .panel-head .link-view { padding: .38rem .7rem; border-radius: .5rem; background: #dff1e8; color: #0c664f; font-weight: 800; }
   .btn-primary, .btn-secondary { border-radius: .65rem; padding: .62rem 1rem; font-weight: 700; box-shadow: none; }
   .btn-primary { background: var(--accent); border-color: var(--accent); color: #fff; }
   .btn-primary:hover, .btn-primary:focus-visible { background: var(--accent-dark); border-color: var(--accent-dark); box-shadow: 0 6px 16px rgba(18,113,91,.22); transform: translateY(-1px); }
   .btn-secondary { background: #fff; color: var(--accent); border: 1px solid #b8d5ca; }
   .btn-secondary:hover { background: var(--accent-soft); color: var(--accent-dark); }
   .page-toolbar { gap: 1rem; align-items: end; }
   input, select, textarea, .search-field input, .search-field select { background: #fff !important; color: var(--text-primary) !important; border: 1px solid #cbdad4 !important; border-radius: .6rem !important; }
   input:focus, select:focus, textarea:focus { border-color: var(--accent) !important; box-shadow: 0 0 0 3px rgba(18,113,91,.12) !important; }
   .table-wrap { overflow-x: auto; }
   .table-wrap table, table.table-cards { margin: 0; min-width: 650px; }
   .table-wrap th, .table-wrap td, table.table-cards th, table.table-cards td { padding: .9rem 1.1rem; border-color: var(--line); color: var(--text-primary); vertical-align: middle; }
   .table-wrap thead th, table.table-cards thead th { background: #edf5f1; color: #315d50; font-size: .77rem; font-weight: 800; letter-spacing: .01em; }
   .table-wrap tbody tr:nth-child(even), table.table-cards tbody tr:nth-child(even) { background: #fbfdfc; }
   .table-wrap tbody tr:hover, table.table-cards tbody tr:hover { background: #eaf6ef; }
   .table-wrap tbody td:first-child, table.table-cards tbody td:first-child { font-weight: 700; color: #183e34; }
   .table-scroll-hint { color: #627c72; background: #f4f9f6; margin: 0; padding: .55rem 1.1rem; font-size: .75rem; }
   /* Compact operational tables and readable forms */
   .table-card .table-wrap { border: 0; }
   .table-card .table-wrap::after, .table-card .table-wrap::before { display: none !important; }
   /* Horizontal scrolling is functional only when needed; keep it visually quiet. */
   .table-card .table-wrap { scrollbar-width: thin; scrollbar-color: #b8c9c1 transparent; }
   .table-card .table-wrap::-webkit-scrollbar { height: 6px; }
   .table-card .table-wrap::-webkit-scrollbar-track { background: transparent; }
   .table-card .table-wrap::-webkit-scrollbar-thumb { background: #b8c9c1; border-radius: 999px; }
   .table-card .table-wrap::-webkit-scrollbar-thumb:hover { background: #8da69b; }
   .table-card .table-cards { border-collapse: separate; border-spacing: 0; min-width: 0; width: 100%; }
   .table-card .table-cards thead th { height: 3.75rem; padding: .7rem 1.25rem; background: #e8f2ed; color: #244e41 !important; }
   .table-card .table-cards tbody tr { height: 4.35rem; background: #fff; }
   .table-card .table-cards tbody td { padding: .7rem 1.25rem; color: #183d32 !important; border-bottom: 1px solid #e5eee9; }
   .table-card .table-cards tbody td strong, .table-card .table-cards tbody td a, .table-card .table-cards tbody td button { color: inherit; opacity: 1 !important; }
   .table-card .table-cards tbody tr:last-child td { border-bottom: 0; }
   .table-card .table-cards tbody td:first-child { font-weight: 800; }
   .status-badge, .expiry-badge, .quantity-badge { display: inline-flex; align-items: center; gap: .35rem; padding: .32rem .62rem; border-radius: 999px; font-size: .78rem; font-weight: 800; line-height: 1.2; white-space: nowrap; }
   .quantity-badge { background: #e7f4ed; color: #11634d; }
   .quantity-badge--low { background: #fff0ee; color: #b9382d; }
   .expiry-badge { background: #fff6df; color: #9a5b05; }
   .status-badge--expired { background: #fff0ee; color: #b9382d; }
   .actions-cell { display: table-cell; white-space: nowrap; }
   .actions-cell .link-action { display: inline-flex; align-items: center; gap: .3rem; margin: 0 0 0 .35rem; padding: .38rem .6rem; border: 1px solid #c8ddd3; border-radius: .5rem; background: #fff; color: #126750 !important; font-weight: 800; }
   .actions-cell .link-edit::before { content: '✎'; font-size: 1rem; line-height: 1; }
   .actions-cell .link-delete { border: 1px solid #f1c8c3; border-radius: .5rem; background: #fff7f6; color: #bb352b !important; padding: .38rem .6rem; font-weight: 800; }
   .actions-cell .link-delete::before { content: '×'; font-size: 1.15rem; line-height: .7; }
   .actions-cell .link-action:hover, .actions-cell .link-delete:hover { transform: translateY(-1px); background: #edf7f2; }
   .table-card .table-cards td.actions-cell { padding-inline: 1.3rem !important; text-align: center; }
   .table-card .table-cards td.actions-cell form { margin: 0; }
   .table-pager { display: flex; justify-content: center; padding: 1rem !important; background: #f7faf8 !important; border-top: 1px solid #e2ece6 !important; color: #355a4d !important; }
   .table-pager .pagination { display: flex; flex-wrap: wrap; justify-content: center; gap: .35rem; margin: 0; padding: 0; list-style: none; }
   .table-pager .page-item { margin: 0 !important; }
   .table-pager .page-link { display: grid; place-items: center; min-width: 2.35rem; height: 2.35rem; padding: .25rem .55rem; border: 1px solid #d3e2da; border-radius: .55rem !important; background: #fff; color: #245b49; font-weight: 800; text-decoration: none; box-shadow: none; }
   .table-pager .page-link:hover { background: #e8f4ee; border-color: #9ec8b5; color: #0f624c; }
   .table-pager .page-item.active .page-link { background: var(--accent); border-color: var(--accent); color: #fff; }
   .table-pager .page-item.disabled .page-link { background: #f3f6f4; color: #a3b4ac; border-color: #e5ece8; }
   .table-pager nav { width: auto; }
   @media (max-width: 640px) { .table-pager { padding: .75rem .45rem !important; } .table-pager .page-link { min-width: 2.15rem; height: 2.15rem; } }
   .form-card { max-width: 900px; margin: 0 auto; padding: clamp(1.3rem, 3vw, 2.25rem); border: 1px solid #cfe0d8; box-shadow: 0 16px 35px rgba(25,64,53,.08); }
   .form-card > div { padding-bottom: 1.05rem; border-bottom: 1px solid #edf2ef; }
   .form-card > div:last-of-type { border-bottom: 0; }
   .form-card label, .form-card .block { display: block; margin-bottom: .48rem !important; color: #1d4b3d !important; font-weight: 800 !important; }
   .form-card input, .form-card select, .form-card textarea { min-height: 3.25rem; background: #fff !important; border-color: #bfd5ca !important; color: #173a30 !important; }
   .form-card input::placeholder, .form-card textarea::placeholder { color: #859a91 !important; }
   @media (max-width: 640px) { .table-card .table-cards tbody tr { height: auto; } .table-card .table-cards tbody td { padding: .75rem .9rem; } .actions-cell { display: flex !important; gap: .4rem; } }
   .page-toolbar > p { margin: 0; color: #41695c !important; font-size: .95rem; font-weight: 700; }
   .detail-card { padding: 1.5rem !important; }
   .detail-card h3 { color: #174638 !important; font-size: 1.15rem; font-weight: 800; }
   .detail-card .card-intro, .detail-card .hint-text { color: #567268 !important; }
   .detail-card .search-field label { color: #1d4b3d !important; font-weight: 800; }
   .detail-card .form-actions { padding: 1rem 0; border-top: 1px solid #e4eee9; border-bottom: 1px solid #e4eee9; }
   .max-w-lg > form { max-width: 900px; background: #fff !important; border-color: #cfe0d8 !important; border-radius: 1rem !important; padding: clamp(1.3rem, 3vw, 2.25rem) !important; box-shadow: 0 16px 35px rgba(25,64,53,.08) !important; }
   .max-w-lg > form > div { padding-bottom: 1rem; border-bottom: 1px solid #edf2ef; }
   .max-w-lg > form > div:last-of-type { border-bottom: 0; }
   .max-w-lg > form label { color: #1d4b3d !important; font-weight: 800 !important; }
   .max-w-lg > form input, .max-w-lg > form select { min-height: 3.15rem; background: #fff !important; border-color: #bfd5ca !important; color: #173a30 !important; }
   .max-w-lg > form button[type="submit"] { background: var(--accent) !important; font-family: inherit; font-weight: 800; border-radius: .65rem !important; }
   @media (max-width: 900px) {
       .page-content { padding: 1rem 1rem 2.25rem; }
       .topbar { padding: .85rem 1rem; }
       .topbar-title { font-size: 1.05rem; }
       .table-scroll-hint { display: none !important; }
       .table-wrap { overflow: visible !important; }
       .table-card .table-cards, .table-wrap table.table-cards { display: block; min-width: 0 !important; width: 100%; }
       .table-card .table-cards thead { display: none; }
       .table-card .table-cards tbody { display: grid; gap: .75rem; padding: .75rem; }
       {{-- Two fields per row instead of one-per-row — cuts card height roughly in half.
            The record's title column (.record-primary, used across every index table)
            spans the full width as a header, and the actions row (.actions-cell) spans
            full width at the bottom; every other field sits in a compact 2-column grid. --}}
       .table-card .table-cards tbody tr, .table-card .table-cards tbody tr:nth-child(even) { display: grid; grid-template-columns: 1fr 1fr; gap: .65rem .9rem; height: auto; margin: 0; padding: .85rem .9rem; background: #fff; border: 1px solid #dceae3; border-radius: .8rem; box-shadow: 0 3px 10px rgba(25,64,53,.04); }
       .table-card .table-cards tbody td { display: block; min-height: 0; padding: 0; border-bottom: 0; text-align: right; }
       .table-card .table-cards tbody td::before { content: attr(data-label); display: block; margin-bottom: .2rem; color: #658076 !important; font-size: .66rem; font-weight: 800; text-align: right; }
       .table-card .table-cards tbody td > * { text-align: right; }
       .table-card .table-cards tbody td.record-primary { grid-column: 1 / -1; padding-bottom: .6rem; margin-bottom: .1rem; border-bottom: 1px solid #edf2ef; }
       .table-card .table-cards tbody td.record-primary::before { display: none; }
       .table-card .table-cards tbody td.record-primary strong { font-size: .95rem; }
       .table-card .table-cards .empty-row { text-align: center; }
       .table-card .table-cards .empty-row td { display: block; grid-column: 1 / -1; text-align: center; }
       .table-card .table-cards .empty-row td::before { display: none; }
       .actions-cell { grid-column: 1 / -1; display: flex !important; justify-content: flex-start !important; margin-top: .2rem; padding-top: .6rem !important; border-top: 1px solid #edf2ef; }
       .actions-cell::before { display: none; }
       .detail-grid { grid-template-columns: 1fr; }
       .form-actions { justify-content: stretch; }
       .form-actions .search-field, .form-actions .btn-secondary { width: 100%; }
   }
   .link-view, .link-edit { color: var(--accent); }
   .link-delete { color: var(--danger); }
   .low-stock { color: var(--danger) !important; font-weight: 800; }
   .dashboard-shell { display: grid; gap: 1.25rem; }
   .dashboard-hero { display: flex; align-items: center; justify-content: space-between; gap: 1.5rem; padding: 1.7rem; background: linear-gradient(135deg, #12372e, #1d725d); border-radius: 1rem; color: #fff; box-shadow: 0 14px 32px rgba(18,55,46,.2); }
   .dashboard-hero h1 { margin: .2rem 0 .35rem; color: #fff; font-size: clamp(1.35rem, 3vw, 1.9rem); }
   .dashboard-hero p { margin: 0; color: #d9ebe3; }
   .dashboard-eyebrow { color: #bce2d3; font-size: .78rem; font-weight: 800; }
   .dashboard-hero .btn-secondary { background: #fff; border-color: #fff; }
   .stats-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; }
   .stat-card { padding: 1.15rem; border: 1px solid var(--line); border-radius: .9rem; background: var(--surface); box-shadow: 0 6px 20px rgba(25,64,53,.05); }
   .stat-card__label { color: var(--text-muted); font-size: .83rem; font-weight: 700; }
   .stat-card__value { display: block; margin-top: .45rem; color: var(--text-primary); font-size: 1.7rem; font-weight: 800; }
   .stat-card__icon { float: left; display: grid; place-items: center; width: 2.4rem; height: 2.4rem; border-radius: .7rem; background: var(--accent-soft); color: var(--accent); font-weight: 800; }
   .dashboard-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.25rem; }
   @media (max-width: 1023px) { .sidebar { background: #12372e; } .page-content { padding: 1.25rem 1.25rem 2.5rem; } .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
   @media (max-width: 640px) { .topbar { padding: .85rem 1rem; } .page-content { padding: 1rem 1rem 2.25rem; } .topbar-user { display: none; } .dashboard-hero { padding: 1.25rem; align-items: flex-start; flex-direction: column; } .stats-grid, .dashboard-grid { grid-template-columns: 1fr; } .page-toolbar, .search-row { align-items: stretch; flex-direction: column; } .page-toolbar > .btn-primary, .search-row > .btn-secondary { width: 100%; text-align: center; } table.table-cards, .table-wrap table.table-cards { min-width: 0; } }
   </style>
    @include('partials.design-system')
    @include('partials.responsive-polish')
    @include('partials.record-view-switcher')
    @stack('styles')
</head>

<body>
    <a href="#mainContent" class="skip-link">تجاوز إلى المحتوى الرئيسي</a>
    <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

    <div class="app-shell">
        <aside class="sidebar no-print" id="sidebar">
            <div class="sidebar-brand">
                <button type="button" class="sidebar-close" id="sidebarClose" aria-label="إغلاق القائمة">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
                <div class="brand-lockup">
                    <span class="brand-mark" aria-hidden="true">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3.5 20 8l-8 4.5L4 8l8-4.5ZM4 12l8 4.5 8-4.5M4 16l8 4.5 8-4.5"/></svg>
                    </span>
                    <span class="brand-copy">
                        <h1>منظومة عون</h1>
                        <small>إدارة وتوزيع المساعدات</small>
                    </span>
                </div>
                <div class="sidebar-user">
                    <span class="user-avatar" aria-hidden="true">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                    <span class="user-copy"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->roleLabel() }}</small></span>
                </div>
            </div>

            <nav class="sidebar-nav" aria-label="القائمة الرئيسية">
                @if(auth()->user()->hasPermission('dashboard.view'))
                <a href="{{ route('dashboard') }}"
                    class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>لوحة التحكم</span>
                </a>
                @endif
                @if (auth()->user()->hasPermission('warehouses.view'))
                    <a href="{{ route('warehouses.index') }}"
                        class="nav-link {{ request()->routeIs('warehouses.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span>المخازن</span>
                    </a>
                @endif
                @if (auth()->user()->hasPermission('inventories.view'))
                    <a href="{{ route('inventories.index') }}"
                        class="nav-link {{ request()->routeIs('inventories.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        <span>المخزون</span>
                    </a>
                @endif
                @if (auth()->user()->hasPermission('inventory_batches.view'))
                    <a href="{{ route('inventory-batches.index') }}"
                        class="nav-link {{ request()->routeIs('inventory-batches.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M6 4h12a1 1 0 011 1v14a1 1 0 01-1 1H6a1 1 0 01-1-1V5a1 1 0 011-1zm3 8h6m-6 4h4"/></svg>
                        <span>دفعات المخزون</span>
                    </a>
                @endif
                @if (auth()->user()->hasPermission('stock_counts.view'))
                    <a href="{{ route('stock-counts.index') }}"
                        class="nav-link {{ request()->routeIs('stock-counts.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5h6m-7 3h8M7 3h10a2 2 0 012 2v16H5V5a2 2 0 012-2zm2 10 2 2 4-4"/></svg>
                        <span>جرد المخزون</span>
                    </a>
                @endif
                @if (auth()->user()->hasPermission('stock_transfers.view'))
                    <a href="{{ route('stock-transfers.index') }}"
                        class="nav-link {{ request()->routeIs('stock-transfers.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h13m0 0-3-3m3 3-3 3M17 17H4m0 0 3 3m-3-3 3-3"/></svg>
                        <span>نقل المخزون</span>
                    </a>
                @endif
                @if (auth()->user()->hasPermission('alerts.view'))
                    <a href="{{ route('alerts.index') }}"
                        class="nav-link {{ request()->routeIs('alerts.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span>مركز التنبيهات</span>
                        @if($navigationAlertCount > 0)<b class="nav-count-badge">{{ $navigationAlertCount > 99 ? '99+' : $navigationAlertCount }}</b>@endif
                    </a>
                @endif
                @if (auth()->user()->hasPermission('families.view'))
                <a href="{{ route('families.index') }}"
                    class="nav-link {{ request()->routeIs('families.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>العائلات</span>
                </a>
                @endif
                @if (auth()->user()->hasPermission('organizations.view'))
                    <a href="{{ route('organizations.index') }}"
                        class="nav-link {{ request()->routeIs('organizations.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h8m-8 4h5m-7 5h12a2 2 0 002-2V7l-5-4H6a2 2 0 00-2 2v14a2 2 0 002 2zm9-18v4h5"/></svg>
                        <span>الجهات الداعمة</span>
                    </a>
                @endif
                @if (auth()->user()->hasPermission('campaigns.view'))
                    <a href="{{ route('campaigns.index') }}"
                        class="nav-link {{ request()->routeIs('campaigns.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19h16M5 16V8l7-4 7 4v8M8 11h8M9 16v-5m6 5v-5"/></svg>
                        <span>الحملات والمشاريع</span>
                    </a>
                @endif
                @if (auth()->user()->hasPermission('donations.view'))
                    <a href="{{ route('donations.index') }}"
                        class="nav-link {{ request()->routeIs('donations.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12v8H4v-8m16-5H4a1 1 0 00-1 1v3h18V8a1 1 0 00-1-1zM12 7v13M12 7c-1.5 0-4-1-4-3 0-1 .8-2 2-2 1.6 0 2 2.5 2 5zm0 0c1.5 0 4-1 4-3 0-1-.8-2-2-2-1.6 0-2 2.5-2 5z"/></svg>
                        <span>التبرعات</span>
                    </a>
                @endif
                @if (auth()->user()->hasPermission('distributions.view'))
                <a href="{{ route('distributions.index') }}"
                    class="nav-link {{ request()->routeIs('distributions.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    <span>التوزيعات</span>
                </a>
                @endif
                @if (auth()->user()->hasPermission('reports.view'))
                <a href="{{ route('reports.index') }}"
                    class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>التقارير</span>
                </a>
                @endif
                @if (auth()->user()->hasPermission('activity.view'))
                    <a href="{{ route('activity.index') }}" class="nav-link {{ request()->routeIs('activity.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>سجل النشاط</span>
                    </a>
                @endif
                @if (auth()->user()->hasPermission('users.view'))
                    <a href="{{ route('users.index') }}"
                        class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <span>المستخدمون</span>
                    </a>
                @endif
                @if (auth()->user()->hasPermission('backups.view'))
                    <a href="{{ route('backups.index') }}" class="nav-link {{ request()->routeIs('backups.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7c0 1.66 3.58 3 8 3s8-1.34 8-3-3.58-3-8-3-8 1.34-8 3zm0 0v5c0 1.66 3.58 3 8 3s8-1.34 8-3V7m-16 5v5c0 1.66 3.58 3 8 3s8-1.34 8-3v-5"/></svg>
                        <span>النسخ الاحتياطي</span>
                    </a>
                @endif

            </nav>

            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout-sidebar">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        تسجيل الخروج
                    </button>
                </form>
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar no-print">
                <button type="button" class="menu-toggle" id="menuToggle" aria-label="فتح القائمة" aria-controls="sidebar" aria-expanded="false">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div class="topbar-heading">
                    <span>مساحة العمل</span>
                    <h2 class="topbar-title">@yield('title')</h2>
                </div>
                <div class="topbar-actions">
                    <button type="button" class="theme-toggle no-print" id="themeToggle" data-tooltip="تبديل الوضع الداكن" aria-label="تفعيل الوضع الداكن">
                        <span class="theme-toggle__moon">@include('partials.icon', ['name' => 'moon'])</span>
                        <span class="theme-toggle__sun">@include('partials.icon', ['name' => 'sun'])</span>
                    </button>
                    <span class="topbar-date">{{ now()->locale('ar')->translatedFormat('j F Y') }}</span>
                    <div class="topbar-profile">
                        <span class="topbar-avatar" aria-hidden="true">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                        <div class="topbar-user">
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ auth()->user()->roleLabel() }}</span>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="no-print">
                        @csrf
                        <button type="submit" class="btn-logout-top" title="تسجيل الخروج">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span class="logout-text">خروج</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="page-content" id="mainContent" tabindex="-1">
                @if (session('success') || session('error') || $errors->any())
                    <div class="toast-region no-print" aria-live="polite" aria-atomic="true">
                        @if (session('success'))
                            <div class="app-toast app-toast--success" role="status" data-toast data-timeout="5000">
                                <span class="app-toast__signal" aria-hidden="true">✓</span>
                                <div class="app-toast__content">
                                    <strong>تمت العملية بنجاح</strong>
                                    <p>{{ session('success') }}</p>
                                    @if (session('success_actions'))
                                        <div class="app-toast__actions">
                                            @foreach (session('success_actions') as $action)
                                                <a href="{{ $action['url'] }}">{{ $action['label'] }}</a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                <button type="button" class="app-toast__close" data-toast-close aria-label="إغلاق الإشعار">@include('partials.icon', ['name' => 'close'])</button>
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="app-toast app-toast--error" role="alert" data-toast data-timeout="8000">
                                <span class="app-toast__signal" aria-hidden="true">!</span>
                                <div><strong>تعذّر إتمام العملية</strong><p>{{ session('error') }}</p></div>
                                <button type="button" class="app-toast__close" data-toast-close aria-label="إغلاق الإشعار">@include('partials.icon', ['name' => 'close'])</button>
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="app-toast app-toast--error" role="alert" data-toast data-timeout="0">
                                <span class="app-toast__signal" aria-hidden="true">!</span>
                                <div><strong>يرجى مراجعة البيانات</strong><ul class="error-list">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                                <button type="button" class="app-toast__close" data-toast-close aria-label="إغلاق الإشعار">@include('partials.icon', ['name' => 'close'])</button>
                            </div>
                        @endif
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <nav class="mobile-dock no-print" aria-label="تنقل سريع">
        @if(auth()->user()->hasPermission('dashboard.view'))
        <a href="{{ route('dashboard') }}" class="mobile-dock__item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 11.5 12 4l9 7.5M5.5 10v10h13V10M9.5 20v-6h5v6"/></svg><span>الرئيسية</span>
        </a>
        @endif
        @if(auth()->user()->hasPermission('families.view'))
        <a href="{{ route('families.index') }}" class="mobile-dock__item {{ request()->routeIs('families.*') ? 'is-active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 20v-1.5a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4V20m7-9a4 4 0 1 0 0-8 4 4 0 0 0 0 8m13 9v-1.5a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg><span>العائلات</span>
        </a>
        @endif
        @if(auth()->user()->hasPermission('distributions.create'))
        <a href="{{ route('distributions.create') }}" class="mobile-dock__create {{ request()->routeIs('distributions.create') ? 'is-active' : '' }}" aria-label="توزيع جديد">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.3" d="M12 5v14M5 12h14"/></svg><span>توزيع</span>
        </a>
        @endif
        @if(auth()->user()->hasPermission('reports.view'))
        <a href="{{ route('reports.index') }}" class="mobile-dock__item {{ request()->routeIs('reports.*') ? 'is-active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 20V10m7 10V4m7 16v-7"/></svg><span>التقارير</span>
        </a>
        @endif
        <button type="button" class="mobile-dock__item" id="mobileDockMenu" aria-label="فتح كل الأقسام" aria-controls="sidebar" aria-expanded="false">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/></svg><span>المزيد</span>
        </button>
    </nav>

    <dialog class="confirm-dialog" id="confirmDialog" aria-labelledby="confirmDialogTitle" aria-modal="true">
        <form method="dialog" class="confirm-dialog__card">
            <div class="confirm-dialog__icon" aria-hidden="true">!</div>
            <h2 id="confirmDialogTitle">تأكيد العملية</h2>
            <p id="confirmDialogMessage">هل تريد المتابعة؟</p>
            <div class="confirm-dialog__actions">
                <button type="submit" class="btn-secondary" value="cancel">إلغاء</button>
                <button type="button" id="confirmDialogSubmit" class="btn-danger">تأكيد</button>
            </div>
        </form>
    </dialog>

    <script>
        (function() {
            var sidebar = document.getElementById('sidebar');
            var backdrop = document.getElementById('sidebarBackdrop');
            var toggle = document.getElementById('menuToggle');
            var sidebarClose = document.getElementById('sidebarClose');
            var mobileDockMenu = document.getElementById('mobileDockMenu');
            var lastFocusedElement = null;
            var menuScrollY = 0;
            var pendingForm = null;
            var confirmDialog = document.getElementById('confirmDialog');
            var confirmDialogMessage = document.getElementById('confirmDialogMessage');
            var confirmDialogSubmit = document.getElementById('confirmDialogSubmit');
            var themeToggle = document.getElementById('themeToggle');

            function applyTheme(theme) {
                document.documentElement.dataset.theme = theme;
                var dark = theme === 'dark';
                if (themeToggle) {
                    themeToggle.setAttribute('aria-label', dark ? 'تفعيل الوضع الفاتح' : 'تفعيل الوضع الداكن');
                    themeToggle.setAttribute('data-tooltip', dark ? 'تفعيل الوضع الفاتح' : 'تفعيل الوضع الداكن');
                    themeToggle.setAttribute('aria-pressed', dark ? 'true' : 'false');
                }
                var themeColor = document.querySelector('meta[name="theme-color"]');
                if (themeColor) themeColor.setAttribute('content', dark ? '#071f1a' : '#0b3b32');
            }

            applyTheme(document.documentElement.dataset.theme || 'light');
            themeToggle && themeToggle.addEventListener('click', function() {
                var nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
                try { localStorage.setItem('aid-theme', nextTheme); } catch (error) { /* storage can be disabled */ }
                applyTheme(nextTheme);
            });

            document.querySelectorAll('[data-toast]').forEach(function(toast) {
                function dismissToast() {
                    toast.classList.remove('is-visible');
                    window.setTimeout(function() { toast.remove(); }, 220);
                }
                var closeButton = toast.querySelector('[data-toast-close]');
                closeButton && closeButton.addEventListener('click', dismissToast);
                window.requestAnimationFrame(function() { toast.classList.add('is-visible'); });
                var timeout = Number(toast.dataset.timeout || 0);
                if (timeout > 0) window.setTimeout(dismissToast, timeout);
            });

            document.querySelectorAll('[data-export-link]').forEach(function(link) {
                link.addEventListener('click', function(event) {
                    if (event.defaultPrevented || event.button > 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
                    link.classList.add('is-loading');
                    link.setAttribute('aria-busy', 'true');
                    window.setTimeout(function() {
                        link.classList.remove('is-loading');
                        link.removeAttribute('aria-busy');
                    }, 3500);
                });
            });

            function openMenu() {
                if (!sidebar || !backdrop) return;
                if (sidebar.classList.contains('is-open')) return;
                lastFocusedElement = document.activeElement;
                menuScrollY = window.scrollY || document.documentElement.scrollTop || 0;
                sidebar.classList.add('is-open');
                backdrop.classList.add('is-visible');
                document.body.style.position = 'fixed';
                document.body.style.top = '-' + menuScrollY + 'px';
                document.body.style.right = '0';
                document.body.style.left = '0';
                document.body.style.width = '100%';
                document.body.style.overflow = 'hidden';
                toggle && toggle.setAttribute('aria-expanded', 'true');
                mobileDockMenu && mobileDockMenu.setAttribute('aria-expanded', 'true');
                window.setTimeout(function() { sidebarClose && sidebarClose.focus(); }, 50);
            }

            function closeMenu() {
                if (!sidebar || !backdrop) return;
                var wasOpen = sidebar.classList.contains('is-open');
                sidebar.classList.remove('is-open');
                backdrop.classList.remove('is-visible');
                document.body.style.position = '';
                document.body.style.top = '';
                document.body.style.right = '';
                document.body.style.left = '';
                document.body.style.width = '';
                document.body.style.overflow = '';
                if (wasOpen) {
                    window.scrollTo({ top: menuScrollY, behavior: 'instant' });
                }
                toggle && toggle.setAttribute('aria-expanded', 'false');
                mobileDockMenu && mobileDockMenu.setAttribute('aria-expanded', 'false');
                if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
                    lastFocusedElement.focus();
                }
                lastFocusedElement = null;
            }

            if (toggle) {
                toggle.addEventListener('click', function(event) {
                    event.preventDefault();
                    if (!sidebar) return;
                    sidebar.classList.contains('is-open') ? closeMenu() : openMenu();
                });
            }

            sidebarClose && sidebarClose.addEventListener('click', closeMenu);
            mobileDockMenu && mobileDockMenu.addEventListener('click', openMenu);

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape' && sidebar && sidebar.classList.contains('is-open')) {
                    closeMenu();
                    toggle && toggle.focus();
                }
            });

            if (document.querySelectorAll) {
                document.querySelectorAll('form[data-confirm]').forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        if (!form.dataset.confirm || form.dataset.confirmed === 'true') {
                            return;
                        }
                        event.preventDefault();
                        pendingForm = form;
                        if (confirmDialog && typeof confirmDialog.showModal === 'function') {
                            confirmDialogMessage.textContent = form.dataset.confirm;
                            confirmDialog.showModal();
                        } else if (window.confirm(form.dataset.confirm)) {
                            form.dataset.confirmed = 'true';
                            form.requestSubmit();
                        }
                    });
                });
            }

            if (confirmDialogSubmit) {
                confirmDialogSubmit.addEventListener('click', function() {
                    if (pendingForm) {
                        pendingForm.dataset.confirmed = 'true';
                        pendingForm.classList.add('is-submitting');
                        pendingForm.setAttribute('aria-busy', 'true');
                        confirmDialog.close();
                        pendingForm.requestSubmit();
                    }
                });
            }

            if (confirmDialog) {
                confirmDialog.addEventListener('close', function() {
                    pendingForm = null;
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', closeMenu);
            }

            if (sidebar) {
                sidebar.querySelectorAll('.nav-link').forEach(function(link) {
                    link.addEventListener('click', function() {
                        if (window.innerWidth < 1280) closeMenu();
                    });
                });
            }

            window.addEventListener('resize', function() {
                if (window.innerWidth >= 1280) closeMenu();
            });

            /* Keep native dates consistently readable in English inside the Arabic UI. */
            document.querySelectorAll('input[type="date"]').forEach(function(field) {
                field.dataset.nativeDate = 'true';
                field.setAttribute('lang', 'en-CA');
                field.setAttribute('dir', 'ltr');

                function showDatePlaceholder() {
                    if (field.value) return;
                    field.type = 'text';
                    field.placeholder = 'YYYY-MM-DD';
                    field.inputMode = 'none';
                    field.setAttribute('dir', 'ltr');
                }

                function activateDatePicker() {
                    if (field.type !== 'date') {
                        field.type = 'date';
                        field.removeAttribute('placeholder');
                        field.removeAttribute('inputmode');
                        field.setAttribute('dir', 'ltr');
                    }
                    window.setTimeout(function() {
                        if (typeof field.showPicker === 'function') {
                            try { field.showPicker(); } catch (error) { /* focus already opens it */ }
                        }
                    }, 0);
                }

                if (!field.value) showDatePlaceholder();
                field.addEventListener('focus', activateDatePicker);
                field.addEventListener('click', activateDatePicker);
                field.addEventListener('blur', showDatePlaceholder);
            });

            document.querySelectorAll('form').forEach(function(form) {
                // A `method="dialog"` form (the confirm dialog's cancel/confirm buttons)
                // just closes the <dialog> locally — it never hits the network — so it
                // should never get the network-submission loading spinner treatment below.
                if (form.getAttribute('method') === 'dialog') return;

                form.addEventListener('submit', function(event) {
                    if (event.defaultPrevented || !form.checkValidity() || form.classList.contains('is-submitting')) {
                        return;
                    }

                    form.classList.add('is-submitting');
                    form.setAttribute('aria-busy', 'true');
                    form.querySelectorAll('button[type="submit"]').forEach(function(button) {
                        button.setAttribute('aria-disabled', 'true');
                    });
                });

                form.querySelectorAll('input, select, textarea').forEach(function(field) {
                    field.addEventListener('invalid', function() {
                        field.classList.add('field-error');
                    });
                    field.addEventListener('input', function() {
                        field.classList.remove('field-error');
                    });
                    field.addEventListener('change', function() {
                        field.classList.remove('field-error');
                    });
                });
            });

            window.addEventListener('pageshow', function() {
                document.querySelectorAll('form.is-submitting').forEach(function(form) {
                    form.classList.remove('is-submitting');
                    form.removeAttribute('aria-busy');
                    form.querySelectorAll('button[type="submit"]').forEach(function(button) {
                        button.removeAttribute('aria-disabled');
                    });
                });
            });
        })();
    </script>

    {{-- Replaces every native <select> popup (unstyleable cross-browser) with a custom
         dropdown matching the design system. The original <select> stays in the DOM —
         visually hidden but still focusable and validated — so `name`, `required`, and any
         `change` listeners elsewhere keep working untouched. Runs on page load and again for
         any <select> added later (e.g. dynamically inserted donation/transfer item rows). --}}
    <script>
        (function() {
            function buildSelect(select) {
                if (select.dataset.aidEnhanced || select.multiple) return;
                select.dataset.aidEnhanced = '1';

                // A handful of forms use `<label>النص <select>...</select></label>` —
                // label text and the field as flex-row siblings. Once this select becomes
                // a wide custom trigger, it can end up squeezing that label text down to a
                // sliver depending on which of several competing (and hard to individually
                // untangle) stylesheet rules happens to win for that label's `display`.
                // Setting it inline here is the one fix that's guaranteed to win regardless.
                if (select.parentElement && select.parentElement.tagName === 'LABEL') {
                    // A plain inline-style assignment loses to a stylesheet rule that
                    // itself uses `!important` (which at least one competing rule here
                    // does) — matching that with setProperty(..., 'important') is what
                    // actually wins regardless of which stylesheet rule the label matches.
                    select.parentElement.style.setProperty('display', 'grid', 'important');
                }

                var wrap = document.createElement('div');
                wrap.className = 'aid-select ' + select.className;
                select.parentNode.insertBefore(wrap, select);
                select.className = 'aid-select__native';
                select.tabIndex = -1;
                wrap.appendChild(select);

                var trigger = document.createElement('button');
                trigger.type = 'button';
                trigger.className = 'aid-select__trigger';
                trigger.setAttribute('aria-haspopup', 'listbox');
                trigger.setAttribute('aria-expanded', 'false');

                var label = document.createElement('span');
                label.className = 'aid-select__label';
                var chevron = document.createElement('span');
                chevron.className = 'aid-select__chevron';
                chevron.setAttribute('aria-hidden', 'true');
                chevron.textContent = '▾';
                trigger.appendChild(label);
                trigger.appendChild(chevron);
                wrap.appendChild(trigger);

                // Appended to <body> (not `wrap`) and positioned with `fixed` coordinates
                // computed from the trigger's own rect — a card/table wrapper with
                // `overflow: hidden` (common for rounded corners) would otherwise clip an
                // absolutely-positioned panel to the card's own bounds.
                var panel = document.createElement('div');
                panel.className = 'aid-select__panel';
                panel.setAttribute('role', 'listbox');
                document.body.appendChild(panel);

                // Opt-in per select via `data-searchable="true"` — meant for long option
                // lists (hundreds of items/families) where scrolling to find one by hand
                // isn't practical. The search box is created once and lives above the
                // rows; only the rows list is rebuilt per keystroke, so the box (and the
                // user's cursor position in it) never gets torn down mid-typing.
                var searchable = select.dataset.searchable === 'true';
                var searchInput = null;
                var searchTerm = '';
                var rowsList = panel;
                if (searchable) {
                    var searchWrap = document.createElement('div');
                    searchWrap.className = 'aid-select__search';
                    searchInput = document.createElement('input');
                    searchInput.type = 'text';
                    searchInput.className = 'aid-select__search-input';
                    searchInput.placeholder = 'بحث...';
                    searchInput.setAttribute('aria-label', 'بحث بالقائمة');
                    searchWrap.appendChild(searchInput);
                    panel.appendChild(searchWrap);
                    rowsList = document.createElement('div');
                    rowsList.className = 'aid-select__rows';
                    rowsList.setAttribute('role', 'listbox');
                    panel.appendChild(rowsList);
                    searchInput.addEventListener('input', function() {
                        searchTerm = searchInput.value;
                        renderRows();
                    });
                    searchInput.addEventListener('click', function(event) { event.stopPropagation(); });
                }

                function positionPanel() {
                    var rect = trigger.getBoundingClientRect();
                    var panelHeight = panel.offsetHeight;
                    var spaceBelow = window.innerHeight - rect.bottom;
                    var openUpward = spaceBelow < panelHeight + 12 && rect.top > spaceBelow;
                    panel.style.left = rect.left + 'px';
                    panel.style.width = rect.width + 'px';
                    if (openUpward) {
                        panel.style.top = 'auto';
                        panel.style.bottom = (window.innerHeight - rect.top + 4) + 'px';
                    } else {
                        panel.style.bottom = 'auto';
                        panel.style.top = (rect.bottom + 4) + 'px';
                    }
                }

                var activeRow = null;

                function setActive(row) {
                    if (activeRow) activeRow.classList.remove('is-active');
                    activeRow = row || null;
                    if (activeRow) {
                        activeRow.classList.add('is-active');
                        activeRow.scrollIntoView({ block: 'nearest' });
                    }
                }

                function renderRows() {
                    rowsList.innerHTML = '';
                    activeRow = null;
                    // A page script (e.g. filtering item choices by the chosen warehouse)
                    // marks options `hidden` to pull them from the list entirely, or
                    // `disabled` to keep them listed but unselectable — match that here
                    // instead of always listing every raw <option>, or the custom panel
                    // would offer choices the native select was deliberately hiding.
                    var term = searchTerm.trim().toLowerCase();
                    var options = Array.prototype.filter.call(select.querySelectorAll('option'), function(option) {
                        if (option.hidden) return false;
                        if (term && option.textContent.toLowerCase().indexOf(term) === -1) return false;
                        return true;
                    });
                    if (!options.length) {
                        var empty = document.createElement('div');
                        empty.className = 'aid-select__empty';
                        empty.textContent = term ? 'لا توجد نتائج مطابقة' : 'لا توجد خيارات';
                        rowsList.appendChild(empty);
                        return;
                    }
                    options.forEach(function(option) {
                        var isSelected = option.value === select.value;
                        var isDisabled = option.disabled;
                        var row = document.createElement('div');
                        row.className = 'aid-select__option'
                            + (isSelected ? ' is-selected' : '')
                            + (isDisabled ? ' is-disabled' : '');
                        row.setAttribute('role', 'option');
                        row.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                        if (isDisabled) row.setAttribute('aria-disabled', 'true');

                        var text = document.createElement('span');
                        text.textContent = option.textContent;
                        var check = document.createElement('span');
                        check.className = 'aid-select__option-check';
                        check.setAttribute('aria-hidden', 'true');
                        check.textContent = '✓';
                        row.appendChild(text);
                        row.appendChild(check);

                        if (!isDisabled) {
                            row.addEventListener('mouseenter', function() { setActive(row); });
                            row.addEventListener('click', function() {
                                if (select.value !== option.value) {
                                    select.value = option.value;
                                    select.dispatchEvent(new Event('change', { bubbles: true }));
                                }
                                close();
                                trigger.focus();
                            });
                        }
                        rowsList.appendChild(row);
                        if (isSelected) setActive(row);
                    });
                }

                function renderPanel() {
                    if (searchable) {
                        searchTerm = '';
                        if (searchInput) searchInput.value = '';
                    }
                    renderRows();
                }

                function syncLabel() {
                    var selected = select.options[select.selectedIndex];
                    label.textContent = selected ? selected.textContent.trim() : '';
                    trigger.classList.toggle('is-placeholder', !select.value);
                }

                // Other page scripts sometimes set `select.value = ...` directly (e.g.
                // resetting an item row) without touching any <option> attribute and
                // without dispatching `change` — the MutationObserver above wouldn't
                // notice, leaving the trigger showing a stale selection. Intercepting the
                // property itself catches every case, no matter which script does it.
                var nativeValueDescriptor = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
                if (nativeValueDescriptor && nativeValueDescriptor.configurable) {
                    Object.defineProperty(select, 'value', {
                        configurable: true,
                        get: function() { return nativeValueDescriptor.get.call(select); },
                        set: function(newValue) {
                            nativeValueDescriptor.set.call(select, newValue);
                            syncLabel();
                            if (wrap.classList.contains('is-open')) renderRows();
                        },
                    });
                }

                function onDocClick(event) {
                    if (!wrap.contains(event.target) && !panel.contains(event.target)) close();
                }

                // The panel lives in <body>, so an ancestor scrolling (a table wrapper, a
                // filter card) wouldn't move it with the trigger — closing on scroll avoids
                // a panel that's drifted away from the field it belongs to.
                function onScroll(event) {
                    if (event.target === panel || panel.contains(event.target)) return;
                    close();
                }

                function open() {
                    if (select.disabled || wrap.classList.contains('is-open')) return;
                    renderPanel();
                    wrap.classList.add('is-open');
                    panel.classList.add('is-open');
                    trigger.setAttribute('aria-expanded', 'true');
                    positionPanel();
                    document.addEventListener('click', onDocClick, true);
                    document.addEventListener('scroll', onScroll, true);
                    window.addEventListener('resize', positionPanel);
                    if (searchable && searchInput) window.setTimeout(function() { searchInput.focus(); }, 0);
                }

                function close() {
                    if (!wrap.classList.contains('is-open')) return;
                    wrap.classList.remove('is-open');
                    panel.classList.remove('is-open');
                    trigger.setAttribute('aria-expanded', 'false');
                    document.removeEventListener('click', onDocClick, true);
                    document.removeEventListener('scroll', onScroll, true);
                    window.removeEventListener('resize', positionPanel);
                }

                trigger.addEventListener('click', function() {
                    wrap.classList.contains('is-open') ? close() : open();
                });

                // Shared by the trigger and (when searchable) the search input, so arrow
                // keys/Enter/Escape work the same way whichever element currently has focus
                // — typing to filter shouldn't cost you keyboard navigation of the results.
                function handleListKeydown(event) {
                    var rows;
                    if (event.key === 'Escape') { close(); trigger.focus(); return; }
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        if (!wrap.classList.contains('is-open')) { open(); return; }
                        if (activeRow) activeRow.dispatchEvent(new Event('click'));
                        return;
                    }
                    if (event.key === ' ' && event.target === trigger) {
                        event.preventDefault();
                        if (!wrap.classList.contains('is-open')) { open(); return; }
                        if (activeRow) activeRow.dispatchEvent(new Event('click'));
                        return;
                    }
                    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                        event.preventDefault();
                        if (!wrap.classList.contains('is-open')) { open(); return; }
                        rows = Array.prototype.slice.call(rowsList.querySelectorAll('.aid-select__option'));
                        if (!rows.length) return;
                        var index = activeRow ? rows.indexOf(activeRow) : -1;
                        index = event.key === 'ArrowDown' ? Math.min(index + 1, rows.length - 1) : Math.max(index - 1, 0);
                        setActive(rows[index]);
                    }
                }
                trigger.addEventListener('keydown', handleListKeydown);
                if (searchInput) searchInput.addEventListener('keydown', handleListKeydown);

                select.addEventListener('change', function() {
                    syncLabel();
                    if (wrap.classList.contains('is-open')) renderRows();
                });

                // Other page scripts sometimes change this select's value or its options'
                // availability directly (e.g. filtering the item list to the chosen
                // warehouse) without dispatching a `change` event, which would leave the
                // trigger label showing a stale selection. Watching the select's whole
                // subtree — not just its own [disabled] — catches those cases too.
                new MutationObserver(function() {
                    trigger.disabled = select.disabled;
                    wrap.classList.toggle('is-disabled', select.disabled);
                    syncLabel();
                    if (wrap.classList.contains('is-open')) renderRows();
                }).observe(select, {
                    attributes: true,
                    attributeFilter: ['disabled', 'selected', 'hidden'],
                    childList: true,
                    subtree: true,
                });

                syncLabel();
            }

            function enhanceAll(root) {
                root.querySelectorAll('select:not([multiple])').forEach(buildSelect);
            }

            enhanceAll(document);

            new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType !== 1) return;
                        if (node.matches && node.matches('select:not([multiple])')) buildSelect(node);
                        else if (node.querySelectorAll) enhanceAll(node);
                    });
                });
            }).observe(document.body, { childList: true, subtree: true });
        })();
    </script>
    @stack('scripts')
</body>

</html>
