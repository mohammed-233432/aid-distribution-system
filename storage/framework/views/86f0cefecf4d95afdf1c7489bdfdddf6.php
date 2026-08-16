<?php $__env->startSection('title', 'تفاصيل دفعة المخزون'); ?>

<?php $__env->startSection('content'); ?>
    <header class="donation-hero batch-hero section-gap">
        <div><span class="donation-hero__eyebrow">دفعة مخزون — <?php echo e($batch->inventory->warehouse->warehouse_name); ?></span><h1 dir="ltr"><?php echo e($batch->batch_number ?: '#'.$batch->id); ?></h1><p><?php echo e($batch->inventory->item_name); ?></p></div>
        <div class="donation-hero__actions"><span class="status-badge batch-status--<?php echo e($batch->status); ?> <?php echo e($batch->isExpired() ? 'batch-status--expired' : ''); ?>"><?php echo e($batch->isExpired() ? 'منتهية الصلاحية' : $batch->statusLabel()); ?></span><a href="<?php echo e(route('inventory-batches.index', ['inventory_id' => $batch->inventory_id])); ?>" class="btn-secondary">كل دفعات الصنف</a></div>
    </header>

    <section class="stats-grid batch-stats" aria-label="ملخص الدفعة">
        <article class="stat-card"><span class="stat-card__icon">و</span><span class="stat-card__label">الكمية المستلمة</span><strong class="stat-card__value"><?php echo e(number_format($batch->quantity_received)); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ب</span><span class="stat-card__label">الكمية المتبقية</span><strong class="stat-card__value"><?php echo e(number_format($batch->quantity_remaining)); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ص</span><span class="stat-card__label">الكمية المصروفة</span><strong class="stat-card__value"><?php echo e(number_format(max(0, $batch->quantity_received - $batch->quantity_remaining))); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ت</span><span class="stat-card__label">تاريخ الانتهاء</span><strong class="stat-card__value donation-value" dir="ltr"><?php echo e($batch->expiry_date?->format('Y-m-d') ?? '—'); ?></strong></article>
    </section>

    <div class="detail-grid batch-detail-grid">
        <section class="table-card detail-card"><div class="panel-head"><h3>بيانات الدفعة</h3></div><dl>
            <div><dt>الصنف</dt><dd><?php echo e($batch->inventory->item_name); ?></dd></div>
            <div><dt>المخزن</dt><dd><?php echo e($batch->inventory->warehouse->warehouse_name); ?></dd></div>
            <div><dt>تاريخ الاستلام</dt><dd dir="ltr"><?php echo e($batch->received_at->format('Y-m-d H:i')); ?></dd></div>
            <div><dt>أدخلها</dt><dd><?php echo e($batch->createdBy?->name ?? 'النظام'); ?></dd></div>
            <div><dt>المصدر</dt><dd>
                <?php if($batch->source instanceof \App\Models\Donation): ?>
                    <a href="<?php echo e(route('donations.show', $batch->source)); ?>" class="link-view">تبرع <?php echo e($batch->source->donation_number); ?></a>
                <?php elseif($batch->source instanceof \App\Models\Inventory): ?>
                    تعديل أو رصيد يدوي
                <?php else: ?>
                    رصيد سابق للنظام
                <?php endif; ?>
            </dd></div>
        </dl></section>
        <section class="table-card detail-card"><div class="panel-head"><h3>ملاحظات الدفعة</h3></div><p class="organization-notes"><?php echo e($batch->notes ?: 'لا توجد ملاحظات مسجلة.'); ?></p><div class="batch-fefo-note"><strong>أولوية الصرف FEFO</strong><span>يصرف النظام الدفعات الأقرب انتهاءً أولاً، ثم الدفعات التي لا تحمل تاريخ صلاحية.</span></div></section>
    </div>

    <section class="table-card record-list-card batch-allocations-card">
        <div class="panel-head"><h3>التوزيعات التي استهلكت من الدفعة</h3></div>
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table"><thead><tr><th>العائلة</th><th>الكمية</th><th>تاريخ التوزيع</th><th>الموزع</th><th>السند</th></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $batch->allocations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $allocation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php if($allocation->distribution): ?>
                    <tr><td data-label="العائلة" class="record-primary"><strong><?php echo e($allocation->distribution->family->family_name); ?></strong></td><td data-label="الكمية"><span class="quantity-badge"><?php echo e(number_format($allocation->quantity)); ?> وحدة</span></td><td data-label="تاريخ التوزيع" dir="ltr"><?php echo e($allocation->distribution->distribution_date->format('Y-m-d')); ?></td><td data-label="الموزع"><?php echo e($allocation->distribution->user?->name ?? '—'); ?></td><td data-label="السند"><a href="<?php echo e(route('distributions.receipt', $allocation->distribution)); ?>" class="link-view" target="_blank" rel="noopener">عرض السند</a></td></tr>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr class="empty-row"><td colspan="5">لم يُصرف من هذه الدفعة بعد.</td></tr><?php endif; ?>
        </tbody></table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\inventory-batches\show.blade.php ENDPATH**/ ?>