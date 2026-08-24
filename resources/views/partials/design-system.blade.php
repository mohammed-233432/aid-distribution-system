<style>
    .nav-count-badge {
        display: inline-flex; align-items: center; justify-content: center;
        min-width: 1.5rem; height: 1.5rem; margin-inline-start: auto; padding: 0 .4rem;
        border-radius: 999px; background: var(--danger); color: #fff;
        font-size: .68rem; font-weight: 800; line-height: 1; text-align: center;
    }
    .backup-hero { align-items: center; }
    .inline-danger-action { position: relative; display: inline-block; }
    .inline-danger-action > summary { list-style: none; cursor: pointer; }
    .inline-danger-action > summary::-webkit-details-marker { display: none; }
    .backup-restore-form { position: absolute; z-index: 20; inset-inline-end: 0; top: calc(100% + .5rem); display: grid; gap: .65rem; width: min(23rem, 82vw); padding: 1rem; border: 1px solid #fecaca; border-radius: .85rem; background: #fff; box-shadow: 0 18px 45px rgba(15,23,42,.18); text-align: start; }
    @keyframes revealPopIn { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: translateY(0); } }
    .inline-danger-action[open] .backup-restore-form { animation: revealPopIn .16s ease-out; }
    .backup-restore-form p { margin: 0; color: #991b1b; font-size: .72rem; line-height: 1.7; }
    .backup-restore-form label { display: grid; gap: .3rem; color: var(--text-primary); font-size: .68rem; font-weight: 800; }
    .backup-restore-form input { width: 100%; }
    /* A calm, high-contrast design system for an operational aid workspace. */
    :root {
        --page-bg: #f3f7f6;
        --surface: #ffffff;
        --surface-muted: #f0f6f3;
        --line: #dbe7e1;
        --text-primary: #17352b;
        --text-muted: #61766d;
        --accent: #087f6a;
        --accent-dark: #066553;
        --accent-soft: #dcf4ec;
        --danger: #b42318;
        --warning: #a15c07;
        --shadow: 0 10px 30px rgba(23, 53, 43, .08);
    }

    /*
     * `overflow-x: hidden` turns the page into a scroll container in Chromium.
     * That prevents the sticky application header from staying attached to the
     * viewport while the page is scrolled. `clip` still blocks accidental
     * horizontal overflow without changing the sticky positioning context.
     */
    html, body { max-width: 100%; overflow-x: clip; }
    body, .app-shell { background: var(--page-bg); color: var(--text-primary); }
    body { background-image: radial-gradient(circle at 85% 0%, rgba(8,127,106,.07), transparent 24rem); }
    body { font-size: .9375rem; line-height: 1.7; }
    :focus-visible { outline: 3px solid rgba(15, 118, 110, .35); outline-offset: 3px; }

    .sidebar { width: 17.5rem; background: linear-gradient(180deg, #102f2b 0%, #0a2421 100%); }
    .sidebar-brand { padding: 1.25rem 1.15rem 1.1rem; }
    .brand-lockup { display: flex; align-items: center; gap: .8rem; }
    .brand-mark { display: grid; place-items: center; width: 2.8rem; height: 2.8rem; flex: 0 0 auto; border-radius: .85rem; color: #fff; background: linear-gradient(135deg, #2bbf9f, #087f6a); box-shadow: 0 10px 25px rgba(0,0,0,.22); }
    .brand-mark svg { width: 1.45rem; height: 1.45rem; }
    .brand-copy { min-width: 0; }
    .brand-copy h1 { margin: 0; font-size: 1.05rem; }
    .brand-copy small { display: block; margin-top: .1rem; color: #a9c9c0; font-size: .68rem; font-weight: 600; }
    .sidebar-user { display: flex; align-items: center; gap: .65rem; margin-top: 1.1rem; padding: .7rem; border: 1px solid rgba(255,255,255,.09); border-radius: .8rem; background: rgba(255,255,255,.055); }
    .user-avatar { display: grid; place-items: center; width: 2.15rem; height: 2.15rem; flex: 0 0 auto; border-radius: .65rem; background: rgba(43,191,159,.18); color: #8ee1cc; font-size: .85rem; font-weight: 900; }
    .user-copy { display: grid; min-width: 0; line-height: 1.35; }
    .user-copy strong { overflow: hidden; color: #fff; font-size: .78rem; text-overflow: ellipsis; white-space: nowrap; }
    .user-copy small { color: #a9c9c0; font-size: .67rem; }
    .nav-link { min-height: 2.9rem; border-radius: .75rem; }
    .nav-link.active { background: linear-gradient(135deg, #0c8a72, #08705e); box-shadow: 0 8px 20px rgba(0,0,0,.16); }
    .topbar { min-height: 4.6rem; background: rgba(255,255,255,.88); color: var(--text-primary); border-bottom: 1px solid rgba(213,228,221,.9); box-shadow: 0 5px 24px rgba(23,53,43,.06); backdrop-filter: blur(18px); }
    .topbar-title, .topbar-user strong { color: var(--text-primary); }
    .topbar-user, .topbar-user span { color: var(--text-muted); }
    .menu-toggle { color: var(--accent); background: var(--accent-soft); border-color: #bee2d6; }
    .topbar-date { padding: .42rem .7rem; border: 1px solid var(--line); border-radius: .65rem; background: #f8fbfa; color: var(--text-muted); font-size: .72rem; font-weight: 700; white-space: nowrap; }
    .page-content { max-width: 1440px; padding: clamp(1rem, 3vw, 2rem); gap: 1.25rem; align-content: start; grid-auto-rows: max-content; }

    .btn-primary, .btn-secondary, .btn-logout-sidebar, .btn-logout-top {
        min-height: 2.75rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        border-radius: .7rem;
        font-weight: 800;
    }
    .btn-primary { background: var(--accent); border-color: var(--accent); }
    .btn-primary:hover, .btn-primary:focus-visible { background: var(--accent-dark); border-color: var(--accent-dark); }
    .btn-secondary { color: var(--accent); border-color: #b8d9cd; background: #fff; }
    .btn-secondary:hover, .btn-secondary:focus-visible { background: var(--accent-soft); color: var(--accent-dark); }

    .dashboard-hero { position: relative; isolation: isolate; overflow: hidden; background: linear-gradient(125deg, #123c35, #087f6a); border-radius: 1.35rem; padding: clamp(1.35rem, 3vw, 2.2rem); }
    .dashboard-hero::after { content: ''; position: absolute; z-index: -1; width: 18rem; height: 18rem; inset: -9rem auto auto -5rem; border: 3rem solid rgba(255,255,255,.055); border-radius: 50%; }
    .dashboard-hero .btn-secondary { min-width: max-content; }
    .stat-card, .table-card, .form-card, .dashboard-card {
        background: var(--surface); border: 1px solid var(--line); box-shadow: var(--shadow); border-radius: 1rem;
        transition: transform .18s ease, box-shadow .18s ease;
    }
    .stat-card:hover, .table-card:hover, .dashboard-card:hover { transform: translateY(-3px); box-shadow: 0 16px 34px rgba(23, 53, 43, .12); }
    .stat-card { position: relative; overflow: hidden; padding: 1.25rem; }
    .stat-card::after { content: ''; position: absolute; inset: auto 0 0; height: 3px; background: linear-gradient(90deg, var(--accent), #65cdb5); opacity: 0; transition: opacity .18s ease; }
    .stat-card:hover::after { opacity: 1; }
    .stat-card__icon { background: var(--accent-soft); color: var(--accent); }
    .stat-card__value { font-size: clamp(1.55rem, 3vw, 2rem); }
    .table-card .panel-head { background: var(--surface-muted); padding: 1rem 1.25rem; }
    .table-card .panel-head h3 { font-size: 1rem; }

    input, select, textarea, .search-field input, .search-field select {
        min-height: 2.9rem; border-color: #bed4ca !important; border-radius: .7rem !important;
    }

    /*
     * Custom-styled replacement for native <select> dropdowns (progressively enhanced by
     * the script at the bottom of layouts/app.blade.php). The real <select> stays in the
     * DOM — hidden but still focusable/validatable — so existing `name` attributes, change
     * listeners, and required-field validation keep working unchanged; only its open-state
     * popup (which CSS can't restyle cross-browser) gets replaced with this custom panel.
     */
    /* `flex` only takes effect when the parent is `display: flex` (e.g. a `<label>الاسم
       <select>...</select></label>` pattern used in a few item-row forms) — there it lets
       this share the row with sibling label text instead of claiming the full width and
       squeezing that text down to nothing. `width: 100%` covers the far more common case
       of a plain block parent, where the flex properties are simply ignored. */
    .aid-select { position: relative; display: block; width: 100%; flex: 1 1 auto; min-width: 0; }
    .aid-select__native { position: absolute; width: 1px; height: 1px; margin: -1px; padding: 0; opacity: 0; overflow: hidden; pointer-events: none; }
    .aid-select__trigger {
        display: flex; align-items: center; justify-content: space-between; gap: .5rem;
        width: 100%; min-height: 2.9rem; padding: .55rem .9rem;
        background: var(--surface); border: 1px solid #bed4ca; border-radius: .7rem;
        font: inherit; font-size: .92rem; color: var(--text-primary); text-align: right; cursor: pointer;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .aid-select__trigger:hover { border-color: var(--accent); }
    .aid-select.is-open .aid-select__trigger, .aid-select__trigger:focus-visible {
        border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-soft); outline: none;
    }
    .aid-select__trigger.is-placeholder { color: var(--text-muted); }
    .aid-select.is-disabled .aid-select__trigger { opacity: .6; cursor: not-allowed; }
    .aid-select__label { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .aid-select__chevron { flex: none; color: var(--text-muted); font-size: .7rem; transition: transform .15s ease; }
    .aid-select.is-open .aid-select__chevron { transform: rotate(180deg); color: var(--accent); }
    /* Positioned via fixed inline top/left/width computed in JS (from the trigger's own
       rect) rather than anchored to `.aid-select` — see positionPanel() in the enhancer
       script. This lets the panel escape any ancestor card/table with `overflow: hidden`,
       which would otherwise clip it to the card's own bounds. */
    .aid-select__panel {
        position: fixed; z-index: 45; max-height: 15.5rem; overflow-y: auto; display: none;
        background: var(--surface); border: 1px solid var(--line); border-radius: .75rem;
        box-shadow: 0 14px 32px rgba(20, 40, 32, .16); padding: .35rem;
    }
    .aid-select__panel.is-open { display: flex; flex-direction: column; }
    /* When searchable, the box stays put and only `.aid-select__rows` scrolls — otherwise
       typing a few characters would scroll the search box itself out of view. */
    .aid-select__panel:has(.aid-select__search) { max-height: 18.5rem; overflow: hidden; padding: 0; }
    .aid-select__search { flex: none; padding: .5rem; border-bottom: 1px solid var(--line); }
    .aid-select__search-input {
        width: 100%; min-height: 2.4rem; padding: .4rem .7rem; border: 1px solid var(--line);
        border-radius: .55rem; background: var(--surface-muted); color: var(--text-primary);
        font: inherit; font-size: .85rem; outline: none;
    }
    .aid-select__search-input:focus { border-color: var(--accent); background: var(--surface); }
    .aid-select__rows { flex: 1; min-height: 0; overflow-y: auto; padding: .35rem; }
    .aid-select__option {
        display: flex; align-items: center; justify-content: space-between; gap: .5rem;
        padding: .55rem .7rem; border-radius: .5rem; border-right: 3px solid transparent;
        font-size: .88rem; color: var(--text-primary); cursor: pointer;
    }
    .aid-select__option:hover, .aid-select__option.is-active { background: var(--surface-muted); }
    .aid-select__option.is-selected { background: var(--accent-soft); color: var(--accent-dark); font-weight: 800; border-right-color: var(--accent); }
    .aid-select__option.is-disabled { color: var(--text-muted); cursor: not-allowed; opacity: .55; }
    .aid-select__option-check { flex: none; opacity: 0; color: var(--accent); }
    .aid-select__option.is-selected .aid-select__option-check { opacity: 1; }
    .aid-select__empty { padding: .6rem .7rem; color: var(--text-muted); font-size: .82rem; text-align: center; }
    .donation-item-grid .aid-select__trigger { min-height: 2.7rem; font-size: .76rem; }
    /* Native date controls render Arabic placeholders backwards in RTL layouts. */
    input[type="date"] {
        direction: ltr;
        text-align: right;
        unicode-bidi: plaintext;
    }
    input[type="date"]::-webkit-calendar-picker-indicator { cursor: pointer; }
    input:focus, select:focus, textarea:focus { border-color: var(--accent) !important; }
    .form-card { padding: clamp(1.25rem, 4vw, 2.25rem); }
    .form-card textarea { min-height: 7.5rem; }
    .form-actions { gap: .75rem; }

    .table-card .table-cards thead th { background: #eaf4ef; color: #244e41 !important; }
    .table-card .table-cards tbody tr:hover { background: #f3faf6; }
    .quantity-badge { background: var(--accent-soft); color: var(--accent); }
    .quantity-badge--low, .status-badge--expired { background: #fff0ee; color: var(--danger); }
    /* Weekly trend — a real line chart: each point is a day, the framed dot marks
       today, and the dashed guide anchors it so it can't be mistaken for another
       day (see dashboard.blade.php for how points/labels are computed). */
    .dash-line-chart { width: 100%; height: auto; display: block; padding: 0 1.25rem; animation: dashCardIn .4s ease both; }
    .dash-line-chart__grid { stroke: var(--surface-muted); stroke-width: 1; }
    .dash-line-chart__today-line { stroke: var(--accent); stroke-width: 1; stroke-dasharray: 3 3; opacity: .45; }
    .dash-line-chart__line { stroke: var(--accent); stroke-width: 2.75; stroke-linecap: round; stroke-linejoin: round; }
    .dash-line-chart__dot { fill: var(--accent); opacity: .4; }
    .dash-line-chart__today-dot { fill: var(--surface); stroke: var(--accent); stroke-width: 3; }
    .dash-line-chart__today-dot-core { fill: var(--accent); }
    .dash-line-chart__value { font-size: 12px; font-weight: 800; fill: var(--text-primary); text-anchor: middle; }
    .dash-line-chart__date { font-size: 11px; fill: var(--text-muted); text-anchor: middle; }
    .dash-line-chart__date.is-today { font-weight: 800; fill: var(--text-primary); }
    .dash-line-chart__today-badge-bg { fill: var(--accent); }
    .dash-line-chart__today-badge-text { font-size: 11px; font-weight: 800; fill: #fff; text-anchor: middle; }
    .dash-line-chart__caption { margin: .5rem 1.25rem 1rem; padding-top: .6rem; border-top: 1px solid var(--line); font-size: .72rem; color: var(--text-muted); text-align: center; }

    /* Deeper dashboard KPIs: trend badges, mini bar lists, comparison bars, health ring. */
    @keyframes dashCardIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes dashBarIn { from { transform: scaleX(0); } to { transform: scaleX(1); } }
    @keyframes dashBarInVertical { from { transform: scaleY(0); } to { transform: scaleY(1); } }
    @keyframes dashRingIn { from { opacity: 0; transform: scale(.85); } to { opacity: 1; transform: scale(1); } }

    .dash-kpi-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(15rem, 1fr)); gap: 1rem; }
    .dash-kpi-card {
        padding: 1.1rem 1.25rem;
        background: var(--surface); border: 1px solid var(--line); box-shadow: var(--shadow); border-radius: 1rem;
        animation: dashCardIn .35s ease both;
        transition: transform .18s ease, box-shadow .18s ease;
    }
    .dash-kpi-card:hover { transform: translateY(-3px); box-shadow: 0 16px 34px rgba(23, 53, 43, .12); }
    .dash-kpi-row .dash-kpi-card:nth-child(2) { animation-delay: .06s; }
    .dash-kpi-row .dash-kpi-card:nth-child(3) { animation-delay: .12s; }
    .dash-kpi-card__head { display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-bottom: .55rem; }
    .dash-kpi-card__label { color: var(--text-muted); font-size: .74rem; font-weight: 800; }
    .dash-kpi-card__value-row { display: flex; align-items: baseline; gap: .55rem; flex-wrap: wrap; }
    .dash-kpi-card__value { font-size: clamp(1.4rem, 2.6vw, 1.85rem); font-weight: 900; color: var(--text-primary); }
    .dash-kpi-trend { display: inline-flex; align-items: center; gap: .2rem; padding: .18rem .5rem; border-radius: 999px; font-size: .68rem; font-weight: 800; }
    .dash-kpi-trend--up { background: var(--accent-soft); color: var(--accent-dark); }
    .dash-kpi-trend--down { background: var(--danger-soft, #fff0ee); color: var(--danger); }
    .dash-kpi-trend--flat { background: var(--surface-muted); color: var(--text-muted); }
    .dash-kpi-card__note { margin-top: .3rem; color: var(--text-muted); font-size: .7rem; }
    .dash-kpi-progress { height: .5rem; margin-top: .7rem; border-radius: 999px; background: var(--surface-muted); overflow: hidden; }
    .dash-kpi-progress span { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, #41a982, var(--accent)); transition: width .4s ease; transform-origin: right; animation: dashBarIn .6s ease both .15s; }

    .mini-bar-list { display: grid; gap: .65rem; padding: 1.1rem 1.25rem; }
    .mini-bar-list__row { display: grid; grid-template-columns: minmax(6rem, 9rem) 1fr auto; align-items: center; gap: .65rem; font-size: .78rem; animation: dashCardIn .35s ease both; }
    .mini-bar-list__row:nth-child(2) { animation-delay: .05s; }
    .mini-bar-list__row:nth-child(3) { animation-delay: .1s; }
    .mini-bar-list__row:nth-child(4) { animation-delay: .15s; }
    .mini-bar-list__row:nth-child(5) { animation-delay: .2s; }
    .mini-bar-list__label { overflow: hidden; color: var(--text-primary); font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
    .mini-bar-list__track { height: .55rem; border-radius: 999px; background: var(--surface-muted); overflow: hidden; }
    .mini-bar-list__track span { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, #41a982, var(--accent)); transform-origin: right; animation: dashBarIn .6s ease both .15s; }
    .mini-bar-list__value { min-width: 2.5rem; color: var(--text-muted); font-weight: 800; text-align: end; }

    .balance-tiles { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr)); gap: .9rem; padding: 1.1rem 1.25rem; }
    .balance-tile { position: relative; display: flex; flex-direction: column; min-height: 13.25rem; padding: 1rem 1.1rem 2.8rem; background: var(--surface-muted); border-radius: .85rem; animation: dashCardIn .35s ease both; }
    .balance-tile__spark-wrap { position: absolute; top: 50%; left: 50%; display: flex; align-items: center; justify-content: center; width: 190px; min-height: 88px; transform: translate(-50%, -50%); }
    .balance-tiles .balance-tile:nth-child(2) { animation-delay: .06s; }
    .balance-tile__head { display: flex; align-items: center; justify-content: space-between; margin-bottom: .6rem; }
    .balance-tile__icon { display: grid; place-items: center; width: 2.1rem; height: 2.1rem; border-radius: .65rem; }
    .balance-tile--in .balance-tile__icon { background: var(--accent-soft); color: var(--accent); }
    .balance-tile--out .balance-tile__icon { background: var(--warning-soft, #fff6df); color: var(--warning); }
    .balance-tile__label { margin: 0 0 .1rem; color: var(--text-muted); font-size: .72rem; font-weight: 700; }
    .balance-tile__value { margin: 0 0 .5rem; color: var(--text-primary); font-size: 1.7rem; font-weight: 900; }
    .balance-tile.is-severe { box-shadow: inset 0 0 0 1px var(--danger); }
    .dash-kpi-trend--severe { background: var(--danger); color: #fff; font-weight: 900; }
    .balance-tile__spark { display: block; width: 190px; max-width: 100%; height: 88px; }
    .balance-tile__spark-line { stroke-width: 2.1; stroke-linecap: round; stroke-linejoin: round; fill: none; }
    .balance-tile__spark-line--up, .balance-tile__spark-dot--up { stroke: var(--accent); }
    .balance-tile__spark-dot--up { fill: var(--accent); }
    .balance-tile__spark-line--down, .balance-tile__spark-dot--down { stroke: var(--danger); }
    .balance-tile__spark-dot--down { fill: var(--danger); }
    .balance-tile__spark-line--flat, .balance-tile__spark-dot--flat { stroke: var(--text-muted); }
    .balance-tile__spark-dot--flat { fill: var(--text-muted); }
    .balance-tile--in .balance-tile__spark-line--neutral, .balance-tile--in .balance-tile__spark-dot--neutral { stroke: var(--accent); }
    .balance-tile--in .balance-tile__spark-dot--neutral { fill: var(--accent); }
    .balance-tile--out .balance-tile__spark-line--neutral, .balance-tile--out .balance-tile__spark-dot--neutral { stroke: var(--warning); }
    .balance-tile--out .balance-tile__spark-dot--neutral { fill: var(--warning); }
    .balance-tile__spark-peak { fill: none; stroke-width: 1.25; }
    .balance-tile__spark-peak--up { stroke: var(--accent); }
    .balance-tile__spark-peak--down { stroke: var(--danger); }
    .balance-tile__spark-peak--flat { stroke: var(--text-muted); }
    .balance-tile--in .balance-tile__spark-peak--neutral { stroke: var(--accent); }
    .balance-tile--out .balance-tile__spark-peak--neutral { stroke: var(--warning); }
    .balance-tile__spark-stop-start--up { stop-color: var(--accent); stop-opacity: .24; }
    .balance-tile__spark-stop-start--down { stop-color: var(--danger); stop-opacity: .24; }
    .balance-tile__spark-stop-start--flat { stop-color: var(--text-muted); stop-opacity: .24; }
    .balance-tile--in .balance-tile__spark-stop-start--neutral { stop-color: var(--accent); stop-opacity: .24; }
    .balance-tile--out .balance-tile__spark-stop-start--neutral { stop-color: var(--warning); stop-opacity: .24; }
    .balance-tile__spark-stop-end--up { stop-color: var(--accent); stop-opacity: .02; }
    .balance-tile__spark-stop-end--down { stop-color: var(--danger); stop-opacity: .02; }
    .balance-tile__spark-stop-end--flat { stop-color: var(--text-muted); stop-opacity: .02; }
    .balance-tile--in .balance-tile__spark-stop-end--neutral { stop-color: var(--accent); stop-opacity: .02; }
    .balance-tile--out .balance-tile__spark-stop-end--neutral { stop-color: var(--warning); stop-opacity: .02; }
    .balance-tile__caption { position: absolute; right: 1.1rem; bottom: .85rem; left: 1.1rem; margin: 0; color: var(--text-muted); font-size: .68rem; text-align: center; line-height: 1.5; }
    .balance-tile__caption b { color: var(--text-primary); font-weight: 800; }
    .balance-tile__caption-tag { white-space: nowrap; }
    .balance-net { display: flex; align-items: center; justify-content: center; gap: .4rem; margin: 0 1.25rem 1.1rem; padding: .7rem 1rem; border-radius: .65rem; background: var(--accent-soft); text-align: center; font-size: .76rem; color: var(--text-muted); }
    .balance-net__arrow { color: var(--accent-dark); font-weight: 900; }
    .balance-net strong { color: var(--accent-dark); }
    .balance-net.is-negative { background: var(--danger-soft, #fff1ef); }
    .balance-net.is-negative strong, .balance-net.is-negative .balance-net__arrow { color: var(--danger); }

    .health-ring-card { display: flex; align-items: center; gap: 1.1rem; padding: 1.1rem 1.25rem; }
    .health-ring { position: relative; display: grid; flex: 0 0 auto; place-items: center; width: 5.2rem; height: 5.2rem; border-radius: 50%; animation: dashRingIn .5s ease both; }
    .health-ring::before { content: ''; position: absolute; inset: .55rem; border-radius: 50%; background: var(--surface); }
    .health-ring span { position: relative; font-size: 1rem; font-weight: 900; color: var(--text-primary); }
    .health-legend { display: grid; gap: .35rem; font-size: .72rem; color: var(--text-muted); }
    .health-legend li { display: flex; align-items: center; gap: .4rem; list-style: none; }
    .health-legend i { display: inline-block; width: .55rem; height: .55rem; border-radius: 999px; }

    @media (prefers-reduced-motion: reduce) {
        .dash-kpi-card, .mini-bar-list__row, .dash-kpi-progress span, .mini-bar-list__track span,
        .balance-tile, .health-ring, .dash-line-chart {
            animation: none !important; transition: none !important;
        }
    }

    @media (max-width: 767px) {
        .balance-tile { min-height: 0; padding-bottom: 1rem; }
        .balance-tile__spark-wrap { position: static; flex: 1; width: auto; transform: none; }
        .balance-tile__caption { position: static; margin-top: .5rem; }
    }

    @media (max-width: 430px) {
        .balance-tile__spark { width: 170px; height: 79px; }
    }

    .activity-hero {
        position: relative;
        isolation: isolate;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
        min-height: 8.5rem;
        overflow: hidden;
        padding: 1.4rem 1.6rem;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 1.2rem;
        background: linear-gradient(125deg, #123b33 0%, #087f6a 100%);
        box-shadow: 0 14px 30px rgba(16,63,53,.16);
        color: #fff;
    }
    .activity-hero::after {
        content: '';
        position: absolute;
        z-index: -1;
        width: 14rem;
        height: 14rem;
        inset: -7rem auto auto -3rem;
        border: 2.25rem solid rgba(255,255,255,.055);
        border-radius: 50%;
    }
    .activity-hero__copy { min-width: 0; }
    .activity-hero__eyebrow { display: block; margin-bottom: .3rem; color: #aee6d7; font-size: .72rem; font-weight: 800; }
    .activity-hero .page-title { margin: 0; color: #fff !important; font-size: clamp(1.3rem, 2.6vw, 1.75rem); font-weight: 900; }
    .activity-hero .page-subtitle { margin: .35rem 0 0; color: #dcf5ee !important; font-size: .9rem; font-weight: 600; }
    .activity-hero__mark {
        display: grid;
        place-items: center;
        width: 3.5rem;
        height: 3.5rem;
        flex: 0 0 auto;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 1rem;
        background: rgba(255,255,255,.1);
        color: #fff;
        font-size: 1.15rem;
        font-weight: 900;
        backdrop-filter: blur(8px);
    }
    .families-expand-button { display: none; width: calc(100% - 1.5rem); margin: .25rem .75rem .75rem; min-height: 2.8rem; border: 1px solid #bcd9ca; border-radius: .7rem; background: #f5fbf7; color: #176b52; font: inherit; font-weight: 800; cursor: pointer; }
    /* Shared responsive layer for lists, forms, reports, details, and QR pages. */
    .main-area, .page-content, .table-card, .table-wrap, .form-card, .detail-card, .qr-card {
        min-width: 0;
        max-width: 100%;
    }
    .search-row, .form-actions { flex-wrap: wrap; }
    .search-field { min-width: min(100%, 12rem); flex: 1 1 12rem; }
    .search-field input, .search-field select, .search-field textarea { width: 100%; max-width: 100%; }
    .actions-cell { gap: .5rem; }
    .actions-cell form.inline { display: inline-flex; }
    .qr-image { max-width: 100%; height: auto; }
    @media (max-width: 640px) {
        .topbar-date { display: none; }
        .dashboard-mobile-limit-3 tbody tr:nth-child(n + 4) { display: none !important; }
        .families-list-card:not(.is-expanded) .table-cards tbody tr:nth-child(n + 7) { display: none !important; }
        .families-expand-button { display: block; }
        .page-toolbar { gap: .85rem; }
        .page-toolbar > *, .search-row > *, .form-actions > * { width: 100%; }
        .search-field { flex-basis: 100%; min-width: 0; }
        .detail-grid { grid-template-columns: minmax(0, 1fr) !important; gap: 1rem; }
        .detail-card, .form-card { padding: 1rem !important; border-radius: .85rem; }
        .panel-head { gap: .65rem; align-items: center; }
        .panel-head h3 { font-size: .98rem; }
        .panel-head .link-view { white-space: nowrap; font-size: .78rem; }
        .actions-cell { justify-content: flex-end !important; align-items: stretch !important; }
        .actions-cell .link-action, .actions-cell .link-edit, .actions-cell .link-view, .actions-cell .link-delete { display: inline-flex; align-items: center; justify-content: center; padding: .45rem .55rem; border: 1px solid #d6e5dd; border-radius: .5rem; white-space: nowrap; }
        .table-card .table-cards tbody td { align-items: flex-start; }
        .table-card .table-cards tbody td::before { padding-top: .12rem; }
        .table-card .table-cards tbody td > *, .table-card .table-cards tbody td { overflow-wrap: anywhere; }
        .table-pager { overflow-x: auto; justify-content: flex-start; }
    .table-pager .pagination { flex-wrap: nowrap; }
        .qr-card { padding: 1rem !important; }
        .qr-actions { display: grid; grid-template-columns: 1fr; gap: .65rem; }
        .qr-actions > * { width: 100%; text-align: center; }
        .dash-line-chart { padding-inline: .6rem; }
    }

    /* Arabic, compact pagination shared by all record lists. */
    .table-pager { display: block; padding: 1rem 1.25rem !important; background: #fbfdfc !important; }
    .aid-pagination { display: flex; align-items: center; justify-content: space-between; gap: 1rem; width: 100%; direction: rtl; }
    .aid-pagination__summary { margin: 0; color: var(--text-muted); font-size: .78rem; white-space: nowrap; }
    .aid-pagination__summary strong { color: var(--text-primary); font-weight: 900; }
    .aid-pagination__pages { display: flex; align-items: center; gap: .3rem; direction: rtl; }
    .aid-pagination__page, .aid-pagination__arrow, .aid-pagination__button {
        display: inline-flex; align-items: center; justify-content: center; min-width: 2.35rem; height: 2.35rem;
        padding: 0 .7rem; border: 1px solid #d7e5de; border-radius: .65rem; background: #fff;
        color: #315e51; font-size: .78rem; font-weight: 800; text-decoration: none;
        transition: transform .18s ease, color .18s ease, border-color .18s ease, background-color .18s ease;
    }
    .aid-pagination__page:hover, .aid-pagination__arrow:hover, .aid-pagination__button:hover { transform: translateY(-1px); border-color: #8fc8b5; background: var(--accent-soft); color: var(--accent-dark); }
    .aid-pagination__page.is-active { border-color: var(--accent); background: var(--accent); color: #fff; box-shadow: 0 6px 14px rgba(8,127,106,.2); }
    .aid-pagination .is-disabled { cursor: not-allowed; border-color: #e7eeea; background: #f4f7f5; color: #a5b4ad; box-shadow: none; }
    .aid-pagination__ellipsis { display: grid; place-items: center; width: 1.6rem; color: #82938c; font-weight: 900; }
    .aid-pagination__mobile { display: none; align-items: center; justify-content: space-between; gap: .5rem; width: 100%; }
    .aid-pagination__current { color: var(--text-muted); font-size: .78rem; font-weight: 800; white-space: nowrap; }

    @media (max-width: 700px) {
        .table-pager { padding: .8rem !important; overflow: visible; }
        .aid-pagination { display: grid; gap: .7rem; }
        .aid-pagination__summary { order: 2; text-align: center; white-space: normal; }
        .aid-pagination__pages { display: none; }
        .aid-pagination__mobile { display: flex; }
        .aid-pagination__button { flex: 1; }
    }

    @media (min-width: 641px) and (max-width: 1023px) {
        .page-content { padding: 1.25rem; }
        .detail-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .search-row, .form-actions { align-items: end; }
    }
    .expiry-badge { background: #fff6df; color: var(--warning); }
    .alert { border-radius: .75rem; padding: .85rem 1rem; }

    /* Shared list system: one visual language for inventory, families, warehouses, users and logs. */
    .page-toolbar {
        padding: 1rem 1.15rem;
        border: 1px solid #dce9e3;
        border-radius: 1rem;
        background: linear-gradient(135deg, #fff, #f4faf7);
        box-shadow: 0 8px 24px rgba(23,53,43,.055);
    }
    .page-toolbar > p { color: #315e51 !important; }
    .page-toolbar .search-row { flex: 1 1 36rem; }

    .detail-card {
        position: relative;
        overflow: hidden;
        border: 1px solid #d8e7df !important;
        border-radius: 1.1rem !important;
        background: linear-gradient(145deg, #fff, #f9fcfa) !important;
        box-shadow: 0 12px 30px rgba(23,53,43,.075) !important;
    }
    .detail-card::before,
    .form-card::before,
    .max-w-lg > form::before {
        content: '';
        position: absolute;
        inset: 0 0 auto;
        height: 4px;
        background: linear-gradient(90deg, var(--accent), #5bc8ad);
    }
    .detail-card dl { display: grid; gap: .55rem; }
    .detail-card dl > div {
        padding: .75rem .85rem;
        border: 1px solid #e2ece7;
        border-radius: .72rem;
        background: #f8fbfa;
    }
    .detail-card dt { color: #71877f !important; font-size: .72rem !important; font-weight: 800; }
    .detail-card dd { margin: .2rem 0 0 !important; color: #193f34 !important; }
    .form-card,
    .max-w-lg > form { position: relative; overflow: hidden; }

    .entity-form-page {
        width: min(100%, 1180px);
        margin: 0 auto;
        display: grid;
        gap: 1.25rem;
    }
    .form-page-hero {
        position: relative;
        isolation: isolate;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        overflow: hidden;
        padding: 1.5rem 1.65rem;
        border-radius: 1.2rem;
        background: linear-gradient(125deg, #113c33, #087f6a);
        color: #fff;
        box-shadow: 0 14px 32px rgba(16,63,53,.17);
    }
    .form-page-hero::after {
        content: '';
        position: absolute;
        z-index: -1;
        width: 16rem;
        height: 16rem;
        inset: -8rem auto auto -4rem;
        border: 2.8rem solid rgba(255,255,255,.055);
        border-radius: 50%;
    }
    .form-page-hero__eyebrow { display: block; margin-bottom: .28rem; color: #aee6d7; font-size: .72rem; font-weight: 800; }
    .form-page-hero h1 { margin: 0; color: #fff; font-size: clamp(1.35rem, 2.8vw, 1.9rem); font-weight: 900; }
    .form-page-hero p { max-width: 42rem; margin: .38rem 0 0; color: #dcf5ee; font-size: .88rem; font-weight: 600; line-height: 1.8; }
    .form-page-hero__code {
        display: grid;
        place-items: center;
        width: 3.8rem;
        height: 3.8rem;
        flex: 0 0 auto;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 1rem;
        background: rgba(255,255,255,.1);
        color: #fff;
        font-size: 1rem;
        font-weight: 900;
        backdrop-filter: blur(8px);
    }
    .form-workspace {
        display: grid;
        grid-template-columns: minmax(0, 2.35fr) minmax(15rem, .8fr);
        gap: 1.25rem;
        align-items: start;
    }
    .professional-form.form-card {
        max-width: none;
        width: 100%;
        margin: 0;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        padding: 1.35rem;
        border-radius: 1.15rem;
        background: #fff;
    }
    .professional-form.form-card > div:not(.form-actions) {
        min-width: 0;
        padding: .9rem;
        border: 1px solid #e1ece6;
        border-radius: .82rem;
        background: #f9fcfa;
    }
    .professional-form.form-card > div:not(.form-actions):focus-within {
        border-color: #9fcfbe;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(8,127,106,.07);
    }
    .professional-form label { display: flex !important; align-items: center; gap: .4rem; margin-bottom: .5rem !important; }
    .professional-form label::before { content: ''; width: .42rem; height: .42rem; flex: 0 0 auto; border-radius: 50%; background: #5bc8ad; }
    .professional-form input,
    .professional-form select,
    .professional-form textarea { min-height: 3.15rem; background: #fff !important; }
    .professional-form .form-group { display: grid; align-content: start; gap: .65rem; }
    .professional-form .hint-text { margin: 0; padding: .55rem .7rem; border-radius: .6rem; background: #eef7f3; color: #527269; }
    .professional-form .pill-list:empty,
    .professional-form .search-result-list:empty { display: none; }
    .professional-form .form-actions {
        grid-column: 1 / -1;
        margin: .2rem 0 0;
        padding: 1rem 0 0;
        border-top: 1px solid #e3ece8;
        justify-content: flex-start;
    }
    .professional-form .form-actions > * { min-width: 8.5rem; }
    .professional-form .form-span-2 { grid-column: 1 / -1; }
    .professional-form .form-section-heading {
        grid-column: 1 / -1;
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 1rem;
        margin: .35rem 0 0;
        padding: 1rem .2rem .55rem;
        border-bottom: 1px solid #dce9e3;
        color: var(--text-primary);
        font-size: 1rem;
        font-weight: 900;
    }
    .professional-form .form-section-heading small { color: var(--text-muted); font-size: .68rem; font-weight: 700; }
    .user-form > div:nth-of-type(5),
    .family-form > div:nth-of-type(3),
    .distribution-form > .form-group:nth-of-type(1),
    .distribution-form > .form-group:nth-of-type(2) { grid-column: 1 / -1; }
    .form-guide {
        position: sticky;
        top: 5.8rem;
        overflow: hidden;
        padding: 1.25rem;
        border: 1px solid #d7e7df;
        border-radius: 1.1rem;
        background: linear-gradient(150deg, #f8fcfa, #eaf5f0);
        box-shadow: 0 12px 28px rgba(23,53,43,.075);
    }
    .form-guide::before { content: ''; position: absolute; inset: 0 0 auto; height: 4px; background: linear-gradient(90deg, var(--accent), #5bc8ad); }
    .form-guide__badge { display: inline-flex; padding: .35rem .65rem; border-radius: 999px; background: #dcf3eb; color: #17634f; font-size: .68rem; font-weight: 900; }
    .form-guide h2 { margin: .85rem 0 .35rem; color: #173f34; font-size: 1rem; font-weight: 900; }
    .form-guide p { margin: 0; color: #607970; font-size: .78rem; line-height: 1.75; }
    .form-guide ul { display: grid; gap: .65rem; margin: 1rem 0 0; padding: 0; list-style: none; }
    .form-guide li { position: relative; padding: .65rem 2rem .65rem .7rem; border: 1px solid #deebe5; border-radius: .72rem; background: rgba(255,255,255,.72); color: #365c51; font-size: .75rem; font-weight: 700; }
    .form-guide li::before { content: '✓'; position: absolute; right: .65rem; top: .63rem; display: grid; place-items: center; width: 1rem; height: 1rem; border-radius: 50%; background: #d8f1e8; color: var(--accent); font-size: .65rem; font-weight: 900; }

    @media (max-width: 900px) {
        .form-workspace { grid-template-columns: minmax(0, 1fr); }
        .form-guide { position: static; order: 2; }
        .form-guide ul { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }

    @media (max-width: 640px) {
        .entity-form-page { gap: 1rem; }
        .form-page-hero { padding: 1.2rem; border-radius: 1rem; }
        .form-page-hero__code { width: 3rem; height: 3rem; border-radius: .8rem; }
        .professional-form.form-card { grid-template-columns: minmax(0, 1fr); gap: .75rem; padding: 1rem; }
        .professional-form.form-card > div:not(.form-actions),
        .professional-form .form-span-2,
        .user-form > div:nth-of-type(5),
        .family-form > div:nth-of-type(3),
        .distribution-form > .form-group:nth-of-type(1),
        .distribution-form > .form-group:nth-of-type(2) { grid-column: 1; }
        .professional-form .form-actions { flex-direction: column; }
        .professional-form .form-actions > * { width: 100%; }
        .form-guide ul { grid-template-columns: minmax(0, 1fr); }
    }

    /* Donors, partners, and supporting organizations. */
    .record-secondary { display: block; margin-top: .15rem; color: var(--text-muted); font-size: .7rem; font-weight: 650; }
    .organization-type-badge,
    .status-badge { display: inline-flex; align-items: center; justify-content: center; width: max-content; padding: .32rem .65rem; border-radius: 999px; font-size: .7rem; font-weight: 900; white-space: nowrap; }
    .organization-type-badge { color: #17634f; background: #e4f5ef; }
    .sponsor-badge { color: var(--accent-dark); background: var(--accent-soft); gap: .3rem; }
    .status-badge--active { color: #08705e; background: #dff5ed; }
    .status-badge--inactive { color: #8a5a10; background: #fff4d9; }
    .status-badge--archived { color: #8b3b35; background: #fff0ee; }
    .organization-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
        overflow: hidden;
        padding: clamp(1.25rem, 3vw, 1.8rem);
        border-radius: 1.25rem;
        background: linear-gradient(125deg, #123c35, #087f6a);
        box-shadow: 0 14px 32px rgba(16,63,53,.16);
        color: #fff;
    }
    .organization-hero__identity { display: flex; align-items: center; gap: 1rem; min-width: 0; }
    .organization-hero__mark { display: grid; place-items: center; width: 4rem; height: 4rem; flex: 0 0 auto; border: 1px solid rgba(255,255,255,.2); border-radius: 1.1rem; background: rgba(255,255,255,.12); font-size: 1.35rem; font-weight: 900; }
    .organization-hero__eyebrow { color: #aee6d7; font-size: .72rem; font-weight: 900; }
    .organization-hero h1 { margin: .15rem 0 0; color: #fff; font-size: clamp(1.3rem, 2.8vw, 1.9rem); font-weight: 900; }
    .organization-hero p { margin: .2rem 0 0; color: #d7efe8; font-size: .8rem; text-align: right; }
    .organization-hero__actions { display: flex; align-items: center; gap: .7rem; }
    .organization-hero__actions .status-badge { border: 1px solid rgba(255,255,255,.25); }
    .organization-stat-text { font-size: clamp(.9rem, 2vw, 1.15rem) !important; }
    .organization-detail-grid { align-items: stretch; }
    .organization-detail-grid .detail-card { overflow: hidden; padding: 0; }
    .organization-detail-grid .detail-card dl { padding: 1rem; }
    .organization-notes { min-height: 5rem; margin: 0; padding: 1.15rem; color: var(--text-muted); white-space: pre-line; }
    .organization-next-step { display: grid; gap: .25rem; margin: 0 1rem 1rem; padding: 1rem; border: 1px solid #cde6dc; border-radius: .85rem; background: #edf8f4; }
    .organization-next-step span { color: var(--accent); font-size: .68rem; font-weight: 900; }
    .organization-next-step strong { color: var(--text-primary); font-size: .86rem; }
    .organization-next-step small { color: var(--text-muted); font-size: .7rem; }
    @media (max-width: 640px) {
        .professional-form .form-section-heading { align-items: flex-start; flex-direction: column; gap: .2rem; }
        .organization-hero { align-items: stretch; flex-direction: column; }
        .organization-hero__actions { justify-content: space-between; }
        .organization-hero__actions .btn-secondary { flex: 1; }
        .organization-stats { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
    }

    /* Donation intake workflow. */
    .donation-value { font-size: clamp(.9rem, 2vw, 1.15rem) !important; }
    .donation-status--draft { color: #8a5a10; background: #fff4d9; }
    .donation-status--received { color: #08705e; background: #dff5ed; }
    .donation-status--cancelled,
    .donation-status--archived { color: #8b3b35; background: #fff0ee; }
    .donation-items-editor { display: grid; gap: 1rem; background: #f4faf7 !important; }
    .donation-items-editor[hidden] { display: none !important; }
    .donation-items-editor__head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
    .donation-items-editor__head > div { display: grid; gap: .15rem; }
    .donation-items-editor__head strong { color: var(--text-primary); font-size: .9rem; }
    .donation-items-editor__head small { color: var(--text-muted); font-size: .68rem; }
    .donation-item-rows { display: grid; gap: .85rem; }
    .donation-item-row { padding: .9rem; border: 1px solid #d4e6de; border-radius: .85rem; background: #fff; box-shadow: 0 6px 18px rgba(23,53,43,.05); }
    .donation-item-row__head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: .75rem; }
    .donation-item-row__head strong { color: #315e50; font-size: .75rem; }
    .donation-item-remove { border: 0; background: transparent; color: var(--danger); font: inherit; font-size: .7rem; font-weight: 900; cursor: pointer; }
    .donation-item-grid { display: grid; grid-template-columns: 1.6fr repeat(4, minmax(7rem, .8fr)); gap: .65rem; }
    .donation-item-grid label { display: grid !important; align-content: start; gap: .35rem; margin: 0 !important; color: var(--text-muted); font-size: .68rem; font-weight: 800; }
    .donation-item-grid label::before { display: none; }
    .donation-item-grid input,
    .donation-item-grid select { width: 100%; min-height: 2.7rem; font-size: .76rem; }
    .donation-item-note { grid-column: 1 / -1; }
    .donation-hero { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.4rem 1.55rem; border-radius: 1.2rem; background: linear-gradient(125deg, #123c35, #087f6a); box-shadow: 0 14px 32px rgba(16,63,53,.16); color: #fff; }
    .donation-hero__eyebrow { color: #aee6d7; font-size: .72rem; font-weight: 900; }
    .donation-hero h1 { margin: .15rem 0 0; color: #fff; font-size: clamp(1.3rem, 2.8vw, 1.9rem); font-weight: 900; text-align: right; }
    .donation-hero p { margin: .3rem 0 0; color: #d7efe8; font-size: .78rem; }
    .donation-hero p a { color: #fff; font-weight: 900; }
    .donation-hero__actions { display: flex; align-items: center; gap: .65rem; flex-wrap: wrap; }
    .donation-hero__actions form { display: inline-flex; }
    .donation-review-note { display: grid; gap: .2rem; margin: 0 1rem 1rem; padding: 1rem; border: 1px solid #f0ddad; border-radius: .8rem; background: #fff8e8; }
    .donation-review-note strong { color: #80550f; font-size: .82rem; }
    .donation-review-note span { color: #806d49; font-size: .7rem; }
    .donation-review-note--received { border-color: #cde6dc; background: #edf8f4; }
    .donation-review-note--received strong { color: var(--accent); }
    .donation-review-note--received span { color: var(--text-muted); }
    .donation-detail-grid .detail-card { overflow: hidden; padding: 0; }
    .donation-detail-grid .detail-card dl { padding: 1rem; }
    @media (max-width: 1100px) {
        .donation-item-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .donation-item-grid label:first-child,
        .donation-item-note { grid-column: 1 / -1; }
    }
    @media (max-width: 640px) {
        .donation-stats { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
        .donation-items-editor__head,
        .donation-hero { align-items: stretch; flex-direction: column; }
        .donation-items-editor__head .btn-secondary { width: 100%; }
        .donation-item-grid { grid-template-columns: minmax(0, 1fr); }
        .donation-item-grid label:first-child,
        .donation-item-note { grid-column: 1; }
        .donation-hero__actions > *,
        .donation-hero__actions form,
        .donation-hero__actions button { width: 100%; }
    }

    /* Traceable inventory batches and FEFO allocation. */
    .batch-status--active { color: #08705e; background: #dff5ed; }
    .batch-status--depleted { color: #66766f; background: #edf2ef; }
    .batch-status--quarantined { color: #8a5a10; background: #fff4d9; }
    .batch-status--expired { color: #a52f26; background: #fff0ee; }
    .batch-expired-date { color: var(--danger); font-weight: 900; }
    .batch-detail-grid .detail-card { overflow: hidden; padding: 0; }
    .batch-detail-grid .detail-card dl { padding: 1rem; }
    .batch-fefo-note { display: grid; gap: .25rem; margin: 0 1rem 1rem; padding: 1rem; border: 1px solid #cde6dc; border-radius: .8rem; background: #edf8f4; }
    .batch-fefo-note strong { color: var(--accent); font-size: .82rem; }
    .batch-fefo-note span { color: var(--text-muted); font-size: .7rem; }
    @media (max-width: 640px) {
        .batch-stats { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
    }

    /* Funded campaigns and projects. */
    .campaign-toolbar > div { display: grid; gap: .15rem; }
    .campaign-toolbar strong { color: var(--text-primary); font-size: 1rem; }
    .campaign-toolbar p { margin: 0; }
    .campaign-status--planned { color: #385c86; background: #eaf2fb; }
    .campaign-status--active { color: #08705e; background: #dff5ed; }
    .campaign-status--completed { color: #4d5970; background: #edf0f5; }
    .campaign-status--suspended { color: #8a5a10; background: #fff4d9; }
    .campaign-status--archived { color: #8b3b35; background: #fff0ee; }
    .campaign-organizations-select { min-height: 10rem !important; padding: .45rem !important; }
    .campaign-organizations-select option { padding: .65rem .75rem; border-radius: .45rem; }
    .campaign-organizations-select option:checked { background: linear-gradient(90deg, #dff5ed, #dff5ed); color: #075f51; }
    .form-field-help { display: block; margin-top: .4rem; color: var(--text-muted); font-size: .68rem; }
    .campaign-hero { display: flex; align-items: center; justify-content: space-between; gap: 1.25rem; padding: clamp(1.25rem, 3vw, 2rem); border-radius: 1.3rem; background: radial-gradient(circle at 10% 10%, rgba(86,205,169,.25), transparent 35%), linear-gradient(125deg, #102f2a, #087f6a); box-shadow: 0 16px 38px rgba(16,63,53,.18); color: #fff; }
    .campaign-hero__content { display: grid; gap: .35rem; min-width: 0; }
    .campaign-hero__eyebrow { color: #aee6d7; font-size: .72rem; font-weight: 900; }
    .campaign-hero h1 { margin: 0; color: #fff; font-size: clamp(1.4rem, 3vw, 2rem); }
    .campaign-hero p { max-width: 50rem; margin: 0; color: #d4eee6; font-size: .78rem; }
    .campaign-hero__meta { display: flex; gap: .45rem; flex-wrap: wrap; margin-top: .3rem; }
    .campaign-hero__meta span { padding: .35rem .65rem; border: 1px solid rgba(255,255,255,.17); border-radius: 999px; background: rgba(255,255,255,.09); color: #effaf6; font-size: .67rem; font-weight: 800; }
    .campaign-hero__actions { display: flex; align-items: center; gap: .65rem; flex-wrap: wrap; }
    .campaign-progress-card { display: grid; gap: .75rem; margin: 1rem 0; padding: 1.1rem 1.25rem; border: 1px solid #d6e8e0; border-radius: 1rem; background: #fff; box-shadow: 0 9px 24px rgba(23,53,43,.06); }
    .campaign-progress-card__head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
    .campaign-progress-card__head > div { display: grid; gap: .15rem; }
    .campaign-progress-card__head span { color: var(--text-muted); font-size: .68rem; font-weight: 800; }
    .campaign-progress-card__head strong { color: var(--text-primary); font-size: .85rem; }
    .campaign-progress-card__head b { color: var(--accent); font-size: 1.1rem; }
    .campaign-progress-track { height: .65rem; overflow: hidden; border-radius: 999px; background: #e6f0ec; }
    .campaign-progress-track span { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, #087f6a, #54c7a7); box-shadow: 0 0 16px rgba(8,127,106,.25); }
    .campaign-stat-value { font-size: clamp(.85rem, 2vw, 1.1rem) !important; }
    .campaign-stat-value small { font-size: .62rem; }
    .campaign-detail-grid .detail-card { overflow: hidden; padding: 0; }
    .campaign-detail-grid .detail-card dl { padding: 1rem; }
    .campaign-funder-list { display: grid; gap: .6rem; padding: 1rem; }
    .campaign-funder-list > a { display: flex; align-items: center; gap: .7rem; padding: .7rem; border: 1px solid #d9e9e2; border-radius: .8rem; background: #f8fcfa; color: inherit; text-decoration: none; }
    .campaign-funder-list > a > span { display: grid; place-items: center; width: 2.3rem; height: 2.3rem; border-radius: .65rem; background: #dff5ed; color: var(--accent); font-weight: 900; }
    .campaign-funder-list > a > div { display: grid; gap: .1rem; }
    .campaign-funder-list strong { color: var(--text-primary); font-size: .78rem; }
    .campaign-funder-list small { color: var(--text-muted); font-size: .65rem; }
    .campaign-record-card { margin-top: 1rem; }
    .campaign-record-card .panel-head { display: flex; align-items: center; justify-content: space-between; }
    .distribution-table th:nth-child(1) { width: 17%; }
    .distribution-table th:nth-child(2) { width: 13%; }
    .distribution-table th:nth-child(3) { width: 14%; }
    .distribution-table th:nth-child(4) { width: 12%; }
    .distribution-table th:nth-child(5) { width: 8%; }
    .distribution-table th:nth-child(6) { width: 11%; }
    .distribution-table th:nth-child(7) { width: 10%; }
    .distribution-table th:nth-child(8) { width: 15%; }
    @media (max-width: 640px) {
        .campaign-stats { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
        .campaign-hero { align-items: stretch; flex-direction: column; }
        .campaign-hero__actions > * { flex: 1; }
        .campaign-progress-card__head { align-items: flex-start; }
    }

    .record-list-card {
        container-type: inline-size;
        container-name: record-list;
        overflow: visible;
        border: 0;
        background: transparent;
        box-shadow: none;
    }
    .record-list-card .table-wrap {
        overflow: hidden;
        border: 1px solid #d9e7e0;
        border-radius: 1.1rem 1.1rem 0 0;
        background: #fff;
        box-shadow: 0 10px 28px rgba(23,53,43,.07);
    }
    .record-list-card:not(:has(.table-pager)):not(:has(.families-expand-button)) .table-wrap { border-radius: 1.1rem; }
    .record-list-card .record-table thead th {
        height: 3.5rem;
        border-bottom: 1px solid #d8e8e0;
        background: linear-gradient(180deg, #edf6f2, #e7f2ed);
        color: #486c61 !important;
        font-size: .75rem;
    }
    .record-list-card .record-table tbody td { padding-block: .85rem; }
    /* Long Arabic names must stay inside their own column.  Keep compact values
       (badges and actions) on one line, while descriptive cells may wrap. */
    .record-list-card .record-table thead th,
    .record-list-card .record-table tbody td {
        min-width: 0;
    }
    .record-list-card .record-table tbody td {
        overflow: hidden;
        white-space: normal;
        overflow-wrap: anywhere;
        word-break: normal;
    }
    .record-list-card .record-table tbody td > a,
    .record-list-card .record-table tbody td > strong,
    .record-list-card .record-table tbody td > small,
    .record-list-card .record-table tbody td .record-secondary {
        max-width: 100%;
        white-space: normal;
        overflow-wrap: anywhere;
    }
    .record-list-card .record-table tbody td.actions-cell,
    .record-list-card .record-table .status-badge,
    .record-list-card .record-table .quantity-badge,
    .record-list-card .record-table .expiry-badge {
        overflow: visible;
        white-space: nowrap;
    }
    .record-list-card .record-table tbody tr { transition: background-color .18s ease; }
    .record-list-card .record-table tbody tr:hover { background: #f3faf7; }
    .record-list-card .record-table td.record-primary strong {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        color: #173f34;
    }
    .record-list-card .record-table td.record-primary strong::before {
        content: '';
        width: .45rem;
        height: .45rem;
        flex: 0 0 auto;
        border: 2px solid #c0e9dc;
        border-radius: 50%;
        background: var(--accent);
    }
    .record-list-card .panel-head {
        border: 1px solid #d9e7e0;
        border-radius: 1.1rem 1.1rem 0 0;
        background: linear-gradient(135deg, #e8f4ee, #f8fcfa);
    }
    .record-list-card:has(.panel-head) .table-wrap { border-top: 0; border-radius: 0; }
    .record-list-card:has(.panel-head):not(:has(.table-pager)) .table-wrap { border-radius: 0 0 1.1rem 1.1rem; }
    .record-list-card > .empty-state {
        margin: 0;
        padding: 1.5rem;
        border: 1px solid #d9e7e0;
        border-top: 0;
        border-radius: 0 0 1.1rem 1.1rem;
        background: #fff;
        box-shadow: 0 10px 28px rgba(23,53,43,.07);
    }
    .record-list-card .table-pager {
        border: 1px solid #d9e7e0;
        border-top: 0;
        border-radius: 0 0 1.1rem 1.1rem;
        background: #fff !important;
    }
    .record-list-card .families-expand-button { margin: 0; width: 100%; border-radius: 0; }
    .record-list-card .actions-cell .link-action {
        min-height: 2.25rem;
        margin: .12rem;
        padding: .42rem .62rem;
        border-radius: .58rem;
    }
    .record-list-card .actions-cell .link-view { border-color: var(--accent); background: var(--accent); color: #fff !important; }
    .record-list-card .actions-cell .link-view::before { content: '◉'; font-size: .72rem; }
    .record-list-card .actions-cell .link-edit { border-color: #b9d8cd; background: #f7fcfa; color: #17634f !important; }
    .record-list-card .actions-cell .link-edit::before { content: '✎'; font-size: .9rem; }
    .record-list-card .actions-cell .link-delete { border-color: #efcbc7; background: #fff8f7; color: #b33b32 !important; }
    .record-list-card .actions-cell .link-delete::before { content: '×'; font-size: 1rem; }
    .record-list-card .actions-cell .link-view:hover { background: var(--accent-dark); }
    .record-list-card .actions-cell .link-edit:hover { background: #e8f5ef; }
    .record-list-card .actions-cell .link-delete:hover { background: #fff0ee; }

    /* Distribution records use floating rows instead of a dense spreadsheet skin. */
    .distribution-list-card { container-type: inline-size; container-name: distribution-list; overflow: visible; border: 0; background: transparent; box-shadow: none; }
    .distribution-list-card .table-wrap {
        overflow: visible;
        padding: .45rem .65rem .65rem;
        border: 1px solid #dce9e3;
        border-radius: 1.15rem 1.15rem 0 0;
        background: #edf5f1;
    }
    .distribution-table {
        table-layout: fixed;
        border-collapse: separate !important;
        border-spacing: 0 .5rem !important;
        font-size: .86rem;
        min-width: 0 !important;
        width: 100%;
    }
    .table-card .distribution-table thead th,
    .table-card .distribution-table tbody td {
        padding: .75rem .7rem;
    }
    .table-card .distribution-table thead th {
        height: 2.5rem;
        border: 0;
        background: transparent;
        color: #527269 !important;
        font-size: .73rem;
        letter-spacing: 0;
    }
    .table-card .distribution-table tbody tr { height: auto; background: transparent; }
    .table-card .distribution-table tbody td {
        border-top: 1px solid #dbe8e2;
        border-bottom: 1px solid #dbe8e2;
        background: #fff;
        color: #23483e !important;
        min-width: 0;
        overflow: hidden;
        white-space: normal;
        overflow-wrap: anywhere;
    }
    .table-card .distribution-table tbody td > a {
        max-width: 100%;
        white-space: normal;
        overflow-wrap: anywhere;
    }
    .table-card .distribution-table tbody td:nth-child(5),
    .table-card .distribution-table tbody td:nth-child(6),
    .table-card .distribution-table tbody td.actions-cell {
        overflow: visible;
        white-space: nowrap;
    }
    .table-card .distribution-table tbody td:first-child {
        border-right: 1px solid #dbe8e2;
        border-radius: 0 .8rem .8rem 0;
    }
    .table-card .distribution-table tbody td:last-child {
        border-left: 1px solid #dbe8e2;
        border-radius: .8rem 0 0 .8rem;
    }
    .table-card .distribution-table tbody tr:hover td { background: #fbfefd; }
    .distribution-table th:nth-child(1) { width: 17%; }
    .distribution-table th:nth-child(2) { width: 13%; }
    .distribution-table th:nth-child(3) { width: 14%; }
    .distribution-table th:nth-child(4) { width: 12%; }
    .distribution-table th:nth-child(5) { width: 8%; }
    .distribution-table th:nth-child(6) { width: 11%; }
    .distribution-table th:nth-child(7) { width: 10%; }
    .distribution-table th:nth-child(8) { width: 15%; }
    .distribution-table th,
    .distribution-table td { white-space: normal; overflow-wrap: anywhere; word-break: normal; }
    .distribution-table td:first-child a { white-space: normal; overflow-wrap: anywhere; }
    .distribution-table td.actions-cell { min-width: 0; padding-inline: .5rem !important; overflow: hidden; }
    .distribution-table .quantity-badge { padding: .3rem .55rem; font-size: .72rem; }
    .distribution-table .actions-cell { white-space: normal; }
    .distribution-date { direction: ltr; unicode-bidi: isolate; white-space: nowrap; }
    .distribution-actions { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); align-items: center; gap: .3rem; width: 100%; min-width: 0; white-space: nowrap; }
    .distribution-actions form { display: flex; width: 100%; min-width: 0; margin: 0 !important; }
    .distribution-actions > :only-child { grid-column: 1 / -1; }
    .distribution-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .3rem;
        min-height: 2.2rem;
        width: 100%;
        min-width: 0;
        padding: .38rem .4rem;
        border: 1px solid;
        border-radius: .6rem;
        background: #fff;
        font: inherit;
        font-size: .7rem;
        font-weight: 800;
        line-height: 1;
        text-decoration: none;
        cursor: pointer;
        transition: transform .18s ease, background-color .18s ease, border-color .18s ease;
    }
    .distribution-action--receipt { border-color: #b9d0f5; color: #1e4f91; background: #eef5ff; box-shadow: 0 5px 12px rgba(30,79,145,.1); }
    .distribution-action--receipt:hover { border-color: #8eb2eb; background: #dfeaff; color: #153f78; transform: translateY(-1px); }
    .distribution-action--cancel { border-color: #f0cbc7; color: #b33b32; background: #fffafa; }
    .distribution-action--cancel:hover { border-color: #df9e98; background: #fff0ee; color: #922c24; transform: translateY(-1px); }
    .distribution-list-card .table-pager {
        border: 1px solid #dce9e3;
        border-top: 0;
        border-radius: 0 0 1.15rem 1.15rem;
        background: #fff !important;
    }
    .distribution-list-card:not(:has(.table-pager)) .table-wrap { border-radius: 1.15rem; }
    .btn-danger { min-height: 2.75rem; padding: .62rem 1rem; border: 1px solid #b42318; border-radius: .7rem; background: #b42318; color: #fff; font-weight: 800; }
    .btn-danger:hover, .btn-danger:focus-visible { background: #8f1c13; border-color: #8f1c13; }

    .confirm-dialog { width: min(28rem, calc(100vw - 2rem)); padding: 0; border: 0; border-radius: 1.15rem; color: var(--text-primary); box-shadow: 0 24px 70px rgba(15, 35, 29, .3); }
    .confirm-dialog::backdrop { background: rgba(15, 35, 29, .48); backdrop-filter: blur(2px); }
    /* Used site-wide for delete/cancel confirmations — a brief pop-in makes the
       interruption register as deliberate rather than an abrupt page jump. Uses a
       plain @keyframes animation (not @starting-style/transition) because native
       <dialog> show/hide doesn't reliably hand off to a starting-style transition. */
    @keyframes dialogPopIn { from { opacity: 0; transform: translateY(8px) scale(.97); } to { opacity: 1; transform: translateY(0) scale(1); } }
    @keyframes dialogBackdropIn { from { opacity: 0; } to { opacity: 1; } }
    .confirm-dialog[open] { animation: dialogPopIn .2s ease-out; }
    .confirm-dialog[open]::backdrop { animation: dialogBackdropIn .2s ease-out; }
    .confirm-dialog__card { padding: 1.5rem; }
    .confirm-dialog__icon { display: grid; place-items: center; width: 2.75rem; height: 2.75rem; margin-bottom: 1rem; border-radius: 50%; background: #fff0ee; color: var(--danger); font-weight: 900; font-size: 1.2rem; }
    .confirm-dialog h2 { margin: 0; font-size: 1.2rem; font-weight: 900; }
    .confirm-dialog p { margin: .5rem 0 1.25rem; color: var(--text-muted); }
    .confirm-dialog__actions { display: flex; flex-wrap: wrap; justify-content: flex-start; gap: .65rem; }

    /* Motion is deliberately brief: it confirms an action without distracting field workers. */
    @keyframes aid-rise {
        from { opacity: 1; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes aid-alert-in {
        from { opacity: 0; transform: translateY(-6px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes aid-spin { to { transform: rotate(360deg); } }

    .page-content > * { animation: aid-rise .42s ease-out both; }
    .page-content > *:nth-child(2) { animation-delay: .05s; }
    .page-content > *:nth-child(3) { animation-delay: .1s; }
    .alert { animation: aid-alert-in .3s ease-out both; }
    .btn-primary, .btn-secondary, .link-action, .link-delete, .nav-link, .stat-card, .table-card {
        transition: transform .18s ease, box-shadow .18s ease, background-color .18s ease, border-color .18s ease;
    }
    .btn-primary:hover, .btn-secondary:hover, .link-action:hover, .link-delete:hover { transform: translateY(-1px); }
    .btn-primary:active, .btn-secondary:active, .link-action:active, .link-delete:active { transform: translateY(0) scale(.98); }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 16px 34px rgba(23, 53, 43, .12); }
    input, select, textarea { transition: border-color .18s ease, box-shadow .18s ease, background-color .18s ease; }

    form.is-submitting button[type="submit"] { pointer-events: none; opacity: .8; }
    form.is-submitting button[type="submit"]::after {
        content: '';
        width: .9rem;
        height: .9rem;
        border: 2px solid currentColor;
        border-left-color: transparent;
        border-radius: 50%;
        animation: aid-spin .7s linear infinite;
    }
    input.field-error, select.field-error, textarea.field-error {
        border-color: var(--danger) !important;
        box-shadow: 0 0 0 3px rgba(180, 35, 24, .12) !important;
    }

    @media (max-width: 1023px) {
        .sidebar { width: min(19rem, 86vw); }
        .topbar { padding-inline: 1rem; }
        .dashboard-hero { gap: 1rem; }
        .page-toolbar { align-items: center; }
        .page-toolbar > .btn-primary { align-self: center; height: auto; }
    }

    @media (max-width: 640px) {
        body { font-size: .9rem; }
        .page-content { padding: 1rem; gap: 1rem; }
        .topbar-title { font-size: 1rem; }
        .activity-hero { min-height: 0; padding: 1.2rem; border-radius: 1rem; }
        .activity-hero__mark { width: 2.8rem; height: 2.8rem; border-radius: .8rem; }
        .activity-hero .page-subtitle { max-width: 18rem; font-size: .82rem; }
        .dashboard-hero { align-items: stretch; }
        .dashboard-hero .btn-secondary, .page-toolbar > .btn-primary, .search-row > .btn-secondary, .form-actions > a, .form-actions > button { width: 100%; }
        .stats-grid, .dashboard-grid { grid-template-columns: 1fr; gap: .85rem; }
        .stat-card { padding: 1rem; }
        .form-card { padding: 1.1rem; }
        .form-actions { flex-direction: column; align-items: stretch; }
        .actions-cell { flex-wrap: wrap; }
        .actions-cell .link-action, .actions-cell .link-delete { min-height: 2.5rem; }
        .confirm-dialog__actions > * { flex: 1; }
        .sidebar { width: min(17rem, 82vw); right: 0; left: auto; }
        .page-toolbar { align-items: stretch; }
        .page-toolbar > .btn-primary { align-self: stretch; }
    }

    /* Keep every record reachable on small screens; card layout replaces columns, not data. */
    @media (max-width: 900px) {
        .recent-distributions-card .table-cards tbody tr:nth-child(n + 4),
        .mobile-limit-6 .table-cards tbody tr:nth-child(n + 7),
        .mobile-limit-5 .table-cards tbody tr:nth-child(n + 6) { display: block; }
        .table-card .table-cards tbody td,
        .table-card .table-cards tbody td > * { text-align: end; }
        .table-card .table-cards tbody td::before { text-align: start; }
        .distribution-table { table-layout: auto; min-width: 0 !important; font-size: inherit; }
    }

    /* Distribution filters keep a deliberate layout on desktop instead of wrapping unpredictably. */
    .distribution-filters { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)) auto auto; gap: .75rem; align-items: end; }
    .distribution-filters .search-field { min-width: 0; }
    .distribution-filters .distribution-date-to { display: block !important; visibility: visible !important; }
    .distribution-filters > .btn-secondary { width: auto; min-width: 5.25rem; white-space: nowrap; }
    .activity-filters {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr)) auto auto;
        align-items: end;
        width: 100%;
        max-width: 100%;
    }
    .activity-filters .search-field { min-width: 0; width: 100%; }
    .activity-filters > .btn-primary,
    .activity-filters > .btn-secondary { width: auto; white-space: nowrap; }
    .distribution-table td.actions-cell { white-space: nowrap; }
    .distribution-table td.actions-cell > a,
    .distribution-table td.actions-cell > form { display: inline-flex; vertical-align: middle; }
    .distribution-table td.actions-cell > form { margin: 0 .35rem 0 0; }
    .distribution-table td.actions-cell .link-edit,
    .distribution-table td.actions-cell .link-delete { min-height: 2.25rem; padding: .4rem .55rem; border: 1px solid #d6e5dd; border-radius: .5rem; text-decoration: none; }

    @media (min-width: 641px) and (max-width: 1240px) {
        .distribution-filters { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .distribution-filters > .btn-secondary { width: 100%; }
    }

    /* Dashboard tables need a full column each before their cells become cramped. */
    @media (max-width: 1180px) and (min-width: 901px) {
        .dashboard-grid { grid-template-columns: minmax(0, 1fr); }
    }

    @media (max-width: 767px) {
        .distribution-filters {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            align-items: stretch;
            gap: .85rem;
            height: auto;
            min-height: 0;
        }
        .distribution-filters > *,
        .distribution-filters > .btn-secondary,
        .distribution-filters .distribution-date-to {
            display: block !important;
            order: initial;
            width: 100%;
            min-width: 0;
            visibility: visible !important;
        }
        .distribution-filters > .btn-secondary { display: inline-flex !important; }
    }

    @media (max-width: 640px) {
        .activity-filters {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: .75rem;
        }
        .activity-filters > *,
        .activity-filters > .btn-primary,
        .activity-filters > .btn-secondary { width: 100%; min-width: 0; }
        .distribution-table td.actions-cell { white-space: normal; }
        .distribution-table td.actions-cell > form { margin: 0; }
    }

    @container record-list (max-width: 66rem) {
        .record-list-card .table-wrap {
            overflow: visible;
            padding: .85rem;
            border-radius: 1rem 1rem 0 0;
            background: linear-gradient(145deg, #eaf4ef, #f6faf8);
        }
        .record-list-card .record-table { display: block; table-layout: auto; }
        .record-list-card .record-table thead { display: none; }
        .record-list-card .record-table tbody {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
            padding: 0;
        }
        .record-list-card .record-table tbody tr,
        .record-list-card .record-table tbody tr:nth-child(even) {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .6rem;
            overflow: hidden;
            padding: 0 .85rem .85rem;
            border: 1px solid #d5e5dd;
            border-right: 4px solid var(--accent);
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 8px 22px rgba(23,53,43,.07);
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
            height: auto !important;
        }
        .record-list-card .record-table tbody tr:hover {
            transform: translateY(-2px);
            border-color: #b8d7ca;
            background: #fff;
            box-shadow: 0 12px 28px rgba(23,53,43,.11);
        }
        .record-list-card .record-table tbody td,
        .record-list-card .record-table tbody td:first-child,
        .record-list-card .record-table tbody td:last-child {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            gap: .22rem;
            min-height: 3.65rem;
            padding: .62rem .72rem !important;
            border: 1px solid #e3ede8;
            border-radius: .72rem;
            background: #f9fcfa;
            text-align: start;
            overflow-wrap: anywhere;
        }
        .record-list-card .record-table tbody td::before {
            content: attr(data-label);
            color: #71877f;
            font-size: .68rem;
            font-weight: 800;
            text-align: start;
        }
        .record-list-card .record-table tbody td.record-primary {
            grid-column: 1 / -1;
            order: -1;
            min-height: 4.25rem;
            margin: 0 -.85rem .1rem;
            padding: .82rem .95rem !important;
            border: 0;
            border-bottom: 1px solid #d9e9e1;
            border-radius: 0;
            background: linear-gradient(90deg, #fbfefd, #e5f4ee);
            color: #173f34 !important;
            font-size: .97rem;
            font-weight: 900;
        }
        .record-list-card .record-table tbody td.record-primary strong {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            color: #173f34;
            font-weight: 900;
        }
        .record-list-card .record-table tbody td.record-primary strong::before {
            content: '';
            width: .52rem;
            height: .52rem;
            flex: 0 0 auto;
            border: 3px solid #bfe8da;
            border-radius: 50%;
            background: var(--accent);
        }
        .record-list-card .record-table tbody td.actions-cell {
            grid-column: 1 / -1;
            display: flex !important;
            flex-direction: row;
            align-items: stretch !important;
            gap: .4rem;
            min-height: 0;
            padding: .8rem 0 0 !important;
            border: 0;
            border-top: 1px solid #e4eee9;
            border-radius: 0;
            background: transparent;
        }
        .record-list-card .record-table tbody td.actions-cell::before { display: none; }
        .record-list-card .record-table .actions-cell > .link-action,
        .record-list-card .record-table .actions-cell > form { flex: 1 1 0; min-width: 0; margin: 0; }
        .record-list-card .record-table .actions-cell > form { display: flex; }
        .record-list-card .record-table .actions-cell .link-action { width: 100%; min-height: 2.55rem; margin: 0; justify-content: center; }
        .record-list-card .record-table tbody tr.empty-row { grid-template-columns: minmax(0, 1fr); padding: .8rem; }
        .record-list-card .record-table tbody tr.empty-row td { grid-column: 1; width: 100%; border: 0; background: transparent; text-align: center; }
        .record-list-card .record-table tbody tr.empty-row td::before { display: none; }
    }

    @container record-list (max-width: 50rem) {
        .record-list-card .record-table tbody { grid-template-columns: minmax(0, 1fr); }
    }

    @container record-list (max-width: 32rem) {
        .record-list-card .table-wrap { padding: .6rem; }
        .record-list-card .record-table tbody { gap: .75rem; }
        .record-list-card .record-table tbody tr,
        .record-list-card .record-table tbody tr:nth-child(even) {
            grid-template-columns: minmax(0, 1fr);
            padding: 0 .7rem .7rem;
            border-right-width: 3px;
            border-radius: .9rem;
        }
        .record-list-card .record-table tbody td,
        .record-list-card .record-table tbody td.record-primary,
        .record-list-card .record-table tbody td.actions-cell { grid-column: 1; }
        .record-list-card .record-table tbody td.record-primary { margin-inline: -.7rem; }
        .record-list-card .record-table tbody td.actions-cell { flex-wrap: wrap; }
        .record-list-card .record-table .actions-cell > .link-action,
        .record-list-card .record-table .actions-cell > form { flex-basis: calc(50% - .25rem); }
        .record-list-card .record-table .actions-cell .link-action { min-height: 2.8rem; }
    }

    @container distribution-list (max-width: 1125px) {
        .distribution-list-card .table-wrap {
            padding: .85rem;
            border-radius: 1rem 1rem 0 0;
            background: linear-gradient(145deg, #eaf4ef, #f6faf8);
        }
        .table-card .distribution-table { display: block; table-layout: auto; }
        .table-card .distribution-table thead { display: none; }
        .table-card .distribution-table tbody { display: grid; gap: .75rem; padding: 0; }
        .table-card .distribution-table tbody tr,
        .table-card .distribution-table tbody tr:nth-child(even) {
            position: relative;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .65rem 1rem;
            overflow: hidden;
            padding: 0 1rem 1rem;
            border: 1px solid #d5e5dd;
            border-right: 4px solid var(--accent);
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 8px 22px rgba(23,53,43,.07);
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
            height: auto !important;
        }
        .table-card .distribution-table tbody tr:hover { transform: translateY(-2px); border-color: #b8d7ca; box-shadow: 0 12px 26px rgba(23,53,43,.105); }
        .table-card .distribution-table tbody td,
        .table-card .distribution-table tbody td:first-child,
        .table-card .distribution-table tbody td:last-child {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            gap: .2rem;
            min-height: 3.7rem;
            padding: .65rem .8rem !important;
            border: 1px solid #e3ede8;
            border-radius: .75rem;
            background: #f9fcfa;
        }
        .table-card .distribution-table tbody td:first-child {
            grid-column: 1 / -1;
            min-height: 4.35rem;
            margin: 0 -1rem .1rem;
            padding: .85rem 1rem !important;
            border: 0;
            border-bottom: 1px solid #d9e9e1;
            border-radius: 0;
            background: linear-gradient(90deg, #fbfefd, #e5f4ee);
            font-size: 1rem;
        }
        .table-card .distribution-table tbody td:first-child a {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            color: #173f34;
            font-weight: 900;
        }
        .table-card .distribution-table tbody td:first-child a::before {
            content: '';
            width: .55rem;
            height: .55rem;
            flex: 0 0 auto;
            border: 3px solid #bfe8da;
            border-radius: 50%;
            background: var(--accent);
        }
        .table-card .distribution-table tbody td.actions-cell {
            grid-column: 1 / -1;
            justify-content: flex-end !important;
            min-height: 0;
            margin-top: .1rem;
            padding: .85rem 0 0 !important;
            border: 0;
            border-top: 1px solid #e4eee9;
            border-radius: 0;
            background: transparent;
        }
        .distribution-table tbody td::before {
            content: attr(data-label);
            flex: 0 0 auto !important;
            color: #71877f;
            font-size: .69rem;
            font-weight: 800;
            text-align: start;
        }
        .distribution-table tbody td.actions-cell::before { display: none; }
        .distribution-actions { width: 100%; }
        .distribution-action { flex: 1; min-height: 2.55rem; }
    }

    @container distribution-list (max-width: 36rem) {
        .table-card .distribution-table tbody tr,
        .table-card .distribution-table tbody tr:nth-child(even) { grid-template-columns: minmax(0, 1fr); }
        .table-card .distribution-table tbody td,
        .table-card .distribution-table tbody td:first-child,
        .table-card .distribution-table tbody td.actions-cell { grid-column: 1; }
        .distribution-list-card .table-wrap { padding: .6rem; }
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; scroll-behavior: auto !important; transition-duration: .01ms !important; }
    }
</style>
