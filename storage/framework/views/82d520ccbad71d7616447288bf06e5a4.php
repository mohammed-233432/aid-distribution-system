<?php $__env->startSection('title', 'تعديل مسودة تبرع'); ?>

<?php $__env->startSection('content'); ?>
    <div class="entity-form-page donation-form-page">
        <?php echo $__env->make('partials.form-hero', [
            'eyebrow' => 'الدعم الوارد',
            'heading' => 'تعديل مسودة التبرع',
            'description' => 'راجع البيانات والأصناف قبل الاعتماد؛ بعد الاستلام تصبح العملية ثابتة لحماية حركة المخزون.',
            'code' => '12',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="form-workspace">
            <form action="<?php echo e(route('donations.update', $donation)); ?>" method="POST" class="form-card professional-form donation-form">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <?php echo $__env->make('donations._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div class="form-actions"><button type="submit" class="btn-primary">تحديث المسودة</button><a href="<?php echo e(route('donations.show', $donation)); ?>" class="btn-secondary">إلغاء</a></div>
            </form>
            <?php echo $__env->make('partials.form-guide', [
                'badge' => 'مراجعة التبرع',
                'title' => 'آخر فرصة لتعديل الأصناف',
                'text' => 'بعد اعتماد الاستلام ستضاف الكميات ويُقفل التعديل حتى يبقى سجل المخزون موثوقاً.',
                'items' => ['راجع رقم التبرع.', 'تحقق من الدفعات والصلاحية.', 'اعتمد فقط بعد الاستلام الفعلي.'],
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('donations._scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\donations\edit.blade.php ENDPATH**/ ?>