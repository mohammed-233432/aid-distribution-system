<article class="donation-item-row" data-donation-item>
    <div class="donation-item-row__head"><strong>بيانات الصنف</strong><button type="button" class="donation-item-remove" data-remove-item aria-label="حذف الصنف">حذف</button></div>
    <div class="donation-item-grid">
        <label>الصنف *
            <select name="items[<?php echo e($index); ?>][inventory_id]" data-inventory-select>
                <option value="">اختر الصنف</option>
                <?php $__currentLoopData = $inventories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inventory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($inventory->id); ?>" data-warehouse="<?php echo e($inventory->warehouse_id); ?>" <?php if((int) ($row['inventory_id'] ?? 0) === $inventory->id): echo 'selected'; endif; ?>><?php echo e($inventory->item_name); ?> — <?php echo e($inventory->warehouse->warehouse_name); ?> (<?php echo e($inventory->quantity); ?> متاح)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </label>
        <label>الكمية *<input type="number" min="1" step="1" name="items[<?php echo e($index); ?>][quantity]" value="<?php echo e($row['quantity'] ?? 1); ?>" dir="ltr"></label>
        <label>قيمة الوحدة<input type="number" min="0" step="0.01" name="items[<?php echo e($index); ?>][unit_value]" value="<?php echo e($row['unit_value'] ?? ''); ?>" dir="ltr"></label>
        <label>رقم الدفعة<input type="text" name="items[<?php echo e($index); ?>][batch_number]" value="<?php echo e($row['batch_number'] ?? ''); ?>" dir="ltr"></label>
        <label>تاريخ الانتهاء<input type="text" inputmode="numeric" name="items[<?php echo e($index); ?>][expiry_date]" value="<?php echo e($row['expiry_date'] ?? ''); ?>" placeholder="YYYY-MM-DD" pattern="\d{4}-\d{2}-\d{2}" dir="ltr"></label>
        <label class="donation-item-note">ملاحظة<input type="text" name="items[<?php echo e($index); ?>][notes]" value="<?php echo e($row['notes'] ?? ''); ?>"></label>
    </div>
</article>
<?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\donations\_item-row.blade.php ENDPATH**/ ?>