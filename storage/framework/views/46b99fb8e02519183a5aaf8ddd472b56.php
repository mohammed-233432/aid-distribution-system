<?php
    $editing = isset($stockTransfer) && $stockTransfer;
    $rows = old('items');
    if ($rows === null) {
        $rows = $editing
            ? $stockTransfer->items->map(fn ($item) => ['source_inventory_id' => $item->source_inventory_id, 'quantity' => $item->quantity])->all()
            : [['source_inventory_id' => '', 'quantity' => 1]];
    }
    $sourceWarehouse = old('source_warehouse_id', $editing ? $stockTransfer->source_warehouse_id : '');
    $destinationWarehouse = old('destination_warehouse_id', $editing ? $stockTransfer->destination_warehouse_id : '');
?>

<div><label for="source_warehouse_id">المخزن المصدر *</label><select id="source_warehouse_id" name="source_warehouse_id" required><option value="">اختر المخزن المصدر</option><?php $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warehouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($warehouse->id); ?>" <?php if((int) $sourceWarehouse === $warehouse->id): echo 'selected'; endif; ?>><?php echo e($warehouse->warehouse_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
<div><label for="destination_warehouse_id">المخزن الوجهة *</label><select id="destination_warehouse_id" name="destination_warehouse_id" required><option value="">اختر المخزن الوجهة</option><?php $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warehouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($warehouse->id); ?>" <?php if((int) $destinationWarehouse === $warehouse->id): echo 'selected'; endif; ?>><?php echo e($warehouse->warehouse_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
<div><label for="transfer_date">تاريخ النقل *</label><input id="transfer_date" type="date" name="transfer_date" lang="en-CA" dir="ltr" value="<?php echo e(old('transfer_date', $editing ? $stockTransfer->transfer_date->format('Y-m-d') : now()->format('Y-m-d'))); ?>" required></div>
<div><label for="expected_arrival_date">موعد الوصول المتوقع</label><input id="expected_arrival_date" type="date" name="expected_arrival_date" lang="en-CA" dir="ltr" value="<?php echo e(old('expected_arrival_date', $editing ? $stockTransfer->expected_arrival_date?->format('Y-m-d') : now()->format('Y-m-d'))); ?>"></div>
<div class="form-span-2"><label for="transfer_notes">ملاحظات النقل</label><textarea id="transfer_notes" name="notes" rows="3"><?php echo e(old('notes', $editing ? $stockTransfer->notes : '')); ?></textarea></div>

<div class="form-span-2 transfer-items-editor">
    <div class="donation-items-editor__head"><div><strong>الأصناف المنقولة</strong><small>تظهر أصناف المخزن المصدر فقط، ويُفحص الرصيد مرة أخرى عند الإرسال</small></div><button type="button" id="addTransferItem" class="btn-secondary">+ إضافة صنف</button></div>
    <div id="transferItemRows" class="transfer-item-rows"><?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('stock-transfers._item-row', ['index' => $index, 'row' => $row], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
</div>

<template id="transferItemTemplate"><?php echo $__env->make('stock-transfers._item-row', ['index' => '__INDEX__', 'row' => ['source_inventory_id' => '', 'quantity' => 1]], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></template>
<?php /**PATH C:\laragon\www\aiddistribution-2\resources\views/stock-transfers/_form.blade.php ENDPATH**/ ?>