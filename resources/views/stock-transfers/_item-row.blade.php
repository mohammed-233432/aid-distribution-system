<div class="transfer-item-row" data-transfer-item>
    <label><span>الصنف *</span><select name="items[{{ $index }}][source_inventory_id]" data-transfer-inventory required><option value="">اختر الصنف</option>@foreach($inventories as $inventory)<option value="{{ $inventory->id }}" data-warehouse="{{ $inventory->warehouse_id }}" data-available="{{ (int) $inventory->distributable_quantity }}" @selected((int) ($row['source_inventory_id'] ?? 0) === $inventory->id)>{{ $inventory->item_name }} — {{ $inventory->warehouse->warehouse_name }} — صالح للنقل {{ number_format((int) $inventory->distributable_quantity) }}</option>@endforeach</select></label>
    <label><span>الكمية *</span><input type="number" min="1" max="1000000000" step="1" inputmode="numeric" name="items[{{ $index }}][quantity]" value="{{ $row['quantity'] ?? 1 }}" data-transfer-quantity required></label>
    <span class="transfer-item-available" data-transfer-available>اختر الصنف لمعرفة المتاح</span>
    <button type="button" class="transfer-item-remove" data-remove-transfer-item aria-label="حذف الصنف">×</button>
</div>
