@if($viewSwitcher ?? false)
    <div class="record-view-switcher" data-view-switcher data-view-key="{{ $viewKey ?? request()->route()?->getName() }}" data-table-min-width="{{ $tableMinWidth ?? 1126 }}" data-table-min-viewport="{{ $tableMinViewport ?? 1724 }}" aria-label="اختيار طريقة عرض البيانات">
        <button class="record-view-toggle" type="button" data-view-toggle data-next-mode="cards" aria-label="عرض البيانات كبطاقات">
            <span class="record-view-toggle__icon" aria-hidden="true">
                <svg class="record-view-icon record-view-icon--table" data-view-icon="table" viewBox="0 0 24 24" hidden>
                    <rect class="record-view-icon__soft" x="3" y="3.5" width="18" height="17" rx="3"/>
                    <rect x="3" y="3.5" width="18" height="17" rx="3"/>
                    <path d="M3 8.5h18M8.5 8.5v12"/>
                    <circle cx="5.75" cy="11.75" r=".7"/>
                    <circle cx="5.75" cy="15" r=".7"/>
                    <circle cx="5.75" cy="18.25" r=".7"/>
                    <path d="M11.5 11.75h6.5M11.5 15h4.75M11.5 18.25h6.5"/>
                </svg>
                <svg class="record-view-icon record-view-icon--cards" data-view-icon="cards" viewBox="0 0 24 24">
                    <rect x="3.25" y="3.75" width="7.5" height="7" rx="2"/>
                    <rect x="13.25" y="3.75" width="7.5" height="7" rx="2"/>
                    <rect x="3.25" y="13.25" width="7.5" height="7" rx="2"/>
                    <rect x="13.25" y="13.25" width="7.5" height="7" rx="2"/>
                </svg>
            </span>
            <strong data-view-toggle-label>عرض البطاقات</strong>
        </button>
    </div>
@endif
<p class="table-scroll-hint">← اسحب لعرض كل الأعمدة · على الجوال تظهر كبطاقات</p>
<div class="table-wrap">
