<?php $__env->startSection('title', 'إضافة جهة داعمة'); ?>

<?php $__env->startSection('content'); ?>
    <div class="entity-form-page">
        <?php echo $__env->make('partials.form-hero', [
            'eyebrow' => 'الشركاء والمانحون',
            'heading' => 'إضافة جهة جديدة',
            'description' => 'سجّل بيانات الجهة المانحة أو الداعمة ومعلومات التواصل الأساسية لتجهيز ربطها بالتبرعات والحملات.',
            'code' => '09',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="form-workspace">
            <form action="<?php echo e(route('organizations.store')); ?>" method="POST" class="form-card professional-form organization-form">
                <?php echo csrf_field(); ?>
                <?php echo $__env->make('organizations._form', ['organization' => null, 'primaryContact' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">حفظ الجهة</button>
                    <a href="<?php echo e(route('organizations.index')); ?>" class="btn-secondary">إلغاء</a>
                </div>
            </form>
            <?php echo $__env->make('partials.form-guide', [
                'badge' => 'جهة جديدة',
                'title' => 'بيانات واضحة وقابلة للتتبع',
                'text' => 'ستستخدم هذه البيانات لاحقاً لربط التبرعات والدفعات والحملات والتقارير بالجهة الصحيحة.',
                'items' => ['اختر نوع الجهة بدقة.', 'اكتب الاسم الرسمي بالعربية.', 'أضف مسؤول التواصل عند توفره.'],
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\organizations\create.blade.php ENDPATH**/ ?>