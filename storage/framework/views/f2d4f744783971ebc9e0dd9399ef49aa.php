<?php $__env->startSection('title', 'تعديل مخزن'); ?>

<?php $__env->startSection('content'); ?>
    <div class="entity-form-page">
        <?php echo $__env->make('partials.form-hero', [
            'eyebrow' => 'مواقع التخزين',
            'heading' => 'تعديل بيانات المخزن',
            'description' => 'حدّث اسم الموقع أو عنوانه مع الحفاظ على الأصناف وحركات المخزون المرتبطة به.',
            'code' => '08',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="form-workspace">
        <form action="<?php echo e(route('warehouses.update', $warehouse)); ?>" method="POST" class="form-card professional-form warehouse-form">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div>
                <label for="warehouse_name" class="block text-sm font-medium text-slate-700 mb-1">اسم المخزن *</label>
                <input id="warehouse_name" type="text" name="warehouse_name" value="<?php echo e(old('warehouse_name', $warehouse->warehouse_name)); ?>" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label for="location" class="block text-sm font-medium text-slate-700 mb-1">الموقع</label>
                <input id="location" type="text" name="location" value="<?php echo e(old('location', $warehouse->location)); ?>" autocomplete="street-address"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary">تحديث المخزن</button>
                <a href="<?php echo e(route('warehouses.index')); ?>" class="btn-secondary">إلغاء</a>
            </div>
        </form>
        <?php echo $__env->make('partials.form-guide', [
            'badge' => 'تحديث الموقع',
            'title' => 'التعديل لا يؤثر على الأصناف',
            'text' => 'يمكن تغيير الاسم والموقع مع بقاء كميات الأصناف وسجلات التوزيع مرتبطة بالمخزن.',
            'items' => ['تحقق من الاسم الجديد.', 'اكتب موقعاً مفهوماً للفريق.', 'راجع التغيير قبل الحفظ.'],
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\warehouses\edit.blade.php ENDPATH**/ ?>