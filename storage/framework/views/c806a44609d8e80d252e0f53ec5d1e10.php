<?php $__env->startSection('title', 'المخازن'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-toolbar">
        <p>إدارة مواقع التخزين والمخازن</p>
        <?php if(auth()->user()->hasPermission('warehouses.create')): ?><a href="<?php echo e(route('warehouses.create')); ?>" class="btn-primary">+ إضافة مخزن</a><?php endif; ?>
    </div>

    <div class="table-card record-list-card warehouse-list-card mobile-limit-6">
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم المخزن</th>
                    <th>الموقع</th>
                    <th>عدد الأصناف</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warehouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td data-label="#"><?php echo e($warehouse->id); ?></td>
                        <td data-label="اسم المخزن" class="record-primary"><strong><?php echo e($warehouse->warehouse_name); ?></strong></td>
                        <td data-label="الموقع"><?php echo e($warehouse->location ?? '—'); ?></td>
                        <td data-label="عدد الأصناف"><?php echo e($warehouse->inventories_count); ?></td>
                        <td data-label="إجراءات" class="actions-cell">
                            <a href="<?php echo e(route('warehouses.show', $warehouse)); ?>" class="link-action link-view">عرض</a>
                            <?php if(auth()->user()->hasPermission('warehouses.update')): ?><a href="<?php echo e(route('warehouses.edit', $warehouse)); ?>" class="link-action link-edit">تعديل</a><?php endif; ?>
                            <?php if(auth()->user()->hasPermission('warehouses.delete')): ?>
                            <form action="<?php echo e(route('warehouses.destroy', $warehouse)); ?>" method="POST" class="inline" data-confirm="حذف هذا المخزن وجميع أصنافه؟">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="link-action link-delete">حذف</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr class="empty-row">
                        <td colspan="5">لا توجد مخازن. <?php if(auth()->user()->hasPermission('warehouses.create')): ?><a href="<?php echo e(route('warehouses.create')); ?>" class="link-view">أضف أول مخزن</a><?php endif; ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($warehouses->hasPages()): ?>
            <div class="table-pager"><?php echo e($warehouses->links()); ?></div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views/warehouses/index.blade.php ENDPATH**/ ?>