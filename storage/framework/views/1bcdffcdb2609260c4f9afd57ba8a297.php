<?php $__env->startSection('title', 'دفعات المخزون'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-toolbar">
        <p>تتبّع مصدر كل دفعة وكميتها المتبقية وصلاحيتها وفق أولوية الصرف</p>
        <?php if(auth()->user()->hasPermission('donations.create')): ?><a href="<?php echo e(route('donations.create')); ?>" class="btn-primary">+ استلام تبرع</a><?php endif; ?>
    </div>

    <section class="stats-grid batch-stats" aria-label="ملخص دفعات المخزون">
        <article class="stat-card"><span class="stat-card__icon">ك</span><span class="stat-card__label">الوحدات المتاحة</span><strong class="stat-card__value"><?php echo e(number_format($stats['available_quantity'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">د</span><span class="stat-card__label">الدفعات النشطة</span><strong class="stat-card__value"><?php echo e(number_format($stats['active'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ق</span><span class="stat-card__label">قريبة الانتهاء</span><strong class="stat-card__value"><?php echo e(number_format($stats['expiring'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">م</span><span class="stat-card__label">منتهية الصلاحية</span><strong class="stat-card__value"><?php echo e(number_format($stats['expired'])); ?></strong></article>
    </section>

    <form method="GET" class="search-row batch-filters">
        <div class="search-field"><label for="batchSearch">بحث</label><input id="batchSearch" name="search" value="<?php echo e(request('search')); ?>" placeholder="رقم الدفعة أو اسم الصنف"></div>
        <div class="search-field"><label for="batchWarehouse">المخزن</label><select id="batchWarehouse" name="warehouse_id"><option value="">كل المخازن</option><?php $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warehouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($warehouse->id); ?>" <?php if((int) request('warehouse_id') === $warehouse->id): echo 'selected'; endif; ?>><?php echo e($warehouse->warehouse_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="search-field"><label for="batchStatus">الحالة</label><select id="batchStatus" name="status"><option value="">كل الحالات</option><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(request('status') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="search-field"><label for="batchExpiry">الصلاحية</label><select id="batchExpiry" name="expiry"><option value="">الكل</option><option value="expired" <?php if(request('expiry') === 'expired'): echo 'selected'; endif; ?>>منتهية</option><option value="soon" <?php if(request('expiry') === 'soon'): echo 'selected'; endif; ?>>تنتهي قريباً</option><option value="valid" <?php if(request('expiry') === 'valid'): echo 'selected'; endif; ?>>صالحة</option></select></div>
        <button type="submit" class="btn-primary">تصفية</button>
        <a href="<?php echo e(route('inventory-batches.index')); ?>" class="btn-secondary">إعادة ضبط</a>
    </form>

    <div class="table-card record-list-card batch-list-card mobile-limit-6">
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table"><thead><tr><th>الدفعة</th><th>الصنف</th><th>المخزن</th><th>المستلم</th><th>المتبقي</th><th>الانتهاء</th><th>الحالة</th><th>إجراءات</th></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $batches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $batch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td data-label="الدفعة" class="record-primary"><a href="<?php echo e(route('inventory-batches.show', $batch)); ?>"><strong dir="ltr"><?php echo e($batch->batch_number ?: '#'.$batch->id); ?></strong></a></td>
                    <td data-label="الصنف"><?php echo e($batch->inventory->item_name); ?></td>
                    <td data-label="المخزن"><?php echo e($batch->inventory->warehouse->warehouse_name); ?></td>
                    <td data-label="المستلم"><?php echo e(number_format($batch->quantity_received)); ?></td>
                    <td data-label="المتبقي"><span class="quantity-badge <?php echo e($batch->quantity_remaining === 0 ? 'quantity-badge--low' : ''); ?>"><?php echo e(number_format($batch->quantity_remaining)); ?> وحدة</span></td>
                    <td data-label="الانتهاء" dir="ltr"><span class="<?php echo e($batch->isExpired() ? 'batch-expired-date' : ''); ?>"><?php echo e($batch->expiry_date?->format('Y-m-d') ?? 'بدون تاريخ'); ?></span></td>
                    <td data-label="الحالة"><span class="status-badge batch-status--<?php echo e($batch->status); ?> <?php echo e($batch->isExpired() ? 'batch-status--expired' : ''); ?>"><?php echo e($batch->isExpired() ? 'منتهية' : $batch->statusLabel()); ?></span></td>
                    <td data-label="إجراءات" class="actions-cell"><a href="<?php echo e(route('inventory-batches.show', $batch)); ?>" class="link-action link-view">تفاصيل</a></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr class="empty-row"><td colspan="8">لا توجد دفعات مطابقة للبحث.</td></tr><?php endif; ?>
        </tbody></table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($batches->hasPages()): ?><div class="table-pager"><?php echo e($batches->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\inventory-batches\index.blade.php ENDPATH**/ ?>