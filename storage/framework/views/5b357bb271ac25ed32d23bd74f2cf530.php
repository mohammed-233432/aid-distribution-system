<?php $__env->startSection('title', 'إضافة حملة'); ?>

<?php $__env->startSection('content'); ?>
    <div class="entity-form-page">
        <?php echo $__env->make('partials.form-hero', [
            'eyebrow' => 'البرامج والمشاريع الممولة',
            'heading' => 'إنشاء حملة جديدة',
            'description' => 'حدّد مدة الحملة وهدفها وميزانيتها، واربط الجهات الممولة لتبدأ متابعة التبرعات والتوزيعات والنتائج من مكان واحد.',
            'code' => '12',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="form-workspace">
            <form action="<?php echo e(route('campaigns.store')); ?>" method="POST" class="form-card professional-form campaign-form">
                <?php echo csrf_field(); ?>
                <?php echo $__env->make('campaigns._form', ['campaign' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">حفظ الحملة</button>
                    <a href="<?php echo e(route('campaigns.index')); ?>" class="btn-secondary">إلغاء</a>
                </div>
            </form>
            <?php echo $__env->make('partials.form-guide', [
                'badge' => 'حملة جديدة',
                'title' => 'من التمويل إلى الأثر',
                'text' => 'بعد الحفظ ستتمكن من ربط التبرعات والتوزيعات بالحملة ومقارنة عدد العائلات التي تم الوصول إليها مع الهدف المحدد.',
                'items' => ['اربط كل الجهات المشاركة.', 'حدّد هدفاً واقعياً للعائلات.', 'اختر العملة نفسها المستخدمة في الميزانية.'],
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\campaigns\create.blade.php ENDPATH**/ ?>