<?php $__env->startSection('title', $inventory->item_name); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $nextExpiryBatch = $activeBatches->first(fn ($batch) => $batch->expiry_date !== null);
        $trackedQuantity = (int) $activeBatches->sum('quantity_remaining');
    ?>

    <header class="inventory-profile-hero inventory-profile-hero--<?php echo e($stockState['key']); ?>">
        <div class="inventory-profile-hero__main">
            <span class="inventory-profile-hero__eyebrow">ملف الصنف — <?php echo e($inventory->warehouse->warehouse_name); ?></span>
            <h1><?php echo e($inventory->item_name); ?></h1>
            <div class="inventory-profile-hero__meta">
                <span><b>المخزن</b> <?php echo e($inventory->warehouse->warehouse_name); ?></span>
                <span><b>الموقع</b> <?php echo e($inventory->warehouse->location ?: 'غير محدد'); ?></span>
                <span><b>أقرب صلاحية</b> <i dir="ltr"><?php echo e($nextExpiryBatch?->expiry_date?->format('Y-m-d') ?? '—'); ?></i></span>
            </div>
        </div>
        <div class="inventory-profile-hero__quantity"><span>الرصيد الحالي</span><strong><?php echo e(number_format($inventory->quantity)); ?></strong><small>وحدة متاحة</small></div>
        <div class="inventory-profile-hero__actions"><span class="inventory-health inventory-health--<?php echo e($stockState['key']); ?>"><?php echo e($stockState['label']); ?></span><?php if(auth()->user()->hasPermission('inventories.update')): ?><a href="<?php echo e(route('inventories.edit', $inventory)); ?>" class="btn-secondary">تعديل الصنف</a><?php endif; ?><a href="<?php echo e(route('inventories.index')); ?>" class="inventory-hero-link">كل المخزون</a></div>
    </header>

    <section class="stats-grid inventory-profile-stats" aria-label="ملخص الصنف">
        <article class="stat-card"><span class="stat-card__icon">د</span><span class="stat-card__label">الدفعات النشطة</span><strong class="stat-card__value"><?php echo e(number_format($activeBatches->count())); ?></strong><small><?php echo e(number_format($trackedQuantity)); ?> وحدة متتبعة</small></article>
        <article class="stat-card"><span class="stat-card__icon">ص</span><span class="stat-card__label">إجمالي ما وُزّع</span><strong class="stat-card__value"><?php echo e(number_format($distributedTotal)); ?></strong><small><?php echo e(number_format($outflowLast30Days)); ?> خلال 30 يوماً</small></article>
        <article class="stat-card"><span class="stat-card__icon">و</span><span class="stat-card__label">وارد من التبرعات</span><strong class="stat-card__value"><?php echo e(number_format($receivedTotal)); ?></strong><small><?php echo e(number_format($donationItems->count())); ?> سجلات حديثة</small></article>
        <article class="stat-card"><span class="stat-card__icon">ي</span><span class="stat-card__label">تغطية الرصيد المقدرة</span><strong class="stat-card__value"><?php echo e($estimatedRunwayDays === null ? '—' : number_format($estimatedRunwayDays)); ?></strong><small><?php echo e($estimatedRunwayDays === null ? 'لا يوجد صرف حديث' : 'يوم وفق آخر 30 يوماً'); ?></small></article>
    </section>

    <section class="inventory-insight-grid">
        <article class="inventory-health-card">
            <div class="panel-head"><h3>سلامة الرصيد والدفعات</h3><a href="<?php echo e(route('alerts.index', ['search' => $inventory->item_name])); ?>" class="link-view">التنبيهات</a></div>
            <div class="inventory-health-card__body">
                <div class="inventory-stock-gauge inventory-stock-gauge--<?php echo e($stockState['key']); ?>"><span>الحالة</span><strong><?php echo e($stockState['label']); ?></strong><small>حد الانخفاض: <?php echo e(number_format($lowStockThreshold)); ?></small></div>
                <dl class="inventory-health-list">
                    <div><dt>الرصيد المسجل</dt><dd><?php echo e(number_format($inventory->quantity)); ?></dd></div>
                    <div class="<?php echo e($trackedQuantity !== $inventory->quantity ? 'is-alert' : ''); ?>"><dt>رصيد الدفعات</dt><dd><?php echo e(number_format($trackedQuantity)); ?></dd></div>
                    <div class="<?php echo e($expiredBatches->sum('quantity_remaining') > 0 ? 'is-danger' : ''); ?>"><dt>منتهي الصلاحية</dt><dd><?php echo e(number_format($expiredBatches->sum('quantity_remaining'))); ?></dd></div>
                    <div class="<?php echo e($expiringBatches->sum('quantity_remaining') > 0 ? 'is-warning' : ''); ?>"><dt>ينتهي خلال <?php echo e($expiryWarningDays); ?> يوماً</dt><dd><?php echo e(number_format($expiringBatches->sum('quantity_remaining'))); ?></dd></div>
                </dl>
            </div>
        </article>

        <article class="inventory-trend-card">
            <div class="panel-head"><h3>الصرف خلال آخر 6 أشهر</h3><span><?php echo e(number_format($distributionTrend->sum('quantity'))); ?> وحدة</span></div>
            <div class="inventory-trend-bars" aria-label="رسم توزيع الكميات شهرياً">
                <?php $__currentLoopData = $distributionTrend; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="inventory-trend-bars__item"><span><?php echo e(number_format($month['quantity'])); ?></span><div><i style="height: <?php echo e(max(5, round(($month['quantity'] / $trendPeak) * 100))); ?>%"></i></div><small dir="ltr"><?php echo e($month['label']); ?></small></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </article>
    </section>

    <section class="table-card record-list-card inventory-batches-profile">
        <div class="panel-head"><div><span class="panel-kicker">FEFO</span><h3>دفعات الصنف</h3></div><a href="<?php echo e(route('inventory-batches.index', ['inventory_id' => $inventory->id])); ?>" class="link-view">عرض كل الدفعات</a></div>
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table"><thead><tr><th>رقم الدفعة</th><th>المستلم</th><th>المتبقي</th><th>نسبة المتبقي</th><th>الصلاحية</th><th>الحالة</th><th>تفاصيل</th></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $batches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $batch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php ($remainingPercent = $batch->quantity_received > 0 ? round(($batch->quantity_remaining / $batch->quantity_received) * 100) : 0); ?>
                <tr><td data-label="رقم الدفعة" class="record-primary"><strong dir="ltr"><?php echo e($batch->batch_number ?: '#'.$batch->id); ?></strong></td><td data-label="المستلم"><?php echo e(number_format($batch->quantity_received)); ?></td><td data-label="المتبقي"><span class="quantity-badge"><?php echo e(number_format($batch->quantity_remaining)); ?></span></td><td data-label="نسبة المتبقي"><div class="batch-balance-progress"><span style="width: <?php echo e(min(100, $remainingPercent)); ?>%"></span></div><small><?php echo e($remainingPercent); ?>%</small></td><td data-label="الصلاحية" dir="ltr" class="<?php echo e($batch->isExpired() ? 'text-danger' : ''); ?>"><?php echo e($batch->expiry_date?->format('Y-m-d') ?? '—'); ?></td><td data-label="الحالة"><span class="status-badge batch-status--<?php echo e($batch->status); ?> <?php echo e($batch->isExpired() ? 'batch-status--expired' : ''); ?>"><?php echo e($batch->isExpired() ? 'منتهية' : $batch->statusLabel()); ?></span></td><td data-label="تفاصيل"><a href="<?php echo e(route('inventory-batches.show', $batch)); ?>" class="link-view">عرض</a></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr class="empty-row"><td colspan="7">لا توجد دفعات مسجلة لهذا الصنف.</td></tr><?php endif; ?>
        </tbody></table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>

    <section class="inventory-operations-grid">
        <article class="table-card record-list-card">
            <div class="panel-head"><h3>آخر التوزيعات</h3><a href="<?php echo e(route('distributions.index', ['search' => $inventory->item_name])); ?>" class="link-view">كل التوزيعات</a></div>
            <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><table class="table-cards record-table compact-record-table"><thead><tr><th>العائلة</th><th>الكمية</th><th>التاريخ</th><th>الحملة</th></tr></thead><tbody>
                <?php $__empty_1 = true; $__currentLoopData = $distributions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $distribution): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td data-label="العائلة" class="record-primary"><a href="<?php echo e(route('families.show', $distribution->family)); ?>"><strong><?php echo e($distribution->family->family_name); ?></strong></a></td><td data-label="الكمية"><span class="quantity-badge"><?php echo e(number_format($distribution->quantity_distributed)); ?></span></td><td data-label="التاريخ" dir="ltr"><?php echo e($distribution->distribution_date->format('Y-m-d')); ?></td><td data-label="الحملة"><?php echo e($distribution->campaign?->name ?? '—'); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr class="empty-row"><td colspan="4">لم يسجل توزيع لهذا الصنف بعد.</td></tr><?php endif; ?>
            </tbody></table><?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </article>

        <article class="table-card record-list-card">
            <div class="panel-head"><h3>مصادر التوريد</h3><span><?php echo e(number_format($receivedTotal)); ?> وحدة</span></div>
            <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><table class="table-cards record-table compact-record-table"><thead><tr><th>رقم التبرع</th><th>الجهة</th><th>الكمية</th><th>التاريخ</th></tr></thead><tbody>
                <?php $__empty_1 = true; $__currentLoopData = $donationItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td data-label="رقم التبرع" class="record-primary"><a href="<?php echo e(route('donations.show', $item->donation)); ?>"><strong dir="ltr"><?php echo e($item->donation->donation_number); ?></strong></a></td><td data-label="الجهة"><?php echo e($item->donation->organization?->name_ar ?? $item->donation->organization?->name_en ?? '—'); ?></td><td data-label="الكمية"><span class="quantity-badge"><?php echo e(number_format($item->quantity)); ?></span></td><td data-label="التاريخ" dir="ltr"><?php echo e($item->donation->donation_date->format('Y-m-d')); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr class="empty-row"><td colspan="4">لا توجد توريدات مرتبطة بهذا الصنف.</td></tr><?php endif; ?>
            </tbody></table><?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </article>
    </section>

    <section class="table-card record-list-card inventory-transfer-history">
        <div class="panel-head"><h3>النقل بين المخازن</h3><a href="<?php echo e(route('stock-transfers.index', ['search' => $inventory->item_name])); ?>" class="link-view">كل عمليات النقل</a></div>
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><table class="table-cards record-table"><thead><tr><th>رقم النقل</th><th>الاتجاه</th><th>المسار</th><th>الكمية</th><th>التاريخ</th><th>الحالة</th></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $transferItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php ($incoming = $item->destination_inventory_id === $inventory->id); ?>
                <tr><td data-label="رقم النقل" class="record-primary"><a href="<?php echo e(route('stock-transfers.show', $item->stockTransfer)); ?>"><strong dir="ltr"><?php echo e($item->stockTransfer->transfer_number); ?></strong></a></td><td data-label="الاتجاه"><span class="transfer-direction transfer-direction--<?php echo e($incoming ? 'in' : 'out'); ?>"><?php echo e($incoming ? 'وارد' : 'صادر'); ?></span></td><td data-label="المسار"><?php echo e($item->stockTransfer->sourceWarehouse->warehouse_name); ?> ← <?php echo e($item->stockTransfer->destinationWarehouse->warehouse_name); ?></td><td data-label="الكمية"><?php echo e(number_format($item->quantity)); ?></td><td data-label="التاريخ" dir="ltr"><?php echo e($item->stockTransfer->transfer_date->format('Y-m-d')); ?></td><td data-label="الحالة"><span class="status-badge transfer-status--<?php echo e($item->stockTransfer->status); ?>"><?php echo e($item->stockTransfer->statusLabel()); ?></span></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr class="empty-row"><td colspan="6">لا توجد عمليات نقل مرتبطة بهذا الصنف.</td></tr><?php endif; ?>
        </tbody></table><?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>

    <section class="inventory-movement-card">
        <div class="panel-head"><div><span class="panel-kicker">Audit trail</span><h3>سجل حركة الكمية</h3></div><span><?php echo e(number_format($movements->count())); ?> حركة حديثة</span></div>
        <div class="inventory-movement-list">
            <?php $__empty_1 = true; $__currentLoopData = $movements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $movement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="inventory-movement inventory-movement--<?php echo e($movement->quantity_change > 0 ? 'in' : ($movement->quantity_change < 0 ? 'out' : 'neutral')); ?>">
                    <span class="inventory-movement__marker"><?php echo e($movement->quantity_change > 0 ? '+' : ($movement->quantity_change < 0 ? '−' : '•')); ?></span>
                    <div><span><?php echo e($movement->typeLabel()); ?></span><h4><?php echo e($movement->note ?: 'حركة مخزون مسجلة'); ?></h4><small><?php echo e($movement->user?->name ?? 'النظام'); ?> — <i dir="ltr"><?php echo e($movement->created_at->format('Y-m-d H:i')); ?></i></small></div>
                    <div class="inventory-movement__numbers"><strong dir="ltr"><?php echo e($movement->quantity_change > 0 ? '+' : ''); ?><?php echo e(number_format($movement->quantity_change)); ?></strong><span>الرصيد بعد الحركة: <?php echo e(number_format($movement->balance_after)); ?></span></div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="alert-empty"><span>•</span><h2>لا توجد حركات مسجلة</h2><p>ستظهر هنا كل زيادة أو صرف أو نقل أو تسوية جرد.</p></div><?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views/inventories/show.blade.php ENDPATH**/ ?>