<?php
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
?>

<div>
    <label for="organization_id">الجهة الداعمة *</label>
    <select id="organization_id" name="organization_id" required>
        <option value="">اختر الجهة</option>
        <?php $__currentLoopData = $organizations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $organization): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($organization->id); ?>" <?php if((int) old('organization_id', $editing ? $donation->organization_id : $selectedOrganizationId) === $organization->id): echo 'selected'; endif; ?>><?php echo e($organization->name_ar); ?><?php echo e($organization->name_en ? ' — '.$organization->name_en : ''); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<div>
    <label for="campaign_id">الحملة أو المشروع</label>
    <select id="campaign_id" name="campaign_id">
        <option value="">تبرع عام — دون حملة</option>
        <?php $__currentLoopData = $campaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campaignOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($campaignOption->id); ?>" <?php if((int) $selectedCampaign === $campaignOption->id): echo 'selected'; endif; ?>><?php echo e($campaignOption->name); ?> — <?php echo e($campaignOption->code); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<div>
    <label for="donation_number">رقم التبرع</label>
    <input id="donation_number" type="text" name="donation_number" value="<?php echo e(old('donation_number', $editing ? $donation->donation_number : '')); ?>" placeholder="يُنشأ تلقائياً عند تركه فارغاً" dir="ltr">
</div>
<div>
    <label for="donation_type">نوع التبرع *</label>
    <select id="donation_type" name="donation_type" required>
        <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if($selectedType === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<div>
    <label for="donation_date">تاريخ التبرع *</label>
    <input id="donation_date" type="date" name="donation_date" lang="en-CA" dir="ltr" value="<?php echo e(old('donation_date', $editing ? $donation->donation_date->format('Y-m-d') : now()->format('Y-m-d'))); ?>" required>
</div>
<div id="donationWarehouseField">
    <label for="warehouse_id">مخزن الاستلام *</label>
    <select id="warehouse_id" name="warehouse_id">
        <option value="">اختر المخزن</option>
        <?php $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warehouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($warehouse->id); ?>" <?php if((int) $selectedWarehouse === $warehouse->id): echo 'selected'; endif; ?>><?php echo e($warehouse->warehouse_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<div>
    <label for="estimated_value">القيمة التقديرية</label>
    <input id="estimated_value" type="number" min="0" step="0.01" name="estimated_value" value="<?php echo e(old('estimated_value', $editing ? $donation->estimated_value : '')); ?>" dir="ltr">
</div>
<div>
    <label for="currency">العملة *</label>
    <select id="currency" name="currency" required><?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($currency); ?>" <?php if(old('currency', $editing ? $donation->currency : 'USD') === $currency): echo 'selected'; endif; ?>><?php echo e($currency); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
</div>
<div class="form-span-2">
    <label for="donation_notes">ملاحظات عامة</label>
    <textarea id="donation_notes" name="notes" rows="3"><?php echo e(old('notes', $editing ? $donation->notes : '')); ?></textarea>
</div>

<div id="donationItemsSection" class="form-span-2 donation-items-editor">
    <div class="donation-items-editor__head">
        <div><strong>أصناف التبرع</strong><small>ستضاف هذه الكميات إلى المخزون عند اعتماد الاستلام</small></div>
        <button type="button" id="addDonationItem" class="btn-secondary">+ إضافة صنف</button>
    </div>
    <div id="donationItemRows" class="donation-item-rows">
        <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('donations._item-row', ['index' => $index, 'row' => $row], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<template id="donationItemTemplate">
    <?php echo $__env->make('donations._item-row', ['index' => '__INDEX__', 'row' => ['inventory_id' => '', 'quantity' => 1, 'unit_value' => '', 'batch_number' => '', 'expiry_date' => '', 'notes' => '']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</template>
<?php /**PATH C:\laragon\www\aiddistribution-2\resources\views/donations/_form.blade.php ENDPATH**/ ?>