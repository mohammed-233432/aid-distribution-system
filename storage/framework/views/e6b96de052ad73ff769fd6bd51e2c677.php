<?php if($items->isEmpty()): ?>
    <p class="empty-state"><?php echo e($empty); ?></p>
<?php else: ?>
    <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <table class="table-cards">
        <thead>
            <tr>
                <th scope="col">الصنف</th>
                <th scope="col">المخزن</th>
                <th scope="col">الكمية</th>
                <?php if(!empty($showExpiry)): ?>
                    <th scope="col">الانتهاء</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td data-label="الصنف"><?php echo e($item->item_name); ?></td>
                    <td data-label="المخزن"><?php echo e($item->warehouse->warehouse_name); ?></td>
                    <td data-label="الكمية" class="<?php echo e($expired ?? false ? 'text-danger fw-semibold' : 'low-stock'); ?>">
                        <span class="quantity-badge <?php echo e(($expired ?? false) ? 'quantity-badge--low' : ''); ?>"><?php echo e($item->quantity); ?></span></td>
                    <?php if(!empty($showExpiry)): ?>
                        <td data-label="الانتهاء"><?php echo e($item->expiry_date?->format('Y-m-d')); ?></td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\aiddistribution-2\resources\views/partials/inventory-table.blade.php ENDPATH**/ ?>