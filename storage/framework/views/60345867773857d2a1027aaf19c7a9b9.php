<?php $__env->startSection('title', 'تسجيل تبرع'); ?>

<?php $__env->startSection('content'); ?>
    <div class="entity-form-page donation-form-page">
        <?php echo $__env->make('partials.form-hero', [
            'eyebrow' => 'الدعم الوارد',
            'heading' => 'تسجيل تبرع جديد',
            'description' => 'أنشئ مسودة للتبرع، أضف الأصناف والكميات، ثم راجعها قبل اعتماد دخولها إلى المخزون.',
            'code' => '11',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="form-workspace">
            <form action="<?php echo e(route('donations.store')); ?>" method="POST" class="form-card professional-form donation-form">
                <?php echo csrf_field(); ?>
                <?php echo $__env->make('donations._form', ['donation' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div class="form-actions"><button type="submit" class="btn-primary">حفظ المسودة</button><a href="<?php echo e(route('donations.index')); ?>" class="btn-secondary">إلغاء</a></div>
            </form>
            <?php echo $__env->make('partials.form-guide', [
                'badge' => 'مسودة تبرع',
                'title' => 'المخزون لا يتغير قبل الاعتماد',
                'text' => 'احفظ البيانات أولاً، راجع الجهة والمخزن والكميات، ثم استخدم زر اعتماد الاستلام من صفحة التفاصيل.',
                'items' => ['اختر الجهة الداعمة.', 'تأكد من مخزن كل صنف.', 'راجع الكميات قبل الاعتماد.'],
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('donations._scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\donations\create.blade.php ENDPATH**/ ?>