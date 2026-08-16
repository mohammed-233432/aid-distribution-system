<?php $__env->startSection('title', $stockTransfer->transfer_number); ?>

<?php $__env->startSection('content'); ?>
    <header class="transfer-hero section-gap">
        <div><span class="transfer-hero__eyebrow" dir="ltr"><?php echo e($stockTransfer->transfer_number); ?></span><h1>نقل مخزون بين المخازن</h1><div class="transfer-hero__route"><strong><?php echo e($stockTransfer->sourceWarehouse->warehouse_name); ?></strong><span>←</span><strong><?php echo e($stockTransfer->destinationWarehouse->warehouse_name); ?></strong></div></div>
        <div class="transfer-hero__actions"><span class="status-badge transfer-status--<?php echo e($stockTransfer->status); ?>"><?php echo e($stockTransfer->statusLabel()); ?></span><?php if($stockTransfer->isDraft() && auth()->user()->hasPermission('stock_transfers.update') && (auth()->user()->hasPermission('stock_transfers.cancel') || $stockTransfer->created_by === auth()->id())): ?><a href="<?php echo e(route('stock-transfers.edit', $stockTransfer)); ?>" class="btn-secondary">تعديل المسودة</a><?php endif; ?></div>
    </header>

    <section class="transfer-timeline" aria-label="مراحل النقل">
        <div class="is-complete"><span>1</span><strong>إنشاء الطلب</strong><small><?php echo e($stockTransfer->created_at->format('Y-m-d H:i')); ?></small></div>
        <div class="<?php echo e($stockTransfer->dispatched_at ? 'is-complete' : ''); ?>"><span>2</span><strong>إخراج الشحنة</strong><small><?php echo e($stockTransfer->dispatched_at?->format('Y-m-d H:i') ?? 'بانتظار الإرسال'); ?></small></div>
        <div class="<?php echo e($stockTransfer->received_at ? 'is-complete' : ''); ?>"><span>3</span><strong>تأكيد الاستلام</strong><small><?php echo e($stockTransfer->received_at?->format('Y-m-d H:i') ?? 'بانتظار الوصول'); ?></small></div>
    </section>

    <section class="stats-grid transfer-summary">
        <article class="stat-card"><span class="stat-card__icon">ص</span><span class="stat-card__label">الأصناف</span><strong class="stat-card__value"><?php echo e(number_format($stockTransfer->items->count())); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">و</span><span class="stat-card__label">إجمالي الوحدات</span><strong class="stat-card__value"><?php echo e(number_format($unitsTotal)); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">د</span><span class="stat-card__label">الدفعات المنقولة</span><strong class="stat-card__value"><?php echo e(number_format($batchesTotal)); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ح</span><span class="stat-card__label">الحالة</span><strong class="stat-card__value transfer-stat-text"><?php echo e($stockTransfer->statusLabel()); ?></strong></article>
    </section>

    <div class="detail-grid transfer-detail-grid">
        <section class="table-card detail-card"><div class="panel-head"><h3>بيانات النقل</h3></div><dl>
            <div><dt>تاريخ النقل</dt><dd dir="ltr"><?php echo e($stockTransfer->transfer_date->format('Y-m-d')); ?></dd></div><div><dt>الوصول المتوقع</dt><dd dir="ltr"><?php echo e($stockTransfer->expected_arrival_date?->format('Y-m-d') ?? '—'); ?></dd></div><div><dt>أنشأها</dt><dd><?php echo e($stockTransfer->creator?->name ?? 'النظام'); ?></dd></div><div><dt>أرسلها</dt><dd><?php echo e($stockTransfer->dispatcher?->name ?? '—'); ?></dd></div><div><dt>استلمها</dt><dd><?php echo e($stockTransfer->receiver?->name ?? '—'); ?></dd></div><div><dt>ألغيت بواسطة</dt><dd><?php echo e($stockTransfer->canceller?->name ?? '—'); ?></dd></div>
        </dl></section>
        <section class="table-card detail-card"><div class="panel-head"><h3>الملاحظات</h3></div><div class="stock-count-notes"><span>ملاحظات الإرسال</span><p><?php echo e($stockTransfer->notes ?: 'لا توجد ملاحظات.'); ?></p></div><?php if($stockTransfer->receipt_notes): ?><div class="stock-count-notes"><span>ملاحظات الاستلام</span><p><?php echo e($stockTransfer->receipt_notes); ?></p></div><?php endif; ?> <?php if($stockTransfer->cancellation_reason): ?><div class="stock-count-notes stock-count-review-notes"><span>سبب الإلغاء</span><p><?php echo e($stockTransfer->cancellation_reason); ?></p></div><?php endif; ?></section>
    </div>

    <section class="table-card record-list-card transfer-items-card"><div class="panel-head"><h3>أصناف الشحنة</h3><span><?php echo e(number_format($unitsTotal)); ?> وحدة</span></div><?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><table class="table-cards record-table"><thead><tr><th>الصنف</th><th>الكمية</th><th>دفعات المصدر</th><th>الصنف في الوجهة</th></tr></thead><tbody>
        <?php $__currentLoopData = $stockTransfer->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td data-label="الصنف" class="record-primary"><strong><?php echo e($item->item_name); ?></strong></td><td data-label="الكمية"><span class="quantity-badge"><?php echo e(number_format($item->quantity)); ?> وحدة</span></td><td data-label="دفعات المصدر"><?php echo e(number_format($item->batchAllocations->count())); ?></td><td data-label="الصنف في الوجهة"><?php echo e($item->destinationInventory?->item_name ?? ($stockTransfer->isReceived() ? '—' : 'يُنشأ أو يُربط عند الاستلام')); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody></table><?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></section>

    <?php if($stockTransfer->isDraft() && auth()->user()->hasPermission('stock_transfers.dispatch')): ?>
        <section class="transfer-action-card"><div><span>الخطوة التالية</span><h2>تأكيد خروج الشحنة</h2><p>سيخصم النظام الكميات من المصدر ويحفظ الدفعات المرسلة. تأكد من البنود قبل المتابعة.</p></div><form action="<?php echo e(route('stock-transfers.dispatch', $stockTransfer)); ?>" method="POST" data-confirm="تأكيد إخراج الشحنة وخصم الكميات من المخزن المصدر؟"><?php echo csrf_field(); ?><button type="submit" class="btn-primary">تأكيد الإرسال</button></form></section>
    <?php elseif($stockTransfer->isInTransit() && auth()->user()->hasPermission('stock_transfers.receive')): ?>
        <section class="transfer-action-card"><div><span>الشحنة قيد النقل</span><h2>تأكيد وصولها إلى <?php echo e($stockTransfer->destinationWarehouse->warehouse_name); ?></h2><p>عند الاستلام ستضاف الكميات والدفعات إلى المخزن الوجهة تلقائياً.</p></div><form action="<?php echo e(route('stock-transfers.receive', $stockTransfer)); ?>" method="POST" class="transfer-receive-form" data-confirm="تأكيد استلام كامل الشحنة وإضافتها إلى المخزن الوجهة؟"><?php echo csrf_field(); ?><label for="receipt_notes">ملاحظات الاستلام</label><textarea id="receipt_notes" name="receipt_notes" rows="2"></textarea><button type="submit" class="btn-primary">تأكيد الاستلام</button></form></section>
    <?php endif; ?>

    <?php if(in_array($stockTransfer->status, ['draft', 'in_transit'], true) && auth()->user()->hasPermission('stock_transfers.cancel')): ?>
        <section class="transfer-cancel-card"><div><strong>إلغاء عملية النقل</strong><p><?php echo e($stockTransfer->isInTransit() ? 'ستعاد الكميات والدفعات إلى المخزن المصدر.' : 'لن تتغير أي كمية لأن النقل ما زال مسودة.'); ?></p></div><form action="<?php echo e(route('stock-transfers.cancel', $stockTransfer)); ?>" method="POST" data-confirm="إلغاء عملية النقل؟"><?php echo csrf_field(); ?><input name="cancellation_reason" required maxlength="2000" placeholder="اكتب سبب الإلغاء"><button type="submit" class="btn-danger">إلغاء النقل</button></form></section>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\stock-transfers\show.blade.php ENDPATH**/ ?>