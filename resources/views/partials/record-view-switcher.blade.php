<style>
    .record-view-switcher {
        display: none;
        align-items: center;
        justify-content: flex-start;
        gap: .7rem;
        padding: .65rem .85rem;
        border-bottom: 1px solid var(--line);
        background: color-mix(in srgb, var(--surface) 97%, var(--accent-soft));
    }
    .record-view-switcher[data-view-eligible="true"] { display: flex; }

    /* Keep the control hidden below the shared table breakpoint even before
       JavaScript finishes measuring the list. This also prevents a stale
       ResizeObserver state from briefly exposing the button while cards are forced. */
    @media (max-width: 1724px) {
        .record-view-switcher,
        .record-view-switcher[data-view-eligible="true"] { display: none !important; }
    }
    .record-view-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .65rem;
        min-height: 3.05rem;
        padding: .52rem .72rem .52rem 1rem;
        border: 1px solid color-mix(in srgb, var(--accent) 82%, #000);
        border-radius: .85rem;
        background: linear-gradient(135deg, color-mix(in srgb, var(--accent) 88%, #20b99b), var(--accent));
        color: #fff;
        font: inherit;
        font-size: .86rem;
        font-weight: 900;
        cursor: pointer;
        user-select: none;
        box-shadow: 0 .45rem 1rem color-mix(in srgb, var(--accent) 24%, transparent);
        transition: background-color .18s ease, border-color .18s ease, box-shadow .18s ease, transform .18s ease;
    }
    .record-view-toggle > * { pointer-events: none; }
    .record-view-toggle:hover {
        border-color: color-mix(in srgb, var(--accent) 65%, #000);
        background: linear-gradient(135deg, color-mix(in srgb, var(--accent) 78%, #39c8aa), color-mix(in srgb, var(--accent) 88%, #000));
        box-shadow: 0 .6rem 1.2rem color-mix(in srgb, var(--accent) 30%, transparent);
        transform: translateY(-2px);
    }
    .record-view-toggle:active { transform: translateY(0) scale(.985); }
    .record-view-toggle__icon {
        display: grid;
        place-items: center;
        width: 2.35rem;
        height: 2rem;
        border-radius: .58rem;
        background: rgba(255, 255, 255, .15);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .18);
    }
    .record-view-toggle > strong { color: #fff; font-size: .86rem; font-weight: 900; white-space: nowrap; }
    .record-view-toggle svg {
        width: 1.08rem; height: 1.08rem; fill: none; stroke: currentColor; stroke-width: 1.65;
        stroke-linecap: round; stroke-linejoin: round;
        transition: transform .18s ease;
    }
    .record-view-toggle:hover .record-view-toggle__icon svg { transform: scale(1.08); }
    .record-view-switcher .record-view-icon--table { width: 1.16rem; height: 1.16rem; }
    .record-view-switcher .record-view-icon__soft { fill: currentColor; stroke: none; opacity: .11; }
    .record-view-switcher .record-view-icon--table circle { fill: currentColor; stroke: none; }

    /* Complete record cards: header, two-column details and a full action footer. */
    .table-card.is-desktop-card-view .table-scroll-hint { display: none; }
    .table-card.is-desktop-card-view .table-wrap {
        overflow: visible !important; padding: .85rem; border: 0;
        background: color-mix(in srgb, var(--surface) 80%, var(--accent-soft)); box-shadow: none;
    }
    .table-card.is-desktop-card-view table.table-cards { display: block; min-width: 0 !important; width: 100%; table-layout: auto; }
    .table-card.is-desktop-card-view table.table-cards thead { display: none; }
    .table-card.is-desktop-card-view table.table-cards tbody { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; padding: 0; }
    .table-card.is-desktop-card-view table.table-cards tbody tr,
    .table-card.is-desktop-card-view table.table-cards tbody tr:nth-child(even) {
        position: relative; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .6rem;
        height: auto !important; min-width: 0; overflow: hidden; padding: 0 .85rem .85rem;
        border: 1px solid color-mix(in srgb, var(--line) 88%, var(--accent));
        border-inline-start: 4px solid var(--accent); border-radius: 1rem; background: var(--surface);
        box-shadow: var(--shadow-sm); transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }
    .table-card.is-desktop-card-view table.table-cards tbody tr:hover {
        transform: translateY(-2px); border-color: color-mix(in srgb, var(--accent) 38%, var(--line));
        background: var(--surface); box-shadow: var(--shadow);
    }
    .table-card.is-desktop-card-view table.table-cards tbody td,
    .table-card.is-desktop-card-view table.table-cards tbody td:first-child,
    .table-card.is-desktop-card-view table.table-cards tbody td:last-child {
        display: flex; flex-direction: column; align-items: flex-start; justify-content: center; gap: .22rem;
        min-width: 0; min-height: 3.65rem; padding: .62rem .72rem !important;
        border: 1px solid var(--line) !important; border-radius: .72rem;
        background: color-mix(in srgb, var(--surface) 94%, var(--accent-soft)); color: var(--text-primary);
        text-align: start; white-space: normal; overflow-wrap: anywhere;
    }
    .table-card.is-desktop-card-view table.table-cards tbody td::before {
        content: attr(data-label); flex: 0 0 auto; color: var(--text-muted);
        font-size: .68rem; font-weight: 800; text-align: start;
    }
    /* Explicit column assignment for the fields between the header (:first-child) and the
       actions footer (:last-child) — grid auto-placement alone was landing every field in
       column 1 on its own row instead of pairing two per row. */
    .table-card.is-desktop-card-view table.table-cards tbody td:not(:first-child):not(:last-child):not(.record-primary):nth-child(even) { grid-column: 1; }
    .table-card.is-desktop-card-view table.table-cards tbody td:not(:first-child):not(:last-child):not(.record-primary):nth-child(odd) { grid-column: 2; }

    /* If a record has an odd number of detail fields, let the final one use the
       complete row instead of leaving an empty half-card beside it. */
    .table-card.is-desktop-card-view table.table-cards tbody tr:has(> td.actions-cell:nth-child(odd))
        > td:nth-last-child(2):not(.record-primary) { grid-column: 1 / -1; }
    .table-card.is-desktop-card-view table.table-cards tbody td > * { max-width: 100%; text-align: start; }
    .table-card.is-desktop-card-view table.table-cards tbody td.record-primary,
    .table-card.is-desktop-card-view table.distribution-table tbody td:first-child {
        grid-column: 1 / -1; order: -1; min-height: 4.25rem; margin: 0 -.85rem .1rem;
        padding: .82rem .95rem !important; border: 0 !important; border-bottom: 1px solid var(--line) !important;
        border-radius: 0;
        background: linear-gradient(90deg, var(--accent-softer), var(--accent-soft));
        color: var(--text-primary) !important; font-size: .97rem; font-weight: 900;
    }
    .table-card.is-desktop-card-view table.table-cards tbody td.record-primary strong,
    .table-card.is-desktop-card-view table.distribution-table tbody td:first-child strong {
        display: inline-flex; align-items: center; gap: .5rem; color: var(--text-primary); font-weight: 900;
    }
    .table-card.is-desktop-card-view table.table-cards tbody td.record-primary strong::before,
    .table-card.is-desktop-card-view table.distribution-table tbody td:first-child strong::before {
        content: ''; width: .52rem; height: .52rem; flex: 0 0 auto;
        border: 3px solid color-mix(in srgb, var(--accent) 30%, transparent); border-radius: 50%; background: var(--accent);
    }
    .table-card.is-desktop-card-view table.table-cards tbody td.actions-cell {
        grid-column: 1 / -1; display: flex !important; flex-direction: row; align-items: stretch !important;
        gap: .4rem; min-height: 0; padding: .8rem 0 0 !important; border: 0 !important;
        border-top: 1px solid var(--line) !important; border-radius: 0; background: transparent;
    }
    .table-card.is-desktop-card-view table.table-cards tbody td.actions-cell::before { display: none; }
    .table-card.is-desktop-card-view table.table-cards .actions-cell > .link-action,
    .table-card.is-desktop-card-view table.table-cards .actions-cell > form,
    .table-card.is-desktop-card-view table.table-cards .actions-cell > a,
    .table-card.is-desktop-card-view table.table-cards .actions-cell > details { flex: 1 1 0; min-width: 0; margin: 0; }
    .table-card.is-desktop-card-view table.table-cards .actions-cell > form { display: flex; }
    .table-card.is-desktop-card-view table.table-cards .actions-cell > details { display: flex; flex-direction: column; justify-content: center; }
    .table-card.is-desktop-card-view table.table-cards .actions-cell .link-action,
    .table-card.is-desktop-card-view table.table-cards .actions-cell .btn-secondary {
        width: 100%; min-height: 2.55rem; margin: 0; justify-content: center;
    }
    .table-card.is-desktop-card-view table.table-cards tbody tr.empty-row { grid-column: 1 / -1; grid-template-columns: minmax(0, 1fr); padding: .8rem; }
    .table-card.is-desktop-card-view table.table-cards tbody tr.empty-row td { grid-column: 1; width: 100%; border: 0 !important; background: transparent; text-align: center; }
    .table-card.is-desktop-card-view table.table-cards tbody tr.empty-row td::before { display: none; }

    {{-- Below 800px the outer `tbody` grid drops from 2 cards per row to 1 (one field-card
         per screen width), but each card itself keeps its own internal 2-column field grid
         — collapsing that too was making every card roughly twice as tall as it needed to
         be on a phone, one field per line. --}}
    @media (max-width: 800px) {
        .table-card.is-desktop-card-view table.table-cards tbody { grid-template-columns: minmax(0, 1fr); }
        .table-card.is-desktop-card-view table.table-cards tbody td.actions-cell { flex-wrap: wrap; }
    }

    /* Same 1-card-per-row collapse, but keyed off the container's own measured width
       (see applyMode() below) instead of the viewport — catches the case where a sidebar
       leaves a "wide" window with too little actual content width for two cards. */
    .table-card.is-desktop-card-view.is-narrow-card-grid table.table-cards tbody { grid-template-columns: minmax(0, 1fr); }
    .table-card.is-desktop-card-view.is-narrow-card-grid table.table-cards tbody td.actions-cell { flex-wrap: wrap; }

    /* Genuinely tiny screens only — most phones keep the 2-column field grid above. */
    @media (max-width: 340px) {
        .table-card.is-desktop-card-view table.table-cards tbody tr,
        .table-card.is-desktop-card-view table.table-cards tbody tr:nth-child(even) { grid-template-columns: minmax(0, 1fr); }
        .table-card.is-desktop-card-view table.table-cards tbody td,
        .table-card.is-desktop-card-view table.table-cards tbody td.record-primary,
        .table-card.is-desktop-card-view table.table-cards tbody td.actions-cell { grid-column: 1; }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-view-switcher]').forEach((switcher) => {
            const root = switcher.closest('.table-card');
            const toggle = switcher.querySelector('[data-view-toggle]');
            const label = switcher.querySelector('[data-view-toggle-label]');
            const icons = Array.from(switcher.querySelectorAll('[data-view-icon]'));
            if (!root || !toggle || !label) return;

            const minimumTableWidth = Number(switcher.dataset.tableMinWidth || 1126);
            const minimumTableViewport = Number(switcher.dataset.tableMinViewport || 1724);
            const storageKey = `aoun:list-view:${switcher.dataset.viewKey || 'default'}`;
            let mode = 'table';
            try {
                const stored = window.localStorage.getItem(storageKey);
                if (stored === 'cards' || stored === 'table') mode = stored;
            } catch (_) {}

            // Below this, two record-cards side by side get cramped enough to wrap their
            // text awkwardly — better as one full-width card per row. Measured off the
            // container's own width (not the viewport) because a sidebar can leave a
            // "wide" window with a narrow content area.
            const twoCardMinWidth = 760;

            const applyMode = () => {
                const containerWidth = root.getBoundingClientRect().width;
                // The available content width alone is not enough here: when the
                // desktop sidebar is present, a window narrower than this breakpoint
                // may briefly report a wide container while the table is already being
                // rendered as cards. Keep the switch and the actual layout governed by
                // the same stable viewport + container condition.
                // Chrome's responsive toolbar reports innerWidth one pixel above the
                // value shown in its width control (1723 becomes 1724). Using a strict
                // comparison keeps 1723 in card mode while allowing 1724 and wider.
                const viewportWidth = window.innerWidth || document.documentElement.clientWidth;
                const eligible = viewportWidth > minimumTableViewport && containerWidth >= minimumTableWidth;
                const activeMode = eligible ? mode : 'cards';
                switcher.dataset.viewEligible = String(eligible);
                switcher.setAttribute('aria-hidden', String(!eligible));
                root.classList.toggle('is-desktop-card-view', activeMode === 'cards');
                root.classList.toggle('is-narrow-card-grid', activeMode === 'cards' && containerWidth < twoCardMinWidth);
                const nextMode = activeMode === 'table' ? 'cards' : 'table';
                toggle.dataset.nextMode = nextMode;
                label.textContent = nextMode === 'cards' ? 'عرض البطاقات' : 'عرض الجدول';
                toggle.setAttribute('aria-label', nextMode === 'cards' ? 'عرض البيانات كبطاقات' : 'عرض البيانات كجدول');
                icons.forEach((icon) => { icon.hidden = icon.dataset.viewIcon !== nextMode; });
            };

            toggle.addEventListener('click', () => {
                if (switcher.dataset.viewEligible !== 'true') return;
                mode = toggle.dataset.nextMode;
                try { window.localStorage.setItem(storageKey, mode); } catch (_) {}
                applyMode();
            });

            if ('ResizeObserver' in window) new ResizeObserver(applyMode).observe(root);
            window.addEventListener('resize', applyMode, { passive: true });
            applyMode();
        });
    });
</script>
