<?php $__env->startSection('title', 'تعديل جهة داعمة'); ?>

<?php $__env->startSection('content'); ?>
    <div class="entity-form-page">
        <?php echo $__env->make('partials.form-hero', [
            'eyebrow' => 'الشركاء والمانحون',
            'heading' => 'تعديل بيانات الجهة',
            'description' => 'حدّث معلومات الجهة وحالتها وبيانات مسؤول التواصل مع الاحتفاظ بسجل التغييرات.',
            'code' => '10',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="form-workspace">
            <form action="<?php echo e(route('organizations.update', $organization)); ?>" method="POST" class="form-card professional-form organization-form">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <?php echo $__env->make('organizations._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">تحديث الجهة</button>
                    <a href="<?php echo e(route('organizations.show', $organization)); ?>" class="btn-secondary">إلغاء</a>
                </div>
            </form>
            <?php echo $__env->make('partials.form-guide', [
                'badge' => 'تحديث الجهة',
                'title' => 'التغييرات موثقة تلقائياً',
                'text' => 'أي تعديل على البيانات الأساسية يسجل في سجل التدقيق لمعرفة من غيّر المعلومات ومتى.',
                'items' => ['راجع حالة الجهة.', 'حدّث وسيلة التواصل.', 'استخدم الأرشفة عند توقف التعامل.'],
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\organizations\edit.blade.php ENDPATH**/ ?>