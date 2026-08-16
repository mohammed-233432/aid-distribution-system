<aside class="form-guide">
    <span class="form-guide__badge"><?php echo e($badge ?? 'إرشادات سريعة'); ?></span>
    <h2><?php echo e($title); ?></h2>
    <p><?php echo e($text); ?></p>
    <ul>
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($item); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</aside>
<?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\partials\form-guide.blade.php ENDPATH**/ ?>