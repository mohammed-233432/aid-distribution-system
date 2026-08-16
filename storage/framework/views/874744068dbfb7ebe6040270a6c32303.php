<?php $__env->startSection('title', 'فتح جرد جديد'); ?>

<?php $__env->startSection('content'); ?>
    <div class="entity-form-page stock-count-create-page">
        <?php echo $__env->make('partials.form-hero', [
            'eyebrow' => 'الرقابة على المخزون',
            'heading' => 'فتح جلسة جرد فعلي',
            'description' => 'اختر المخزن وسيجهز النظام قائمة بكل الأصناف مع أرصدتها الحالية لإدخال الكميات الموجودة فعلياً.',
            'code' => '14',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="form-workspace">
            <form action="<?php echo e(route('stock-counts.store')); ?>" method="POST" class="form-card professional-form stock-count-create-form">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="warehouse_id">المخزن *</label>
                    <select id="warehouse_id" name="warehouse_id" required>
                        <option value="">اختر المخزن</option>
                        <?php $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warehouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($warehouse->id); ?>" <?php if((int) old('warehouse_id') === $warehouse->id): echo 'selected'; endif; ?>><?php echo e($warehouse->warehouse_name); ?> — <?php echo e(number_format($warehouse->inventories_count)); ?> صنف</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="counted_at">تاريخ الجرد *</label>
                    <input id="counted_at" type="date" name="counted_at" lang="en-CA" dir="ltr" max="<?php echo e(now()->format('Y-m-d')); ?>" value="<?php echo e(old('counted_at', now()->format('Y-m-d'))); ?>" required>
                </div>
                <div class="form-group form-span-2">
                    <label for="notes">ملاحظات الجلسة</label>
                    <textarea id="notes" name="notes" rows="3" placeholder="مثال: الجرد الشهري بحضور مسؤول المخزن"><?php echo e(old('notes')); ?></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">فتح الجرد وتحميل الأصناف</button>
                    <a href="<?php echo e(route('stock-counts.index')); ?>" class="btn-secondary">إلغاء</a>
                </div>
            </form>
            <?php echo $__env->make('partials.form-guide', [
                'badge' => 'جلسة محمية',
                'title' => 'لا يتغير المخزون عند فتح الجرد',
                'text' => 'يأخذ النظام لقطة من الرصيد الحالي. أدخل الواقع الفعلي ثم أرسل الجلسة للمدير؛ التسوية لا تنفذ قبل الاعتماد.',
                'items' => ['اختر مخزناً واحداً.', 'عدّ كل صنف فعلياً.', 'دوّن سبب أي عجز أو زيادة.'],
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\stock-counts\create.blade.php ENDPATH**/ ?>