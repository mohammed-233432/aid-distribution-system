<?php $__env->startSection('title', 'سجل النشاط'); ?>

<?php $__env->startSection('content'); ?>
    <header class="activity-hero section-gap">
        <div class="activity-hero__copy">
            <span class="activity-hero__eyebrow">المراقبة والتدقيق</span>
            <h1 class="page-title">سجل النشاط</h1>
            <p class="page-subtitle">متابعة حركات المخزون والعمليات الإدارية.</p>
        </div>
        <span class="activity-hero__mark" aria-hidden="true">س</span>
    </header>

    <form method="GET" class="form-actions activity-filters section-gap">
        <div class="search-field"><label for="from">من</label><input id="from" type="date" name="from" lang="en-CA" dir="ltr" value="<?php echo e(request('from') ?: now()->startOfMonth()->format('Y-m-d')); ?>"></div>
        <div class="search-field"><label for="to">إلى</label><input id="to" type="date" name="to" lang="en-CA" dir="ltr" value="<?php echo e(request('to') ?: now()->format('Y-m-d')); ?>"></div>
        <button class="btn-primary">تطبيق</button>
        <a href="<?php echo e(route('activity.index')); ?>" class="btn-secondary">إعادة ضبط</a>
    </form>

    <section class="table-card record-list-card activity-list-card section-gap">
        <div class="panel-head"><h3>حركات المخزون</h3></div>
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table activity-table activity-movements-table">
            <thead><tr><th>التاريخ</th><th>الصنف</th><th>الحركة</th><th>الكمية</th><th>المستخدم</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $movements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td data-label="التاريخ">
                            <time class="activity-time" datetime="<?php echo e($row->created_at->toIso8601String()); ?>">
                                <strong><?php echo e($row->created_at->format('Y-m-d')); ?></strong>
                                <small><?php echo e($row->created_at->format('H:i')); ?></small>
                            </time>
                        </td>
                        <td data-label="الصنف" class="record-primary"><strong><?php echo e($row->inventory->item_name ?? 'صنف محذوف'); ?></strong></td>
                        <td data-label="الحركة"><?php echo e($row->typeLabel()); ?></td>
                        <td data-label="الكمية">
                            <span class="activity-change <?php echo e($row->quantity_change < 0 ? 'activity-change--negative' : 'activity-change--positive'); ?>"><?php echo e($row->quantity_change > 0 ? '+' : ''); ?><?php echo e($row->quantity_change); ?></span>
                            <small class="activity-cell-note">الرصيد <?php echo e($row->balance_after); ?></small>
                        </td>
                        <td data-label="المستخدم"><?php echo e($row->user->name ?? 'النظام'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr class="empty-row"><td colspan="5">لا توجد حركات بعد.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($movements->hasPages()): ?><div class="table-pager"><?php echo e($movements->links()); ?></div><?php endif; ?>
    </section>

    <section class="table-card record-list-card activity-list-card">
        <div class="panel-head"><h3>سجل التدقيق</h3></div>
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table activity-table activity-audit-table">
            <thead><tr><th>الوقت</th><th>العملية</th><th>المستخدم</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $audits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td data-label="الوقت">
                            <time class="activity-time" datetime="<?php echo e($row->created_at->toIso8601String()); ?>">
                                <strong><?php echo e($row->created_at->format('Y-m-d')); ?></strong>
                                <small><?php echo e($row->created_at->format('H:i')); ?></small>
                            </time>
                        </td>
                        <td data-label="العملية" class="record-primary"><strong><?php echo e(str_replace('.', ' · ', $row->event)); ?></strong></td>
                        <td data-label="المستخدم">
                            <span><?php echo e($row->user->name ?? 'النظام'); ?></span>
                            <?php if($row->ip_address): ?><small class="activity-cell-note" dir="ltr"><?php echo e($row->ip_address); ?></small><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr class="empty-row"><td colspan="3">لا يوجد سجل تدقيق بعد.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($audits->hasPages()): ?><div class="table-pager"><?php echo e($audits->links()); ?></div><?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\activity\index.blade.php ENDPATH**/ ?>