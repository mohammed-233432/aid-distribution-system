<style>
    /* Final UI layer: one predictable visual and responsive system across the application. */
    :root {
        --page-bg: #f4f7f6;
        --surface: #ffffff;
        --surface-muted: #f7faf9;
        --surface-soft: #edf5f2;
        --line: #dbe6e1;
        --line-strong: #c6d8d0;
        --text-primary: #17372e;
        --text-secondary: #3e5e54;
        --text-muted: #6b8179;
        --accent: #0b8069;
        --accent-dark: #076451;
        --accent-strong: #064c3f;
        --accent-soft: #e0f3ed;
        --accent-softer: #f0f8f5;
        --danger: #b9382f;
        --danger-soft: #fff1ef;
        --warning: #a45d0a;
        --warning-soft: #fff6df;
        --info: #376b9a;
        --info-soft: #edf5fc;
        --radius-sm: .65rem;
        --radius-md: .9rem;
        --radius-lg: 1.2rem;
        --shadow-sm: 0 4px 14px rgba(19, 57, 46, .055);
        --shadow-md: 0 12px 32px rgba(19, 57, 46, .085);
        --shadow-lg: 0 20px 52px rgba(13, 54, 43, .13);
        --content-width: 1540px;
    }

    *, *::before, *::after { box-sizing: border-box; }
    html { background: var(--page-bg); scroll-padding-top: 6rem; }
    body {
        min-width: 0;
        min-height: 100dvh;
        background-color: #edf5f1;
        background:
            radial-gradient(circle at 7% 3%, rgba(78,191,158,.15), transparent 25rem),
            radial-gradient(circle at 94% 28%, rgba(63,133,156,.085), transparent 31rem),
            radial-gradient(circle at 48% 105%, rgba(236,189,110,.075), transparent 28rem),
            linear-gradient(135deg, #f8fbfa 0%, #edf5f1 48%, #f5faf7 100%);
        background-attachment: fixed;
        color: var(--text-primary);
        font-family: 'Cairo', 'Noto Sans Arabic', 'Segoe UI', Tahoma, Arial, sans-serif;
        font-size: .9375rem;
        line-height: 1.7;
        text-rendering: optimizeLegibility;
    }
    ::selection { background: #bfe7db; color: #0b3d32; }
    img, svg { max-width: 100%; }
    a { text-underline-offset: .18em; }
    button, input, select, textarea { font: inherit; }
    button, [role="button"], a { -webkit-tap-highlight-color: transparent; }
    :focus-visible { outline: 3px solid rgba(11,128,105,.28); outline-offset: 2px; }

    .skip-link {
        position: fixed;
        z-index: 999;
        top: .75rem;
        right: 50%;
        translate: 50% -200%;
        padding: .65rem 1rem;
        border-radius: .7rem;
        background: #fff;
        color: var(--accent-dark);
        font-weight: 900;
        box-shadow: var(--shadow-lg);
        transition: translate .18s ease;
    }
    .skip-link:focus { translate: 50% 0; }

    .app-shell { display: block; min-height: 100dvh; background: transparent; }
    .main-area {
        width: calc(100% - 16.25rem);
        min-width: 0;
        min-height: 100dvh;
        margin-inline-start: 16.25rem;
        background: transparent;
    }
    .page-content {
        width: min(100%, var(--content-width));
        max-width: var(--content-width);
        margin-inline: auto;
        padding: clamp(1rem, 2.3vw, 2rem);
        gap: clamp(1rem, 1.6vw, 1.4rem);
    }
    .page-content > * { min-width: 0; }

    /* Navigation and application chrome. */
    .sidebar {
        position: fixed;
        z-index: 60;
        inset-block: 0;
        inset-inline-start: 0;
        width: 16.25rem;
        height: 100dvh;
        overflow: hidden;
        background:
            radial-gradient(circle at 20% 0%, rgba(51,195,160,.12), transparent 16rem),
            linear-gradient(180deg, #103d34 0%, #0a2d27 55%, #08251f 100%);
        border: 0;
        box-shadow: -10px 0 34px rgba(4,31,25,.09);
        /* Do not animate the desktop rail when a resize crosses the breakpoint. */
        transition: none;
    }
    .sidebar-brand {
        position: relative;
        flex: 0 0 auto;
        padding: 1.15rem 1rem 1rem;
        border-bottom: 1px solid rgba(255,255,255,.09);
    }
    .brand-mark {
        width: 2.9rem;
        height: 2.9rem;
        border: 1px solid rgba(255,255,255,.14);
        background: linear-gradient(135deg, #35c9a7, #0b8069);
        box-shadow: 0 10px 25px rgba(0,0,0,.2);
    }
    .brand-copy h1 { color: #fff; font-size: 1.08rem; letter-spacing: 0; }
    .brand-copy small { color: #b5d2ca; }
    .sidebar-user {
        margin-top: .9rem;
        padding: .65rem;
        border-color: rgba(255,255,255,.1);
        border-radius: .75rem;
        background: rgba(255,255,255,.055);
    }
    .user-avatar { background: rgba(64,211,176,.15); color: #94ead5; }
    .sidebar-nav {
        padding: .75rem;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        scrollbar-color: rgba(255,255,255,.2) transparent;
    }
    .nav-link {
        min-height: 2.75rem;
        margin-bottom: .2rem;
        padding: .68rem .78rem;
        border: 1px solid transparent;
        border-radius: .72rem;
        color: #d6e7e2;
        font-size: .82rem;
        font-weight: 750;
    }
    .nav-link svg { width: 1.12rem; height: 1.12rem; color: #a9c8bf; }
    .nav-link:hover { transform: none; border-color: rgba(255,255,255,.07); background: rgba(255,255,255,.07); color: #fff; box-shadow: none; }
    .nav-link.active {
        border-color: rgba(255,255,255,.13);
        background: linear-gradient(135deg, #129479, #0a725e);
        color: #fff;
        box-shadow: 0 8px 20px rgba(0,0,0,.17);
    }
    .nav-link.active svg { color: #fff; stroke-width: 2.5; }
    .sidebar-footer { padding: .8rem; background: rgba(5,29,24,.62); border-color: rgba(255,255,255,.08); }
    .btn-logout-sidebar { min-height: 2.85rem; border-radius: .72rem; background: rgba(255,255,255,.07); box-shadow: none; }
    .btn-logout-sidebar:hover { transform: none; background: rgba(255,255,255,.12); box-shadow: none; }
    .sidebar-close {
        display: none;
        position: absolute;
        top: .75rem;
        left: .75rem;
        place-items: center;
        width: 2.5rem;
        height: 2.5rem;
        padding: 0;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: .7rem;
        background: rgba(255,255,255,.07);
        color: #fff;
        cursor: pointer;
    }
    .sidebar-close svg { width: 1.15rem; }

    .topbar {
        position: sticky;
        inset-block-start: 0;
        align-self: stretch;
        isolation: isolate;
        min-height: 4.85rem;
        padding: .8rem clamp(1rem, 2.3vw, 2rem);
        border-bottom: 1px solid rgba(205,222,214,.88);
        background: rgba(255,255,255,.9);
        color: var(--text-primary);
        box-shadow: 0 6px 24px rgba(18,54,44,.055);
        backdrop-filter: blur(18px) saturate(140%);
    }
    .topbar-heading { display: grid; flex: 1; min-width: 0; line-height: 1.25; }
    .topbar-heading > span { color: var(--text-muted); font-size: .64rem; font-weight: 800; }
    .topbar-title { color: var(--text-primary); font-size: 1.05rem; font-weight: 900; }
    .topbar-actions { flex-wrap: nowrap; gap: .7rem; }
    .topbar-date { background: var(--surface-muted); border-color: var(--line); color: var(--text-secondary); }
    .topbar-profile { display: flex; align-items: center; gap: .55rem; min-width: 0; }
    .topbar-avatar { display: grid; place-items: center; width: 2.35rem; height: 2.35rem; flex: 0 0 auto; border-radius: .7rem; background: var(--accent-soft); color: var(--accent); font-size: .78rem; font-weight: 900; }
    .topbar-user { align-items: flex-start; color: var(--text-muted); }
    .topbar-user strong { max-width: 10rem; overflow: hidden; color: var(--text-primary); font-size: .76rem; text-overflow: ellipsis; white-space: nowrap; }
    .topbar-user span { color: var(--text-muted); font-size: .64rem; }
    .btn-logout-top {
        display: inline-flex;
        border: 1px solid var(--line);
        background: var(--surface-muted);
        color: var(--accent-dark);
        box-shadow: none;
    }
    .btn-logout-top:hover,
    .btn-logout-top:focus-visible {
        border-color: #91c2af;
        background: var(--accent-soft);
        color: var(--accent-dark);
        box-shadow: 0 8px 18px rgba(18,54,44,.1);
    }
    .btn-logout-top svg { flex: 0 0 auto; }
    .menu-toggle { width: 2.65rem; height: 2.65rem; border-color: #bedbd0; border-radius: .75rem; background: var(--accent-soft); color: var(--accent); box-shadow: none; }
    .menu-toggle:hover { transform: none; background: #d4eee6; box-shadow: none; }
    .sidebar-backdrop { background: rgba(7,31,26,.52); backdrop-filter: blur(3px); }
    @keyframes backdropFadeIn { from { opacity: 0; } to { opacity: 1; } }
    .sidebar-backdrop.is-visible { animation: backdropFadeIn .2s ease; }
    .mobile-dock { display: none; }

    /* Shared content surfaces and hierarchy. */
    h1, h2, h3, h4 { text-wrap: balance; }
    .section-gap { margin-top: .15rem; }
    .page-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        min-height: 5rem;
        padding: 1rem 1.15rem;
        border: 1px solid var(--line);
        border-radius: var(--radius-lg);
        background: rgba(255,255,255,.88);
        box-shadow: var(--shadow-sm);
        backdrop-filter: blur(12px);
    }
    .page-toolbar > p, .page-toolbar p { margin: 0; color: var(--text-secondary) !important; font-size: .85rem; font-weight: 700; }
    .page-toolbar strong { color: var(--text-primary); }

    .table-card, .form-card, .dashboard-card, .detail-card, .stat-card {
        border-color: var(--line) !important;
        background: var(--surface) !important;
        color: var(--text-primary);
        box-shadow: var(--shadow-sm);
    }
    .table-card, .dashboard-card { border-radius: var(--radius-lg); }
    .table-card .panel-head, .dashboard-card .panel-head {
        min-height: 3.75rem;
        padding: .85rem 1.05rem;
        border-bottom: 1px solid var(--line);
        background: linear-gradient(135deg, #f7faf9, #edf5f2);
    }
    .panel-head { display: flex; align-items: center; justify-content: space-between; gap: .8rem; }
    .panel-head h3 { margin: 0; color: var(--text-primary) !important; font-size: .9rem !important; font-weight: 900 !important; }
    .panel-head .link-view {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 2.2rem;
        padding: .35rem .65rem;
        border: 1px solid #c9e1d7;
        border-radius: .58rem;
        background: #fff !important;
        color: var(--accent-dark) !important;
        font-size: .7rem;
        font-weight: 850;
        text-decoration: none;
    }
    .empty-state { margin: 0; padding: 1.4rem; color: var(--text-muted); text-align: center; }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
    }
    .stat-card {
        min-height: 7.8rem;
        padding: 1.15rem;
        border-radius: 1rem;
        box-shadow: var(--shadow-sm);
    }
    .stat-card::after { height: 2px; opacity: .6; }
    .stat-card__icon { width: 2.45rem; height: 2.45rem; border-radius: .72rem; background: var(--accent-soft); color: var(--accent); }
    .stat-card__label { color: var(--text-muted); font-size: .72rem; font-weight: 800; }
    .stat-card__value { margin-top: .45rem; color: var(--text-primary); font-size: clamp(1.35rem, 2.4vw, 1.8rem); font-weight: 900; }
    .stat-card--link { color: inherit; text-decoration: none; cursor: pointer; }
    .stat-card--link:focus-visible { border-color: var(--accent) !important; outline: 3px solid color-mix(in srgb, var(--accent) 22%, transparent); outline-offset: 3px; }
    .stat-card__link-hint {
        position: absolute;
        inset-inline-end: 1rem;
        inset-block-end: .85rem;
        display: grid;
        place-items: center;
        width: 1.65rem;
        height: 1.65rem;
        border-radius: 50%;
        background: var(--accent-soft);
        color: var(--accent-dark);
        font-size: .8rem;
        font-weight: 900;
        transition: transform .18s ease, background-color .18s ease, color .18s ease;
    }
    .stat-card--link:hover .stat-card__link-hint { transform: translateX(-3px); background: var(--accent); color: #fff; }

    .dashboard-shell {
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 0;
        gap: 1.15rem;
    }
    .dashboard-shell > .dashboard-hero { order: 1; }
    .dashboard-shell > .stats-grid { order: 2; }
    .dashboard-shell > .dashboard-alerts-card { order: 3; }
    .dashboard-shell > .alert { order: 4; }
    .dashboard-shell > .table-card:not(.recent-distributions-card) { order: 5; }
    .dashboard-shell > .dashboard-grid { order: 6; }
    .dashboard-shell > .recent-distributions-card { order: 7; }
    .dashboard-hero, .form-page-hero, .organization-hero, .donation-hero, .campaign-hero, .activity-hero {
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 1.25rem;
        background:
            radial-gradient(circle at 8% 15%, rgba(94,220,189,.2), transparent 18rem),
            linear-gradient(125deg, #113d34 0%, #0b8069 100%);
        box-shadow: 0 16px 38px rgba(12,78,63,.16);
    }
    .dashboard-hero { min-height: 10.25rem; padding: clamp(1.35rem, 3vw, 2.1rem); }
    .dashboard-last-updated { display: inline-flex; align-items: center; gap: .4rem; margin-top: .8rem; color: #d5eee7; font-size: .65rem; font-weight: 750; }
    .dashboard-last-updated i { width: .45rem; height: .45rem; border: 2px solid rgba(255,255,255,.72); border-radius: 50%; background: #65d7bb; box-shadow: 0 0 0 .22rem rgba(101,215,187,.13); }
    .dashboard-last-updated time { color: #fff; font-weight: 850; }
    .dashboard-hero__actions { display: flex; align-items: center; gap: .65rem; flex-wrap: wrap; }
    .dashboard-hero__link { display: inline-flex; align-items: center; justify-content: center; min-height: 2.8rem; padding: .62rem .9rem; border: 1px solid rgba(255,255,255,.35); border-radius: .68rem; color: #fff; font-size: .78rem; font-weight: 850; text-decoration: none; }
    .dashboard-hero__link:hover { background: rgba(255,255,255,.1); }
    .dashboard-hero p, .form-page-hero p, .donation-hero p, .campaign-hero p, .activity-hero p { color: #dbf1ea !important; }
    .dashboard-hero .btn-secondary, .organization-hero .btn-secondary, .donation-hero .btn-secondary, .campaign-hero .btn-secondary { border-color: rgba(255,255,255,.9); background: #fff; }
    .dashboard-grid, .detail-grid { gap: 1rem; }

    /* Buttons, filters and form controls. */
    .btn-primary, .btn-secondary, .btn-danger, .link-action, .distribution-action {
        min-height: 2.8rem;
        padding: .62rem .9rem;
        border-radius: .68rem;
        font-size: .78rem;
        font-weight: 850;
        line-height: 1.25;
        text-decoration: none;
    }
    .btn-primary { border: 1px solid var(--accent); background: linear-gradient(135deg, #0d8b72, var(--accent)); color: #fff; box-shadow: 0 7px 16px rgba(11,128,105,.16); }
    .btn-primary:hover { background: var(--accent-dark); box-shadow: 0 9px 20px rgba(11,128,105,.2); }
    .btn-secondary { border-color: #bcd8cc; background: #fff; color: var(--accent-dark); }
    .btn-secondary:hover { border-color: #91c2af; background: var(--accent-softer); }
    .btn-danger { border: 1px solid #dfaaa5; background: var(--danger-soft); color: var(--danger); }

    .search-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 12.5rem), 1fr));
        align-items: end;
        gap: .75rem;
        width: 100%;
        padding: 1rem;
        border: 1px solid var(--line);
        border-radius: var(--radius-lg);
        background: rgba(255,255,255,.88);
        box-shadow: var(--shadow-sm);
    }
    .page-toolbar .search-row { padding: 0; border: 0; background: transparent; box-shadow: none; }
    .search-field { display: grid; gap: .4rem; min-width: 0; width: 100%; }
    .search-field label, .professional-form label, .form-card label {
        margin: 0 !important;
        color: var(--text-secondary) !important;
        font-size: .72rem;
        font-weight: 850 !important;
    }
    input, select, textarea, .search-field input, .search-field select {
        width: 100%;
        max-width: 100%;
        min-height: 3rem;
        padding: .65rem .8rem;
        border: 1px solid var(--line-strong) !important;
        border-radius: .7rem !important;
        background: #fff !important;
        color: var(--text-primary) !important;
        outline: none;
    }
    textarea { resize: vertical; line-height: 1.75; }
    input::placeholder, textarea::placeholder { color: #8da099 !important; opacity: 1; }
    input:hover, select:hover, textarea:hover { border-color: #9fbfb2 !important; }
    input:focus, select:focus, textarea:focus {
        border-color: var(--accent) !important;
        box-shadow: 0 0 0 3px rgba(11,128,105,.11) !important;
    }
    input[type="date"] { direction: ltr; text-align: right; unicode-bidi: isolate; }
    input[type="checkbox"], input[type="radio"] { width: 1.1rem; min-height: 1.1rem; accent-color: var(--accent); }
    select[multiple] { min-height: 10rem; }

    .entity-form-page { width: min(100%, 1240px); gap: 1rem; }
    .form-page-hero { min-height: 9rem; padding: 1.35rem 1.5rem; }
    .form-workspace { grid-template-columns: minmax(0, 2.25fr) minmax(16.5rem, .75fr); gap: 1rem; }
    .professional-form.form-card {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .8rem 1rem;
        padding: 1.35rem;
        border-radius: var(--radius-lg);
        overflow: visible;
        box-shadow: var(--shadow-md);
    }
    .professional-form.form-card::before { border-radius: var(--radius-lg) var(--radius-lg) 0 0; }
    .professional-form.form-card > div:not(.form-actions) {
        min-width: 0;
        padding: .2rem .15rem .75rem;
        border: 0;
        border-bottom: 1px solid #edf2ef;
        border-radius: 0;
        background: transparent;
    }
    .professional-form.form-card > div:not(.form-actions):focus-within { border-color: #afd2c5; background: transparent; box-shadow: none; }
    .professional-form label { display: flex !important; align-items: center; gap: .35rem; margin-bottom: .4rem !important; }
    .professional-form label::before { width: .34rem; height: .34rem; background: #6bcab2; }
    .professional-form .form-section-heading {
        padding: .9rem .1rem .55rem !important;
        border: 0 !important;
        border-bottom: 2px solid var(--accent-soft) !important;
        background: transparent !important;
    }
    .professional-form .form-actions {
        grid-column: 1 / -1;
        justify-content: flex-start;
        margin: .2rem 0 0;
        padding: 1rem 0 0;
        border-top: 1px solid var(--line);
    }
    .professional-form .form-actions > * { min-width: 8.5rem; }
    .form-guide { top: 6rem; padding: 1.15rem; border-color: var(--line); background: linear-gradient(155deg, #fff, #edf6f2); box-shadow: var(--shadow-sm); }
    .form-guide li { background: rgba(255,255,255,.82); }
    .form-field-help, .hint-text { color: var(--text-muted); }
    .search-result-list { z-index: 20; border-radius: .75rem; box-shadow: var(--shadow-lg); }
    .search-result-list:not(:empty) {
        max-height: min(23rem, 48vh);
        padding: .45rem;
        overflow-y: auto;
        overscroll-behavior: contain;
        border: 1px solid var(--line);
        background: var(--surface);
        scrollbar-gutter: stable;
    }
    .result-button {
        justify-content: flex-start;
        min-height: 3rem;
        border-color: var(--line);
        background: var(--surface-muted);
        color: var(--text-primary) !important;
        line-height: 1.65;
    }
    .result-button strong {
        margin-inline-start: .35rem;
        padding: .12rem .38rem;
        border-radius: 999px;
        background: var(--accent-soft);
        color: var(--accent-dark) !important;
        font-size: .78rem;
        white-space: nowrap;
    }
    .result-button:hover,
    .result-button:focus-visible {
        border-color: #8fc8b5;
        background: var(--accent-softer);
        color: var(--text-primary) !important;
        outline: none;
    }
    .result-button:focus-visible { box-shadow: 0 0 0 3px rgba(18,143,112,.16); }
    .donation-items-editor {
        min-width: 0;
        max-width: 100%;
        container: donation-items / inline-size;
    }
    .donation-item-rows,
    .donation-item-row,
    .donation-item-grid,
    .donation-item-grid > label { min-width: 0; max-width: 100%; }
    .donation-item-row { overflow: hidden; border-color: var(--line); box-shadow: var(--shadow-sm); }
    .donation-item-grid { gap: .7rem; }
    .donation-item-grid input,
    .donation-item-grid select { min-width: 0; }

    @container donation-items (max-width: 52rem) {
        .donation-item-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .donation-item-grid > label:first-child,
        .donation-item-grid > .donation-item-note { grid-column: 1 / -1; }
    }

    @container donation-items (max-width: 31rem) {
        .donation-item-grid { grid-template-columns: minmax(0, 1fr); }
        .donation-item-grid > label,
        .donation-item-grid > label:first-child,
        .donation-item-grid > .donation-item-note { grid-column: 1; }
    }

    /* Tables on wide screens; container rules turn them into readable record cards when space narrows. */
    .table-wrap {
        max-width: 100%;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #b8cbc3 transparent;
        overscroll-behavior-inline: contain;
    }
    .table-wrap::-webkit-scrollbar { height: 6px; }
    .table-wrap::-webkit-scrollbar-thumb { border-radius: 999px; background: #b8cbc3; }
    .table-card .table-cards { width: 100%; border-collapse: separate; border-spacing: 0; }
    .record-list-card .record-table { min-width: 46rem; }
    .distribution-list-card .distribution-table { min-width: 58rem; }
    .table-card .table-cards thead th {
        height: 3.35rem;
        padding: .7rem .9rem;
        border-bottom: 1px solid var(--line);
        background: #edf5f2;
        color: #46695e !important;
        font-size: .68rem;
        font-weight: 900;
        text-align: start;
        white-space: nowrap;
    }
    .table-card .table-cards tbody tr { height: auto; background: #fff; }
    .table-card .table-cards tbody tr:nth-child(even) { background: #fbfdfc; }
    .table-card .table-cards tbody tr:hover { background: #f2f8f5; }
    .table-card .table-cards tbody td {
        min-height: 3.8rem;
        padding: .72rem .9rem;
        border-bottom: 1px solid #e8efec;
        color: var(--text-primary) !important;
        font-size: .78rem;
        vertical-align: middle;
    }
    .table-card .table-cards tbody tr:last-child td { border-bottom: 0; }
    .record-secondary { color: var(--text-muted); }
    .record-list-card .table-wrap { border-color: var(--line); background: #fff; box-shadow: var(--shadow-sm); }
    .record-list-card .record-table td.record-primary strong::before { border-color: #c4e8dc; background: var(--accent); }
    .status-badge, .organization-type-badge, .quantity-badge, .expiry-badge { min-height: 1.75rem; padding: .3rem .58rem; font-size: .66rem; }
    .actions-cell { gap: .35rem; }
    .record-list-card .actions-cell .link-action {
        min-height: 2.25rem;
        padding: .4rem .58rem;
        border-radius: .55rem;
        font-size: .68rem;
    }
    .record-list-card .actions-cell .link-view { border-color: var(--accent); background: var(--accent); color: #fff !important; }
    .record-list-card .actions-cell .link-edit { border-color: #bfd9cf; background: #f8fcfa; color: var(--accent-dark) !important; }
    .record-list-card .actions-cell .link-delete { border-color: #efc6c2; background: #fff8f7; color: var(--danger) !important; }

    /* Activity log: compact summaries keep long histories readable on every screen. */
    .activity-list-card .record-table thead th { height: 3rem; }
    .activity-list-card .record-table tbody td { padding-block: .58rem; }
    .activity-time { display: inline-grid; gap: .05rem; direction: ltr; line-height: 1.3; }
    .activity-time strong { color: var(--text-primary); font-size: .76rem; font-weight: 850; }
    .activity-time small, .activity-cell-note { color: var(--text-muted); font-size: .64rem; font-weight: 650; }
    .activity-change {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 2.6rem;
        min-height: 1.7rem;
        padding: .22rem .5rem;
        border-radius: 99rem;
        font-size: .72rem;
        font-weight: 900;
        direction: ltr;
    }
    .activity-change--positive { background: var(--accent-soft); color: var(--accent-dark); }
    .activity-change--negative { background: var(--danger-soft); color: var(--danger); }
    .activity-list-card td:has(.activity-cell-note) { gap: .15rem; }

    /* Physical stock counts and approval workflow. */
    .stock-count-status--draft { border-color: #cbd8e4; background: #eef4f8; color: #42657d; }
    .stock-count-status--submitted { border-color: #efd8a5; background: var(--warning-soft); color: var(--warning); }
    .stock-count-status--approved { border-color: #b9e3d6; background: var(--accent-soft); color: var(--accent-dark); }
    .stock-count-status--rejected { border-color: #efc5c1; background: var(--danger-soft); color: var(--danger); }
    .stock-count-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        min-height: 8rem;
        padding: 1.4rem 1.6rem;
        overflow: hidden;
        border-radius: var(--radius-lg);
        background:
            radial-gradient(circle at 10% 0%, rgba(73,214,179,.2), transparent 16rem),
            linear-gradient(135deg, #123f35, #0a6f5b);
        color: #fff;
        box-shadow: var(--shadow-md);
    }
    .stock-count-hero h1 { margin: .15rem 0; color: #fff; font-size: clamp(1.25rem, 2.4vw, 1.7rem); }
    .stock-count-hero p { margin: 0; color: #d7eee7; font-size: .76rem; font-weight: 750; }
    .stock-count-hero__eyebrow { color: #aee6d7; font-size: .7rem; font-weight: 850; }
    .stock-count-hero__actions { display: flex; align-items: center; gap: .65rem; }
    .stock-count-hero .status-badge { border-color: rgba(255,255,255,.3); }
    .stock-count-hero .btn-secondary { border-color: rgba(255,255,255,.28); background: rgba(255,255,255,.1); color: #fff; }
    .count-entry-toolbar {
        position: sticky;
        z-index: 20;
        top: 5.25rem;
        display: grid;
        grid-template-columns: minmax(15rem, 1fr) auto;
        align-items: end;
        gap: 1rem;
        padding: .9rem;
        border: 1px solid var(--line);
        border-radius: 1rem;
        background: rgba(255,255,255,.95);
        box-shadow: var(--shadow-sm);
        backdrop-filter: blur(14px);
    }
    .count-entry-summary { display: flex; align-items: center; gap: .45rem; flex-wrap: wrap; }
    .count-entry-summary span { display: inline-flex; align-items: center; gap: .35rem; min-height: 2.85rem; padding: .5rem .7rem; border-radius: .7rem; background: var(--surface-soft); color: var(--text-muted); font-size: .68rem; font-weight: 800; }
    .count-entry-summary strong { color: var(--accent-dark); font-size: .9rem; }
    .count-sheet-card { overflow: visible; border: 1px solid var(--line); background: #fff; box-shadow: var(--shadow-sm); }
    .count-sheet-list { display: grid; gap: .6rem; padding: .75rem; }
    .count-sheet-row {
        display: grid;
        grid-template-columns: minmax(12rem, 1.7fr) minmax(6rem, .65fr) minmax(8rem, .8fr) minmax(5rem, .55fr) minmax(12rem, 1.5fr);
        align-items: end;
        gap: .7rem;
        padding: .75rem;
        border: 1px solid var(--line);
        border-radius: .85rem;
        background: var(--surface-muted);
        transition: border-color .18s ease, background-color .18s ease;
    }
    .count-sheet-row[hidden] { display: none !important; }
    .count-sheet-row.has-difference { border-color: #e3cfa4; background: #fffdf7; }
    .count-sheet-row > div, .count-sheet-row > label { display: grid; gap: .28rem; min-width: 0; }
    .count-sheet-row span { color: var(--text-muted); font-size: .64rem; font-weight: 800; }
    .count-sheet-item strong { color: var(--text-primary); font-size: .82rem; overflow-wrap: anywhere; }
    .count-sheet-system strong { color: var(--text-secondary); font-size: 1rem; }
    .count-sheet-actual input, .count-sheet-reason input { min-height: 2.8rem; background: #fff; }
    .count-sheet-difference strong { display: inline-flex; align-items: center; justify-content: center; width: fit-content; min-width: 3rem; min-height: 2rem; padding: .25rem .55rem; border-radius: 99rem; background: #edf3f0; color: var(--text-secondary); direction: ltr; }
    .count-sheet-difference strong.is-positive, .stock-count-difference.is-positive { background: var(--accent-soft); color: var(--accent-dark); }
    .count-sheet-difference strong.is-negative, .stock-count-difference.is-negative { background: var(--danger-soft); color: var(--danger); }
    .count-session-notes { margin-top: .85rem; padding: 1rem; }
    .count-session-notes label { display: block; margin-bottom: .4rem; color: var(--text-secondary); font-weight: 850; }
    .count-entry-actions { display: flex; align-items: center; justify-content: flex-end; gap: .65rem; flex-wrap: wrap; padding: 1rem 0; }
    .stock-count-difference { display: inline-flex; align-items: center; justify-content: center; min-width: 2.8rem; padding: .25rem .55rem; border-radius: 99rem; background: var(--surface-soft); direction: ltr; font-weight: 900; }
    .stock-count-negative { color: var(--danger) !important; }
    .stock-count-notes { padding: 1rem 1.1rem; }
    .stock-count-notes + .stock-count-notes { border-top: 1px solid var(--line); }
    .stock-count-notes span { color: var(--text-muted); font-size: .68rem; font-weight: 850; }
    .stock-count-notes p { margin: .35rem 0 0; color: var(--text-secondary); }
    .stock-count-review-notes { background: var(--warning-soft); }
    .stock-count-review-card {
        display: grid;
        grid-template-columns: minmax(16rem, .8fr) minmax(0, 1.6fr);
        gap: 1rem;
        padding: 1.15rem;
        border: 1px solid #c9ded6;
        border-radius: var(--radius-lg);
        background: linear-gradient(135deg, #f5fbf8, #fff);
        box-shadow: var(--shadow-sm);
    }
    .stock-count-review-card__copy span { color: var(--accent); font-size: .68rem; font-weight: 900; }
    .stock-count-review-card__copy h2 { margin: .2rem 0; font-size: 1rem; }
    .stock-count-review-card__copy p { margin: 0; color: var(--text-muted); font-size: .76rem; }
    .stock-count-review-actions { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; }
    .stock-count-review-actions form { display: grid; align-content: start; gap: .4rem; padding: .8rem; border: 1px solid var(--line); border-radius: .8rem; background: #fff; }
    .stock-count-review-actions label { color: var(--text-secondary); font-size: .7rem; font-weight: 850; }
    .stock-count-review-actions textarea { min-height: 4.5rem; }
    .stock-count-delete-form { display: flex; justify-content: flex-end; }

    @media (max-width: 900px) {
        .count-entry-toolbar { position: static; grid-template-columns: minmax(0, 1fr); }
        .count-entry-summary { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .count-entry-summary span { justify-content: center; }
        .count-sheet-row { grid-template-columns: repeat(2, minmax(0, 1fr)); align-items: stretch; }
        .count-sheet-item, .count-sheet-reason { grid-column: 1 / -1; }
        .count-sheet-row > div, .count-sheet-row > label { align-content: start; }
        .stock-count-review-card { grid-template-columns: minmax(0, 1fr); }
    }

    @media (max-width: 600px) {
        .stock-count-hero { align-items: stretch; flex-direction: column; min-height: 0; padding: 1rem; }
        .stock-count-hero__actions { align-items: stretch; flex-direction: column; }
        .stock-count-hero__actions > * { width: 100%; justify-content: center; }
        .count-entry-summary { gap: .35rem; }
        .count-entry-summary span { min-height: 2.5rem; padding: .4rem; font-size: .58rem; }
        .count-sheet-list { padding: .55rem; }
        .count-sheet-row { grid-template-columns: minmax(0, 1fr); padding: .65rem; }
        .count-sheet-row > *, .count-sheet-item, .count-sheet-reason { grid-column: 1; }
        .count-sheet-system, .count-sheet-difference { grid-template-columns: 1fr auto !important; align-items: center; }
        .count-entry-actions { display: grid; grid-template-columns: minmax(0, 1fr); }
        .count-entry-actions > * { width: 100%; }
        .stock-count-review-actions { grid-template-columns: minmax(0, 1fr); }
    }
    .distribution-list-card .table-wrap { background: #edf4f1; }
    .distribution-action { min-height: 2.25rem; }
    .table-pager { padding: .85rem 1rem !important; border-color: var(--line) !important; background: #fbfdfc !important; }

    /* Detail, report, status and dialog polish. */
    .detail-card { padding: 0 !important; overflow: hidden; border-radius: var(--radius-lg) !important; box-shadow: var(--shadow-sm) !important; }
    .detail-card > h3, .detail-card > p, .detail-card > a, .detail-card > form { margin-inline: 1.1rem; }
    .detail-card > h3 { margin-top: 1.2rem; }
    .detail-card > .panel-head { margin: 0; }
    .detail-card dl { gap: .5rem; padding: 1rem !important; }
    .detail-card dl > div { padding: .7rem .8rem; border-color: #e5ece9; background: #fafcfb; }
    .detail-card dt { color: var(--text-muted) !important; font-size: .67rem !important; }
    .detail-card dd { color: var(--text-primary) !important; font-size: .78rem; overflow-wrap: anywhere; }
    .reports-list-card { margin-top: .2rem; }
    .reports-export-grid { align-items: start; }
    .report-export-card { display: flex; flex-direction: column; min-width: 0; }
    .report-export-card > h3 { margin-bottom: .35rem; font-size: 1.05rem; }
    .report-export-card > .card-intro { margin-top: 0; margin-bottom: 1rem; }
    .report-period-form {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr)) auto;
        align-items: end;
        gap: .75rem;
        margin-top: .8rem;
        padding-block: 1rem;
        border-block: 1px solid #e4eee9;
    }
    .report-period-form > .search-field { min-width: 0; }
    .report-period-form > .search-field input { width: 100%; min-width: 0; }
    .report-period-form > .btn-secondary { min-width: 5.5rem; white-space: nowrap; }
    .report-actions {
        display: grid;
        gap: .65rem;
        margin: 1rem 1.1rem 0;
    }
    .report-actions > .btn-primary,
    .report-actions > .btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-width: 0;
        min-height: 2.8rem;
        margin: 0;
        padding-inline: .75rem;
        line-height: 1.35;
        text-align: center;
        white-space: nowrap;
    }
    .report-stock-actions { grid-template-columns: minmax(0, 1fr); padding-bottom: 1.1rem; }
    .report-distribution-actions { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .report-period-summary {
        margin-top: .35rem !important;
        margin-bottom: 0 !important;
        padding-block: .9rem 1.1rem;
        text-align: start;
    }

    @media (max-width: 1100px) {
        .reports-export-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .report-stock-actions {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    .alert {
        display: flex;
        align-items: flex-start;
        gap: .65rem;
        margin: 0;
        padding: .8rem .95rem;
        border-radius: .8rem;
        font-size: .78rem;
        box-shadow: var(--shadow-sm);
    }
    .alert::before { content: '•'; display: grid; place-items: center; width: 1.3rem; height: 1.3rem; flex: 0 0 auto; border-radius: 50%; background: currentColor; color: #fff; font-size: .75rem; }
    .alert-success { border-color: #b8e0d2; background: #edf9f5; color: #0a725c; }
    .alert-error { border-color: #efc5c1; background: var(--danger-soft); color: #a82e27; }
    .alert-info { border-color: #cbddeb; background: var(--info-soft); color: var(--info); }
    .confirm-dialog {
        position: fixed;
        inset: 0;
        width: min(27rem, calc(100vw - 1.5rem));
        max-height: min(32rem, calc(100dvh - 2rem));
        margin: auto !important;
        padding: 0;
        border: 0;
        border-radius: 1.1rem;
    }
    .confirm-dialog__card { padding: 1.35rem; background: #fff; }
    .confirm-dialog__actions { justify-content: stretch; }
    .confirm-dialog__actions > * { flex: 1; }
    .confirm-dialog .btn-danger { border-color: #b42318 !important; background: #b42318 !important; color: #fff !important; box-shadow: none; }
    .confirm-dialog .btn-secondary { border-color: #bfd8ce !important; background: #fff !important; color: #116a57 !important; }
    .campaign-progress-card { border-color: var(--line); box-shadow: var(--shadow-sm); }
    .campaign-funder-list > a { border-color: var(--line); }
    .qr-image { max-width: min(100%, 22rem); }

    @media (hover: hover) and (pointer: fine) {
        .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
        .table-card .table-cards tbody tr:hover { transition: background-color .18s ease; }
    }

    @media (min-width: 1440px) and (max-width: 1500px) {
        .sidebar { width: 15.5rem; }
        .main-area { width: calc(100% - 15.5rem); margin-inline-start: 15.5rem; }
        .sidebar-brand { padding-inline: .85rem; }
        .sidebar-nav { padding-inline: .55rem; }
        .nav-link { padding-inline: .65rem; font-size: .78rem; }
        .page-content { max-width: none; padding: 1rem; }
    }

    @media (max-width: 1240px) {
        .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .form-workspace { grid-template-columns: minmax(0, 1fr); }
        .form-guide { position: static; }
        .form-guide ul { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .dashboard-grid { grid-template-columns: minmax(0, 1fr); }
        .report-distribution-actions { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 1439px) {
        .sidebar {
            position: fixed;
            z-index: 90;
            top: 0;
            right: 0;
            bottom: 0;
            width: min(19rem, 88vw);
            height: 100dvh;
            transform: translateX(105%);
            box-shadow: -18px 0 54px rgba(4,31,25,.25);
            transition: transform .24s cubic-bezier(.4, 0, .2, 1);
        }
        .sidebar.is-open { transform: translateX(0); }
        .sidebar-close { display: grid; }
        .sidebar-backdrop { z-index: 80; }
        .sidebar-backdrop.is-visible { display: block; position: fixed; inset: 0; }
        .main-area { width: 100%; margin-inline-start: 0; }
        .topbar { z-index: 50; min-height: 4.5rem; }
        .menu-toggle { display: flex; }
        .page-content { width: 100%; max-width: none; padding: clamp(.9rem, 2vw, 1.25rem); }
        .topbar-user { display: grid; }
        .record-list-card .record-table, .distribution-list-card .distribution-table { min-width: 0; }
    }

    @media (max-width: 900px) {
        .recent-distributions-card .table-cards tbody tr:nth-child(n + 4),
        .dashboard-mobile-limit-3 .table-cards tbody tr:nth-child(n + 4),
        .mobile-limit-6 .table-cards tbody tr:nth-child(n + 7),
        .mobile-limit-5 .table-cards tbody tr:nth-child(n + 6),
        .families-list-card:not(.is-expanded) .table-cards tbody tr:nth-child(n + 7) { display: grid !important; }
        .families-expand-button { display: none !important; }
        .detail-grid { grid-template-columns: minmax(0, 1fr) !important; }
        .record-list-card .table-wrap, .distribution-list-card .table-wrap { overflow: visible; background: #edf5f2; }

        /* Compact dashboard inventory alerts instead of long field-per-line cards. */
        .dashboard-inventory-panel { overflow: hidden; }
        .dashboard-inventory-panel .table-wrap {
            overflow: visible !important;
            padding: .7rem;
            background: var(--surface-soft);
        }
        .dashboard-inventory-panel .dashboard-inventory-alert-table {
            display: block;
            min-width: 0 !important;
            width: 100%;
        }
        .dashboard-inventory-panel .dashboard-inventory-alert-table thead { display: none; }
        .dashboard-inventory-panel .dashboard-inventory-alert-table tbody {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .7rem;
            padding: 0;
        }
        .dashboard-inventory-panel .dashboard-inventory-alert-table tbody tr,
        .dashboard-inventory-panel .dashboard-inventory-alert-table tbody tr:nth-child(even) {
            position: relative;
            display: grid !important;
            grid-template-columns: minmax(0, 1fr) auto;
            grid-template-areas:
                "item quantity"
                "warehouse expiry";
            gap: .65rem .75rem;
            min-width: 0;
            height: auto;
            margin: 0;
            padding: .85rem;
            overflow: hidden;
            border: 1px solid var(--line);
            border-inline-start: 4px solid var(--danger);
            border-radius: .9rem;
            background: var(--surface);
            box-shadow: var(--shadow-sm);
        }
        .dashboard-inventory-panel--expiry .dashboard-inventory-alert-table tbody tr,
        .dashboard-inventory-panel--expiry .dashboard-inventory-alert-table tbody tr:nth-child(even) {
            border-inline-start-color: var(--warning);
        }
        .dashboard-inventory-panel .dashboard-inventory-alert-table tbody tr:hover {
            background: var(--surface) !important;
            transform: translateY(-1px);
        }
        .dashboard-inventory-panel .dashboard-inventory-alert-table tbody td {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: .4rem;
            min-width: 0;
            min-height: 0;
            padding: 0;
            border: 0;
            background: transparent !important;
            text-align: start;
        }
        .dashboard-inventory-panel .dashboard-inventory-alert-table tbody td::before { display: none; content: none; }
        .dashboard-inventory-panel .dashboard-inventory-alert-table tbody td > * { text-align: start; }
        .dashboard-inventory-panel .dashboard-inventory-alert-item { grid-area: item; }
        .dashboard-inventory-panel .dashboard-inventory-alert-item strong {
            position: relative;
            display: block;
            min-width: 0;
            padding-inline-start: .7rem;
            color: var(--text-primary) !important;
            font-size: .82rem;
            line-height: 1.55;
            overflow-wrap: anywhere;
        }
        .dashboard-inventory-panel .dashboard-inventory-alert-item strong::before {
            content: "";
            position: absolute;
            inset-inline-start: 0;
            top: .48em;
            width: .34rem;
            height: .34rem;
            border-radius: 999px;
            background: var(--danger);
            box-shadow: 0 0 0 3px var(--danger-soft);
        }
        .dashboard-inventory-panel--expiry .dashboard-inventory-alert-item strong::before {
            background: var(--warning);
            box-shadow: 0 0 0 3px var(--warning-soft);
        }
        .dashboard-inventory-panel .dashboard-inventory-alert-warehouse { grid-area: warehouse; }
        .dashboard-inventory-alert-meta {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            min-width: 0;
            color: var(--text-muted);
            font-size: .68rem;
            font-weight: 750;
            line-height: 1.45;
        }
        .dashboard-inventory-alert-meta .ui-icon { flex: 0 0 auto; width: .9rem; height: .9rem; color: var(--accent); }
        .dashboard-inventory-panel .dashboard-inventory-alert-quantity {
            grid-area: quantity;
            justify-content: flex-end;
        }
        .dashboard-inventory-panel .dashboard-inventory-alert-quantity .quantity-badge {
            min-height: 1.7rem;
            padding: .3rem .55rem;
            background: var(--danger-soft);
            color: var(--danger);
            font-size: .66rem;
            box-shadow: inset 0 0 0 1px color-mix(in srgb, var(--danger) 16%, transparent);
        }
        .dashboard-inventory-panel .dashboard-inventory-alert-expiry {
            grid-area: expiry;
            justify-content: flex-end;
        }
        .dashboard-inventory-panel .dashboard-inventory-alert-expiry time {
            display: inline-flex;
            align-items: center;
            min-height: 1.7rem;
            padding: .3rem .5rem;
            border-radius: 999px;
            background: var(--warning-soft);
            color: var(--warning);
            direction: ltr;
            font-size: .65rem;
            font-weight: 850;
            white-space: nowrap;
        }

        /* Recent distributions use the same compact dashboard-card language. */
        .recent-distributions-card { overflow: hidden; }
        .recent-distributions-card .table-wrap {
            overflow: visible !important;
            padding: .7rem;
            background: var(--surface-soft);
        }
        .recent-distributions-card .dashboard-recent-table {
            display: block;
            min-width: 0 !important;
            width: 100%;
        }
        .recent-distributions-card .dashboard-recent-table thead { display: none; }
        .recent-distributions-card .dashboard-recent-table tbody {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .7rem;
            padding: 0;
        }
        .recent-distributions-card .dashboard-recent-table tbody tr,
        .recent-distributions-card .dashboard-recent-table tbody tr:nth-child(even) {
            display: grid !important;
            grid-template-columns: minmax(0, 1fr) auto;
            grid-template-areas:
                "family quantity"
                "item date";
            gap: .65rem .75rem;
            min-width: 0;
            height: auto;
            margin: 0;
            padding: .85rem;
            border: 1px solid var(--line);
            border-inline-start: 4px solid var(--accent);
            border-radius: .9rem;
            background: var(--surface);
            box-shadow: var(--shadow-sm);
        }
        .recent-distributions-card .dashboard-recent-table tbody tr:hover {
            background: var(--surface) !important;
            transform: translateY(-1px);
        }
        .recent-distributions-card .dashboard-recent-table tbody td {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: .4rem;
            min-width: 0;
            min-height: 0;
            padding: 0;
            border: 0;
            background: transparent !important;
            text-align: start;
        }
        .recent-distributions-card .dashboard-recent-table tbody td::before { display: none; content: none; }
        .recent-distributions-card .dashboard-recent-table tbody td > * { text-align: start; }
        .recent-distributions-card .dashboard-recent-family { grid-area: family; }
        .recent-distributions-card .dashboard-recent-family strong {
            position: relative;
            display: block;
            min-width: 0;
            padding-inline-start: .7rem;
            color: var(--text-primary) !important;
            font-size: .82rem;
            line-height: 1.55;
            overflow-wrap: anywhere;
        }
        .recent-distributions-card .dashboard-recent-family strong::before {
            content: "";
            position: absolute;
            inset-inline-start: 0;
            top: .48em;
            width: .34rem;
            height: .34rem;
            border-radius: 999px;
            background: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }
        .recent-distributions-card .dashboard-recent-item { grid-area: item; }
        .recent-distributions-card .dashboard-recent-item span {
            min-width: 0;
            color: var(--text-muted);
            font-size: .69rem;
            font-weight: 750;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }
        .recent-distributions-card .dashboard-recent-quantity { grid-area: quantity; justify-content: flex-end; }
        .recent-distributions-card .dashboard-recent-quantity .quantity-badge {
            min-height: 1.7rem;
            padding: .3rem .55rem;
            background: var(--accent-soft);
            color: var(--accent-dark);
            font-size: .66rem;
        }
        .recent-distributions-card .dashboard-recent-date { grid-area: date; justify-content: flex-end; }
        .recent-distributions-card .dashboard-recent-date time {
            display: inline-flex;
            min-height: 1.7rem;
            align-items: center;
            padding: .3rem .5rem;
            border-radius: 999px;
            background: var(--surface-muted);
            color: var(--text-muted);
            direction: ltr;
            font-size: .65rem;
            font-weight: 850;
            white-space: nowrap;
            box-shadow: inset 0 0 0 1px var(--line);
        }
    }

    @media (max-width: 767px) {
        body { padding-bottom: calc(4.8rem + env(safe-area-inset-bottom)); font-size: .9rem; }
        .page-content { padding: .85rem; gap: .9rem; }
        .topbar { padding: .7rem .85rem; }
        .topbar-heading > span, .topbar-date, .topbar-profile { display: none; }
        .topbar-title { font-size: .95rem; }
        .report-period-form { grid-template-columns: minmax(0, 1fr); }
        .report-period-form > .btn-secondary { width: 100%; }
        .report-distribution-actions { grid-template-columns: minmax(0, 1fr); }
        .mobile-dock {
            position: fixed;
            z-index: 70;
            right: .65rem;
            bottom: calc(.55rem + env(safe-area-inset-bottom));
            left: .65rem;
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            align-items: end;
            min-height: 4rem;
            padding: .4rem .45rem;
            border: 1px solid rgba(196,216,207,.9);
            border-radius: 1.05rem;
            background: rgba(255,255,255,.94);
            box-shadow: 0 16px 45px rgba(8,45,36,.2);
            backdrop-filter: blur(18px) saturate(145%);
        }
        .mobile-dock__item, .mobile-dock__create {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: .18rem;
            min-width: 0;
            min-height: 3.15rem;
            padding: .28rem .15rem;
            border: 0;
            border-radius: .75rem;
            background: transparent;
            color: #71857e;
            font: inherit;
            font-size: .58rem;
            font-weight: 850;
            text-decoration: none;
            cursor: pointer;
        }
        .mobile-dock__item svg { width: 1.18rem; height: 1.18rem; }
        .mobile-dock__item.is-active { background: var(--accent-soft); color: var(--accent-dark); }
        .mobile-dock__create {
            min-height: 3.85rem;
            margin-top: -1.15rem;
            border: 4px solid #fff;
            border-radius: 1rem;
            background: linear-gradient(135deg, #0e9478, #0a705d);
            color: #fff;
            box-shadow: 0 9px 22px rgba(11,128,105,.28);
        }
        .mobile-dock__create svg { width: 1.35rem; height: 1.35rem; }

        .page-toolbar { align-items: stretch; flex-direction: column; min-height: 0; padding: .9rem; border-radius: 1rem; }
        .page-toolbar > *, .page-toolbar > .btn-primary { width: 100%; }
        .search-row, .distribution-filters, .activity-filters {
            grid-template-columns: minmax(0, 1fr) !important;
            gap: .7rem;
            padding: .85rem;
            border-radius: 1rem;
        }
        .page-toolbar .search-row {
            flex: 0 0 auto;
            align-self: stretch;
            height: auto;
            min-height: 0;
            padding: 0;
        }
        .search-row > *, .distribution-filters > *, .activity-filters > * { width: 100% !important; min-width: 0; }
        .search-row > .btn-primary, .search-row > .btn-secondary, .search-row > a { min-height: 3rem; }

        .dashboard-hero, .form-page-hero, .organization-hero, .donation-hero, .campaign-hero, .activity-hero {
            align-items: stretch;
            flex-direction: column;
            min-height: 0;
            padding: 1.15rem;
            border-radius: 1rem;
        }
        .dashboard-hero h1, .form-page-hero h1, .organization-hero h1, .donation-hero h1, .campaign-hero h1 { font-size: 1.25rem; }
        .dashboard-hero p, .form-page-hero p, .campaign-hero p { font-size: .76rem; }
        .dashboard-hero .btn-secondary, .organization-hero__actions > *, .donation-hero__actions > *, .campaign-hero__actions > * { width: 100%; }
        .dashboard-hero__actions { display: grid; grid-template-columns: minmax(0, 1fr); }
        .dashboard-hero__actions > * { width: 100%; }
        .campaign-hero__meta { display: grid; grid-template-columns: minmax(0, 1fr); }

        .stats-grid, .organization-stats, .donation-stats, .campaign-stats, .batch-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: .7rem;
        }
        .stat-card { min-height: 6.7rem; padding: .85rem; border-radius: .85rem; }
        .stat-card__icon { width: 2.1rem; height: 2.1rem; }
        .stat-card__label { font-size: .63rem; }
        .stat-card__value { font-size: 1.25rem; }
        .dash-line-chart { padding: 0 .5rem; }
        .balance-tiles { grid-template-columns: 1fr; }

        .professional-form.form-card { grid-template-columns: minmax(0, 1fr); gap: .55rem; padding: .9rem; border-radius: 1rem; }
        .professional-form.form-card > div:not(.form-actions),
        .professional-form .form-span-2,
        .user-form > div:nth-of-type(5),
        .family-form > div:nth-of-type(3),
        .distribution-form > .form-group:nth-of-type(1),
        .distribution-form > .form-group:nth-of-type(2) { grid-column: 1 / -1; }
        .professional-form.form-card > div:not(.form-actions) { padding: .12rem 0 .65rem; }
        .professional-form .form-actions { display: grid; grid-template-columns: minmax(0, 1fr); gap: .6rem; }
        .professional-form .form-actions > * { width: 100%; min-width: 0; }
        .form-guide { padding: 1rem; }
        .form-guide ul { grid-template-columns: minmax(0, 1fr); }
        .donation-item-grid { grid-template-columns: minmax(0, 1fr); }
        .donation-item-grid label, .donation-item-grid label:first-child, .donation-item-note { grid-column: 1 / -1; }
        .donation-items-editor__head { align-items: stretch; flex-direction: column; }

        .panel-head { min-height: 3.35rem !important; padding: .75rem .85rem !important; }
        .panel-head h3 { font-size: .78rem !important; }
        .panel-head .link-view { min-height: 2rem; padding: .3rem .5rem; font-size: .62rem; }
        .detail-card dl { padding: .75rem !important; }
        .detail-card dl > div { padding: .65rem .7rem; }
        .campaign-progress-card { padding: .9rem; }
        .campaign-progress-card__head { align-items: flex-start; }
        .confirm-dialog__actions { display: grid; grid-template-columns: 1fr; }
    }

    @media (max-width: 430px) {
        .page-content { padding-inline: .65rem; }
        .stats-grid, .organization-stats, .donation-stats, .campaign-stats, .batch-stats { gap: .55rem; }
        .stat-card { min-height: 6.25rem; padding: .75rem; }
        .stat-card__value { font-size: 1.12rem; }
        .mobile-dock { right: .4rem; left: .4rem; }
        .mobile-dock__item, .mobile-dock__create { font-size: .54rem; }
        input, select, textarea { font-size: 16px; }
        .record-list-card .record-table .actions-cell > .link-action,
        .record-list-card .record-table .actions-cell > form { flex-basis: 100%; }
    }

    @media (max-width: 560px) {
        .dashboard-inventory-panel .dashboard-inventory-alert-table tbody { grid-template-columns: minmax(0, 1fr); }
        .recent-distributions-card .dashboard-recent-table tbody { grid-template-columns: minmax(0, 1fr); }
        .dashboard-inventory-panel .dashboard-inventory-alert-table tbody tr,
        .dashboard-inventory-panel .dashboard-inventory-alert-table tbody tr:nth-child(even),
        .recent-distributions-card .dashboard-recent-table tbody tr,
        .recent-distributions-card .dashboard-recent-table tbody tr:nth-child(even) { padding: .8rem; }
    }

    /* Stock transfer workflow. */
    .transfer-status--draft { border-color: #cbd8e2; background: #f2f6f9; color: #4a6272; }
    .transfer-status--in_transit { border-color: #f0d49f; background: #fff7e5; color: #98620b; }
    .transfer-status--received { border-color: #aedad0; background: #e8f8f2; color: #08705a; }
    .transfer-status--cancelled { border-color: #efc0bc; background: #fff1ef; color: #ac3129; }
    .transfer-route-inline { display: inline-flex; align-items: center; justify-content: flex-start; flex-wrap: wrap; gap: .25rem .45rem; max-width: 100%; font-weight: 750; white-space: normal; overflow-wrap: anywhere; }
    .transfer-route-inline b { color: var(--accent); font-size: 1rem; }
    .transfer-list-card .record-primary a { color: var(--text-primary); text-decoration: none; }
    /* Keep the eight-column transfer table inside medium-width screens. */
    .transfer-list-card .record-table { min-width: 0; table-layout: fixed; }
    .transfer-list-card .record-table th:nth-child(1) { width: 14%; }
    .transfer-list-card .record-table th:nth-child(2) { width: 22%; }
    .transfer-list-card .record-table th:nth-child(3) { width: 11%; }
    .transfer-list-card .record-table th:nth-child(4) { width: 8%; }
    .transfer-list-card .record-table th:nth-child(5) { width: 8%; }
    .transfer-list-card .record-table th:nth-child(6) { width: 11%; }
    .transfer-list-card .record-table th:nth-child(7) { width: 14%; }
    .transfer-list-card .record-table th:nth-child(8) { width: 12%; }
    .transfer-list-card .record-table td { overflow-wrap: anywhere; }
    .transfer-list-card .actions-cell { flex-wrap: wrap; min-width: 0; }
    .transfer-row-actions {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: .3rem;
        width: 100%;
        min-width: 0;
    }
    .transfer-row-actions .link-action {
        justify-content: center;
        width: 100%;
        min-width: 0;
        margin: 0;
    }

    .campaign-list-card .record-table,
    .donation-list-card .record-table {
        min-width: 0;
        table-layout: fixed;
    }
    .campaign-list-card .record-table td,
    .donation-list-card .record-table td { overflow-wrap: anywhere; }
    .campaign-list-card .record-table th:nth-child(1) { width: 20%; }
    .campaign-list-card .record-table th:nth-child(2) { width: 16%; }
    .campaign-list-card .record-table th:nth-child(3) { width: 16%; }
    .campaign-list-card .record-table th:nth-child(4) { width: 11%; }
    .campaign-list-card .record-table th:nth-child(5) { width: 12%; }
    .campaign-list-card .record-table th:nth-child(6) { width: 10%; }
    .campaign-list-card .record-table th:nth-child(7) { width: 15%; }
    .donation-list-card .record-table th:nth-child(1) { width: 12%; }
    .donation-list-card .record-table th:nth-child(2) { width: 13%; }
    .donation-list-card .record-table th:nth-child(3) { width: 12%; }
    .donation-list-card .record-table th:nth-child(4) { width: 9%; }
    .donation-list-card .record-table th:nth-child(5) { width: 11%; }
    .donation-list-card .record-table th:nth-child(6) { width: 10%; }
    .donation-list-card .record-table th:nth-child(7) { width: 10%; }
    .donation-list-card .record-table th:nth-child(8) { width: 10%; }
    .donation-list-card .record-table th:nth-child(9) { width: 13%; }
    .campaign-row-actions,
    .donation-row-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .3rem;
        width: 100%;
        min-width: 0;
    }
    .campaign-row-actions > *,
    .donation-row-actions > * {
        width: 100%;
        min-width: 0;
        margin: 0 !important;
    }
    .campaign-row-actions > form,
    .donation-row-actions > form { display: flex; }
    .campaign-row-actions .link-action,
    .donation-row-actions .link-action {
        justify-content: center;
        width: 100%;
        min-width: 0;
        margin: 0;
        padding-inline: .35rem;
    }
    .campaign-row-actions > :only-child,
    .donation-row-actions > :only-child,
    .campaign-row-actions > :last-child:nth-child(odd),
    .donation-row-actions > :last-child:nth-child(odd) { grid-column: 1 / -1; }

    @container record-list (max-width: 50rem) {
        .transfer-list-card .transfer-row-actions { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .transfer-list-card .transfer-row-actions > :only-child { grid-column: 1 / -1; }
    }

    @container record-list (max-width: 32rem) {
        .transfer-list-card .transfer-row-actions { grid-template-columns: minmax(0, 1fr); }
    }
    .transfer-hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        min-height: 9.5rem;
        padding: 1.35rem 1.5rem;
        overflow: hidden;
        border: 1px solid var(--line);
        border-radius: var(--radius-lg);
        background: linear-gradient(132deg, #0a6f5c 0%, #0c8f74 58%, #54c6a7 100%);
        box-shadow: var(--shadow-md);
        color: #fff;
    }
    .transfer-hero::after {
        content: '';
        position: absolute;
        inset-inline-end: -3rem;
        top: -5rem;
        width: 15rem;
        height: 15rem;
        border: 1.7rem solid rgba(255,255,255,.08);
        border-radius: 50%;
    }
    .transfer-hero > * { position: relative; z-index: 1; }
    .transfer-hero h1 { margin: .3rem 0 .65rem; color: #fff; font-size: clamp(1.25rem, 2.2vw, 1.8rem); }
    .transfer-hero__eyebrow { color: #d8fff3; font-size: .72rem; font-weight: 900; letter-spacing: .06em; }
    .transfer-hero__route { display: flex; align-items: center; gap: .65rem; color: #ecfff9; font-size: .8rem; }
    .transfer-hero__route span { display: grid; place-items: center; width: 2rem; height: 2rem; border-radius: 50%; background: rgba(255,255,255,.15); }
    .transfer-hero__actions { display: flex; align-items: center; gap: .65rem; }
    .transfer-hero__actions .status-badge { border-color: rgba(255,255,255,.32); background: rgba(255,255,255,.92); }
    .transfer-hero__actions .btn-secondary { border-color: rgba(255,255,255,.4); background: rgba(255,255,255,.12); color: #fff; }
    .transfer-timeline {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: .75rem;
        padding: 1rem;
        border: 1px solid var(--line);
        border-radius: var(--radius-lg);
        background: #fff;
        box-shadow: var(--shadow-sm);
    }
    .transfer-timeline > div { position: relative; display: grid; grid-template-columns: 2.35rem minmax(0, 1fr); align-items: center; gap: .15rem .65rem; min-height: 4.4rem; padding: .65rem; border: 1px solid #e3ece8; border-radius: .9rem; background: #f8fbfa; color: var(--text-muted); }
    .transfer-timeline > div > span { grid-row: 1 / 3; display: grid; place-items: center; width: 2.35rem; height: 2.35rem; border-radius: .75rem; background: #e8efec; font-weight: 900; }
    .transfer-timeline strong { color: var(--text-primary); font-size: .76rem; }
    .transfer-timeline small { font-size: .62rem; }
    .transfer-timeline > .is-complete { border-color: #bfe1d6; background: #f0faf6; }
    .transfer-timeline > .is-complete > span { background: var(--accent); color: #fff; box-shadow: 0 6px 14px rgba(12,143,116,.2); }
    .transfer-stat-text { font-size: 1rem !important; }
    .transfer-detail-grid { align-items: stretch; }
    .stock-count-notes { padding: 1rem; }
    .stock-count-notes + .stock-count-notes { border-top: 1px solid var(--line); }
    .stock-count-notes span { display: block; margin-bottom: .35rem; color: var(--text-muted); font-size: .67rem; font-weight: 850; }
    .stock-count-notes p { margin: 0; color: var(--text-primary); font-size: .78rem; line-height: 1.8; }
    .stock-count-review-notes { background: var(--danger-soft); }
    .transfer-items-editor { padding: .8rem !important; border: 1px solid var(--line); border-radius: 1rem; background: #f4f9f7; }
    .transfer-item-rows { display: grid; gap: .65rem; margin-top: .8rem; }
    .transfer-item-row { display: grid; grid-template-columns: minmax(0, 2fr) minmax(7rem, .65fr) minmax(8rem, .7fr) 2.6rem; align-items: end; gap: .65rem; padding: .75rem; border: 1px solid #dbe8e3; border-radius: .85rem; background: #fff; box-shadow: 0 5px 14px rgba(9,57,45,.04); }
    .transfer-item-row label { display: grid; gap: .35rem; }
    .transfer-item-row label > span { color: var(--text-muted); font-size: .67rem; font-weight: 850; }
    .transfer-item-available { align-self: center; padding: .55rem .65rem; border-radius: .65rem; background: var(--accent-soft); color: var(--accent-dark); font-size: .66rem; font-weight: 850; text-align: center; }
    .transfer-item-row.is-over-limit { border-color: #eb9b94; background: #fff9f8; }
    .transfer-item-row.is-over-limit .transfer-item-available { background: var(--danger-soft); color: var(--danger); }
    .transfer-item-remove { display: grid; place-items: center; width: 2.6rem; height: 2.85rem; border: 1px solid #efc8c4; border-radius: .7rem; background: #fff7f6; color: var(--danger); font-size: 1.1rem; cursor: pointer; }
    .transfer-action-card, .transfer-cancel-card { display: grid; grid-template-columns: minmax(0, 1fr) minmax(15rem, .55fr); align-items: center; gap: 1rem; padding: 1.2rem; border: 1px solid var(--line); border-radius: var(--radius-lg); background: linear-gradient(135deg, #f3fbf8, #fff); box-shadow: var(--shadow-sm); }
    .transfer-action-card > div > span { color: var(--accent); font-size: .67rem; font-weight: 900; }
    .transfer-action-card h2 { margin: .3rem 0; color: var(--text-primary); font-size: 1rem; }
    .transfer-action-card p, .transfer-cancel-card p { margin: 0; color: var(--text-muted); font-size: .72rem; line-height: 1.8; }
    .transfer-action-card > form, .transfer-receive-form { display: grid; gap: .55rem; }
    .transfer-receive-form label { color: var(--text-muted); font-size: .68rem; font-weight: 850; }
    .transfer-cancel-card { border-color: #efd0cc; background: #fff9f8; }
    .transfer-cancel-card form { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: .55rem; }

    @media (max-width: 900px) {
        .transfer-item-row { grid-template-columns: minmax(0, 1fr) minmax(7rem, .45fr) 2.6rem; }
        .transfer-item-available { grid-column: 1 / 3; grid-row: 2; }
        .transfer-item-remove { grid-column: 3; grid-row: 1 / 3; align-self: stretch; height: auto; }
        .transfer-action-card, .transfer-cancel-card { grid-template-columns: minmax(0, 1fr); }
    }

    @media (min-width: 641px) and (max-width: 1023px) {
        .stock-transfer-form .form-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .65rem;
        }
        .stock-transfer-form .form-actions > * { width: 100%; min-width: 0; }
    }

    @media (max-width: 767px) {
        .transfer-filters { grid-template-columns: minmax(0, 1fr) !important; }
        .transfer-hero { align-items: stretch; flex-direction: column; min-height: 0; padding: 1.1rem; }
        .transfer-hero__actions { align-items: stretch; flex-direction: column; }
        .transfer-hero__actions > * { width: 100%; justify-content: center; }
        .transfer-timeline { grid-template-columns: minmax(0, 1fr); padding: .75rem; }
        .transfer-summary { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
        .transfer-cancel-card form { grid-template-columns: minmax(0, 1fr); }
        .transfer-action-card button, .transfer-cancel-card button { width: 100%; }
    }

    @media (max-width: 520px) {
        .transfer-item-row { grid-template-columns: minmax(0, 1fr) 2.6rem; align-items: stretch; }
        .transfer-item-row label { grid-column: 1; }
        .transfer-item-available { grid-column: 1; grid-row: auto; }
        .transfer-item-remove { grid-column: 2; grid-row: 1 / 4; }
        .transfer-route-inline { align-items: flex-start; flex-direction: column; gap: .1rem; }
        .transfer-route-inline b { transform: rotate(-90deg); }
    }

    /* Smart alert center. */
    .alerts-hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.2rem;
        min-height: 10.5rem;
        padding: 1.45rem 1.6rem;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: var(--radius-lg);
        background: linear-gradient(130deg, #102f2a 0%, #0c6756 54%, #14a484 100%);
        box-shadow: var(--shadow-md);
        color: #fff;
    }
    .alerts-hero::before { content: ''; position: absolute; inset-inline-start: -4rem; bottom: -7rem; width: 17rem; height: 17rem; border: 2rem solid rgba(255,255,255,.06); border-radius: 50%; }
    .alerts-hero > * { position: relative; z-index: 1; }
    .alerts-hero__eyebrow { display: inline-flex; align-items: center; gap: .45rem; color: #cefff1; font-size: .68rem; font-weight: 900; }
    .alerts-hero__eyebrow i { width: .55rem; height: .55rem; border: 2px solid rgba(255,255,255,.55); border-radius: 50%; background: #66f0c8; box-shadow: 0 0 0 .3rem rgba(102,240,200,.14); }
    .alerts-hero h1 { margin: .35rem 0 .45rem; color: #fff; font-size: clamp(1.35rem, 2.5vw, 2rem); }
    .alerts-hero p { max-width: 43rem; margin: 0; color: rgba(255,255,255,.8); font-size: .8rem; line-height: 1.8; }
    .alerts-hero__summary { display: grid; min-width: 12rem; padding: 1rem; border: 1px solid rgba(255,255,255,.2); border-radius: 1rem; background: rgba(2,31,26,.24); text-align: center; backdrop-filter: blur(8px); }
    .alerts-hero__summary > span { color: rgba(255,255,255,.72); font-size: .65rem; font-weight: 800; }
    .alerts-hero__summary strong { color: #fff; font-size: 2.2rem; line-height: 1.35; }
    .alerts-hero__summary a { color: #c9fff0; font-size: .65rem; font-weight: 850; }
    .alert-stat { overflow: hidden; }
    .alert-stat small, .stat-card > small { color: var(--text-muted); font-size: .6rem; font-weight: 700; }
    .alert-stat--critical { border-top: 3px solid #d74b42; }
    .alert-stat--critical .stat-card__icon { background: #fff0ee; color: #b82f28; }
    .alert-stat--warning { border-top: 3px solid #e39a23; }
    .alert-stat--warning .stat-card__icon { background: #fff6e2; color: #a66508; }
    .alert-stat--info { border-top: 3px solid #3a83a9; }
    .alert-stat--info .stat-card__icon { background: #edf7fb; color: #226b91; }
    .alert-filters { grid-template-columns: minmax(13rem, 1.4fr) repeat(3, minmax(8rem, .7fr)) auto auto !important; }
    .alert-center-list { overflow: hidden; border: 1px solid var(--line); border-radius: var(--radius-lg); background: #f5f9f7; box-shadow: var(--shadow-sm); }
    .alert-center-list__head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1rem 1.15rem; border-bottom: 1px solid var(--line); background: #fff; }
    .alert-center-list__head span { color: var(--accent); font-size: .63rem; font-weight: 900; }
    .alert-center-list__head h2 { margin: .15rem 0 0; color: var(--text-primary); font-size: .9rem; }
    .alert-center-list__head small { color: var(--text-muted); font-size: .64rem; }
    .alert-items { display: grid; gap: .7rem; padding: .9rem; }
    .alert-item { display: grid; grid-template-columns: 3.25rem minmax(0, 1fr) auto; align-items: center; gap: .85rem; padding: .85rem; border: 1px solid #dce8e3; border-inline-start-width: 4px; border-radius: .9rem; background: #fff; box-shadow: 0 5px 16px rgba(9,57,45,.04); }
    .alert-item--critical { border-inline-start-color: #d74b42; }
    .alert-item--warning { border-inline-start-color: #e39a23; }
    .alert-item--info { border-inline-start-color: #3a83a9; }
    .alert-item__signal { display: grid; place-items: center; width: 3.25rem; height: 3.25rem; border-radius: .85rem; background: #eff5f2; color: var(--text-primary); font-size: 1.1rem; font-weight: 900; }
    .alert-item--critical .alert-item__signal { background: #fff0ee; color: #b82f28; }
    .alert-item--warning .alert-item__signal { background: #fff6e2; color: #a66508; }
    .alert-item--info .alert-item__signal { background: #edf7fb; color: #226b91; }
    .alert-item__labels { display: flex; align-items: center; gap: .4rem; margin-bottom: .25rem; }
    .alert-severity, .alert-type { display: inline-flex; padding: .25rem .5rem; border-radius: 999px; font-size: .56rem; font-weight: 900; }
    .alert-severity--critical { background: #fff0ee; color: #b82f28; }
    .alert-severity--warning { background: #fff6e2; color: #9a6209; }
    .alert-severity--info { background: #edf7fb; color: #226b91; }
    .alert-type { background: #eef5f2; color: #567069; }
    .alert-item h3 { margin: 0 0 .18rem; color: var(--text-primary); font-size: .82rem; }
    .alert-item p { margin: 0; color: var(--text-muted); font-size: .7rem; line-height: 1.7; }
    .alert-item__meta { display: flex; flex-wrap: wrap; gap: .35rem .8rem; margin-top: .45rem; color: #687d76; font-size: .59rem; }
    .alert-item__meta b { color: #47625a; }
    .alert-item__action { display: inline-flex; align-items: center; justify-content: center; gap: .35rem; min-height: 2.45rem; padding: .55rem .75rem; border: 1px solid #bdd9cf; border-radius: .7rem; background: #f5fbf8; color: var(--accent-dark); font-size: .65rem; font-weight: 900; text-decoration: none; white-space: nowrap; }
    .alert-item__action:hover { border-color: var(--accent); background: var(--accent); color: #fff; }
    .alert-empty { display: grid; justify-items: center; gap: .4rem; padding: 2.5rem 1rem; text-align: center; }
    .alert-empty > span { display: grid; place-items: center; width: 3.5rem; height: 3.5rem; border-radius: 1rem; background: var(--accent-soft); color: var(--accent); font-size: 1.4rem; font-weight: 900; }
    .alert-empty h2 { margin: .35rem 0 0; color: var(--text-primary); font-size: 1rem; }
    .alert-empty p { margin: 0 0 .5rem; color: var(--text-muted); font-size: .72rem; }
    .alert-settings-card { overflow: hidden; border: 1px solid var(--line); border-radius: var(--radius-lg); background: #fff; box-shadow: var(--shadow-sm); scroll-margin-top: 5rem; transition: box-shadow .25s ease, border-color .25s ease; }
    .alert-settings-card.is-open { border-color: color-mix(in srgb, var(--accent) 35%, var(--line)); box-shadow: var(--shadow-md, 0 10px 28px rgba(9,57,45,.08)); }
    .alert-settings-toggle { display: flex; align-items: center; justify-content: space-between; width: 100%; gap: .9rem; min-height: 4.5rem; padding: .9rem 1.1rem; border: 0; background: transparent; cursor: pointer; text-align: start; font: inherit; }
    .alert-settings-toggle:hover { background: var(--surface-muted); }
    .alert-settings-toggle:focus-visible { outline: 2px solid var(--accent); outline-offset: -2px; }
    /* Icon + title grouped as one flex item (not spread individually across the button) so
       they sit together at the reading-start edge, with a single predictable gap opening
       up before the chevron — not an awkward gap splitting the title from its own icon. */
    .alert-settings-toggle__lead { display: flex; align-items: center; min-width: 0; gap: .9rem; }
    .alert-settings-toggle__icon { display: grid; flex: none; place-items: center; width: 2.3rem; height: 2.3rem; border-radius: .7rem; background: var(--accent-soft); color: var(--accent); transition: transform .3s ease; }
    .alert-settings-toggle__icon svg { width: 1.15rem; height: 1.15rem; }
    .alert-settings-card.is-open .alert-settings-toggle__icon { transform: rotate(45deg); }
    .alert-settings-toggle__text { min-width: 0; display: grid; gap: .15rem; }
    .alert-settings-toggle__text b { color: var(--text-primary); font-size: .82rem; }
    .alert-settings-toggle__text small { color: var(--text-muted); font-size: .62rem; }
    .alert-settings-toggle__chevron { display: grid; flex: none; place-items: center; width: 2rem; height: 2rem; border-radius: .65rem; background: var(--surface-muted); color: var(--text-muted); font-style: normal; transition: transform .3s ease, background-color .3s ease, color .3s ease; }
    .alert-settings-card.is-open .alert-settings-toggle__chevron { transform: rotate(180deg); background: var(--accent-soft); color: var(--accent); }
    /* CSS-grid `0fr → 1fr` height animation: no JS height measurement needed, and it
       adapts automatically if the form's own content height ever changes. */
    .alert-settings-collapse { display: grid; grid-template-rows: 0fr; transition: grid-template-rows .3s ease; }
    .alert-settings-card.is-open .alert-settings-collapse { grid-template-rows: 1fr; }
    .alert-settings-collapse__inner { min-height: 0; overflow: hidden; }
    .alert-settings-form { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .75rem; padding: 1rem; border-top: 1px solid var(--line); background: #f6faf8; }
    .alert-settings-form label { display: grid; align-content: start; gap: .4rem; padding: .75rem; border: 1px solid #deebe6; border-radius: .85rem; background: #fff; transition: border-color .2s ease, box-shadow .2s ease; }
    .alert-settings-form label:focus-within { border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-soft); }
    .alert-settings-form label > span { color: var(--text-primary); font-size: .68rem; font-weight: 900; }
    .alert-settings-form label > small { color: var(--text-muted); font-size: .58rem; line-height: 1.6; }
    .input-with-unit { display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: center; }
    .input-with-unit input { border-start-end-radius: 0; border-end-end-radius: 0; }
    .input-with-unit b { display: grid; place-items: center; min-width: 3.2rem; height: 100%; border: 1px solid var(--line); border-inline-start: 0; border-start-end-radius: .7rem; border-end-end-radius: .7rem; background: #eff5f2; color: #60766f; font-size: .62rem; }
    .alert-settings-form__action { display: flex; align-items: center; gap: .75rem; grid-column: 1 / -1; padding-top: .25rem; }
    .alert-settings-form__action p { margin: 0; color: var(--text-muted); font-size: .6rem; }
    @media (prefers-reduced-motion: reduce) {
        .alert-settings-collapse, .alert-settings-toggle__icon, .alert-settings-toggle__chevron, .alert-settings-card { transition: none !important; }
    }
    .dashboard-alerts-card { overflow: hidden; border: 1px solid var(--line); border-radius: var(--radius-lg); background: #fff; box-shadow: var(--shadow-sm); }
    .dashboard-alerts-card__head { display: grid; grid-template-columns: minmax(0, 1fr) auto auto; align-items: center; gap: 1rem; padding: .85rem 1rem; border-bottom: 1px solid var(--line); background: linear-gradient(135deg, #f1faf6, #fff); }
    .dashboard-alerts-card__head > div:first-child > span { color: var(--accent); font-size: .58rem; font-weight: 900; }
    .dashboard-alerts-card__head h2 { margin: .15rem 0 0; color: var(--text-primary); font-size: .84rem; }
    .dashboard-alerts-card__head > a { color: var(--accent-dark); font-size: .65rem; font-weight: 900; }
    .dashboard-alerts-card__count { display: flex; align-items: center; gap: .4rem; padding: .35rem .6rem; border-radius: .7rem; background: #fff3e4; color: #8f580b; }
    .dashboard-alerts-card__count strong { font-size: 1rem; }
    .dashboard-alerts-card__count span { font-size: .56rem; font-weight: 850; }
    .dashboard-alerts-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .55rem; padding: .7rem; }
    .dashboard-alert { display: grid; grid-template-columns: 2.35rem minmax(0, 1fr) auto; align-items: center; gap: .55rem; min-width: 0; padding: .6rem; border: 1px solid #e0e9e5; border-radius: .75rem; background: #fafcfb; color: var(--text-primary); text-decoration: none; }
    .dashboard-alert__signal { display: grid; place-items: center; width: 2.35rem; height: 2.35rem; border-radius: .65rem; background: #edf4f1; font-weight: 900; }
    .dashboard-alert > span:nth-child(2) { display: grid; min-width: 0; }
    .dashboard-alert b { overflow: hidden; font-size: .68rem; text-overflow: ellipsis; white-space: nowrap; }
    .dashboard-alert small { overflow: hidden; color: var(--text-muted); font-size: .56rem; text-overflow: ellipsis; white-space: nowrap; }
    .dashboard-alert i { color: #71877f; font-style: normal; }
    .dashboard-alert--critical .dashboard-alert__signal { background: #fff0ee; color: #b82f28; }
    .dashboard-alert--warning .dashboard-alert__signal { background: #fff6e2; color: #9a6209; }
    .dashboard-alert--info .dashboard-alert__signal { background: #edf7fb; color: #226b91; }
    .dashboard-alerts-empty { grid-column: 1 / -1; padding: 1rem; color: var(--text-muted); font-size: .68rem; text-align: center; }

    @media (max-width: 1100px) {
        .alert-filters { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
        .alert-settings-form { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 767px) {
        .alerts-hero { align-items: stretch; flex-direction: column; min-height: 0; padding: 1.1rem; }
        .alerts-hero__summary { min-width: 0; }
        .alert-filters { grid-template-columns: minmax(0, 1fr) !important; }
        .alert-center-list__head { align-items: flex-start; flex-direction: column; }
        .alert-item { grid-template-columns: 2.8rem minmax(0, 1fr); align-items: start; }
        .alert-item__signal { width: 2.8rem; height: 2.8rem; }
        .alert-item__action { grid-column: 1 / -1; width: 100%; }
        .alert-settings-form { grid-template-columns: minmax(0, 1fr); }
        .alert-settings-form__action { align-items: stretch; flex-direction: column; }
        .alert-settings-form__action > * { width: 100%; }
        .dashboard-alerts-card__head { grid-template-columns: minmax(0, 1fr) auto; }
        .dashboard-alerts-card__head > a { grid-column: 1 / -1; }
        .dashboard-alerts-list { grid-template-columns: minmax(0, 1fr); }
    }

    @media (max-width: 430px) {
        .alert-stats { grid-template-columns: minmax(0, 1fr) !important; }
        .alert-item__meta { display: grid; grid-template-columns: minmax(0, 1fr); }
    }

    /* Inventory item profile. */
    .inventory-profile-hero {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto auto;
        align-items: center;
        gap: 1.2rem;
        min-height: 11rem;
        padding: 1.45rem 1.55rem;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: var(--radius-lg);
        background: linear-gradient(130deg, #103c33 0%, #0a7963 58%, #35b792 100%);
        box-shadow: var(--shadow-md);
        color: #fff;
    }
    .inventory-profile-hero::after { content: ''; position: absolute; inset-inline-end: -5rem; top: -7rem; width: 19rem; height: 19rem; border: 2.2rem solid rgba(255,255,255,.07); border-radius: 50%; }
    .inventory-profile-hero--warning { background: linear-gradient(130deg, #523813 0%, #9c6a14 58%, #dba33c 100%); }
    .inventory-profile-hero--critical { background: linear-gradient(130deg, #512521 0%, #9e382f 58%, #dc675b 100%); }
    .inventory-profile-hero > * { position: relative; z-index: 1; }
    .inventory-profile-hero__eyebrow { color: rgba(255,255,255,.72); font-size: .66rem; font-weight: 900; }
    .inventory-profile-hero h1 { max-width: 48rem; margin: .35rem 0 .7rem; color: #fff; font-size: clamp(1.3rem, 2.4vw, 1.9rem); line-height: 1.45; }
    .inventory-profile-hero__meta { display: flex; flex-wrap: wrap; gap: .45rem; }
    .inventory-profile-hero__meta span { display: inline-flex; align-items: center; gap: .35rem; padding: .3rem .55rem; border: 1px solid rgba(255,255,255,.16); border-radius: 999px; background: rgba(2,31,26,.16); color: rgba(255,255,255,.85); font-size: .58rem; }
    .inventory-profile-hero__meta b { color: #fff; }
    .inventory-profile-hero__meta i { font-style: normal; }
    .inventory-profile-hero__quantity { display: grid; justify-items: center; min-width: 9.5rem; padding: .85rem 1rem; border: 1px solid rgba(255,255,255,.2); border-radius: 1rem; background: rgba(2,31,26,.2); backdrop-filter: blur(8px); }
    .inventory-profile-hero__quantity span, .inventory-profile-hero__quantity small { color: rgba(255,255,255,.7); font-size: .6rem; font-weight: 800; }
    .inventory-profile-hero__quantity strong { color: #fff; font-size: 2.25rem; line-height: 1.3; }
    .inventory-profile-hero__actions { display: grid; gap: .45rem; min-width: 8.5rem; }
    .inventory-profile-hero__actions .btn-secondary { border-color: rgba(255,255,255,.35); background: rgba(255,255,255,.12); color: #fff; }
    .inventory-health { display: inline-flex; align-items: center; justify-content: center; min-height: 2.25rem; padding: .4rem .65rem; border-radius: .7rem; background: rgba(255,255,255,.92); color: #0a715d; font-size: .68rem; font-weight: 900; }
    .inventory-health--warning { color: #8d5a08; }
    .inventory-health--critical { color: #a82f27; }
    .inventory-hero-link { color: rgba(255,255,255,.78); font-size: .62rem; font-weight: 850; text-align: center; }
    .inventory-insight-grid { display: grid; grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr); gap: .85rem; }
    .inventory-health-card, .inventory-trend-card, .inventory-movement-card { overflow: hidden; border: 1px solid var(--line); border-radius: var(--radius-lg); background: #fff; box-shadow: var(--shadow-sm); }
    .inventory-health-card__body { display: grid; grid-template-columns: minmax(8rem, .65fr) minmax(0, 1.35fr); align-items: stretch; gap: .75rem; padding: .85rem; }
    .inventory-stock-gauge { display: grid; place-items: center; align-content: center; gap: .15rem; min-height: 9rem; padding: .8rem; border: 1px solid #cce4dc; border-radius: 1rem; background: radial-gradient(circle at 50% 35%, #fff 0%, #eef9f5 75%); text-align: center; }
    .inventory-stock-gauge span { color: var(--text-muted); font-size: .6rem; font-weight: 850; }
    .inventory-stock-gauge strong { color: #08715c; font-size: 1.3rem; }
    .inventory-stock-gauge small { color: var(--text-muted); font-size: .55rem; }
    .inventory-stock-gauge--warning { border-color: #ead4a6; background: #fff9eb; }
    .inventory-stock-gauge--warning strong { color: #99620d; }
    .inventory-stock-gauge--critical { border-color: #edc0bb; background: #fff3f1; }
    .inventory-stock-gauge--critical strong { color: #ae342c; }
    .inventory-health-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .55rem; margin: 0; }
    .inventory-health-list > div { display: grid; align-content: center; gap: .2rem; min-height: 4.2rem; padding: .65rem; border: 1px solid #e2ebe7; border-radius: .8rem; background: #fafcfb; }
    .inventory-health-list dt { color: var(--text-muted); font-size: .58rem; font-weight: 850; }
    .inventory-health-list dd { margin: 0; color: var(--text-primary); font-size: 1rem; font-weight: 900; }
    .inventory-health-list > .is-alert { border-color: #e4c684; background: #fff9eb; }
    .inventory-health-list > .is-warning { border-color: #ead4a6; background: #fff9eb; }
    .inventory-health-list > .is-danger { border-color: #edc0bb; background: #fff3f1; }
    .inventory-health-list > .is-danger dd { color: #ae342c; }
    .inventory-trend-bars { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); align-items: end; gap: .55rem; min-height: 11rem; padding: 1rem .9rem .75rem; }
    .inventory-trend-bars__item { display: grid; justify-items: center; gap: .3rem; min-width: 0; color: var(--text-muted); font-size: .55rem; }
    .inventory-trend-bars__item > span { color: var(--text-primary); font-weight: 900; }
    .inventory-trend-bars__item > div { display: flex; align-items: flex-end; width: min(2.3rem, 80%); height: 6.6rem; overflow: hidden; border-radius: .55rem; background: #edf4f1; }
    .inventory-trend-bars__item i { width: 100%; border-radius: .55rem; background: linear-gradient(180deg, #3dc39f, #0b7b65); box-shadow: 0 6px 14px rgba(11,123,101,.22); }
    .inventory-trend-bars__item small { font-size: .52rem; }
    .panel-kicker { display: block; color: var(--accent); font-size: .52rem; font-weight: 900; letter-spacing: .05em; text-transform: uppercase; }
    .batch-balance-progress { display: inline-flex; width: 5.2rem; height: .42rem; margin-inline-end: .35rem; overflow: hidden; border-radius: 999px; background: #e6eeeb; vertical-align: middle; }
    .batch-balance-progress > span { border-radius: inherit; background: linear-gradient(90deg, #10a886, #52c7a7); }
    .inventory-batches-profile td > small { color: var(--text-muted); font-size: .56rem; }
    .text-danger { color: var(--danger) !important; font-weight: 800; }
    .inventory-operations-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .85rem; }
    .compact-record-table { font-size: .72rem !important; }
    .compact-record-table th, .compact-record-table td { padding-block: .68rem !important; }
    .transfer-direction { display: inline-flex; align-items: center; justify-content: center; min-width: 3.6rem; padding: .25rem .5rem; border-radius: 999px; font-size: .58rem; font-weight: 900; }
    .transfer-direction--in { background: #e8f8f2; color: #08705a; }
    .transfer-direction--out { background: #fff3e5; color: #9a6109; }
    .inventory-movement-list { display: grid; padding: .65rem 1rem 1rem; }
    .inventory-movement { position: relative; display: grid; grid-template-columns: 2.6rem minmax(0, 1fr) auto; align-items: center; gap: .7rem; min-height: 4.8rem; padding: .65rem 0; border-bottom: 1px solid #e6eeeb; }
    .inventory-movement:last-child { border-bottom: 0; }
    .inventory-movement::before { content: ''; position: absolute; top: calc(50% + 1.3rem); bottom: calc(-50% + 1.3rem); inset-inline-start: 1.28rem; width: 1px; background: #dce7e2; }
    .inventory-movement:last-child::before { display: none; }
    .inventory-movement__marker { position: relative; z-index: 1; display: grid; place-items: center; width: 2.6rem; height: 2.6rem; border-radius: .75rem; background: #edf4f1; color: #657a73; font-size: .9rem; font-weight: 900; }
    .inventory-movement--in .inventory-movement__marker { background: #e8f8f2; color: #08705a; }
    .inventory-movement--out .inventory-movement__marker { background: #fff3e5; color: #9a6109; }
    .inventory-movement > div:nth-child(2) > span { color: var(--accent); font-size: .55rem; font-weight: 900; }
    .inventory-movement h4 { margin: .15rem 0; color: var(--text-primary); font-size: .7rem; }
    .inventory-movement small { color: var(--text-muted); font-size: .56rem; }
    .inventory-movement small i { font-style: normal; }
    .inventory-movement__numbers { display: grid; justify-items: end; gap: .15rem; }
    .inventory-movement__numbers strong { color: var(--text-primary); font-size: .9rem; }
    .inventory-movement--in .inventory-movement__numbers strong { color: #08705a; }
    .inventory-movement--out .inventory-movement__numbers strong { color: #a7650a; }
    .inventory-movement__numbers span { color: var(--text-muted); font-size: .55rem; }

    @media (max-width: 1100px) {
        .inventory-profile-hero { grid-template-columns: minmax(0, 1fr) auto; }
        .inventory-profile-hero__actions { grid-column: 1 / -1; grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .inventory-profile-hero__actions > * { justify-content: center; }
        .inventory-insight-grid { grid-template-columns: minmax(0, 1fr); }
    }

    @media (max-width: 900px) {
        .inventory-operations-grid { grid-template-columns: minmax(0, 1fr); }
        .inventory-health-card__body { grid-template-columns: minmax(0, 1fr); }
        .inventory-stock-gauge { min-height: 6.5rem; }
    }

    @media (max-width: 767px) {
        .inventory-profile-hero { grid-template-columns: minmax(0, 1fr); min-height: 0; padding: 1.1rem; }
        .inventory-profile-hero__quantity { min-width: 0; }
        .inventory-profile-hero__actions { grid-column: 1; grid-template-columns: minmax(0, 1fr); }
        .inventory-profile-stats { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
        .inventory-movement { grid-template-columns: 2.35rem minmax(0, 1fr); align-items: start; }
        .inventory-movement__marker { width: 2.35rem; height: 2.35rem; }
        .inventory-movement::before { inset-inline-start: 1.16rem; }
        .inventory-movement__numbers { grid-column: 2; justify-items: start; }
    }

    @media (max-width: 520px) {
        .inventory-profile-stats { grid-template-columns: minmax(0, 1fr) !important; }
        .inventory-health-list { grid-template-columns: minmax(0, 1fr); }
        .inventory-trend-bars { gap: .2rem; padding-inline: .4rem; }
        .inventory-trend-bars__item > div { width: 1.25rem; }
        .inventory-trend-bars__item small { font-size: .44rem; }
    }

    /* Professional access control and per-user permission management. */
    .users-command-hero,
    .permission-page-hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
        overflow: hidden;
        padding: 1.35rem 1.5rem;
        border: 1px solid #d3e7df;
        border-radius: 1.2rem;
        background: linear-gradient(120deg, #fff 0%, #f1faf6 68%, #dff3eb 100%);
        box-shadow: 0 14px 36px rgba(19, 67, 53, .075);
    }
    .users-command-hero::after,
    .permission-page-hero::after {
        content: '';
        position: absolute;
        inset-inline-end: -4rem;
        top: -6rem;
        width: 15rem;
        height: 15rem;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(12, 139, 111, .15), transparent 68%);
        pointer-events: none;
    }
    .users-command-hero > div > span,
    .permission-page-hero__identity > div > span { color: #0a8068; font-size: .67rem; font-weight: 900; }
    .users-command-hero h2,
    .permission-page-hero h2 { margin: .18rem 0 0; color: var(--text-primary); font-size: clamp(1.25rem, 2.4vw, 1.75rem); }
    .users-command-hero p,
    .permission-page-hero p { margin: .35rem 0 0; color: var(--text-muted); font-size: .75rem; }
    .users-command-hero > .btn-primary { z-index: 1; flex: 0 0 auto; }

    .users-security-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: .75rem;
    }
    .users-security-stats article {
        position: relative;
        display: grid;
        gap: .12rem;
        overflow: hidden;
        padding: .9rem 1rem;
        border: 1px solid #d9e8e2;
        border-radius: .95rem;
        background: #fff;
        box-shadow: 0 8px 22px rgba(20, 62, 50, .055);
    }
    .users-security-stats article::before { content: ''; position: absolute; inset-block: .7rem; inset-inline-start: 0; width: .2rem; border-radius: 2rem; background: #a8d7c8; }
    .users-security-stats article.is-success::before { background: #0e9578; }
    .users-security-stats article.is-muted::before { background: #9aa9a4; }
    .users-security-stats article.is-custom::before { background: #7c63c7; }
    .users-security-stats span { color: var(--text-muted); font-size: .61rem; font-weight: 750; }
    .users-security-stats strong { color: var(--text-primary); font-size: 1.25rem; }
    .users-security-stats small { color: #83978f; font-size: .52rem; }

    .users-filter-bar {
        display: grid;
        grid-template-columns: minmax(14rem, 2fr) repeat(3, minmax(9rem, 1fr)) auto auto;
        align-items: end;
        gap: .65rem;
        padding: 1rem;
        border: 1px solid #d6e7e0;
        border-radius: 1rem;
        background: rgba(255, 255, 255, .95);
        box-shadow: 0 10px 28px rgba(22, 66, 52, .055);
    }
    .users-filter-bar .search-field { min-width: 0; }
    .users-filter-bar > button,
    .users-filter-bar > a { min-height: 3rem; }

    .user-account-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .8rem; }
    .user-account-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        overflow: hidden;
        border: 1px solid #d5e6df;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 10px 26px rgba(18, 60, 48, .06);
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }
    .user-account-card:hover { transform: translateY(-2px); border-color: #add4c5; box-shadow: 0 15px 32px rgba(18, 60, 48, .09); }
    .user-account-card.is-inactive { background: #fafbfa; filter: saturate(.75); }
    .user-account-card > header { display: grid; grid-template-columns: 2.7rem minmax(0, 1fr) auto; align-items: center; gap: .65rem; padding: .9rem; border-bottom: 1px solid #e4eee9; }
    .user-account-card__avatar,
    .permission-page-avatar {
        display: grid;
        place-items: center;
        width: 2.7rem;
        height: 2.7rem;
        border-radius: .82rem;
        background: linear-gradient(145deg, #0a8068, #18ad8a);
        color: #fff;
        font-size: 1rem;
        font-weight: 900;
        box-shadow: 0 8px 18px rgba(10, 128, 104, .19);
    }
    .user-account-card h3 { margin: 0; color: var(--text-primary); font-size: .78rem; overflow-wrap: anywhere; }
    .user-account-card header p { margin: .15rem 0 0; color: var(--text-muted); font-size: .58rem; text-align: start; overflow-wrap: anywhere; }
    .user-status-badge { display: inline-flex; align-items: center; gap: .3rem; padding: .3rem .48rem; border-radius: 2rem; font-size: .54rem; font-weight: 900; white-space: nowrap; }
    .user-status-badge::before { content: ''; width: .38rem; height: .38rem; border-radius: 50%; }
    .user-status-badge.is-active { background: #e5f7ef; color: #087159; }
    .user-status-badge.is-active::before { background: #0b9b78; box-shadow: 0 0 0 3px rgba(11, 155, 120, .1); }
    .user-status-badge.is-inactive { background: #f1f3f2; color: #697a74; }
    .user-status-badge.is-inactive::before { background: #8b9994; }
    .user-account-card__role { display: flex; justify-content: space-between; gap: .75rem; padding: .65rem .9rem; background: #f4faf7; }
    .user-account-card__role span { color: #24594c; font-size: .67rem; font-weight: 900; }
    .user-account-card__role small { color: #7a8e87; font-size: .55rem; }
    .user-account-card dl { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .5rem; margin: 0; padding: .8rem .9rem; }
    .user-account-card dl div { min-width: 0; padding: .48rem; border: 1px solid #e1ece7; border-radius: .65rem; background: #fbfdfc; }
    .user-account-card dt { color: #7a8e87; font-size: .51rem; }
    .user-account-card dd { margin: .15rem 0 0; color: var(--text-primary); font-size: .62rem; font-weight: 850; overflow-wrap: anywhere; }
    .user-account-card > footer { display: flex; flex-wrap: wrap; gap: .4rem; margin-top: auto; padding: .75rem .9rem; border-top: 1px solid #e3ede9; }
    .user-account-card > footer form { display: inline-flex; }
    .user-card-action { display: inline-flex; align-items: center; justify-content: center; min-height: 2rem; padding: .35rem .55rem; border: 1px solid #cfe1da; border-radius: .55rem; background: #fff; color: #315c51; font-family: inherit; font-size: .56rem; font-weight: 850; text-decoration: none; cursor: pointer; }
    .user-card-action.is-primary { border-color: #a9d7c8; background: #eaf7f2; color: #08715b; }
    .user-card-action.is-danger { border-color: #f1cbc6; background: #fff8f7; color: #b14135; }
    .user-account-empty { grid-column: 1 / -1; }
    .users-pager { border: 1px solid #d8e7e1; border-radius: .9rem; background: #fff; }

    .user-access-page .form-hero,
    .user-profile-edit-page .form-hero { max-width: none; }
    .user-access-form { display: block !important; width: 100%; max-width: none !important; padding: 0 !important; overflow: hidden; }
    .user-access-form > .user-form-section,
    .user-access-form > .permission-editor { width: 100%; grid-column: 1 / -1; }
    .user-form-section,
    .permission-editor { padding: 1.15rem; }
    .permission-editor { border-top: 1px solid #dce9e4; background: #fbfdfc; }
    .permission-editor label::before { display: none !important; content: none !important; }
    .user-form-section__head { display: flex; align-items: flex-start; gap: .7rem; margin-bottom: 1rem; }
    .user-form-section__number { display: grid; place-items: center; flex: 0 0 auto; width: 2rem; height: 2rem; border-radius: .62rem; background: #e4f4ee; color: #08735d; font-size: .62rem; font-weight: 900; }
    .user-form-section__head h3 { margin: 0; color: var(--text-primary); font-size: .95rem; }
    .user-form-section__head p { margin: .22rem 0 0; color: var(--text-muted); font-size: .68rem; }
    .user-profile-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .8rem; }
    .user-profile-fields .search-field { min-width: 0; }
    .user-profile-fields .search-field small { display: block; margin-top: .3rem; color: var(--text-muted); font-size: .52rem; }

    .permission-lock-notice { display: flex; align-items: center; gap: .65rem; margin-bottom: .8rem; padding: .7rem .8rem; border: 1px solid #ead7ac; border-radius: .75rem; background: #fff9eb; color: #72531a; }
    .permission-lock-notice strong { flex: 0 0 auto; font-size: .65rem; }
    .permission-lock-notice span { font-size: .57rem; }
    .permission-role-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .65rem; }
    .permission-role-card { position: relative; display: grid; grid-template-columns: 2.25rem minmax(0, 1fr); gap: .55rem; min-width: 0; padding: .72rem; border: 1px solid #d9e7e1; border-radius: .85rem; background: #fff; cursor: pointer; transition: border-color .18s ease, box-shadow .18s ease, transform .18s ease; }
    .permission-role-card:has(input:checked) { border-color: #199777; box-shadow: 0 0 0 3px rgba(25, 151, 119, .1); transform: translateY(-1px); }
    .permission-role-card > input { position: absolute; opacity: 0; pointer-events: none; }
    .permission-role-card__mark { display: grid; place-items: center; width: 2.25rem; height: 2.25rem; border-radius: .65rem; background: #edf7f3; color: #0a7b64; font-size: .82rem; font-weight: 900; }
    .permission-role-card:has(input:checked) .permission-role-card__mark { background: #0d8b70; color: #fff; }
    .permission-role-card__copy { min-width: 0; }
    .permission-role-card__copy strong { display: block; color: var(--text-primary); font-size: .75rem; }
    .permission-role-card__copy small { display: block; margin-top: .16rem; color: var(--text-muted); font-size: .58rem; line-height: 1.6; }
    .permission-role-card__count { grid-column: 1 / -1; justify-self: start; padding: .23rem .4rem; border-radius: 1rem; background: #f1f6f4; color: #6d837b; font-size: .55rem; font-weight: 800; }

    .account-status-control { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-top: .75rem; padding: .75rem .85rem; border: 1px solid #dce9e4; border-radius: .8rem; background: #fff; }
    .account-status-control > div strong { display: block; color: var(--text-primary); font-size: .75rem; }
    .account-status-control > div span { display: block; margin-top: .15rem; color: var(--text-muted); font-size: .6rem; }
    .status-switch { display: flex; align-items: center; gap: .45rem; cursor: pointer; }
    .status-switch input[type="checkbox"] { position: absolute; opacity: 0; }
    .status-switch > span { position: relative; width: 2.5rem; height: 1.35rem; border-radius: 2rem; background: #cbd7d2; transition: background .2s ease; }
    .status-switch > span::after { content: ''; position: absolute; top: .18rem; inset-inline-start: .18rem; width: .99rem; height: .99rem; border-radius: 50%; background: #fff; box-shadow: 0 2px 6px rgba(20, 50, 41, .2); transition: transform .2s ease; }
    .status-switch input:checked + span { background: #0c9677; }
    .status-switch input:checked + span::after { transform: translateX(-1.15rem); }
    .status-switch b { min-width: 2.6rem; color: #426159; font-size: .6rem; }

    .permission-mode-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)) auto; align-items: stretch; gap: .65rem; margin-top: .75rem; }
    .permission-mode-option { position: relative; display: flex; align-items: flex-start; gap: .5rem; padding: .7rem; border: 1px solid #d9e7e1; border-radius: .8rem; background: #fff; cursor: pointer; }
    .permission-mode-option:has(input:checked) { border-color: #159274; background: #f2faf7; }
    .permission-mode-option input { margin-top: .15rem; accent-color: #0c8c70; }
    .permission-mode-option strong { display: block; color: var(--text-primary); font-size: .72rem; }
    .permission-mode-option small { display: block; margin-top: .15rem; color: var(--text-muted); font-size: .58rem; }
    .permission-selection-summary { display: grid; place-items: center; min-width: 6rem; padding: .55rem .8rem; border-radius: .8rem; background: #123f34; color: #fff; text-align: center; }
    .permission-selection-summary span { font-size: .5rem; color: #cde9df; }
    .permission-selection-summary strong { font-size: 1.15rem; }

    .permission-groups { display: grid; gap: .65rem; margin-top: .8rem; }
    .permission-group { overflow: hidden; border: 1px solid #dbe8e3; border-radius: .85rem; background: #fff; }
    .permission-group > summary { display: flex; align-items: center; justify-content: space-between; gap: .75rem; padding: .82rem .9rem; background: #f3f8f6; cursor: pointer; list-style: none; }
    .permission-group > summary::-webkit-details-marker { display: none; }
    .permission-group[open] > summary { border-bottom: 1px solid #e0eae6; background: #edf7f3; }
    .permission-group h4 { margin: 0; color: var(--text-primary); font-size: .76rem; }
    .permission-group summary p { margin: .14rem 0 0; color: var(--text-muted); font-size: .58rem; }
    .permission-group__summary-meta { display: flex; align-items: center; gap: .65rem; flex: 0 0 auto; color: #4f7067; font-size: .62rem; font-weight: 850; }
    .permission-group__summary-meta i { width: .62rem; height: .62rem; border-inline-end: 2px solid #3f6f62; border-bottom: 2px solid #3f6f62; transform: rotate(45deg); transition: transform .18s ease; }
    .permission-group[open] .permission-group__summary-meta i { transform: rotate(225deg); }
    .permission-group__body { padding: .75rem; }
    .permission-group__tools { display: flex; align-items: center; justify-content: flex-end; gap: .4rem; margin-bottom: .55rem; }
    .permission-group__tools button { padding: .35rem .55rem; border: 1px solid #cadfd7; border-radius: .48rem; background: #fff; color: #286052; font-family: inherit; font-size: .58rem; font-weight: 850; cursor: pointer; }
    .permission-check-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .5rem; padding: 0; }
    .permission-check { position: relative; display: grid; grid-template-columns: 1.45rem minmax(0, 1fr); gap: .48rem; min-width: 0; padding: .55rem; border: 1px solid #e1ebe7; border-radius: .65rem; background: #fff; cursor: pointer; }
    .permission-check:has(input:checked) { border-color: #a9d8c9; background: #f2faf7; }
    .permission-check > input { position: absolute; opacity: 0; }
    .permission-check__box { display: grid; place-items: center; width: 1.35rem; height: 1.35rem; border: 1px solid #c8dad3; border-radius: .4rem; color: transparent; font-size: .65rem; font-weight: 900; }
    .permission-check input:checked + .permission-check__box { border-color: #0d8e72; background: #0d8e72; color: #fff; }
    .permission-check input:disabled + .permission-check__box { opacity: .75; }
    .permission-check strong { display: block; color: var(--text-primary); font-size: .66rem; }
    .permission-check small { display: block; margin-top: .12rem; color: var(--text-muted); font-size: .53rem; line-height: 1.55; }
    .permission-editor:not(.is-custom) .permission-group { opacity: .86; }

    .user-access-form__actions { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: .9rem 1.15rem; border-top: 1px solid #dce9e4; background: #f4f9f7; }
    .user-access-form__actions > div:first-child strong { display: block; color: var(--text-primary); font-size: .63rem; }
    .user-access-form__actions > div:first-child span { display: block; margin-top: .15rem; color: var(--text-muted); font-size: .5rem; }
    .user-access-form__actions > div:last-child { display: flex; gap: .5rem; }

    .permission-page-hero__identity { display: flex; align-items: center; gap: .75rem; min-width: 0; }
    .permission-page-avatar { width: 3.3rem; height: 3.3rem; font-size: 1.2rem; }
    .permission-page-hero__identity p { text-align: start; overflow-wrap: anywhere; }
    .permission-page-hero__meta { z-index: 1; display: flex; flex-wrap: wrap; justify-content: flex-end; gap: .45rem; }
    .permission-page-hero__meta > span:not(.user-status-badge) { padding: .32rem .52rem; border: 1px solid #cfe2da; border-radius: 2rem; background: rgba(255,255,255,.72); color: #48675f; font-size: .53rem; font-weight: 800; }

    .user-profile-edit-grid { display: grid; grid-template-columns: minmax(0, 1.6fr) minmax(15rem, .65fr); align-items: start; gap: .9rem; }
    .user-security-card { display: grid; gap: .65rem; padding: 1rem; border: 1px solid #d7e7e1; border-radius: 1rem; background: linear-gradient(145deg, #fff, #f3faf7); box-shadow: 0 12px 30px rgba(20, 62, 50, .07); }
    .user-security-card > .user-status-badge { justify-self: start; }
    .user-security-card h3 { margin: 0; color: var(--text-primary); font-size: .9rem; }
    .user-security-card > p { margin: 0; color: var(--text-muted); font-size: .58rem; line-height: 1.8; }
    .user-security-card dl { display: grid; gap: .4rem; margin: 0; }
    .user-security-card dl div { display: flex; justify-content: space-between; gap: .65rem; padding: .5rem; border: 1px solid #e0ebe7; border-radius: .6rem; background: #fff; }
    .user-security-card dt { color: var(--text-muted); font-size: .52rem; }
    .user-security-card dd { margin: 0; color: var(--text-primary); font-size: .57rem; font-weight: 850; text-align: end; }
    .user-security-card > .btn-secondary { justify-content: center; width: 100%; }

    @media (max-width: 1180px) {
        .users-security-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .users-filter-bar { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .users-filter-bar__search { grid-column: 1 / -1; }
        .user-account-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .permission-check-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 800px) {
        .permission-role-grid { grid-template-columns: minmax(0, 1fr); }
        .permission-mode-row { grid-template-columns: minmax(0, 1fr); }
        .permission-selection-summary { min-height: 4rem; }
        .user-profile-edit-grid { grid-template-columns: minmax(0, 1fr); }
    }

    @media (max-width: 767px) {
        .users-command-hero,
        .permission-page-hero { align-items: stretch; flex-direction: column; padding: 1rem; }
        .users-command-hero > .btn-primary { width: 100%; }
        .users-filter-bar { grid-template-columns: minmax(0, 1fr); }
        .users-filter-bar__search { grid-column: auto; }
        .users-filter-bar > button,
        .users-filter-bar > a { width: 100%; }
        .user-account-grid { grid-template-columns: minmax(0, 1fr); }
        .user-profile-fields,
        .permission-check-grid { grid-template-columns: minmax(0, 1fr); }
        .permission-group > summary { align-items: center; }
        .permission-group__tools { width: 100%; flex-wrap: wrap; }
        .account-status-control { align-items: flex-start; flex-direction: column; }
        .user-access-form__actions { align-items: stretch; flex-direction: column; }
        .user-access-form__actions > div:last-child { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .permission-page-hero__meta { justify-content: flex-start; }
    }

    @media (max-width: 430px) {
        .users-security-stats { grid-template-columns: minmax(0, 1fr); }
        .user-account-card dl { grid-template-columns: minmax(0, 1fr); }
        .user-access-form__actions > div:last-child { grid-template-columns: minmax(0, 1fr); }
    }

    /* Advanced distribution reporting: one responsive surface for filtering, reviewing and exporting. */
    .distribution-report-hero {
        position: relative;
        isolation: isolate;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        overflow: hidden;
        margin-bottom: 1rem;
        padding: 1.35rem 1.5rem;
        border: 1px solid #d5e7df;
        border-radius: 1.25rem;
        background: linear-gradient(120deg, #ffffff 0%, #f4fbf8 60%, #e3f5ee 100%);
        box-shadow: 0 14px 35px rgba(19, 67, 53, .07);
    }
    .distribution-report-hero::after {
        content: '';
        position: absolute;
        z-index: -1;
        inset-inline-end: -4rem;
        top: -7rem;
        width: 16rem;
        height: 16rem;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(18, 157, 124, .17), rgba(18, 157, 124, 0) 70%);
    }
    .distribution-report-hero__copy { min-width: 0; }
    .distribution-report-hero__eyebrow,
    .distribution-filter-shell__head span,
    .distribution-list-card__head span {
        display: block;
        margin-bottom: .25rem;
        color: #0b8069;
        font-size: .72rem;
        font-weight: 850;
        letter-spacing: .02em;
    }
    .distribution-report-hero h2 { margin: 0; color: var(--text-primary); font-size: clamp(1.25rem, 2.4vw, 1.8rem); }
    .distribution-report-hero p { margin: .4rem 0 0; color: var(--text-muted); font-size: .85rem; }
    .distribution-report-hero__action { flex: 0 0 auto; justify-content: center; min-width: 9.25rem; }

    .distribution-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: .8rem;
        margin-bottom: 1rem;
    }
    .distribution-summary-card {
        position: relative;
        display: grid;
        gap: .2rem;
        min-width: 0;
        padding: 1rem 1.1rem;
        overflow: hidden;
        border: 1px solid #d8e8e1;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 9px 24px rgba(22, 59, 48, .055);
    }
    .distribution-summary-card::before {
        content: '';
        position: absolute;
        inset-block: .8rem;
        inset-inline-start: 0;
        width: .22rem;
        border-radius: 2rem;
        background: #a5d9ca;
    }
    .distribution-summary-card--accent { background: linear-gradient(145deg, #0b8069, #11967b); border-color: #0b8069; }
    .distribution-summary-card--accent::before { background: #9cf1d5; }
    .distribution-summary-card > span { color: var(--text-muted); font-size: .66rem; font-weight: 750; }
    .distribution-summary-card > strong { color: var(--text-primary); font-size: 1.45rem; line-height: 1.3; }
    .distribution-summary-card > small { color: #7b918a; font-size: .58rem; }
    .distribution-summary-card--accent > span,
    .distribution-summary-card--accent > small { color: #d8f8ed; }
    .distribution-summary-card--accent > strong { color: #fff; }

    .distribution-filter-shell {
        margin-bottom: 1rem;
        overflow: hidden;
        border: 1px solid #d5e7df;
        border-radius: 1.2rem;
        background: rgba(255, 255, 255, .94);
        box-shadow: 0 12px 32px rgba(20, 66, 52, .065);
    }
    .distribution-filter-shell__head,
    .distribution-list-card__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.2rem;
        border-bottom: 1px solid #e0ece7;
    }
    .distribution-filter-shell__head h3,
    .distribution-list-card__head h3 { margin: 0; color: var(--text-primary); font-size: .95rem; }
    .distribution-filter-shell__head > small,
    .distribution-list-card__head > small {
        flex: 0 0 auto;
        padding: .35rem .6rem;
        border: 1px solid #dce9e4;
        border-radius: 2rem;
        background: #f7fbf9;
        color: #5d776f;
        font-size: .62rem;
        direction: ltr;
    }
    .distribution-smart-filters { padding: 1.1rem 1.2rem; }
    .distribution-primary-filters {
        display: grid;
        grid-template-columns: minmax(15rem, 2fr) repeat(2, minmax(9.5rem, 1fr)) auto;
        gap: .75rem;
        align-items: end;
    }
    .distribution-primary-filters .search-field,
    .distribution-advanced-grid .search-field { min-width: 0; width: 100%; }
    .distribution-filter-submit { justify-content: center; min-width: 8rem; min-height: 3.1rem; }
    .distribution-advanced-filters {
        margin-top: .85rem;
        overflow: hidden;
        border: 1px solid #deebe6;
        border-radius: .9rem;
        background: #f8fcfa;
    }
    .distribution-advanced-filters > summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: .8rem .9rem;
        cursor: pointer;
        list-style: none;
        color: var(--text-primary);
        user-select: none;
    }
    .distribution-advanced-filters > summary::-webkit-details-marker { display: none; }
    .distribution-advanced-filters > summary strong { display: block; font-size: .75rem; }
    .distribution-advanced-filters > summary small { display: block; margin-top: .15rem; color: var(--text-muted); font-size: .58rem; font-weight: 500; }
    .distribution-advanced-filters__toggle {
        display: grid;
        place-items: center;
        width: 1.8rem;
        height: 1.8rem;
        border-radius: 50%;
        background: #e3f3ed;
        color: #087963;
        font-size: 1rem;
        transition: transform .2s ease;
    }
    .distribution-advanced-filters[open] .distribution-advanced-filters__toggle { transform: rotate(180deg); }
    .distribution-advanced-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: .75rem;
        padding: .9rem;
        border-top: 1px solid #deebe6;
        background: #fff;
    }
    .distribution-filter-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-top: .85rem;
    }
    .distribution-filter-footer p { margin: 0; color: var(--text-muted); font-size: .65rem; }
    .distribution-filter-footer .btn-secondary { flex: 0 0 auto; }
    .distribution-active-filters {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .45rem;
        padding: 0 1.2rem 1rem;
    }
    .distribution-active-filters > span {
        padding: .32rem .58rem;
        border: 1px solid #cfe6dd;
        border-radius: 2rem;
        background: #f0f8f5;
        color: #315d50;
        font-size: .59rem;
        font-weight: 700;
    }
    .distribution-active-filters > .distribution-active-filters__label { border-color: #0c8870; background: #0c8870; color: #fff; }

    .distribution-export-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
        padding: .85rem 1rem;
        border: 1px solid #d3e6de;
        border-radius: 1rem;
        background: linear-gradient(110deg, #f7fbf9, #fff);
    }
    .distribution-export-bar > div:first-child span { display: block; color: var(--text-muted); font-size: .6rem; }
    .distribution-export-bar > div:first-child strong { display: block; margin-top: .15rem; color: var(--text-primary); font-size: .78rem; }
    .distribution-export-actions { display: flex; flex-wrap: wrap; gap: .5rem; }
    .distribution-export-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .35rem;
        min-height: 2.5rem;
        padding: .55rem .75rem;
        border: 1px solid #cce1d8;
        border-radius: .7rem;
        background: #fff;
        color: #245549;
        font-size: .67rem;
        font-weight: 850;
        text-decoration: none;
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }
    .distribution-export-button:hover { transform: translateY(-1px); border-color: #8fc8b7; box-shadow: 0 7px 18px rgba(18, 94, 72, .1); }
    .distribution-export-button small { color: #7b918a; font-size: .5rem; font-weight: 650; }
    .distribution-export-button--xlsx { border-color: #a9d8c5; background: #ecf8f2; color: #087052; }
    .distribution-export-button--pdf { border-color: #edc2bc; background: #fff6f4; color: #aa372b; }
    .distribution-list-card__head { background: linear-gradient(110deg, #edf7f3, #f9fcfb); }

    @media (max-width: 1180px) {
        .distribution-summary-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .distribution-primary-filters { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .distribution-primary-search { grid-column: 1 / -1; }
        .distribution-filter-submit { width: 100%; }
        .distribution-advanced-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }

    @media (max-width: 900px) {
        .distribution-advanced-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .distribution-export-bar { align-items: flex-start; }
    }

    @media (max-width: 767px) {
        .distribution-report-hero { align-items: stretch; flex-direction: column; padding: 1.1rem; }
        .distribution-report-hero__action { width: 100%; }
        .distribution-summary-grid { gap: .6rem; }
        .distribution-summary-card { padding: .85rem .9rem; }
        .distribution-summary-card > strong { font-size: 1.2rem; }
        .distribution-filter-shell__head,
        .distribution-list-card__head { align-items: flex-start; padding: .9rem; }
        .distribution-smart-filters { padding: .9rem; }
        .distribution-primary-filters,
        .distribution-advanced-grid { grid-template-columns: minmax(0, 1fr); }
        .distribution-primary-search { grid-column: auto; }
        .distribution-filter-footer { align-items: stretch; flex-direction: column; }
        .distribution-filter-footer .btn-secondary { justify-content: center; width: 100%; }
        .distribution-active-filters { padding: 0 .9rem .9rem; }
        .distribution-export-bar { flex-direction: column; padding: .85rem; }
        .distribution-export-actions { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); width: 100%; }
        .distribution-export-button { min-width: 0; padding-inline: .4rem; }
        .distribution-export-button small { display: none; }
    }

    @media (max-width: 430px) {
        .distribution-summary-grid { grid-template-columns: minmax(0, 1fr); }
        .distribution-filter-shell__head,
        .distribution-list-card__head { flex-direction: column; }
        .distribution-export-actions { grid-template-columns: minmax(0, 1fr); }
    }

    /* Refined application chrome and final responsive guardrails. */
    .topbar {
        width: 100%;
        max-width: 100%;
        border-bottom-color: #b7d8cc;
        background:
            radial-gradient(circle at 12% -90%, rgba(255,255,255,.9) 0 8rem, transparent 18rem),
            linear-gradient(112deg, rgba(205,235,225,.98) 0%, rgba(226,244,238,.98) 48%, rgba(190,226,215,.98) 100%);
        box-shadow: 0 8px 26px rgba(11, 93, 73, .12);
        backdrop-filter: blur(20px) saturate(135%);
    }
    .topbar::after {
        content: '';
        position: absolute;
        right: 0;
        bottom: 0;
        left: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, rgba(11,128,105,.48), transparent);
        pointer-events: none;
    }
    .topbar-heading,
    .topbar-actions { min-width: 0; max-width: 100%; }
    .topbar-heading > span { color: #52766b; }
    .topbar-title,
    .topbar-user strong { color: #123d32; }
    .topbar-user,
    .topbar-user span { color: #59776e; }
    .topbar-date {
        border-color: rgba(112,163,145,.34);
        background: rgba(255,255,255,.58);
        color: #42685d;
        box-shadow: inset 0 1px 0 rgba(255,255,255,.65);
    }
    .topbar-avatar {
        background: linear-gradient(135deg, #15977d, #08715e);
        color: #fff;
        box-shadow: 0 7px 17px rgba(8,113,94,.18);
    }
    .menu-toggle {
        border-color: rgba(91,151,131,.38);
        background: rgba(255,255,255,.62);
        color: #08715e;
    }
    .menu-toggle:hover { background: rgba(255,255,255,.84); }

    .page-content,
    .page-toolbar,
    .search-row,
    .table-card,
    .table-wrap,
    .form-card,
    .detail-card,
    .dashboard-card,
    .stats-grid,
    .dashboard-grid,
    .detail-grid { min-width: 0; max-width: 100%; }
    .page-toolbar { flex-wrap: wrap; }
    .page-toolbar > *,
    .search-row > *,
    .stats-grid > *,
    .dashboard-grid > *,
    .detail-grid > *,
    .form-workspace > * { min-width: 0; }
    .table-wrap { width: 100%; }
    .table-wrap table,
    .table-card table { max-width: 100%; }

    /* When a record table switches to the card layout, do not retain the
       desktop table minimum width inside narrow dashboard/detail columns. */
    @container record-list (max-width: 66rem) {
        .record-list-card .record-table {
            width: 100%;
            min-width: 0;
        }
    }

    img,
    canvas,
    video,
    iframe { max-width: 100%; }

    @media (min-width: 768px) and (max-width: 1279px) {
        .page-toolbar > .search-row { flex-basis: min(36rem, 100%); }
        .professional-form.form-card { width: 100%; }
    }

    @media (max-width: 767px) {
        .topbar {
            min-height: 4.25rem;
            gap: .65rem;
            padding: .65rem .75rem;
        }
        .topbar-heading { overflow: hidden; }
        .topbar-actions { flex: 0 0 auto; gap: .4rem; }
        .menu-toggle { width: 2.55rem; height: 2.55rem; border-radius: .72rem; }
        .page-toolbar,
        .search-row,
        .form-card,
        .detail-card,
        .table-card { height: auto; }
        .page-toolbar > .search-row { flex: 0 0 auto; }
        .professional-form.form-card,
        .form-workspace,
        .detail-grid { width: 100%; }
        .form-actions > *,
        .professional-form .form-actions > * { max-width: 100%; }
    }

    @media (max-width: 430px) {
        .page-content { padding-inline: .65rem; }
        .topbar { gap: .5rem; padding-inline: .65rem; }
        .topbar-title { font-size: .88rem; }
        .page-toolbar { padding: .75rem; }
        .search-row { padding: .75rem; }
        .form-card,
        .detail-card { padding: .9rem !important; }
        .stats-grid { gap: .6rem; }
        .campaign-row-actions,
        .donation-row-actions { grid-template-columns: minmax(0, 1fr); }
    }

    @media (max-width: 900px) {
        .table-pager { overflow: visible; }
        .aid-pagination { display: grid; gap: .7rem; }
        .aid-pagination__summary { order: 2; text-align: center; white-space: normal; }
        .aid-pagination__pages { display: none; }
        .aid-pagination__mobile { display: flex; }
        .aid-pagination__button { flex: 1; }
    }

    @media (max-width: 350px) {
        .page-content { padding-inline: .5rem; }
        .topbar { padding-inline: .5rem; }
        .menu-toggle { width: 2.4rem; height: 2.4rem; }
        .topbar-title { font-size: .82rem; }
        .mobile-dock__item,
        .mobile-dock__create { font-size: .5rem; }
    }

    /* Shared interaction layer: icons, semantic exports, loading, toasts and tooltips. */
    .ui-icon { width: 1.05rem; height: 1.05rem; flex: 0 0 auto; }
    .stat-card__icon .ui-icon { width: 1.25rem; height: 1.25rem; }
    .dashboard-hero__link { gap: .45rem; }
    .btn-primary, .btn-secondary, .btn-danger, .dashboard-hero__link,
    .link-action, .distribution-action {
        align-items: center;
        justify-content: center;
        gap: .45rem;
        min-height: 2.8rem;
        vertical-align: middle;
    }
    .btn-export--pdf { border-color: #e7aaa5 !important; background: #fff4f2 !important; color: #b9382f !important; }
    .btn-export--pdf:hover { border-color: #cd746c !important; background: #fee9e6 !important; }
    .btn-export--excel { border-color: #a9d4c1 !important; background: #f3fbf7 !important; color: #08715b !important; }
    .btn-export--excel:hover { border-color: #71b89d !important; background: #e5f7ef !important; }
    .btn-export--csv { border-color: #b8d3e3 !important; background: #f3f8fc !important; color: #2f678b !important; }
    .btn-export--csv:hover { border-color: #83b2cf !important; background: #e7f2f9 !important; }
    .btn-export--filter { border-color: #d6c4e8 !important; background: #faf6fd !important; color: #765198 !important; }
    .btn-export--filter:hover { border-color: #b79ad2 !important; background: #f1e8f8 !important; }

    @keyframes ui-spin { to { transform: rotate(360deg); } }
    form.is-submitting button[type="submit"],
    [aria-busy="true"].is-loading { pointer-events: none; opacity: .78; }
    form.is-submitting button[type="submit"]::after,
    [aria-busy="true"].is-loading::after {
        content: '';
        width: .95rem;
        height: .95rem;
        flex: 0 0 auto;
        border: 2px solid currentColor;
        border-inline-end-color: transparent;
        border-radius: 50%;
        animation: ui-spin .65s linear infinite;
    }

    [data-tooltip] { position: relative; }
    @media (hover: hover) and (pointer: fine) {
        [data-tooltip]::before {
            content: attr(data-tooltip);
            position: absolute;
            z-index: 120;
            inset-inline-start: 50%;
            inset-block-end: calc(100% + .55rem);
            translate: -50% .25rem;
            width: max-content;
            max-width: 15rem;
            padding: .38rem .55rem;
            border-radius: .48rem;
            background: #153b32;
            color: #fff;
            font-size: .62rem;
            font-weight: 700;
            line-height: 1.45;
            text-align: center;
            white-space: normal;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity .16s ease, translate .16s ease, visibility .16s ease;
        }
        [data-tooltip]:hover::before, [data-tooltip]:focus-visible::before { translate: -50% 0; opacity: 1; visibility: visible; }

        /* The theme toggle sits near the topbar's physical left edge at narrow widths;
           a centered tooltip there gets clipped by `overflow-x: clip` on <body>. Anchor it
           to the button's left edge (grows inward/rightward) and show it below the icon
           instead of above, since it sits at the top of the page with no room above it. */
        .theme-toggle::before {
            inset-inline-start: auto; left: 0;
            inset-block-end: auto; top: calc(100% + .55rem);
            translate: 0 -.25rem; text-align: start;
        }
        .theme-toggle:hover::before, .theme-toggle:focus-visible::before { translate: 0 0; }
    }

    .empty-state:not(.user-account-empty) {
        display: grid;
        justify-items: center;
        gap: .45rem;
        min-height: 8rem;
        align-content: center;
        padding: 1.8rem 1rem;
    }
    .empty-state:not(.user-account-empty)::before,
    .empty-row td::after {
        content: '✓';
        display: grid;
        place-items: center;
        width: 2.8rem;
        height: 2.8rem;
        margin: 0 auto .45rem;
        border-radius: .85rem;
        background: var(--accent-soft);
        color: var(--accent);
        font-size: 1rem;
        font-weight: 900;
    }
    .empty-row td { padding-block: 2rem !important; color: var(--text-muted) !important; text-align: center !important; }

    .toast-region {
        position: fixed;
        z-index: 150;
        inset-block-start: 1rem;
        inset-inline-end: 1rem;
        display: grid;
        gap: .65rem;
        width: min(25rem, calc(100vw - 2rem));
        pointer-events: none;
    }
    .app-toast {
        display: grid;
        grid-template-columns: 2.4rem minmax(0, 1fr) 2rem;
        align-items: start;
        gap: .7rem;
        padding: .8rem;
        border: 1px solid var(--line);
        border-inline-start-width: 4px;
        border-radius: .9rem;
        background: rgba(255,255,255,.97);
        box-shadow: var(--shadow-lg);
        opacity: 0;
        translate: 1rem 0;
        pointer-events: auto;
        transition: opacity .2s ease, translate .2s ease;
    }
    .app-toast.is-visible { opacity: 1; translate: 0; }
    .app-toast--success { border-inline-start-color: var(--accent); }
    .app-toast--error { border-inline-start-color: var(--danger); }
    .app-toast__signal { display: grid; place-items: center; width: 2.35rem; height: 2.35rem; border-radius: .7rem; background: var(--accent-soft); color: var(--accent); font-weight: 900; }
    .app-toast--error .app-toast__signal { background: var(--danger-soft); color: var(--danger); }
    .app-toast strong { display: block; color: var(--text-primary); font-size: .76rem; }
    .app-toast p, .app-toast .error-list { margin: .15rem 0 0; color: var(--text-muted); font-size: .67rem; line-height: 1.65; }
    .app-toast__actions { display: flex; flex-wrap: wrap; gap: .38rem; margin-block-start: .6rem; }
    .app-toast__actions a {
        display: inline-flex;
        align-items: center;
        min-height: 1.9rem;
        padding: .3rem .65rem;
        border: 1px solid color-mix(in srgb, var(--accent) 34%, var(--line));
        border-radius: .55rem;
        background: var(--accent-soft);
        color: var(--accent-strong);
        font-size: .64rem;
        font-weight: 800;
        text-decoration: none;
    }
    .app-toast__actions a:hover { border-color: var(--accent); background: color-mix(in srgb, var(--accent-soft) 72%, var(--surface)); }
    .app-toast__close { display: grid; place-items: center; width: 2rem; height: 2rem; padding: 0; border: 0; border-radius: .55rem; background: transparent; color: var(--text-muted); cursor: pointer; }
    .app-toast__close:hover { background: var(--surface-soft); color: var(--text-primary); }

    /* Keep warehouse transfer visually distinct from editing. */
    .record-list-card .actions-cell .link-transfer {
        border-color: #b9d8ea;
        background: #eef8fd;
        color: #17627f !important;
        box-shadow: 0 5px 12px rgba(23, 98, 127, .08);
    }
    .record-list-card .actions-cell .link-transfer .ui-icon {
        width: 1rem;
        height: 1rem;
        stroke-width: 2.25;
    }
    .record-list-card .actions-cell .link-transfer:hover {
        border-color: #6fb5d2;
        background: #dff2fb;
        color: #0f526d !important;
        box-shadow: 0 8px 18px rgba(23, 98, 127, .14);
    }
    .record-list-card .actions-cell .link-archive {
        border-color: #ecd4a5;
        background: #fff9eb;
        color: #8a5a08 !important;
    }
    .record-list-card .actions-cell .link-archive:hover { border-color: #d7ad58; background: #fff2cf; color: #704600 !important; }
    .record-list-card .actions-cell .link-balance {
        border-color: #ddc8ec;
        background: #faf5ff;
        color: #6f438c !important;
    }
    .record-list-card .actions-cell .link-balance:hover { border-color: #bd91dc; background: #f1e5fa; color: #593371 !important; }
    .record-list-card .actions-cell .link-archive .ui-icon,
    .record-list-card .actions-cell .link-balance .ui-icon { width: 1rem; height: 1rem; }
    .record-list-card .actions-cell .link-restore {
        border-color: #a9ddcd;
        background: #ecfaf5;
        color: #08705a !important;
    }
    .record-list-card .actions-cell .link-restore:hover { border-color: #65bda4; background: #d9f4ea; color: #045b48 !important; }
    .record-list-card .actions-cell .link-restore .ui-icon { width: 1rem; height: 1rem; }

    .theme-toggle {
        display: grid;
        place-items: center;
        width: 2.55rem;
        height: 2.55rem;
        flex: 0 0 auto;
        padding: 0;
        border: 1px solid var(--line);
        border-radius: .72rem;
        background: var(--surface-muted);
        color: var(--accent-dark);
        cursor: pointer;
    }
    .theme-toggle:hover { border-color: #9ec7b7; background: var(--accent-soft); }
    .theme-toggle__sun { display: none; }
    :root[data-theme="dark"] .theme-toggle__moon { display: none; }
    :root[data-theme="dark"] .theme-toggle__sun { display: inline-flex; }

    .dashboard-chart-head > div:first-child { display: grid; gap: .15rem; }
    .panel-kicker { display: inline-flex; align-items: center; gap: .35rem; color: var(--accent); font-size: .62rem; font-weight: 900; }
    .dashboard-chart-summary { display: flex; align-items: center; gap: .5rem; }
    .dashboard-chart-summary > span { display: inline-flex; align-items: baseline; gap: .25rem; padding: .3rem .55rem; border-radius: .55rem; background: var(--surface); color: var(--text-muted); font-size: .6rem; font-weight: 750; }
    .dashboard-chart-summary b { color: var(--text-primary); font-size: .75rem; }

    /* Dark mode keeps the same green identity while reducing glare. */
    :root[data-theme="dark"] {
        color-scheme: dark;
        --page-bg: #081b18;
        --surface: #102824;
        --surface-muted: #142f2a;
        --surface-soft: #193731;
        --line: #294740;
        --line-strong: #3b5b53;
        --text-primary: #e5f2ee;
        --text-secondary: #bdd1ca;
        --text-muted: #91aaa2;
        --accent: #42c4a3;
        --accent-dark: #7bd9c1;
        --accent-strong: #9be6d3;
        --accent-soft: #173f36;
        --accent-softer: #14332d;
        --danger: #ff8d84;
        --danger-soft: #452724;
        --warning: #f1bd67;
        --warning-soft: #45371e;
        --info: #8ec7ed;
        --info-soft: #1d3446;
        --shadow-sm: 0 5px 18px rgba(0,0,0,.2);
        --shadow-md: 0 14px 34px rgba(0,0,0,.26);
        --shadow-lg: 0 22px 58px rgba(0,0,0,.35);
    }
    :root[data-theme="dark"] html,
    :root[data-theme="dark"] body {
        background-color: #071815;
        background-image: radial-gradient(circle at 8% 2%, rgba(37,151,123,.12), transparent 28rem), linear-gradient(135deg, #0b211d, #071815 55%, #0d2520);
        color: var(--text-primary);
    }
    :root[data-theme="dark"] .topbar { border-color: rgba(66,101,91,.75); background: rgba(11,31,27,.92); }
    :root[data-theme="dark"] .topbar-title,
    :root[data-theme="dark"] .topbar-user strong { color: var(--text-primary) !important; }
    :root[data-theme="dark"] .topbar-heading > span,
    :root[data-theme="dark"] .topbar-user,
    :root[data-theme="dark"] .topbar-user span,
    :root[data-theme="dark"] .topbar-date { color: var(--text-muted) !important; }
    :root[data-theme="dark"] .topbar-date,
    :root[data-theme="dark"] .theme-toggle,
    :root[data-theme="dark"] .btn-logout-top { border-color: var(--line) !important; background: var(--surface-muted) !important; }
    :root[data-theme="dark"] .table-card,
    :root[data-theme="dark"] .form-card,
    :root[data-theme="dark"] .dashboard-card,
    :root[data-theme="dark"] .detail-card,
    :root[data-theme="dark"] .stat-card,
    :root[data-theme="dark"] .page-toolbar,
    :root[data-theme="dark"] .search-row,
    :root[data-theme="dark"] .alert-center-list,
    :root[data-theme="dark"] .alert-settings-card { background: var(--surface) !important; border-color: var(--line) !important; }
    :root[data-theme="dark"] .table-card .panel-head,
    :root[data-theme="dark"] .dashboard-card .panel-head,
    :root[data-theme="dark"] .alert-center-list__head { background: linear-gradient(135deg, #16332d, #122a26); border-color: var(--line); }
    :root[data-theme="dark"] .detail-card h3,
    :root[data-theme="dark"] .detail-card .card-intro,
    :root[data-theme="dark"] .detail-card .hint-text { color: var(--text-primary) !important; }
    :root[data-theme="dark"] .detail-card .card-intro,
    :root[data-theme="dark"] .detail-card .hint-text { color: var(--text-muted) !important; }
    :root[data-theme="dark"] .detail-card .search-field label { color: var(--text-secondary) !important; }
    :root[data-theme="dark"] .table-wrap,
    :root[data-theme="dark"] .record-list-card .table-wrap,
    :root[data-theme="dark"] .distribution-list-card .table-wrap { background: var(--surface) !important; border-color: var(--line) !important; }
    :root[data-theme="dark"] .table-card .table-cards thead th { background: #17362f !important; color: #cde3dc !important; }
    :root[data-theme="dark"] .table-card .table-cards tbody tr,
    :root[data-theme="dark"] .table-card .table-cards tbody td { border-color: var(--line) !important; background: transparent; color: var(--text-secondary); }
    :root[data-theme="dark"] .table-card .table-cards tbody tr:hover { background: #16352e !important; }
    :root[data-theme="dark"] .record-primary,
    :root[data-theme="dark"] .record-primary strong,
    :root[data-theme="dark"] .record-primary a { color: var(--text-primary) !important; }
    :root[data-theme="dark"] input,
    :root[data-theme="dark"] select,
    :root[data-theme="dark"] textarea,
    :root[data-theme="dark"] .search-field input,
    :root[data-theme="dark"] .search-field select { border-color: var(--line-strong) !important; background: #0d2420 !important; color: var(--text-primary) !important; }
    :root[data-theme="dark"] .btn-secondary,
    :root[data-theme="dark"] .panel-head .link-view,
    :root[data-theme="dark"] .dashboard-chart-summary > span { border-color: var(--line-strong); background: #14312b !important; color: var(--accent-dark) !important; }
    :root[data-theme="dark"] .btn-export--pdf { border-color: #71433e !important; background: #382421 !important; color: #ff9a91 !important; }
    :root[data-theme="dark"] .btn-export--excel { border-color: #315e50 !important; background: #15352d !important; color: #71d2b7 !important; }
    :root[data-theme="dark"] .btn-export--csv { border-color: #36566b !important; background: #172f3d !important; color: #8ec7ed !important; }
    :root[data-theme="dark"] .btn-export--filter { border-color: #58456d !important; background: #2a2136 !important; color: #c6a6e4 !important; }
    :root[data-theme="dark"] .dashboard-alerts-card { border-color: var(--line); background: var(--surface); }
    :root[data-theme="dark"] .dashboard-alerts-card__head { border-color: var(--line); background: linear-gradient(135deg, #16352e, #102823); }
    :root[data-theme="dark"] .dashboard-alerts-card__count { background: #43361f; color: #f2c06b; }
    :root[data-theme="dark"] .dashboard-alert { border-color: var(--line); background: #132f29; color: var(--text-primary); }
    :root[data-theme="dark"] .dashboard-alert:hover { background: #193b33; }
    :root[data-theme="dark"] .dashboard-alert__signal { background: var(--surface-soft); }
    :root[data-theme="dark"] .dashboard-alert--critical .dashboard-alert__signal { background: #452724; color: #ff8d84; }
    :root[data-theme="dark"] .dashboard-alert--warning .dashboard-alert__signal { background: #45371e; color: #f1bd67; }
    :root[data-theme="dark"] .dashboard-alert--info .dashboard-alert__signal { background: #1d3446; color: #8ec7ed; }
    :root[data-theme="dark"] .alert-item,
    :root[data-theme="dark"] .alert-settings-form,
    :root[data-theme="dark"] .alert-settings-form label { border-color: var(--line); background: #132f29; }
    :root[data-theme="dark"] .input-with-unit b { border-color: var(--line); background: var(--surface-soft); color: var(--text-muted); }
    :root[data-theme="dark"] .table-pager { border-color: var(--line) !important; background: var(--surface) !important; }
    :root[data-theme="dark"] .app-toast { border-color: var(--line); background: rgba(16,40,36,.98); }
    :root[data-theme="dark"] .confirm-dialog__card,
    :root[data-theme="dark"] .backup-restore-form { background: var(--surface); color: var(--text-primary); }
    :root[data-theme="dark"] .mobile-dock { border-color: var(--line); background: rgba(12,34,29,.96); }

    /* Complete dark surfaces: remove remaining light-only component colors. */
    :root[data-theme="dark"] {
        --surface-elevated: #16342e;
        --surface-hover: #1b3d35;
        --line-soft: #213f38;
        --text-muted: #a0b5ae;
    }
    :root[data-theme="dark"] ::selection { background: #286b5b; color: #f3fbf8; }
    :root[data-theme="dark"] .skip-link { background: var(--surface-elevated); color: var(--accent-dark); }
    :root[data-theme="dark"] .menu-toggle,
    :root[data-theme="dark"] .sidebar-close { border-color: var(--line) !important; background: var(--surface-elevated) !important; color: var(--accent-dark) !important; }
    :root[data-theme="dark"] .page-toolbar,
    :root[data-theme="dark"] .search-row,
    :root[data-theme="dark"] .users-filter-bar,
    :root[data-theme="dark"] .distribution-filter-shell,
    :root[data-theme="dark"] .distribution-export-bar { border-color: var(--line) !important; background: rgba(16,40,36,.96) !important; box-shadow: var(--shadow-sm); }

    :root[data-theme="dark"] .link-action,
    :root[data-theme="dark"] .link-edit,
    :root[data-theme="dark"] .link-view,
    :root[data-theme="dark"] .record-list-card .actions-cell .link-action {
        border-color: #356258 !important;
        background: var(--surface-elevated) !important;
        color: #8bdec8 !important;
    }
    :root[data-theme="dark"] .link-action:hover,
    :root[data-theme="dark"] .link-edit:hover,
    :root[data-theme="dark"] .link-view:hover { border-color: #4f8b7d !important; background: var(--surface-hover) !important; }
    :root[data-theme="dark"] .link-delete,
    :root[data-theme="dark"] .link-action.link-delete,
    :root[data-theme="dark"] button.link-delete,
    :root[data-theme="dark"] button.link-action.link-delete {
        border-color: #70433f !important;
        background: #3a2623 !important;
        color: #ff9890 !important;
    }
    :root[data-theme="dark"] .link-delete:hover,
    :root[data-theme="dark"] .link-action.link-delete:hover { border-color: #9a5953 !important; background: #472a27 !important; }
    :root[data-theme="dark"] .record-list-card .actions-cell .link-action.link-view {
        border-color: #397967 !important;
        background: #1b584a !important;
        color: #a0ead7 !important;
    }
    :root[data-theme="dark"] .record-list-card .actions-cell .link-action.link-edit {
        border-color: #3d6279 !important;
        background: #1a3545 !important;
        color: #9ed2f0 !important;
    }
    :root[data-theme="dark"] .record-list-card .actions-cell .link-action.link-transfer {
        border-color: #315f78 !important;
        background: #153747 !important;
        color: #9bd7f2 !important;
        box-shadow: 0 6px 16px rgba(0, 0, 0, .16);
    }
    :root[data-theme="dark"] .record-list-card .actions-cell .link-action.link-transfer:hover {
        border-color: #4a819c !important;
        background: #1b4558 !important;
        color: #c4eaff !important;
    }
    :root[data-theme="dark"] .record-list-card .actions-cell .link-action.link-archive {
        border-color: #755f32 !important;
        background: #3d321d !important;
        color: #f0c66f !important;
    }
    :root[data-theme="dark"] .record-list-card .actions-cell .link-action.link-balance {
        border-color: #66477a !important;
        background: #352641 !important;
        color: #d6adee !important;
    }
    :root[data-theme="dark"] .record-list-card .actions-cell .link-action.link-restore {
        border-color: #397561 !important;
        background: #17483c !important;
        color: #83ddc4 !important;
    }
    :root[data-theme="dark"] .record-list-card .actions-cell .link-action.link-delete {
        border-color: #70433f !important;
        background: #3a2623 !important;
        color: #ff9890 !important;
    }

    :root[data-theme="dark"] .aid-pagination__page,
    :root[data-theme="dark"] .aid-pagination__arrow,
    :root[data-theme="dark"] .aid-pagination__button {
        border-color: var(--line) !important;
        background: var(--surface-elevated) !important;
        color: var(--text-secondary) !important;
    }
    :root[data-theme="dark"] .aid-pagination__page:hover,
    :root[data-theme="dark"] .aid-pagination__arrow:hover,
    :root[data-theme="dark"] .aid-pagination__button:hover { border-color: #4f8b7d !important; background: var(--surface-hover) !important; color: var(--accent-dark) !important; }
    :root[data-theme="dark"] .aid-pagination__page.is-active { border-color: var(--accent) !important; background: #237d68 !important; color: #fff !important; }
    :root[data-theme="dark"] .aid-pagination .is-disabled { border-color: var(--line-soft) !important; background: #0d2420 !important; color: #627c74 !important; }

    :root[data-theme="dark"] .quantity-badge { background: #17483c !important; color: #70d7bc !important; }
    :root[data-theme="dark"] .quantity-badge--low,
    :root[data-theme="dark"] .status-badge--expired,
    :root[data-theme="dark"] .status-badge--archived { background: #472724 !important; color: #ff938a !important; }
    :root[data-theme="dark"] .status-badge,
    :root[data-theme="dark"] .organization-type-badge,
    :root[data-theme="dark"] .expiry-badge { border-color: var(--line); background: var(--surface-elevated); color: var(--text-secondary); }
    :root[data-theme="dark"] .status-badge--active,
    :root[data-theme="dark"] .batch-status--active,
    :root[data-theme="dark"] .user-status-badge.is-active { background: #17483c !important; color: #70d7bc !important; }
    :root[data-theme="dark"] .status-badge--inactive,
    :root[data-theme="dark"] .stock-count-status--draft,
    :root[data-theme="dark"] .user-status-badge.is-inactive { background: #263b3a !important; color: #b0c2bd !important; }

    :root[data-theme="dark"] .alert-stat--critical .stat-card__icon,
    :root[data-theme="dark"] .alert-item--critical .alert-item__signal,
    :root[data-theme="dark"] .alert-severity--critical { background: #472724 !important; color: #ff938a !important; }
    :root[data-theme="dark"] .alert-stat--warning .stat-card__icon,
    :root[data-theme="dark"] .alert-item--warning .alert-item__signal,
    :root[data-theme="dark"] .alert-severity--warning { background: #46391f !important; color: #f2c46f !important; }
    :root[data-theme="dark"] .alert-stat--info .stat-card__icon,
    :root[data-theme="dark"] .alert-item--info .alert-item__signal,
    :root[data-theme="dark"] .alert-severity--info { background: #1c3949 !important; color: #91ccef !important; }
    :root[data-theme="dark"] .alert-type { background: #203d36 !important; color: #b3c8c1 !important; }
    :root[data-theme="dark"] .alert-item__action { border-color: #356258; background: var(--surface-elevated); color: var(--accent-dark); }
    :root[data-theme="dark"] .alert-item__action:hover { border-color: var(--accent); background: #237d68; color: #fff; }
    :root[data-theme="dark"] .alert-item__meta,
    :root[data-theme="dark"] .alert-item__meta b { color: var(--text-muted); }

    :root[data-theme="dark"] .distribution-report-hero,
    :root[data-theme="dark"] .users-command-hero,
    :root[data-theme="dark"] .permission-page-hero { border-color: var(--line); background: linear-gradient(135deg, #14332d, #0f2823); }
    :root[data-theme="dark"] .distribution-summary-card,
    :root[data-theme="dark"] .users-security-stats article { border-color: var(--line); background: var(--surface); box-shadow: var(--shadow-sm); }
    :root[data-theme="dark"] .distribution-summary-card--accent { border-color: #2d9c82; background: linear-gradient(145deg, #176956, #238c73); }
    :root[data-theme="dark"] .distribution-summary-card > small,
    :root[data-theme="dark"] .users-security-stats small { color: var(--text-muted); }
    :root[data-theme="dark"] .distribution-filter-shell__head,
    :root[data-theme="dark"] .distribution-list-card__head { border-color: var(--line); background: linear-gradient(110deg, #17362f, #112a25); }
    :root[data-theme="dark"] .distribution-filter-shell__head > small,
    :root[data-theme="dark"] .distribution-list-card__head > small { border-color: var(--line); background: var(--surface-elevated); color: var(--text-muted); }
    :root[data-theme="dark"] .distribution-advanced-filters { border-color: var(--line); background: #122e28; }
    :root[data-theme="dark"] .distribution-advanced-filters__toggle { background: #1d4a3e; color: #79d8bd; }
    :root[data-theme="dark"] .distribution-advanced-grid { border-color: var(--line); background: var(--surface); }
    :root[data-theme="dark"] .distribution-active-filters > span { border-color: #356258; background: var(--surface-elevated); color: var(--text-secondary); }
    :root[data-theme="dark"] .distribution-active-filters > .distribution-active-filters__label { border-color: #278a73; background: #237d68; color: #fff; }
    :root[data-theme="dark"] .distribution-export-bar { background: linear-gradient(110deg, #15332d, #102823) !important; }
    :root[data-theme="dark"] .distribution-export-button { border-color: #365c53; background: var(--surface-elevated); color: var(--text-secondary); }
    :root[data-theme="dark"] .distribution-export-button small { color: var(--text-muted); }
    :root[data-theme="dark"] .distribution-export-button--xlsx { border-color: #346b5d; background: #163d34; color: #75d7bc; }
    :root[data-theme="dark"] .distribution-export-button--pdf { border-color: #70433f; background: #3a2623; color: #ff9890; }
    :root[data-theme="dark"] .distribution-action--receipt { border-color: #3f617b !important; background: #1b3344 !important; color: #9dcff3 !important; }
    :root[data-theme="dark"] .distribution-action--cancel { border-color: #70433f !important; background: #3a2623 !important; color: #ff9890 !important; }

    :root[data-theme="dark"] .users-filter-bar { background: rgba(16,40,36,.96) !important; }
    :root[data-theme="dark"] .user-account-card { border-color: var(--line); background: var(--surface); box-shadow: var(--shadow-sm); }
    :root[data-theme="dark"] .user-account-card:hover { border-color: #47796d; box-shadow: var(--shadow-md); }
    :root[data-theme="dark"] .user-account-card.is-inactive { background: #102521; }
    :root[data-theme="dark"] .user-account-card > header,
    :root[data-theme="dark"] .user-account-card > footer { border-color: var(--line); }
    :root[data-theme="dark"] .user-account-card__role { background: var(--surface-elevated); }
    :root[data-theme="dark"] .user-account-card__role span { color: #9ed8c8; }
    :root[data-theme="dark"] .user-account-card__role small,
    :root[data-theme="dark"] .user-account-card dt { color: var(--text-muted); }
    :root[data-theme="dark"] .user-account-card dl div { border-color: var(--line); background: #102b25; }
    :root[data-theme="dark"] .user-card-action { border-color: #365c53; background: var(--surface-elevated); color: var(--text-secondary); }
    :root[data-theme="dark"] .user-card-action.is-primary { border-color: #346b5d; background: #163d34; color: #75d7bc; }
    :root[data-theme="dark"] .user-card-action.is-danger { border-color: #70433f; background: #3a2623; color: #ff9890; }
    :root[data-theme="dark"] .users-pager { border-color: var(--line); background: var(--surface); }

    :root[data-theme="dark"] .form-guide { border-color: var(--line); background: linear-gradient(155deg, #17362f, #102823); }
    :root[data-theme="dark"] .form-guide__badge { background: #1b4b3f; color: #84dcc4; }
    :root[data-theme="dark"] .form-guide h2 { color: var(--text-primary); }
    :root[data-theme="dark"] .form-guide p { color: var(--text-muted); }
    :root[data-theme="dark"] .form-guide li { border-color: var(--line); background: rgba(23,54,47,.9); color: var(--text-secondary); }
    :root[data-theme="dark"] .form-guide li::before { background: #215343; color: #85dec6; }
    :root[data-theme="dark"] .donation-items-editor { background: #102c26 !important; }
    :root[data-theme="dark"] .donation-item-row { border-color: var(--line); background: var(--surface-elevated); }
    :root[data-theme="dark"] .donation-item-row__head strong { color: var(--text-secondary); }
    :root[data-theme="dark"] .professional-form.form-card > div:not(.form-actions) { border-color: var(--line-soft); }
    :root[data-theme="dark"] .professional-form.form-card > div:not(.form-actions):focus-within { border-color: #47796d; background: rgba(27,61,53,.35); }
    :root[data-theme="dark"] .professional-form .form-section-heading { border-color: var(--line) !important; }
    :root[data-theme="dark"] .professional-form .hint-text,
    :root[data-theme="dark"] .hint-text.mt-2 { background: var(--surface-elevated) !important; color: var(--text-muted) !important; }
    :root[data-theme="dark"] .search-result-list { border-color: var(--line); background: var(--surface-elevated); }
    :root[data-theme="dark"] .result-button { border-color: var(--line); background: transparent; color: var(--text-primary); }
    :root[data-theme="dark"] .result-button:hover { background: var(--surface-hover); }

    :root[data-theme="dark"] .permission-page-hero__meta > span:not(.user-status-badge),
    :root[data-theme="dark"] .transfer-hero__actions .status-badge { border-color: var(--line); background: var(--surface-elevated); color: var(--text-secondary); }

    /* Inventory details: keep balance health, trends, and movement history readable at night. */
    :root[data-theme="dark"] .inventory-health-card,
    :root[data-theme="dark"] .inventory-trend-card,
    :root[data-theme="dark"] .inventory-movement-card {
        border-color: var(--line);
        background: var(--surface);
        box-shadow: var(--shadow-sm);
    }
    :root[data-theme="dark"] .inventory-health-card__body,
    :root[data-theme="dark"] .inventory-trend-bars,
    :root[data-theme="dark"] .inventory-movement-list { background: var(--surface); }
    :root[data-theme="dark"] .inventory-stock-gauge {
        border-color: #346b5d;
        background: radial-gradient(circle at 50% 35%, #1a4339 0%, #112c26 78%);
    }
    :root[data-theme="dark"] .inventory-stock-gauge strong { color: #70d7bc; }
    :root[data-theme="dark"] .inventory-stock-gauge--warning {
        border-color: #745e2f;
        background: radial-gradient(circle at 50% 35%, #493b21 0%, #2b2619 78%);
    }
    :root[data-theme="dark"] .inventory-stock-gauge--warning strong { color: #f2c46f; }
    :root[data-theme="dark"] .inventory-stock-gauge--critical {
        border-color: #7a443f;
        background: radial-gradient(circle at 50% 35%, #4a2926 0%, #2d201e 78%);
    }
    :root[data-theme="dark"] .inventory-stock-gauge--critical strong { color: #ff938a; }
    :root[data-theme="dark"] .inventory-health-list > div {
        border-color: var(--line);
        background: var(--surface-elevated);
    }
    :root[data-theme="dark"] .inventory-health-list > .is-alert,
    :root[data-theme="dark"] .inventory-health-list > .is-warning {
        border-color: #745e2f;
        background: #45371e;
    }
    :root[data-theme="dark"] .inventory-health-list > .is-alert dd,
    :root[data-theme="dark"] .inventory-health-list > .is-warning dd { color: #f2c46f; }
    :root[data-theme="dark"] .inventory-health-list > .is-danger {
        border-color: #7a443f;
        background: #472724;
    }
    :root[data-theme="dark"] .inventory-health-list > .is-danger dd { color: #ff938a; }
    :root[data-theme="dark"] .inventory-trend-bars__item > div { background: #1b3d35; }
    :root[data-theme="dark"] .batch-balance-progress { background: #24473f; }
    :root[data-theme="dark"] .transfer-direction--in { background: #17483c; color: #70d7bc; }
    :root[data-theme="dark"] .transfer-direction--out { background: #46391f; color: #f2c46f; }
    :root[data-theme="dark"] .inventory-movement {
        border-color: var(--line);
    }
    :root[data-theme="dark"] .inventory-movement::before { background: var(--line-strong); }
    :root[data-theme="dark"] .inventory-movement__marker { background: var(--surface-elevated); color: var(--text-muted); }
    :root[data-theme="dark"] .inventory-movement--in .inventory-movement__marker { background: #17483c; color: #70d7bc; }
    :root[data-theme="dark"] .inventory-movement--out .inventory-movement__marker { background: #46391f; color: #f2c46f; }
    :root[data-theme="dark"] .inventory-movement--in .inventory-movement__numbers strong { color: #70d7bc; }
    :root[data-theme="dark"] .inventory-movement--out .inventory-movement__numbers strong { color: #f2c46f; }
    :root[data-theme="dark"] .inventory-health {
        background: rgba(13,36,32,.88);
        color: #79ddc1;
    }
    :root[data-theme="dark"] .inventory-health--warning { color: #f2c46f; }
    :root[data-theme="dark"] .inventory-health--critical { color: #ff938a; }

    /* Shared record details: nested definition rows and workflow callouts. */
    :root[data-theme="dark"] .detail-card dl > div {
        border-color: var(--line);
        background: var(--surface-elevated);
    }
    :root[data-theme="dark"] .organization-next-step,
    :root[data-theme="dark"] .batch-fefo-note,
    :root[data-theme="dark"] .donation-review-note--received {
        border-color: #346b5d;
        background: #163d34;
    }
    :root[data-theme="dark"] .donation-review-note {
        border-color: #745e2f;
        background: #45371e;
    }
    :root[data-theme="dark"] .donation-review-note strong,
    :root[data-theme="dark"] .donation-review-note span { color: #f2c46f; }
    :root[data-theme="dark"] .donation-review-note--received strong { color: #75d7bc; }
    :root[data-theme="dark"] .donation-review-note--received span { color: var(--text-muted); }
    :root[data-theme="dark"] .campaign-progress-card {
        border-color: var(--line);
        background: var(--surface);
        box-shadow: var(--shadow-sm);
    }
    :root[data-theme="dark"] .campaign-progress-track { background: #24473f; }
    :root[data-theme="dark"] .campaign-funder-list > a {
        border-color: var(--line);
        background: var(--surface-elevated);
    }
    :root[data-theme="dark"] .campaign-funder-list > a:hover { border-color: #47796d; background: var(--surface-hover); }
    :root[data-theme="dark"] .campaign-funder-list > a > span { background: #17483c; color: #70d7bc; }

    /* Stock count and transfer detail workflows. */
    :root[data-theme="dark"] .stock-count-review-actions form,
    :root[data-theme="dark"] .count-sheet-card {
        border-color: var(--line);
        background: var(--surface);
    }
    :root[data-theme="dark"] .count-sheet-row.has-difference { border-color: #745e2f; background: #45371e; }
    :root[data-theme="dark"] .transfer-timeline {
        border-color: var(--line);
        background: var(--surface);
        box-shadow: var(--shadow-sm);
    }
    :root[data-theme="dark"] .transfer-timeline > div {
        border-color: var(--line);
        background: var(--surface-elevated);
        color: var(--text-muted);
    }
    :root[data-theme="dark"] .transfer-timeline > div > span { background: #24473f; color: var(--text-secondary); }
    :root[data-theme="dark"] .transfer-timeline > .is-complete { border-color: #346b5d; background: #163d34; }
    :root[data-theme="dark"] .transfer-items-editor { border-color: var(--line) !important; background: #102c26 !important; }
    :root[data-theme="dark"] .transfer-item-row { border-color: var(--line); background: var(--surface-elevated); box-shadow: var(--shadow-sm); }
    :root[data-theme="dark"] .transfer-item-row.is-over-limit { border-color: #7a443f; background: #472724; }
    :root[data-theme="dark"] .transfer-item-remove { border-color: #70433f; background: #3a2623; color: #ff9890; }
    :root[data-theme="dark"] .transfer-action-card,
    :root[data-theme="dark"] .transfer-cancel-card {
        border-color: var(--line);
        background: linear-gradient(135deg, #16342e, #102824);
        box-shadow: var(--shadow-sm);
    }
    :root[data-theme="dark"] .transfer-cancel-card { border-color: #70433f; background: #3a2623; }

    /* Dark data-entry surfaces and labels. */
    :root[data-theme="dark"] .form-card label,
    :root[data-theme="dark"] .professional-form label,
    :root[data-theme="dark"] .search-field > label,
    :root[data-theme="dark"] label.text-slate-700 { color: var(--text-secondary) !important; }
    :root[data-theme="dark"] .record-list-card .record-table tbody td.record-primary {
        border-color: var(--line) !important;
        background: linear-gradient(90deg, #16342e, #102824) !important;
        color: var(--text-primary) !important;
    }
    :root[data-theme="dark"] .record-list-card .record-table tbody td.record-primary strong,
    :root[data-theme="dark"] .record-list-card .record-table tbody td.record-primary a { color: var(--text-primary) !important; }
    :root[data-theme="dark"] .count-entry-toolbar {
        border-color: var(--line);
        background: rgba(16,40,36,.96);
        box-shadow: var(--shadow-sm);
    }
    :root[data-theme="dark"] .count-sheet-difference strong { background: #24473f; color: var(--text-secondary); }
    :root[data-theme="dark"] .stock-count-review-card {
        border-color: var(--line);
        background: linear-gradient(135deg, #16342e, #102824);
        box-shadow: var(--shadow-sm);
    }

    /* Complete user and permission editor dark theme. */
    :root[data-theme="dark"] .permission-editor {
        border-color: var(--line);
        background: var(--surface);
    }
    :root[data-theme="dark"] .user-form-section__number { background: #17483c; color: #70d7bc; }
    :root[data-theme="dark"] .permission-lock-notice {
        border-color: #745e2f;
        background: #45371e;
        color: #f2c46f;
    }
    :root[data-theme="dark"] .permission-role-card,
    :root[data-theme="dark"] .account-status-control,
    :root[data-theme="dark"] .permission-mode-option,
    :root[data-theme="dark"] .permission-group,
    :root[data-theme="dark"] .permission-check {
        border-color: var(--line);
        background: var(--surface-elevated);
        color: var(--text-secondary);
    }
    :root[data-theme="dark"] .permission-role-card:has(input:checked),
    :root[data-theme="dark"] .permission-mode-option:has(input:checked),
    :root[data-theme="dark"] .permission-check:has(input:checked) {
        border-color: #3f806e;
        background: #17483c;
    }
    :root[data-theme="dark"] .permission-role-card__mark { background: #24473f; color: #75d7bc; }
    :root[data-theme="dark"] .permission-role-card__count { background: #203d36; color: var(--text-muted); }
    :root[data-theme="dark"] .status-switch b { color: var(--text-secondary); }
    :root[data-theme="dark"] .status-switch > span { background: #38554e; }
    :root[data-theme="dark"] .permission-group > summary,
    :root[data-theme="dark"] .permission-group[open] > summary {
        border-color: var(--line);
        background: #17362f;
    }
    :root[data-theme="dark"] .permission-group__summary-meta { color: var(--text-muted); }
    :root[data-theme="dark"] .permission-group__summary-meta i { border-color: #79b7a7; }
    :root[data-theme="dark"] .permission-group__tools button {
        border-color: #356258;
        background: var(--surface-elevated);
        color: #8bdec8;
    }
    :root[data-theme="dark"] .permission-check__box { border-color: var(--line-strong); background: #0d2420; }
    :root[data-theme="dark"] .user-access-form__actions {
        border-color: var(--line);
        background: #102c26;
    }
    :root[data-theme="dark"] .user-security-card {
        border-color: var(--line);
        background: linear-gradient(145deg, #16342e, #102824);
        box-shadow: var(--shadow-sm);
    }
    :root[data-theme="dark"] .user-security-card dl div {
        border-color: var(--line);
        background: var(--surface-elevated);
    }
    :root[data-theme="dark"] .backup-restore-form p { color: #ffb0aa !important; }

    /* Light inventory detail headers must follow the rest of the daylight surfaces. */
    :root:not([data-theme="dark"]) .inventory-health-card > .panel-head,
    :root:not([data-theme="dark"]) .inventory-trend-card > .panel-head,
    :root:not([data-theme="dark"]) .inventory-movement-card > .panel-head {
        border-color: var(--line);
        background: linear-gradient(135deg, #f7faf9, #edf5f2);
        color: var(--text-primary);
    }
    :root:not([data-theme="dark"]) .inventory-health-card > .panel-head h3,
    :root:not([data-theme="dark"]) .inventory-trend-card > .panel-head h3,
    :root:not([data-theme="dark"]) .inventory-movement-card > .panel-head h3 { color: var(--text-primary) !important; }
    :root:not([data-theme="dark"]) .inventory-trend-card > .panel-head > span,
    :root:not([data-theme="dark"]) .inventory-movement-card > .panel-head > span { color: var(--text-muted); }
    :root:not([data-theme="dark"]) .aid-pagination .is-disabled {
        border-color: #dbe6e1;
        background: #f4f7f5;
        color: #667b73;
    }

    @media (max-width: 767px) {
        .dashboard-chart-head { align-items: flex-start; flex-direction: column; }
        .dashboard-chart-summary { width: 100%; flex-wrap: wrap; }
        .dashboard-chart-summary > span { flex: 1; justify-content: center; }
        .dashboard-chart-summary .link-view { flex: 1 0 100%; }
        .toast-region { inset-block-start: .65rem; inset-inline: .65rem; width: auto; }
        .theme-toggle { width: 2.4rem; height: 2.4rem; }
    }

    @media print {
        body { padding: 0; background: #fff; color: #000; }
        .mobile-dock, .skip-link { display: none !important; }
        .page-content { width: 100%; max-width: none; padding: 0; }
        .table-card, .form-card, .detail-card, .stat-card { box-shadow: none !important; break-inside: avoid; }
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
    }

    /* `.page-content` has well over a dozen competing padding rules scattered across this
       file, design-system.blade.php, and layouts/app.blade.php, at every breakpoint — the
       last content ended up sitting almost flush against the bottom of the viewport
       because none of them gave the page a deliberate closing margin. Rather than untangle
       which one wins at which width, this one rule (last in the last-loaded stylesheet,
       !important) settles it everywhere at once without touching how any of them size the
       other three sides. */
    .page-content { padding-bottom: 3rem !important; }
    @media (max-width: 640px) {
        .page-content { padding-bottom: 2.25rem !important; }
    }
</style>
