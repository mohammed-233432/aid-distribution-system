<?php $__env->startSection('title', 'تفاصيل التبرع'); ?>

<?php $__env->startSection('content'); ?>
    <header class="donation-hero section-gap">
        <div>
            <span class="donation-hero__eyebrow"><?php echo e($donation->typeLabel()); ?></span>
            <h1 dir="ltr"><?php echo e($donation->donation_number); ?></h1>
            <p>مقدم من <?php if($donation->organization->trashed()): ?><span><?php echo e($donation->organization->name_ar); ?> — مؤرشفة</span><?php else: ?><a href="<?php echo e(route('organizations.show', $donation->organization)); ?>"><?php echo e($donation->organization->name_ar); ?></a><?php endif; ?></p>
        </div>
        <div class="donation-hero__actions">
            <span class="status-badge donation-status--<?php echo e($donation->status); ?>"><?php echo e($donation->statusLabel()); ?></span>
            <?php if($donation->isDraft()): ?>
                <?php if(auth()->user()->hasPermission('donations.update')): ?><a href="<?php echo e(route('donations.edit', $donation)); ?>" class="btn-secondary">تعديل المسودة</a><?php endif; ?>
                <?php if(auth()->user()->hasPermission('donations.receive')): ?><form action="<?php echo e(route('donations.receive', $donation)); ?>" method="POST" data-confirm="اعتماد استلام التبرع وإضافة جميع الكميات إلى المخزون؟ لا يمكن تعديل العملية بعد ذلك."><?php echo csrf_field(); ?><button type="submit" class="btn-primary">اعتماد الاستلام</button></form><?php endif; ?>
            <?php endif; ?>
        </div>
    </header>

    <section class="stats-grid donation-stats" aria-label="ملخص التبرع">
        <article class="stat-card"><span class="stat-card__icon">ص</span><span class="stat-card__label">عدد الأصناف</span><strong class="stat-card__value"><?php echo e(number_format($donation->items->count())); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ك</span><span class="stat-card__label">إجمالي الوحدات</span><strong class="stat-card__value"><?php echo e(number_format($donation->items->sum('quantity'))); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ق</span><span class="stat-card__label">القيمة التقديرية</span><strong class="stat-card__value donation-value"><?php echo e($donation->estimated_value !== null ? number_format((float) $donation->estimated_value, 2).' '.$donation->currency : '—'); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ت</span><span class="stat-card__label">تاريخ التبرع</span><strong class="stat-card__value donation-value" dir="ltr"><?php echo e($donation->donation_date->format('Y-m-d')); ?></strong></article>
    </section>

    <div class="detail-grid donation-detail-grid">
        <section class="table-card detail-card"><div class="panel-head"><h3>بيانات التبرع</h3></div><dl>
            <div><dt>الجهة</dt><dd><?php if($donation->organization->trashed()): ?><?php echo e($donation->organization->name_ar); ?> — مؤرشفة<?php else: ?><a href="<?php echo e(route('organizations.show', $donation->organization)); ?>" class="link-view"><?php echo e($donation->organization->name_ar); ?></a><?php endif; ?></dd></div>
            <div><dt>الحملة</dt><dd><?php if($donation->campaign && !$donation->campaign->trashed()): ?><a href="<?php echo e(route('campaigns.show', $donation->campaign)); ?>" class="link-view"><?php echo e($donation->campaign->name); ?></a><?php else: ?><?php echo e($donation->campaign?->name ?? 'تبرع عام'); ?><?php endif; ?></dd></div>
            <div><dt>النوع</dt><dd><?php echo e($donation->typeLabel()); ?></dd></div>
            <div><dt>مخزن الاستلام</dt><dd><?php echo e($donation->warehouse?->warehouse_name ?? 'لا ينطبق'); ?></dd></div>
            <div><dt>أنشأها</dt><dd><?php echo e($donation->createdBy?->name ?? 'النظام'); ?></dd></div>
            <div><dt>اعتمدها</dt><dd><?php echo e($donation->receivedBy?->name ?? 'لم تعتمد بعد'); ?></dd></div>
            <div><dt>وقت الاعتماد</dt><dd dir="ltr"><?php echo e($donation->received_at?->format('Y-m-d H:i') ?? '—'); ?></dd></div>
        </dl></section>
        <section class="table-card detail-card"><div class="panel-head"><h3>الملاحظات</h3></div><p class="organization-notes"><?php echo e($donation->notes ?: 'لا توجد ملاحظات مسجلة.'); ?></p>
            <?php if($donation->isDraft()): ?><div class="donation-review-note"><strong>مسودة بانتظار الاعتماد</strong><span>لم تتغير كميات المخزون بعد. راجع الأصناف ثم اعتمد الاستلام.</span></div><?php else: ?><div class="donation-review-note donation-review-note--received"><strong>تم تحديث المخزون</strong><span>أضيفت الكميات وسُجلت حركة مستقلة لكل صنف.</span></div><?php endif; ?>
        </section>
    </div>

    <?php if($donation->donation_type === 'in_kind'): ?>
        <section class="table-card record-list-card donation-items-card">
            <div class="panel-head"><h3>أصناف التبرع</h3></div>
            <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <table class="table-cards record-table"><thead><tr><th>الصنف</th><th>الكمية</th><th>قيمة الوحدة</th><th>رقم الدفعة</th><th>الانتهاء</th><th>ملاحظة</th></tr></thead><tbody>
                <?php $__empty_1 = true; $__currentLoopData = $donation->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr><td data-label="الصنف" class="record-primary"><strong><?php echo e($item->item_name); ?></strong></td><td data-label="الكمية"><span class="quantity-badge"><?php echo e(number_format($item->quantity)); ?> وحدة</span></td><td data-label="قيمة الوحدة"><?php echo e($item->unit_value !== null ? number_format((float) $item->unit_value, 2).' '.$donation->currency : '—'); ?></td><td data-label="رقم الدفعة" dir="ltr"><?php if($item->inventoryBatch): ?><a href="<?php echo e(route('inventory-batches.show', $item->inventoryBatch)); ?>" class="link-view"><?php echo e($item->inventoryBatch->batch_number); ?></a><?php else: ?><?php echo e($item->batch_number ?? '—'); ?><?php endif; ?></td><td data-label="الانتهاء" dir="ltr"><?php echo e($item->expiry_date?->format('Y-m-d') ?? '—'); ?></td><td data-label="ملاحظة"><?php echo e($item->notes ?? '—'); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr class="empty-row"><td colspan="6">لا توجد أصناف في هذه المسودة.</td></tr><?php endif; ?>
            </tbody></table>
            <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </section>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\donations\show.blade.php ENDPATH**/ ?>