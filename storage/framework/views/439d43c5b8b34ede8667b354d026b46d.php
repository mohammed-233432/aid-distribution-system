<?php $__env->startSection('title', 'المخزون'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-toolbar">
        <form method="GET" class="search-row">
            <div class="search-field">
                <label for="itemSearch">بحث</label>
                <input id="itemSearch" type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="اسم الصنف...">
            </div>
            <div class="search-field">
                <label for="warehouseFilter">المخزن</label>
                <select id="warehouseFilter" name="warehouse_id">
                    <option value="">الكل</option>
                    <?php $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($w->id); ?>" <?php if(request('warehouse_id') == $w->id): echo 'selected'; endif; ?>><?php echo e($w->warehouse_name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <button type="submit" class="btn-secondary">بحث</button>
            <a href="<?php echo e(route('inventories.index')); ?>" class="btn-secondary">إعادة</a>
        </form>
        <?php if(auth()->user()->hasPermission('inventories.create')): ?><a href="<?php echo e(route('inventories.create')); ?>" class="btn-primary">+ إضافة صنف</a><?php endif; ?>
    </div>

    <div class="table-card record-list-card inventory-list-card mobile-limit-6">
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table">
            <thead>
                <tr>
                    <th>الصنف</th>
                    <th>المخزن</th>
                    <th>الكمية</th>
                    <th>الانتهاء</th>
                    <th>الدفعات</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $inventories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td data-label="الصنف" class="record-primary"><a href="<?php echo e(route('inventories.show', $item)); ?>"><strong><?php echo e($item->item_name); ?></strong></a></td>
                        <td data-label="المخزن"><?php echo e($item->warehouse->warehouse_name); ?></td>
                        <td data-label="الكمية" class="<?php echo e($item->quantity <= $lowStockThreshold ? 'low-stock' : ''); ?>">
                            <span class="quantity-badge <?php echo e($item->quantity <= $lowStockThreshold ? 'quantity-badge--low' : ''); ?>"><?php echo e($item->quantity); ?> <?php echo e($item->quantity <= $lowStockThreshold ? 'منخفض' : 'متاح'); ?></span></td>
                        <td data-label="الانتهاء"><?php echo e($item->expiry_date?->format('Y-m-d') ?? '—'); ?></td>
                        <td data-label="الدفعات"><a href="<?php echo e(route('inventory-batches.index', ['inventory_id' => $item->id])); ?>" class="link-view"><?php echo e(number_format($item->batches_count)); ?> دفعة</a></td>
                        <td data-label="إجراءات" class="actions-cell">
                            <a href="<?php echo e(route('inventories.show', $item)); ?>" class="link-action link-view">عرض</a>
                            <?php if(auth()->user()->hasPermission('inventories.update')): ?><a href="<?php echo e(route('inventories.edit', $item)); ?>" class="link-action link-edit">تعديل</a><?php endif; ?>
                            <?php if(auth()->user()->hasPermission('inventories.delete')): ?>
                            <form action="<?php echo e(route('inventories.destroy', $item)); ?>" method="POST" class="inline"
                                data-confirm="حذف هذا الصنف؟">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="link-action link-delete">حذف</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr class="empty-row">
                        <td colspan="6">لا يوجد مخزون مسجّل.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($inventories->hasPages()): ?>
            <div class="table-pager"><?php echo e($inventories->links()); ?></div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\inventories\index.blade.php ENDPATH**/ ?>