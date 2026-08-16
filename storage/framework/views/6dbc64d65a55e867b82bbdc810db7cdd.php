<?php $__env->startSection('title', 'نقل المخزون'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-toolbar"><div><strong>حركة الأصناف بين المخازن</strong><p>متابعة الشحنات من المسودة حتى خروجها واستلامها في المخزن الوجهة.</p></div><?php if(auth()->user()->hasPermission('stock_transfers.create')): ?><a href="<?php echo e(route('stock-transfers.create')); ?>" class="btn-primary">+ نقل جديد</a><?php endif; ?></div>

    <section class="stats-grid transfer-stats" aria-label="ملخص نقل المخزون">
        <article class="stat-card"><span class="stat-card__icon">ن</span><span class="stat-card__label">إجمالي النقلات</span><strong class="stat-card__value"><?php echo e(number_format($stats['total'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">م</span><span class="stat-card__label">مسودات</span><strong class="stat-card__value"><?php echo e(number_format($stats['draft'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">←</span><span class="stat-card__label">قيد النقل</span><strong class="stat-card__value"><?php echo e(number_format($stats['in_transit'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">✓</span><span class="stat-card__label">تم استلامها</span><strong class="stat-card__value"><?php echo e(number_format($stats['received'])); ?></strong></article>
    </section>

    <form method="GET" class="search-row transfer-filters">
        <div class="search-field"><label for="transferSearch">بحث</label><input id="transferSearch" name="search" value="<?php echo e(request('search')); ?>" placeholder="رقم النقل أو اسم الصنف"></div>
        <div class="search-field"><label for="transferWarehouse">المخزن</label><select id="transferWarehouse" name="warehouse_id"><option value="">كل المخازن</option><?php $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warehouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($warehouse->id); ?>" <?php if((int) request('warehouse_id') === $warehouse->id): echo 'selected'; endif; ?>><?php echo e($warehouse->warehouse_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="search-field"><label for="transferStatus">الحالة</label><select id="transferStatus" name="status"><option value="">كل الحالات</option><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(request('status') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <button type="submit" class="btn-primary">تصفية</button><a href="<?php echo e(route('stock-transfers.index')); ?>" class="btn-secondary">إعادة ضبط</a>
    </form>

    <section class="table-card record-list-card transfer-list-card">
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table"><thead><tr><th>رقم النقل</th><th>المسار</th><th>التاريخ</th><th>الأصناف</th><th>الوحدات</th><th>الحالة</th><th>المنشئ</th><th>إجراءات</th></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $transfers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transfer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td data-label="رقم النقل" class="record-primary"><a href="<?php echo e(route('stock-transfers.show', $transfer)); ?>"><strong dir="ltr"><?php echo e($transfer->transfer_number); ?></strong></a></td>
                    <td data-label="المسار"><span class="transfer-route-inline"><?php echo e($transfer->sourceWarehouse->warehouse_name); ?> <b>←</b> <?php echo e($transfer->destinationWarehouse->warehouse_name); ?></span></td>
                    <td data-label="التاريخ" dir="ltr"><?php echo e($transfer->transfer_date->format('Y-m-d')); ?></td>
                    <td data-label="الأصناف"><?php echo e(number_format($transfer->items_count)); ?> صنف</td>
                    <td data-label="الوحدات"><span class="quantity-badge"><?php echo e(number_format($transfer->units_total ?? 0)); ?></span></td>
                    <td data-label="الحالة"><span class="status-badge transfer-status--<?php echo e($transfer->status); ?>"><?php echo e($transfer->statusLabel()); ?></span></td>
                    <td data-label="المنشئ"><?php echo e($transfer->creator?->name ?? 'النظام'); ?></td>
                    <td data-label="إجراءات" class="actions-cell">
                        <div class="transfer-row-actions">
                            <a href="<?php echo e(route('stock-transfers.show', $transfer)); ?>" class="link-action link-view">عرض</a>
                            <?php if($transfer->isDraft() && auth()->user()->hasPermission('stock_transfers.update') && (auth()->user()->hasPermission('stock_transfers.cancel') || $transfer->created_by === auth()->id())): ?>
                                <a href="<?php echo e(route('stock-transfers.edit', $transfer)); ?>" class="link-action link-edit">تعديل</a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr class="empty-row"><td colspan="8">لا توجد عمليات نقل مطابقة.</td></tr><?php endif; ?>
        </tbody></table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($transfers->hasPages()): ?><div class="table-pager"><?php echo e($transfers->links()); ?></div><?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\stock-transfers\index.blade.php ENDPATH**/ ?>