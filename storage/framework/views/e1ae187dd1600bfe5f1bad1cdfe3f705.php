<?php $__env->startSection('title', 'جرد المخزون'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-toolbar">
        <div><strong>جلسات الجرد الفعلي</strong><p>مقارنة الرصيد المسجل بالكميات الموجودة فعلياً واعتماد التسويات بأمان.</p></div>
        <?php if(auth()->user()->hasPermission('stock_counts.create')): ?><a href="<?php echo e(route('stock-counts.create')); ?>" class="btn-primary">+ جرد جديد</a><?php endif; ?>
    </div>

    <section class="stats-grid stock-count-stats" aria-label="ملخص جلسات الجرد">
        <article class="stat-card"><span class="stat-card__icon">ج</span><span class="stat-card__label">إجمالي الجلسات</span><strong class="stat-card__value"><?php echo e(number_format($stats['total'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">م</span><span class="stat-card__label">مسودات</span><strong class="stat-card__value"><?php echo e(number_format($stats['draft'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ر</span><span class="stat-card__label">بانتظار الاعتماد</span><strong class="stat-card__value"><?php echo e(number_format($stats['submitted'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">✓</span><span class="stat-card__label">تم اعتمادها</span><strong class="stat-card__value"><?php echo e(number_format($stats['approved'])); ?></strong></article>
    </section>

    <form method="GET" class="search-row stock-count-filters">
        <div class="search-field"><label for="countSearch">بحث</label><input id="countSearch" name="search" value="<?php echo e(request('search')); ?>" placeholder="رقم الجرد أو اسم المخزن"></div>
        <div class="search-field"><label for="countWarehouse">المخزن</label><select id="countWarehouse" name="warehouse_id"><option value="">كل المخازن</option><?php $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warehouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($warehouse->id); ?>" <?php if((int) request('warehouse_id') === $warehouse->id): echo 'selected'; endif; ?>><?php echo e($warehouse->warehouse_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="search-field"><label for="countStatus">الحالة</label><select id="countStatus" name="status"><option value="">كل الحالات</option><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(request('status') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <button type="submit" class="btn-primary">تصفية</button>
        <a href="<?php echo e(route('stock-counts.index')); ?>" class="btn-secondary">إعادة ضبط</a>
    </form>

    <section class="table-card record-list-card stock-count-list-card">
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table">
            <thead><tr><th>رقم الجرد</th><th>المخزن</th><th>تاريخ الجرد</th><th>الأصناف</th><th>الفروقات</th><th>الحالة</th><th>المنشئ</th><th>إجراءات</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $counts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td data-label="رقم الجرد" class="record-primary"><a href="<?php echo e(route('stock-counts.show', $count)); ?>"><strong dir="ltr"><?php echo e($count->count_number); ?></strong></a></td>
                        <td data-label="المخزن"><?php echo e($count->warehouse->warehouse_name); ?></td>
                        <td data-label="تاريخ الجرد" dir="ltr"><?php echo e($count->counted_at->format('Y-m-d')); ?></td>
                        <td data-label="الأصناف"><?php echo e(number_format($count->items_count)); ?> صنف</td>
                        <td data-label="الفروقات"><span class="quantity-badge <?php echo e($count->differences_count > 0 ? 'quantity-badge--low' : ''); ?>"><?php echo e(number_format($count->differences_count)); ?></span></td>
                        <td data-label="الحالة"><span class="status-badge stock-count-status--<?php echo e($count->status); ?>"><?php echo e($count->statusLabel()); ?></span></td>
                        <td data-label="المنشئ"><?php echo e($count->creator?->name ?? 'النظام'); ?></td>
                        <td data-label="إجراءات" class="actions-cell"><a href="<?php echo e(route('stock-counts.show', $count)); ?>" class="link-action link-view">عرض</a><?php if($count->isDraft() && auth()->user()->hasPermission('stock_counts.update') && (auth()->user()->hasPermission('stock_counts.approve') || $count->created_by === auth()->id())): ?><a href="<?php echo e(route('stock-counts.edit', $count)); ?>" class="link-action link-edit">إكمال</a><?php endif; ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr class="empty-row"><td colspan="8">لا توجد جلسات جرد مطابقة.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($counts->hasPages()): ?><div class="table-pager"><?php echo e($counts->links()); ?></div><?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\stock-counts\index.blade.php ENDPATH**/ ?>