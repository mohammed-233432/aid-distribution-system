<?php
    $editing = isset($campaign) && $campaign;
    $selectedOrganizations = collect(old('organization_ids', $editing ? $campaign->organizations->pluck('id')->all() : []))->map(fn ($id) => (int) $id)->all();
?>

<div>
    <label for="campaign_name">اسم الحملة *</label>
    <input id="campaign_name" name="name" value="<?php echo e(old('name', $editing ? $campaign->name : '')); ?>" placeholder="مثال: حملة الشتاء 2026" required>
</div>
<div>
    <label for="campaign_code">رمز الحملة</label>
    <input id="campaign_code" name="code" value="<?php echo e(old('code', $editing ? $campaign->code : '')); ?>" placeholder="يُنشأ تلقائياً عند تركه فارغاً" dir="ltr">
</div>
<div>
    <label for="campaign_status">الحالة *</label>
    <select id="campaign_status" name="status" required>
        <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($value); ?>" <?php if(old('status', $editing ? $campaign->status : 'planned') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<div>
    <label for="campaign_manager">مسؤول الحملة</label>
    <select id="campaign_manager" name="manager_id">
        <option value="">دون تعيين</option>
        <?php $__currentLoopData = $managers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manager): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($manager->id); ?>" <?php if((int) old('manager_id', $editing ? $campaign->manager_id : auth()->id()) === $manager->id): echo 'selected'; endif; ?>><?php echo e($manager->name); ?> — <?php echo e($manager->roleLabel()); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<div>
    <label for="campaign_start">تاريخ البداية *</label>
    <input id="campaign_start" type="date" name="start_date" lang="en-CA" dir="ltr" value="<?php echo e(old('start_date', $editing ? $campaign->start_date->format('Y-m-d') : now()->format('Y-m-d'))); ?>" required>
</div>
<div>
    <label for="campaign_end">تاريخ النهاية *</label>
    <input id="campaign_end" type="date" name="end_date" lang="en-CA" dir="ltr" value="<?php echo e(old('end_date', $editing ? $campaign->end_date->format('Y-m-d') : now()->addMonth()->format('Y-m-d'))); ?>" required>
</div>
<div>
    <label for="campaign_target">الهدف من العائلات</label>
    <input id="campaign_target" type="number" name="target_families" min="1" value="<?php echo e(old('target_families', $editing ? $campaign->target_families : '')); ?>" placeholder="مثال: 500" dir="ltr">
</div>
<div>
    <label for="campaign_location">منطقة التنفيذ</label>
    <input id="campaign_location" name="location" value="<?php echo e(old('location', $editing ? $campaign->location : '')); ?>" placeholder="المدينة أو المحافظة">
</div>
<div>
    <label for="campaign_budget">الميزانية</label>
    <input id="campaign_budget" type="number" name="budget" min="0" step="0.01" value="<?php echo e(old('budget', $editing ? $campaign->budget : '')); ?>" dir="ltr">
</div>
<div>
    <label for="campaign_currency">العملة *</label>
    <select id="campaign_currency" name="currency" required>
        <?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($currency); ?>" <?php if(old('currency', $editing ? $campaign->currency : 'USD') === $currency): echo 'selected'; endif; ?>><?php echo e($currency); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<div class="form-span-2">
    <label for="campaign_organizations">الجهات الممولة أو الشريكة</label>
    <select id="campaign_organizations" name="organization_ids[]" multiple class="campaign-organizations-select" size="6">
        <?php $__currentLoopData = $organizations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $organization): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($organization->id); ?>" <?php if(in_array($organization->id, $selectedOrganizations, true)): echo 'selected'; endif; ?>><?php echo e($organization->name_ar); ?><?php echo e($organization->name_en ? ' — '.$organization->name_en : ''); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <small class="form-field-help">يمكن اختيار أكثر من جهة باستخدام Ctrl على الكمبيوتر.</small>
</div>
<div class="form-span-2">
    <label for="campaign_description">وصف الحملة</label>
    <textarea id="campaign_description" name="description" rows="4" placeholder="الهدف العام، الفئة المستهدفة، ونطاق التدخل"><?php echo e(old('description', $editing ? $campaign->description : '')); ?></textarea>
</div>
<div class="form-span-2">
    <label for="campaign_notes">ملاحظات داخلية</label>
    <textarea id="campaign_notes" name="notes" rows="3"><?php echo e(old('notes', $editing ? $campaign->notes : '')); ?></textarea>
</div>
<?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\campaigns\_form.blade.php ENDPATH**/ ?>