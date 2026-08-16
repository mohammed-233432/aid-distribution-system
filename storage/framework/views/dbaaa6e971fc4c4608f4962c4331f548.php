<?php $__env->startSection('title', 'نقل مخزون جديد'); ?>

<?php $__env->startSection('content'); ?>
    <div class="entity-form-page transfer-form-page">
        <?php echo $__env->make('partials.form-hero', ['eyebrow' => 'حركة بين المخازن', 'heading' => 'إنشاء طلب نقل مخزون', 'description' => 'حدد المصدر والوجهة والأصناف. لن تُخصم الكميات قبل تأكيد إرسال الشحنة.', 'code' => '15'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="form-workspace">
            <form action="<?php echo e(route('stock-transfers.store')); ?>" method="POST" class="form-card professional-form stock-transfer-form"><?php echo csrf_field(); ?> <?php echo $__env->make('stock-transfers._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><div class="form-actions"><button type="submit" class="btn-primary">حفظ مسودة النقل</button><a href="<?php echo e(route('stock-transfers.index')); ?>" class="btn-secondary">إلغاء</a></div></form>
            <?php echo $__env->make('partials.form-guide', ['badge' => 'نقل آمن', 'title' => 'الإرسال والاستلام خطوتان منفصلتان', 'text' => 'عند الإرسال تُحجز الدفعات وتخرج من المصدر، وعند تأكيد الاستلام تدخل إلى الوجهة بنفس معلومات الصلاحية.', 'items' => ['راجع الكمية المتاحة.', 'أكد خروج الشحنة.', 'أكد الاستلام عند وصولها.']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('stock-transfers._scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\stock-transfers\create.blade.php ENDPATH**/ ?>