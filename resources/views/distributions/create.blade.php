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
                <label for="family_id">العائلة *</label>
                <select id="family_id" name="family_id" data-searchable="true" required>
                    <option value="">اختر العائلة</option>
                    @foreach($families as $family)
                        <option value="{{ $family->id }}" @selected((int) $selectedFamilyId === $family->id)>{{ $family->family_name }} — {{ $family->qr_code }} ({{ $family->members_count }} أفراد)</option>
                    @endforeach
                </select>
            </div>

            {{-- الصنف --}}
            <div class="form-group">
                <label for="item_id">الصنف من المخزون *</label>
                <select id="warehouse_filter">
                    <option value="">كل المخازن</option>
                    @foreach ($warehouses as $w)
                        <option value="{{ $w->id }}">{{ $w->warehouse_name }}</option>
                    @endforeach
                </select>
                <select id="item_id" name="item_id" data-searchable="true" required>
                    <option value="">اختر الصنف</option>
                    @foreach($distributableItems as $item)
                        <option value="{{ $item->id }}" data-warehouse="{{ $item->warehouse_id }}" data-available="{{ (int) $item->distributable_quantity }}" @selected((int) old('item_id', $selectedItem?->id) === $item->id)>{{ $item->item_name }} — {{ $item->warehouse->warehouse_name }} ({{ (int) $item->distributable_quantity }})</option>
                    @endforeach
                </select>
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
            const itemId = document.getElementById('item_id');
            const warehouseFilter = document.getElementById('warehouse_filter');
            const qtyHint = document.getElementById('qty_hint');
            const qtyInput = document.getElementById('quantity_distributed');

            function refreshItemOptions() {
                const wh = warehouseFilter.value;
                Array.from(itemId.options).forEach(function(option) {
                    if (!option.value) return;
                    const allowed = !wh || option.dataset.warehouse === wh;
                    option.hidden = !allowed;
                    option.disabled = !allowed;
                    if (!allowed && option.selected) itemId.value = '';
                });
            }

            function refreshQtyHint() {
                const selected = itemId.options[itemId.selectedIndex];
                const qty = selected && selected.value ? Number(selected.dataset.available) : null;
                qtyHint.textContent = qty === null ? '' : 'المتوفر: ' + qty;
                if (qty === null) qtyInput.removeAttribute('max');
                else qtyInput.max = qty;
            }

            warehouseFilter.addEventListener('change', refreshItemOptions);
            itemId.addEventListener('change', refreshQtyHint);

            refreshItemOptions();
            refreshQtyHint();
        })();
    </script>
@endsection
