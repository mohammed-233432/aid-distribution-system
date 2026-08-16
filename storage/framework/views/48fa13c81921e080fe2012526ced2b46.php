<?php $__env->startSection('title', $warehouse->warehouse_name); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-toolbar">
        <p>الموقع: <?php echo e($warehouse->location ?? 'غير محدد'); ?></p>
        <div class="form-actions">
            <?php if(auth()->user()->hasPermission('inventories.create')): ?><a href="<?php echo e(route('inventories.create', ['warehouse_id' => $warehouse->id])); ?>" class="btn-primary">+ إضافة صنف</a><?php endif; ?>
            <?php if(auth()->user()->hasPermission('warehouses.update')): ?><a href="<?php echo e(route('warehouses.edit', $warehouse)); ?>" class="btn-secondary">تعديل</a><?php endif; ?>
        </div>
    </div>

    <div class="table-card record-list-card warehouse-items-card">
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table">
            <thead>
                <tr>
                    <th>الصنف</th>
                    <th>الكمية</th>
                    <th>الانتهاء</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $warehouse->inventories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td data-label="الصنف" class="record-primary"><strong><?php echo e($item->item_name); ?></strong></td>
                        <td data-label="الكمية" class="<?php echo e($item->quantity <= $lowStockThreshold ? 'low-stock' : ''); ?>">
                            <?php echo e($item->quantity); ?></td>
                        <td data-label="الانتهاء"><?php echo e($item->expiry_date?->format('Y-m-d') ?? '—'); ?></td>
                        <td data-label="إجراءات" class="actions-cell">
                            <a href="<?php echo e(route('inventories.show', $item)); ?>" class="link-action link-view">عرض</a>
                            <?php if(auth()->user()->hasPermission('inventories.update')): ?><a href="<?php echo e(route('inventories.edit', $item)); ?>" class="link-action link-edit">تعديل</a><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr class="empty-row">
                        <td colspan="4">لا يوجد مخزون في هذا المخزن.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\warehouses\show.blade.php ENDPATH**/ ?>