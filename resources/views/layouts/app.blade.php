<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'لوحة التحكم') — نظام توزيع المساعدات</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Cairo', sans-serif;
            margin: 0;
            background: #f8fafc;
            color: #1e293b;
            min-height: 100vh;
        }
        .app-shell { display: flex; min-height: 100vh; }

        /* ——— الشريط الجانبي ——— */
        .sidebar {
            width: 15rem;
            background: #047857;
            color: #fff;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            z-index: 40;
            transition: transform 0.25s ease;
        }
        .sidebar-brand {
            padding: 1rem 1.1rem;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }
        .sidebar-brand h1 { font-size: 1rem; font-weight: 700; margin: 0; }
        .sidebar-user { font-size: 0.7rem; color: #a7f3d0; margin-top: 0.35rem; line-height: 1.4; }
        .sidebar-nav { flex: 1; padding: 0.65rem; overflow-y: auto; }
        .nav-link {
            display: block;
            padding: 0.55rem 0.85rem;
            margin-bottom: 0.2rem;
            border-radius: 0.5rem;
            font-size: 0.85rem;
            color: #d1fae5;
            text-decoration: none;
            transition: background 0.15s;
        }
        .nav-link:hover { background: rgba(255,255,255,.1); color: #fff; }
        .nav-link.active { background: rgba(255,255,255,.18); color: #fff; font-weight: 600; }
        .sidebar-footer {
            padding: 0.75rem;
            border-top: 1px solid rgba(255,255,255,.12);
        }
        .btn-logout-sidebar {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.55rem 0.75rem;
            font-family: inherit;
            font-size: 0.8rem;
            font-weight: 600;
            color: #fff;
            background: rgba(220, 38, 38, 0.85);
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 0.5rem;
            cursor: pointer;
            transition: background 0.15s;
        }
        .btn-logout-sidebar:hover { background: #dc2626; }
        .btn-logout-sidebar svg { width: 1rem; height: 1rem; flex-shrink: 0; }

        /* ——— المحتوى الرئيسي ——— */
        .main-area { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .topbar {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 30;
        }
        .menu-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 2.25rem;
            height: 2.25rem;
            padding: 0;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            background: #fff;
            cursor: pointer;
            color: #334155;
        }
        .menu-toggle svg { width: 1.25rem; height: 1.25rem; }
        .topbar-title {
            flex: 1;
            font-size: 1.05rem;
            font-weight: 700;
            margin: 0;
            min-width: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .topbar-user {
            display: none;
            font-size: 0.7rem;
            color: #64748b;
            text-align: left;
            line-height: 1.3;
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
            background: #dc2626;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            box-shadow: 0 1px 3px rgba(220,38,38,.35);
            transition: background 0.15s;
            flex-shrink: 0;
        }
        .btn-logout-top:hover { background: #b91c1c; }
        .btn-logout-top svg { width: 1rem; height: 1rem; }
        .page-content { flex: 1; padding: 1rem; }
        @media (min-width: 640px) { .page-content { padding: 1.25rem 1.5rem; } }

        .alert {
            margin-bottom: 1rem;
            padding: 0.65rem 0.85rem;
            border-radius: 0.5rem;
            font-size: 0.85rem;
        }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 35;
        }

        /* ——— جوال / تابلت ——— */
        @media (max-width: 1023px) {
            .menu-toggle { display: flex; }
            .topbar-user { display: block; }
            .sidebar {
                position: fixed;
                top: 0;
                right: 0;
                bottom: 0;
                transform: translateX(100%);
                box-shadow: -4px 0 24px rgba(0,0,0,.15);
            }
            .sidebar.is-open { transform: translateX(0); }
            .sidebar-backdrop.is-visible { display: block; }
            .btn-logout-top .logout-text { display: none; }
            .btn-logout-top { padding: 0.45rem 0.55rem; }
        }
        @media (min-width: 1024px) {
            .topbar-user { display: block; font-size: 0.75rem; }
        }

        @media print {
            .sidebar, .topbar, .no-print, .sidebar-backdrop { display: none !important; }
            .page-content { padding: 0; }
        }

        /* ——— جداول responsive ——— */
        .table-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,.05);
            overflow: hidden;
        }
        .table-scroll-hint {
            display: none;
            font-size: 0.65rem;
            color: #64748b;
            text-align: center;
            padding: 0.35rem 0.5rem;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .table-wrap table,
        .table-card > table {
            width: 100%;
            min-width: 36rem;
            border-collapse: collapse;
            font-size: 0.85rem;
        }
        .table-wrap th,
        .table-wrap td,
        .table-card th,
        .table-card td {
            padding: 0.65rem 1rem;
            text-align: right;
            white-space: nowrap;
        }
        .table-wrap thead th,
        .table-card thead th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 0.8rem;
        }
        .table-wrap tbody tr,
        .table-card tbody tr {
            border-top: 1px solid #f1f5f9;
        }
        .table-wrap tbody tr:hover,
        .table-card tbody tr:hover {
            background: #f8fafc;
        }
        .table-pager {
            padding: 0.65rem 1rem;
            border-top: 1px solid #f1f5f9;
        }
        .page-toolbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }
        .page-toolbar p { margin: 0; font-size: 0.85rem; color: #64748b; }
        .btn-primary {
            display: inline-block;
            padding: 0.45rem 1rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: #fff;
            background: #059669;
            border-radius: 0.5rem;
            text-decoration: none;
            white-space: nowrap;
        }
        .btn-primary:hover { background: #047857; }
        .link-action { font-size: 0.8rem; text-decoration: none; margin-left: 0.5rem; }
        .link-view { color: #2563eb; }
        .link-edit { color: #d97706; }
        .link-delete { color: #dc2626; background: none; border: none; cursor: pointer; font-family: inherit; font-size: 0.8rem; padding: 0; }

        @media (max-width: 767px) {
            .table-scroll-hint { display: block; }
            .table-wrap table.table-cards,
            .table-card > table.table-cards {
                min-width: 0;
            }
            table.table-cards thead { display: none; }
            table.table-cards tbody tr {
                display: block;
                margin: 0.5rem;
                padding: 0.25rem 0;
                border: 1px solid #e2e8f0;
                border-radius: 0.5rem;
                background: #fff;
            }
            table.table-cards tbody tr:hover { background: #f8fafc; }
            table.table-cards td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 0.5rem;
                padding: 0.45rem 0.65rem;
                white-space: normal;
                border-bottom: 1px solid #f1f5f9;
            }
            table.table-cards td:last-child { border-bottom: none; }
            table.table-cards td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #64748b;
                font-size: 0.72rem;
                flex-shrink: 0;
            }
            table.table-cards td.actions-cell {
                flex-wrap: wrap;
                justify-content: flex-start;
            }
            table.table-cards .empty-row td {
                display: block;
                text-align: center;
            }
            table.table-cards .empty-row td::before { display: none; }
            .page-toolbar { flex-direction: column; align-items: stretch; }
            .page-toolbar .btn-primary { text-align: center; }
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.65rem;
            margin-bottom: 1.25rem;
        }
        @media (min-width: 640px) { .stats-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (min-width: 1100px) { .stats-grid { grid-template-columns: repeat(6, 1fr); } }
        .stat-box {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 0.65rem;
            padding: 0.85rem;
            box-shadow: 0 1px 2px rgba(0,0,0,.04);
        }
        .stat-box p { margin: 0; font-size: 0.72rem; color: #64748b; }
        .stat-box strong { display: block; font-size: 1.35rem; margin-top: 0.25rem; }
        .dash-grid { display: grid; gap: 1rem; margin-bottom: 1rem; }
        @media (min-width: 1024px) { .dash-grid { grid-template-columns: 1fr 1fr; } }
        .panel-head {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .panel-head h3 { margin: 0; font-size: 0.9rem; font-weight: 600; }
    </style>
</head>
<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

    <div class="app-shell">
        <aside class="sidebar no-print" id="sidebar">
            <div class="sidebar-brand">
                <h1>توزيع المساعدات</h1>
                <div class="sidebar-user">
                    {{ auth()->user()->name }}<br>
                    <span>{{ auth()->user()->roleLabel() }}</span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">لوحة التحكم</a>
                @if (auth()->user()->canManageInventory())
                    <a href="{{ route('warehouses.index') }}" class="nav-link {{ request()->routeIs('warehouses.*') ? 'active' : '' }}">المخازن</a>
                    <a href="{{ route('inventories.index') }}" class="nav-link {{ request()->routeIs('inventories.*') ? 'active' : '' }}">المخزون</a>
                @endif
                <a href="{{ route('families.index') }}" class="nav-link {{ request()->routeIs('families.*') ? 'active' : '' }}">العائلات</a>
                <a href="{{ route('distributions.index') }}" class="nav-link {{ request()->routeIs('distributions.*') ? 'active' : '' }}">التوزيعات</a>
                <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">التقارير</a>
                @if (auth()->user()->isManager())
                    <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">المستخدمون</a>
                    <a href="{{ route('backup.download') }}" class="nav-link">نسخ احتياطي</a>
                @endif
            </nav>

            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout-sidebar">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        تسجيل الخروج
                    </button>
                </form>
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar no-print">
                <button type="button" class="menu-toggle" id="menuToggle" aria-label="فتح القائمة">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h2 class="topbar-title">@yield('title')</h2>
                <div class="topbar-user">
                    {{ auth()->user()->name }}<br>
                    {{ auth()->user()->roleLabel() }}
                </div>
                <form method="POST" action="{{ route('logout') }}" class="no-print">
                    @csrf
                    <button type="submit" class="btn-logout-top" title="تسجيل الخروج">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span class="logout-text">خروج</span>
                    </button>
                </form>
            </header>

            <div class="page-content">
                @if (session('success'))
                    <div class="alert alert-success no-print">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-error no-print">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-error no-print">
                        <ul style="margin:0;padding-right:1.1rem;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script>
        (function () {
            var sidebar = document.getElementById('sidebar');
            var backdrop = document.getElementById('sidebarBackdrop');
            var toggle = document.getElementById('menuToggle');

            function openMenu() {
                sidebar.classList.add('is-open');
                backdrop.classList.add('is-visible');
                document.body.style.overflow = 'hidden';
            }
            function closeMenu() {
                sidebar.classList.remove('is-open');
                backdrop.classList.remove('is-visible');
                document.body.style.overflow = '';
            }

            if (toggle) {
                toggle.addEventListener('click', function () {
                    sidebar.classList.contains('is-open') ? closeMenu() : openMenu();
                });
            }
            if (backdrop) backdrop.addEventListener('click', closeMenu);

            sidebar.querySelectorAll('.nav-link').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth < 1024) closeMenu();
                });
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024) closeMenu();
            });
        })();
    </script>
</body>
</html>
