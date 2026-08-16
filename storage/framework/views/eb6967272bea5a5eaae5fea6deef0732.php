<?php $__env->startSection('title', 'تعديل الحملة'); ?>

<?php $__env->startSection('content'); ?>
    <div class="entity-form-page">
        <?php echo $__env->make('partials.form-hero', [
            'eyebrow' => $campaign->code,
            'heading' => 'تعديل '.$campaign->name,
            'description' => 'حدّث المدة والهدف والتمويل والجهات المرتبطة مع الإبقاء على سجل التبرعات والتوزيعات كما هو.',
            'code' => '12',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="form-workspace">
            <form action="<?php echo e(route('campaigns.update', $campaign)); ?>" method="POST" class="form-card professional-form campaign-form">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <?php echo $__env->make('campaigns._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">حفظ التعديلات</button>
                    <a href="<?php echo e(route('campaigns.show', $campaign)); ?>" class="btn-secondary">إلغاء</a>
                </div>
            </form>
            <?php echo $__env->make('partials.form-guide', [
                'badge' => 'تحديث الحملة',
                'title' => 'حافظ على دقة مؤشرات التنفيذ',
                'text' => 'تغيير الهدف أو المدة ينعكس مباشرة على بطاقة التقدم، أما السجلات السابقة فتبقى محفوظة وقابلة للتدقيق.',
                'items' => ['راجع حالة الحملة.', 'حدّث الهدف عند اعتماد خطة جديدة.', 'أضف الجهات الشريكة الجديدة.'],
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\campaigns\edit.blade.php ENDPATH**/ ?>