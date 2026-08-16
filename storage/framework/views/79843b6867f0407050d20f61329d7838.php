<?php $__env->startSection('title', 'إضافة صنف للمخزون'); ?>

<?php $__env->startSection('content'); ?>
    <div class="entity-form-page">
        <?php echo $__env->make('partials.form-hero', [
            'eyebrow' => 'إدارة الأصناف والكميات',
            'heading' => 'إضافة صنف إلى المخزون',
            'description' => 'اربط الصنف بالمخزن الصحيح وسجّل الكمية وتاريخ الانتهاء لتبقى حركة المخزون دقيقة.',
            'code' => '05',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="form-workspace">
        <form action="<?php echo e(route('inventories.store')); ?>" method="POST" class="form-card professional-form inventory-form">
            <?php echo csrf_field(); ?>
            <div>
                <label for="item_name" class="block text-sm font-medium text-slate-700 mb-1">اسم الصنف *</label>
                <input id="item_name" type="text" name="item_name" value="<?php echo e(old('item_name')); ?>" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label for="warehouse_id" class="block text-sm font-medium text-slate-700 mb-1">المخزن *</label>
                <select id="warehouse_id" name="warehouse_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">اختر المخزن</option>
                    <?php $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($w->id); ?>" <?php if(old('warehouse_id', request('warehouse_id')) == $w->id): echo 'selected'; endif; ?>><?php echo e($w->warehouse_name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label for="quantity" class="block text-sm font-medium text-slate-700 mb-1">الكمية *</label>
                <input id="quantity" type="number" name="quantity" value="<?php echo e(old('quantity', 0)); ?>" min="0" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="expiry_date" class="block text-sm font-medium text-slate-700 mb-1">تاريخ الانتهاء</label>
                <input id="expiry_date" type="date" name="expiry_date" value="<?php echo e(old('expiry_date')); ?>"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary">حفظ الصنف</button>
                <a href="<?php echo e(route('inventories.index')); ?>" class="btn-secondary">إلغاء</a>
            </div>
        </form>
        <?php echo $__env->make('partials.form-guide', [
            'badge' => 'تسجيل صنف',
            'title' => 'مخزون دقيق من البداية',
            'text' => 'اختيار المخزن والكمية الصحيحة يساعد على تجنب أخطاء التوزيع والتنبيهات غير الدقيقة.',
            'items' => ['استخدم اسماً واضحاً للصنف.', 'اختر موقع التخزين الصحيح.', 'أدخل تاريخ الانتهاء عند توفره.'],
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\inventories\create.blade.php ENDPATH**/ ?>