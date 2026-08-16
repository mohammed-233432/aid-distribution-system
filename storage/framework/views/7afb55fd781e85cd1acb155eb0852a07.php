<?php $__env->startSection('title', $stockCount->count_number); ?>

<?php $__env->startSection('content'); ?>
    <header class="stock-count-hero section-gap">
        <div><span class="stock-count-hero__eyebrow"><?php echo e($stockCount->warehouse->warehouse_name); ?></span><h1>جلسة جرد المخزون</h1><p dir="ltr"><?php echo e($stockCount->count_number); ?></p></div>
        <div class="stock-count-hero__actions">
            <span class="status-badge stock-count-status--<?php echo e($stockCount->status); ?>"><?php echo e($stockCount->statusLabel()); ?></span>
            <?php if($stockCount->isDraft() && auth()->user()->hasPermission('stock_counts.update') && (auth()->user()->hasPermission('stock_counts.approve') || $stockCount->created_by === auth()->id())): ?><a href="<?php echo e(route('stock-counts.edit', $stockCount)); ?>" class="btn-secondary">إدخال الجرد</a><?php endif; ?>
        </div>
    </header>

    <section class="stats-grid stock-count-summary" aria-label="ملخص الجرد">
        <article class="stat-card"><span class="stat-card__icon">ص</span><span class="stat-card__label">الأصناف</span><strong class="stat-card__value"><?php echo e(number_format($summary['items_count'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ن</span><span class="stat-card__label">رصيد النظام</span><strong class="stat-card__value"><?php echo e(number_format($summary['system_total'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ف</span><span class="stat-card__label">فروقات الأصناف</span><strong class="stat-card__value"><?php echo e(number_format($summary['differences_count'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">±</span><span class="stat-card__label">صافي الفرق</span><strong class="stat-card__value <?php echo e($summary['net_difference'] < 0 ? 'stock-count-negative' : ''); ?>"><?php echo e($summary['net_difference'] > 0 ? '+' : ''); ?><?php echo e(number_format($summary['net_difference'])); ?></strong></article>
    </section>

    <div class="detail-grid stock-count-detail-grid">
        <section class="table-card detail-card">
            <div class="panel-head"><h3>بيانات الجلسة</h3></div>
            <dl>
                <div><dt>المخزن</dt><dd><?php echo e($stockCount->warehouse->warehouse_name); ?></dd></div>
                <div><dt>تاريخ الجرد</dt><dd dir="ltr"><?php echo e($stockCount->counted_at->format('Y-m-d')); ?></dd></div>
                <div><dt>أنشأها</dt><dd><?php echo e($stockCount->creator?->name ?? 'النظام'); ?></dd></div>
                <div><dt>أرسلها</dt><dd><?php echo e($stockCount->submitter?->name ?? '—'); ?></dd></div>
                <div><dt>راجعها</dt><dd><?php echo e($stockCount->reviewer?->name ?? '—'); ?></dd></div>
                <div><dt>وقت المراجعة</dt><dd dir="ltr"><?php echo e($stockCount->reviewed_at?->format('Y-m-d H:i') ?? '—'); ?></dd></div>
            </dl>
        </section>
        <section class="table-card detail-card">
            <div class="panel-head"><h3>الملاحظات</h3></div>
            <div class="stock-count-notes"><span>ملاحظات الجرد</span><p><?php echo e($stockCount->notes ?: 'لا توجد ملاحظات.'); ?></p></div>
            <?php if($stockCount->review_notes): ?><div class="stock-count-notes stock-count-review-notes"><span>ملاحظات المراجعة</span><p><?php echo e($stockCount->review_notes); ?></p></div><?php endif; ?>
        </section>
    </div>

    <section class="table-card record-list-card stock-count-items-card">
        <div class="panel-head"><h3>نتيجة الأصناف</h3><span><?php echo e($summary['counted_items']); ?> من <?php echo e($summary['items_count']); ?> تم عدّها</span></div>
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table">
            <thead><tr><th>الصنف</th><th>رصيد النظام</th><th>الكمية الفعلية</th><th>الفرق</th><th>السبب</th></tr></thead>
            <tbody>
                <?php $__currentLoopData = $stockCount->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td data-label="الصنف" class="record-primary"><strong><?php echo e($item->item_name); ?></strong></td>
                        <td data-label="رصيد النظام"><?php echo e(number_format($item->system_quantity)); ?></td>
                        <td data-label="الكمية الفعلية"><?php echo e($item->actual_quantity === null ? '—' : number_format($item->actual_quantity)); ?></td>
                        <td data-label="الفرق"><span class="stock-count-difference <?php echo e($item->difference < 0 ? 'is-negative' : ($item->difference > 0 ? 'is-positive' : '')); ?>"><?php echo e($item->difference === null ? '—' : ($item->difference > 0 ? '+' : '').number_format($item->difference)); ?></span></td>
                        <td data-label="السبب"><?php echo e($item->reason ?: '—'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>

    <?php if($stockCount->isSubmitted() && auth()->user()->canApproveStockCounts()): ?>
        <section class="stock-count-review-card">
            <div class="stock-count-review-card__copy"><span>قرار المدير</span><h2>راجع الفروقات قبل اعتماد التسوية</h2><p>الاعتماد يحدّث المخزون ودفعاته ويسجل حركة لكل صنف مختلف. الرفض لا يغير أي كمية.</p></div>
            <div class="stock-count-review-actions">
                <form action="<?php echo e(route('stock-counts.approve', $stockCount)); ?>" method="POST" data-confirm="اعتماد الجرد وتحديث أرصدة المخزون؟"><?php echo csrf_field(); ?><label for="approveNotes">ملاحظة الاعتماد</label><textarea id="approveNotes" name="review_notes" rows="2"></textarea><button type="submit" class="btn-primary">اعتماد وتنفيذ التسوية</button></form>
                <form action="<?php echo e(route('stock-counts.reject', $stockCount)); ?>" method="POST" data-confirm="رفض جلسة الجرد دون تعديل المخزون؟"><?php echo csrf_field(); ?><label for="rejectNotes">سبب الرفض *</label><textarea id="rejectNotes" name="review_notes" rows="2" required></textarea><button type="submit" class="btn-danger">رفض الجرد</button></form>
            </div>
        </section>
    <?php endif; ?>

    <?php if($stockCount->isDraft() && auth()->user()->hasPermission('stock_counts.delete')): ?>
        <form action="<?php echo e(route('stock-counts.destroy', $stockCount)); ?>" method="POST" class="stock-count-delete-form" data-confirm="حذف مسودة الجرد نهائياً؟"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button type="submit" class="btn-danger">حذف المسودة</button></form>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views/stock-counts/show.blade.php ENDPATH**/ ?>