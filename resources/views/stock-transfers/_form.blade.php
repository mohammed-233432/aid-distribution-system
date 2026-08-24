@php
    $editing = isset($stockTransfer) && $stockTransfer;
    $rows = old('items');
    if ($rows === null) {
        $rows = $editing
            ? $stockTransfer->items->map(fn ($item) => ['source_inventory_id' => $item->source_inventory_id, 'quantity' => $item->quantity])->all()
            : [[
                'source_inventory_id' => $prefillInventoryId ?? '',
                'quantity' => $prefillInventoryQuantity ?? 1,
            ]];
    }
    $sourceWarehouse = old('source_warehouse_id', $editing ? $stockTransfer->source_warehouse_id : ($prefillSourceWarehouseId ?? ''));
    $destinationWarehouse = old('destination_warehouse_id', $editing ? $stockTransfer->destination_warehouse_id : '');
@endphp

<div><label for="source_warehouse_id">المخزن المصدر *</label><select id="source_warehouse_id" name="source_warehouse_id" required><option value="">اختر المخزن المصدر</option>@foreach($warehouses as $warehouse)<option value="{{ $warehouse->id }}" @selected((int) $sourceWarehouse === $warehouse->id)>{{ $warehouse->warehouse_name }}</option>@endforeach</select></div>
<div><label for="destination_warehouse_id">المخزن الوجهة *</label><select id="destination_warehouse_id" name="destination_warehouse_id" required><option value="">اختر المخزن الوجهة</option>@foreach($warehouses as $warehouse)<option value="{{ $warehouse->id }}" @selected((int) $destinationWarehouse === $warehouse->id)>{{ $warehouse->warehouse_name }}</option>@endforeach</select></div>
<div><label for="transfer_date">تاريخ النقل *</label><input id="transfer_date" type="date" name="transfer_date" lang="en-CA" dir="ltr" value="{{ old('transfer_date', $editing ? $stockTransfer->transfer_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required></div>
<div><label for="expected_arrival_date">موعد الوصول المتوقع</label><input id="expected_arrival_date" type="date" name="expected_arrival_date" lang="en-CA" dir="ltr" value="{{ old('expected_arrival_date', $editing ? $stockTransfer->expected_arrival_date?->format('Y-m-d') : now()->format('Y-m-d')) }}"></div>
<div class="form-span-2"><label for="transfer_notes">ملاحظات النقل</label><textarea id="transfer_notes" name="notes" rows="3">{{ old('notes', $editing ? $stockTransfer->notes : '') }}</textarea></div>

<div class="form-span-2 transfer-items-editor">
    <div class="donation-items-editor__head"><div><strong>الأصناف المنقولة</strong><small>تظهر أصناف المخزن المصدر فقط، ويُفحص الرصيد مرة أخرى عند الإرسال</small></div><button type="button" id="addTransferItem" class="btn-secondary">+ إضافة صنف</button></div>
    <div id="transferItemRows" class="transfer-item-rows">@foreach($rows as $index => $row)@include('stock-transfers._item-row', ['index' => $index, 'row' => $row])@endforeach</div>
</div>

<template id="transferItemTemplate">@include('stock-transfers._item-row', ['index' => '__INDEX__', 'row' => ['source_inventory_id' => '', 'quantity' => 1]])</template>
