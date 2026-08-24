@php
    $editing = isset($donation) && $donation;
    $rows = old('items');
    if ($rows === null) {
        $rows = $editing
            ? $donation->items->map(fn ($item) => [
                'inventory_id' => $item->inventory_id,
                'quantity' => $item->quantity,
                'unit_value' => $item->unit_value,
                'batch_number' => $item->batch_number,
                'expiry_date' => $item->expiry_date?->format('Y-m-d'),
                'notes' => $item->notes,
            ])->all()
            : [['inventory_id' => '', 'quantity' => 1, 'unit_value' => '', 'batch_number' => '', 'expiry_date' => '', 'notes' => '']];
    }
    $selectedType = old('donation_type', $editing ? $donation->donation_type : 'in_kind');
    $selectedWarehouse = old('warehouse_id', $editing ? $donation->warehouse_id : '');
    $selectedCampaign = old('campaign_id', $editing ? $donation->campaign_id : $selectedCampaignId);
@endphp

<div>
    <label for="organization_id">الجهة الداعمة *</label>
    <select id="organization_id" name="organization_id" required>
        <option value="">اختر الجهة</option>
        @foreach($organizations as $organization)
            <option value="{{ $organization->id }}" data-support-type="{{ $organization->support_type }}" @selected((int) old('organization_id', $editing ? $donation->organization_id : $selectedOrganizationId) === $organization->id)>{{ $organization->name_ar }}{{ $organization->name_en ? ' — '.$organization->name_en : '' }}</option>
        @endforeach
    </select>
    <small class="field-hint" id="voucherSupportHint" hidden>هذه الجهة تدعم بالكبونات — يمكنك تحديد المخزن المستفيد حتى لو لم يكن التبرع عينياً، وسيُربط المخزن بالجهة تلقائياً عند اعتماد الاستلام.</small>
</div>
<div>
    <label for="campaign_id">الحملة أو المشروع</label>
    <select id="campaign_id" name="campaign_id">
        <option value="">تبرع عام — دون حملة</option>
        @foreach($campaigns as $campaignOption)
            <option value="{{ $campaignOption->id }}" @selected((int) $selectedCampaign === $campaignOption->id)>{{ $campaignOption->name }} — {{ $campaignOption->code }}</option>
        @endforeach
    </select>
</div>
<div>
    <label for="donation_number">رقم التبرع</label>
    <input id="donation_number" type="text" name="donation_number" value="{{ old('donation_number', $editing ? $donation->donation_number : '') }}" placeholder="يُنشأ تلقائياً عند تركه فارغاً" dir="ltr">
</div>
<div>
    <label for="donation_type">نوع التبرع *</label>
    <select id="donation_type" name="donation_type" required>
        @foreach($types as $value => $label)<option value="{{ $value }}" @selected($selectedType === $value)>{{ $label }}</option>@endforeach
    </select>
</div>
<div>
    <label for="donation_date">تاريخ التبرع *</label>
    <input id="donation_date" type="date" name="donation_date" lang="en-CA" dir="ltr" value="{{ old('donation_date', $editing ? $donation->donation_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
</div>
<div id="donationWarehouseField">
    <label for="warehouse_id">مخزن الاستلام *</label>
    <select id="warehouse_id" name="warehouse_id">
        <option value="">اختر المخزن</option>
        @foreach($warehouses as $warehouse)<option value="{{ $warehouse->id }}" @selected((int) $selectedWarehouse === $warehouse->id)>{{ $warehouse->warehouse_name }}</option>@endforeach
    </select>
</div>
<div>
    <label for="estimated_value">القيمة التقديرية</label>
    <input id="estimated_value" type="number" min="0" step="0.01" name="estimated_value" value="{{ old('estimated_value', $editing ? $donation->estimated_value : '') }}" dir="ltr">
</div>
<div>
    <label for="currency">العملة *</label>
    <select id="currency" name="currency" required>@foreach($currencies as $currency)<option value="{{ $currency }}" @selected(old('currency', $editing ? $donation->currency : 'USD') === $currency)>{{ $currency }}</option>@endforeach</select>
</div>
<div class="form-span-2">
    <label for="donation_notes">ملاحظات عامة</label>
    <textarea id="donation_notes" name="notes" rows="3">{{ old('notes', $editing ? $donation->notes : '') }}</textarea>
</div>

<div id="donationItemsSection" class="form-span-2 donation-items-editor">
    <div class="donation-items-editor__head">
        <div><strong>أصناف التبرع</strong><small>ستضاف هذه الكميات إلى المخزون عند اعتماد الاستلام</small></div>
        <button type="button" id="addDonationItem" class="btn-secondary">+ إضافة صنف</button>
    </div>
    <div id="donationItemRows" class="donation-item-rows">
        @foreach($rows as $index => $row)
            @include('donations._item-row', ['index' => $index, 'row' => $row])
        @endforeach
    </div>
</div>

<template id="donationItemTemplate">
    @include('donations._item-row', ['index' => '__INDEX__', 'row' => ['inventory_id' => '', 'quantity' => 1, 'unit_value' => '', 'batch_number' => '', 'expiry_date' => '', 'notes' => '']])
</template>
