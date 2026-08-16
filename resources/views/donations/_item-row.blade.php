<article class="donation-item-row" data-donation-item>
    <div class="donation-item-row__head"><strong>بيانات الصنف</strong><button type="button" class="donation-item-remove" data-remove-item aria-label="حذف الصنف">حذف</button></div>
    <div class="donation-item-grid">
        <label>الصنف *
            <select name="items[{{ $index }}][inventory_id]" data-inventory-select>
                <option value="">اختر الصنف</option>
                @foreach($inventories as $inventory)
                    <option value="{{ $inventory->id }}" data-warehouse="{{ $inventory->warehouse_id }}" @selected((int) ($row['inventory_id'] ?? 0) === $inventory->id)>{{ $inventory->item_name }} — {{ $inventory->warehouse->warehouse_name }} ({{ $inventory->quantity }} متاح)</option>
                @endforeach
            </select>
        </label>
        <label>الكمية *<input type="number" min="1" step="1" name="items[{{ $index }}][quantity]" value="{{ $row['quantity'] ?? 1 }}" dir="ltr"></label>
        <label>قيمة الوحدة<input type="number" min="0" step="0.01" name="items[{{ $index }}][unit_value]" value="{{ $row['unit_value'] ?? '' }}" dir="ltr"></label>
        <label>رقم الدفعة<input type="text" name="items[{{ $index }}][batch_number]" value="{{ $row['batch_number'] ?? '' }}" dir="ltr"></label>
        <label>تاريخ الانتهاء<input type="text" inputmode="numeric" name="items[{{ $index }}][expiry_date]" value="{{ $row['expiry_date'] ?? '' }}" placeholder="YYYY-MM-DD" pattern="\d{4}-\d{2}-\d{2}" dir="ltr"></label>
        <label class="donation-item-note">ملاحظة<input type="text" name="items[{{ $index }}][notes]" value="{{ $row['notes'] ?? '' }}"></label>
    </div>
</article>
