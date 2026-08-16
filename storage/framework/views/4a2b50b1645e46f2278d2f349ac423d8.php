<?php $__env->startSection('title', 'إضافة مخزن'); ?>

<?php $__env->startSection('content'); ?>
    <div class="entity-form-page">
        <?php echo $__env->make('partials.form-hero', [
            'eyebrow' => 'مواقع التخزين',
            'heading' => 'إضافة مخزن جديد',
            'description' => 'أنشئ موقع تخزين واضحاً لتجميع الأصناف ومتابعة الكميات وحركة التوزيع بسهولة.',
            'code' => '07',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="form-workspace">
        <form action="<?php echo e(route('warehouses.store')); ?>" method="POST" class="form-card professional-form warehouse-form">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="warehouse_name">اسم المخزن *</label>
                <input id="warehouse_name" type="text" name="warehouse_name" value="<?php echo e(old('warehouse_name')); ?>" required>
            </div>
            <div class="form-group">
                <label for="location">الموقع</label>
                <input id="location" type="text" name="location" value="<?php echo e(old('location')); ?>">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary">حفظ المخزن</button>
                <a href="<?php echo e(route('warehouses.index')); ?>" class="btn-secondary">إلغاء</a>
            </div>
        </form>
        <?php echo $__env->make('partials.form-guide', [
            'badge' => 'موقع جديد',
            'title' => 'اسم وموقع يسهل تمييزهما',
            'text' => 'سيظهر اسم المخزن في المخزون والتوزيعات والتقارير، فاختر اسماً واضحاً وغير مكرر.',
            'items' => ['استخدم اسماً قصيراً وواضحاً.', 'حدد المنطقة أو العنوان.', 'يمكن إضافة الأصناف بعد الحفظ.'],
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\warehouses\create.blade.php ENDPATH**/ ?>