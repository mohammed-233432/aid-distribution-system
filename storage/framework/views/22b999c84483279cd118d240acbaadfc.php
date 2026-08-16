<?php $__env->startSection('title', 'التقارير'); ?>

<?php $__env->startSection('content'); ?>
    <div class="detail-grid reports-export-grid section-gap">
        <div class="table-card detail-card report-export-card report-stock-card">
            <h3>تقرير المخزون</h3>
            <p class="card-intro">تقرير مخزون منخفض وأصناف قريبة من الانتهاء.</p>
            <?php if(auth()->user()->hasPermission('reports.export')): ?>
            <div class="report-actions report-stock-actions">
                <a href="<?php echo e(route('reports.low-stock.pdf')); ?>" class="btn-primary btn-danger btn-export btn-export--pdf" data-export-link data-tooltip="تنزيل التقرير بصيغة PDF">
                    <?php echo $__env->make('partials.icon', ['name' => 'pdf'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    تحميل PDF
                </a>
                <a href="<?php echo e(route('reports.low-stock.xlsx')); ?>" class="btn-secondary btn-export btn-export--excel" data-export-link data-tooltip="تنزيل ملف قابل للتحرير في Excel">
                    <?php echo $__env->make('partials.icon', ['name' => 'excel'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    تصدير Excel
                </a>
            </div>
            <?php else: ?>
                <p class="hint-text">لديك صلاحية العرض فقط دون تنزيل الملفات.</p>
            <?php endif; ?>
        </div>

        <div class="table-card detail-card report-export-card report-distributions-card">
            <h3>تقرير التوزيعات</h3>
            <form method="GET" class="report-period-form section-compact">
                <div class="search-field">
                    <label for="from">من</label>
                    <input id="from" type="date" name="from" lang="en-CA" dir="ltr" value="<?php echo e($from ?: now()->startOfMonth()->format('Y-m-d')); ?>">
                </div>
                <div class="search-field">
                    <label for="to">إلى</label>
                    <input id="to" type="date" name="to" lang="en-CA" dir="ltr" value="<?php echo e($to ?: now()->format('Y-m-d')); ?>">
                </div>
                <button type="submit" class="btn-secondary"><?php echo $__env->make('partials.icon', ['name' => 'search'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> عرض</button>
            </form>
            <div class="report-actions report-distribution-actions">
            <?php if(auth()->user()->hasPermission('reports.export')): ?>
                <a href="<?php echo e(route('reports.distributions.pdf', ['from' => $from, 'to' => $to])); ?>" class="btn-primary btn-danger btn-export btn-export--pdf" data-export-link data-tooltip="تقرير جاهز للطباعة">
                    <?php echo $__env->make('partials.icon', ['name' => 'pdf'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    تحميل PDF
                </a>
                <a href="<?php echo e(route('reports.distributions.csv', ['from' => $from, 'to' => $to])); ?>" class="btn-secondary btn-export btn-export--csv" data-export-link data-tooltip="ملف بيانات CSV خفيف">
                    <?php echo $__env->make('partials.icon', ['name' => 'csv'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    تصدير CSV
                </a>
                <a href="<?php echo e(route('reports.distributions.xlsx', ['from' => $from, 'to' => $to])); ?>" class="btn-secondary btn-export btn-export--excel" data-export-link data-tooltip="تنزيل ملف Excel منسق">
                    <?php echo $__env->make('partials.icon', ['name' => 'excel'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    تصدير Excel
                </a>
            <?php endif; ?>
            <?php if(auth()->user()->hasPermission('distributions.view')): ?>
                <a href="<?php echo e(route('distributions.index', ['from' => $from, 'to' => $to])); ?>" class="btn-secondary btn-export btn-export--filter" data-tooltip="فتح جميع خيارات تصفية التوزيعات">
                    <?php echo $__env->make('partials.icon', ['name' => 'filter'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    الفلاتر المتقدمة
                </a>
            <?php endif; ?>
            </div>
            <p class="hint-text report-period-summary">
                الفترة: <?php echo e($from); ?> → <?php echo e($to); ?> —
                <strong><?php echo e($summary['count']); ?></strong> توزيع،
                <strong><?php echo e($summary['total_qty']); ?></strong> وحدة
            </p>
        </div>
    </div>

    <div class="table-card record-list-card reports-list-card mobile-limit-5">
        <div class="panel-head"><h3>معاينة التوزيعات</h3></div>
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table">
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>العائلة</th>
                    <th>الصنف</th>
                    <th>الكمية</th>
                    <th>المسجّل</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $distributions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td data-label="التاريخ"><?php echo e($d->distribution_date->format('Y-m-d')); ?></td>
                        <td data-label="العائلة" class="record-primary"><strong><?php echo e($d->family->family_name); ?></strong></td>
                        <td data-label="الصنف"><?php echo e($d->item->item_name); ?></td>
                        <td data-label="الكمية"><?php echo e($d->quantity_distributed); ?></td>
                        <td data-label="المسجّل"><?php echo e($d->user->name ?? '—'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr class="empty-row">
                        <td colspan="5">لا توجد بيانات في هذه الفترة.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($distributions->hasPages()): ?>
            <div class="table-pager"><?php echo e($distributions->links()); ?></div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\reports\index.blade.php ENDPATH**/ ?>