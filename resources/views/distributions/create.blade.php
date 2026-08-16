@extends('layouts.app')

@section('title', 'توزيع مساعدة')

@section('content')
    <div class="entity-form-page">
        @include('partials.form-hero', [
            'eyebrow' => 'عملية صرف المساعدة',
            'heading' => 'تسجيل توزيع جديد',
            'description' => 'اختر العائلة والصنف المتاح، ثم حدّد الكمية والتاريخ لإتمام العملية وتحديث المخزون تلقائياً.',
            'code' => '09',
        ])
        <div class="form-workspace">
        <form action="{{ route('distributions.store') }}" method="POST" class="form-card professional-form distribution-form">
            @csrf

            {{-- العائلة --}}
            <div class="form-group">
                <label for="family_search">العائلة *</label>
                <input type="hidden" name="family_id" id="family_id" value="{{ old('family_id', $selectedFamily?->id) }}" required>
                <input type="text" id="family_search" placeholder="اسم العائلة أو رمز QR (حرفين على الأقل)..." autocomplete="off" role="combobox" aria-autocomplete="list" aria-controls="family_results" aria-expanded="false">
                <div id="family_results" class="search-result-list" role="listbox" aria-label="نتائج بحث العائلات"></div>
                <div id="family_selected" class="pill-list">
                    @if ($selectedFamily)
                        <span class="chip">
                            <strong>{{ $selectedFamily->family_name }}</strong>
                            <span class="text-code">{{ $selectedFamily->qr_code }}</span>
                            <button type="button" id="family_clear" class="chip-remove">✕</button>
                        </span>
                    @endif
                </div>
            </div>

            {{-- الصنف --}}
            <div class="form-group">
                <label for="item_search">الصنف من المخزون *</label>
                <input type="hidden" name="item_id" id="item_id" value="{{ old('item_id', $selectedItem?->id) }}" required>
                <select id="warehouse_filter" class="form-control">
                    <option value="">كل المخازن</option>
                    @foreach ($warehouses as $w)
                        <option value="{{ $w->id }}">{{ $w->warehouse_name }}</option>
                    @endforeach
                </select>
                <input type="text" id="item_search" placeholder="ابحث باسم الصنف..." autocomplete="off" role="combobox" aria-autocomplete="list" aria-controls="item_results" aria-expanded="false">
                <div id="item_results" class="search-result-list" role="listbox" aria-label="نتائج بحث الأصناف"></div>
                <div id="item_selected" class="pill-list">
                    @if ($selectedItem)
                        <span class="chip">
                            <strong>{{ $selectedItem->item_name }}</strong>
                            <span>{{ $selectedItem->warehouse->warehouse_name }}</span>
                            <span class="text-success">متوفر للصرف: {{ (int) $selectedItem->distributable_quantity }}</span>
                            <button type="button" id="item_clear" class="chip-remove">✕</button>
                        </span>
                    @endif
                </div>
                <p id="qty_hint" class="hint-text mt-2"></p>
            </div>

            <div class="form-group">
                <label for="quantity_distributed">الكمية *</label>
                <input type="number" name="quantity_distributed" id="quantity_distributed"
                    value="{{ old('quantity_distributed', 1) }}" min="1" required>
            </div>
            <div class="form-group">
                <label for="campaign_id">الحملة أو المشروع</label>
                <select id="campaign_id" name="campaign_id">
                    <option value="">توزيع عام — دون حملة</option>
                    @foreach($campaigns as $campaign)
                        <option value="{{ $campaign->id }}" @selected((int) $selectedCampaignId === $campaign->id)>{{ $campaign->name }} — {{ $campaign->code }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="distribution_date">تاريخ التوزيع *</label>
                <input type="date" name="distribution_date" value="{{ old('distribution_date', date('Y-m-d')) }}" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary">تسجيل التوزيع</button>
                <a href="{{ route('distributions.index') }}" class="btn-secondary">إلغاء</a>
            </div>
        </form>
        @include('partials.form-guide', [
            'badge' => 'قبل التسجيل',
            'title' => 'تحقق من المستفيد والمخزون',
            'text' => 'الحد الشهري الحالي: ' . (config('aid.max_distributions_per_family_per_month', 0) ?: 'بدون حد') . ' توزيع لكل عائلة.',
            'items' => ['ابحث عن العائلة بالاسم أو QR.', 'تحقق من الكمية المتاحة للصنف.', 'راجع التاريخ قبل تأكيد التوزيع.'],
        ])
        </div>
    </div>

    <script>
        (function() {
            const familyId = document.getElementById('family_id');
            const familySearch = document.getElementById('family_search');
            const familyResults = document.getElementById('family_results');
            const familySelected = document.getElementById('family_selected');

            const itemId = document.getElementById('item_id');
            const itemSearch = document.getElementById('item_search');
            const itemResults = document.getElementById('item_results');
            const itemSelected = document.getElementById('item_selected');
            const warehouseFilter = document.getElementById('warehouse_filter');
            const qtyHint = document.getElementById('qty_hint');
            const qtyInput = document.getElementById('quantity_distributed');

            let familyTimer, itemTimer;
            let maxQty = null;

            function escapeHtml(value) {
                const div = document.createElement('div');
                div.textContent = String(value ?? '');
                return div.innerHTML;
            }

            function setResultsState(input, container, message) {
                container.innerHTML = message || '';
                input.setAttribute('aria-expanded', message ? 'true' : 'false');
            }

            function debounce(fn, ms, timerKey) {
                return function(...args) {
                    clearTimeout(window[timerKey]);
                    window[timerKey] = setTimeout(() => fn.apply(this, args), ms);
                };
            }

            function renderResults(container, items, onPick) {
                if (!items.length) {
                    setResultsState(container === familyResults ? familySearch : itemSearch, container,
                        '<p class="empty-state">لا توجد نتائج</p>');
                    return;
                }
                container.innerHTML = items.map(item => `
                    <button type="button" data-pick="${item.id}" class="result-button" role="option" aria-selected="false">
                        ${item.html}
                    </button>
                `).join('');
                (container === familyResults ? familySearch : itemSearch).setAttribute('aria-expanded', 'true');
                container.querySelectorAll('[data-pick]').forEach(btn => {
                    btn.addEventListener('click', () => onPick(btn.dataset.pick, btn.textContent.trim()));
                });
            }

            function setFamily(id, label) {
                familyId.value = id;
                familySelected.innerHTML = `<span class="chip">
                    ${escapeHtml(label)}
                    <button type="button" id="family_clear" class="chip-remove">✕</button>
                </span>`;
                setResultsState(familySearch, familyResults);
                familySearch.value = '';
                document.getElementById('family_clear')?.addEventListener('click', clearFamily);
            }

            function clearFamily() {
                familyId.value = '';
                familySelected.innerHTML = '';
            }

            function setItem(id, name, warehouse, qty) {
                itemId.value = id;
                maxQty = qty;
                qtyInput.max = qty;
                qtyHint.textContent = 'المتوفر: ' + qty;
                itemSelected.innerHTML = `<span class="chip">
                    <strong>${escapeHtml(name)}</strong> <span>${escapeHtml(warehouse)}</span> <span class="text-success">(${escapeHtml(qty)})</span>
                    <button type="button" id="item_clear" class="chip-remove">✕</button>
                </span>`;
                setResultsState(itemSearch, itemResults);
                itemSearch.value = '';
                document.getElementById('item_clear')?.addEventListener('click', clearItem);
            }

            function clearItem() {
                itemId.value = '';
                maxQty = null;
                qtyInput.removeAttribute('max');
                qtyHint.textContent = '';
                itemSelected.innerHTML = '';
            }

            familySearch?.addEventListener('input', debounce(async function() {
                const q = familySearch.value.trim();
                if (q.length < 2) {
                    setResultsState(familySearch, familyResults);
                    return;
                }
                try {
                    const res = await fetch(`{{ route('distributions.search.families') }}?q=${encodeURIComponent(q)}`);
                    if (!res.ok) throw new Error('Search failed');
                    const data = await res.json();
                    renderResults(familyResults, data.map(f => ({
                        id: f.id,
                        html: `<strong>${escapeHtml(f.family_name)}</strong> <span class="text-code">${escapeHtml(f.qr_code)}</span> (${escapeHtml(f.members_count)} أفراد)`
                    })), (id, label) => setFamily(id, label));
                } catch (error) {
                    setResultsState(familySearch, familyResults, '<p class="empty-state">تعذر تحميل النتائج. حاول مرة أخرى.</p>');
                }
            }, 300, 'familyTimer'));

            async function searchItems() {
                const q = itemSearch.value.trim();
                const wh = warehouseFilter.value;
                let url = `{{ route('distributions.search.items') }}?q=${encodeURIComponent(q)}`;
                if (wh) url += `&warehouse_id=${wh}`;
                try {
                    const res = await fetch(url);
                    if (!res.ok) throw new Error('Search failed');
                    const data = await res.json();
                    renderResults(itemResults, data.map(i => ({
                        id: i.id,
                        html: `${escapeHtml(i.item_name)} — ${escapeHtml(i.warehouse_name)} <strong>(${escapeHtml(i.quantity)})</strong>`
                    })), (id) => {
                        const item = data.find(x => x.id == id);
                        if (item) setItem(item.id, item.item_name, item.warehouse_name, item.quantity);
                    });
                } catch (error) {
                    setResultsState(itemSearch, itemResults, '<p class="empty-state">تعذر تحميل النتائج. حاول مرة أخرى.</p>');
                }
            }

            itemSearch?.addEventListener('input', debounce(searchItems, 300, 'itemTimer'));
            warehouseFilter?.addEventListener('change', searchItems);

            document.getElementById('family_clear')?.addEventListener('click', clearFamily);
            document.getElementById('item_clear')?.addEventListener('click', clearItem);

            @if ($selectedItem)
                maxQty = {{ $selectedItem->quantity }};
                qtyInput.max = maxQty;
                qtyHint.textContent = 'المتوفر: ' + maxQty;
            @endif
        })();
    </script>
@endsection
