<?php $__env->startSection('title', 'تعديل نقل المخزون'); ?>

<?php $__env->startSection('content'); ?>
    <div class="entity-form-page transfer-form-page">
        <?php echo $__env->make('partials.form-hero', ['eyebrow' => $stockTransfer->transfer_number, 'heading' => 'تعديل مسودة النقل', 'description' => 'يمكن تعديل المخازن والأصناف ما دامت الشحنة لم تخرج من المخزن المصدر.', 'code' => '15'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="form-workspace">
            <form action="<?php echo e(route('stock-transfers.update', $stockTransfer)); ?>" method="POST" class="form-card professional-form stock-transfer-form"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?> <?php echo $__env->make('stock-transfers._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><div class="form-actions"><button type="submit" class="btn-primary">حفظ التعديلات</button><a href="<?php echo e(route('stock-transfers.show', $stockTransfer)); ?>" class="btn-secondary">إلغاء</a></div></form>
            <?php echo $__env->make('partials.form-guide', ['badge' => 'مسودة قابلة للتعديل', 'title' => 'تحقق قبل الإرسال', 'text' => 'بعد تأكيد الإرسال ستُخصم الكميات من المصدر ولن يمكن تعديل بنود النقل.', 'items' => ['راجع المخزن الوجهة.', 'تأكد من كل صنف.', 'راجع إجمالي الكميات.']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('stock-transfers._scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\stock-transfers\edit.blade.php ENDPATH**/ ?>