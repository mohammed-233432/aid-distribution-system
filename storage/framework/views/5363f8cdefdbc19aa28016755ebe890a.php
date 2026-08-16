<?php $__env->startSection('title', $campaign->name); ?>

<?php $__env->startSection('content'); ?>
    <header class="campaign-hero section-gap">
        <div class="campaign-hero__content">
            <span class="campaign-hero__eyebrow" dir="ltr"><?php echo e($campaign->code); ?></span>
            <h1><?php echo e($campaign->name); ?></h1>
            <p><?php echo e($campaign->description ?: 'حملة مسجلة لمتابعة التمويل والتبرعات والتوزيعات والأثر.'); ?></p>
            <div class="campaign-hero__meta">
                <span><?php echo e($campaign->location ?: 'كل المناطق'); ?></span>
                <span dir="ltr"><?php echo e($campaign->start_date->format('Y-m-d')); ?> → <?php echo e($campaign->end_date->format('Y-m-d')); ?></span>
                <span><?php echo e($campaign->manager?->name ?: 'دون مسؤول محدد'); ?></span>
            </div>
        </div>
        <div class="campaign-hero__actions">
            <span class="status-badge campaign-status--<?php echo e($campaign->status); ?>"><?php echo e($campaign->statusLabel()); ?></span>
            <?php if(auth()->user()->hasPermission('campaigns.update')): ?><a href="<?php echo e(route('campaigns.edit', $campaign)); ?>" class="btn-secondary">تعديل الحملة</a><?php endif; ?>
        </div>
    </header>

    <section class="stats-grid campaign-stats" aria-label="مؤشرات الحملة">
        <article class="stat-card"><span class="stat-card__icon">ق</span><span class="stat-card__label">قيمة مستلمة</span><strong class="stat-card__value campaign-stat-value"><?php echo e(number_format((float) $stats['received_value'], 2)); ?> <small><?php echo e($campaign->currency); ?></small></strong></article>
        <article class="stat-card"><span class="stat-card__icon">و</span><span class="stat-card__label">وحدات مستلمة</span><strong class="stat-card__value"><?php echo e(number_format($stats['received_units'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ص</span><span class="stat-card__label">وحدات موزعة</span><strong class="stat-card__value"><?php echo e(number_format($stats['distributed_units'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ع</span><span class="stat-card__label">عائلات مستفيدة</span><strong class="stat-card__value"><?php echo e(number_format($stats['families_reached'])); ?></strong></article>
    </section>

    <section class="campaign-progress-card">
        <div class="campaign-progress-card__head"><div><span>تقدم الوصول للعائلات</span><strong><?php echo e(number_format($stats['families_reached'])); ?> من <?php echo e($campaign->target_families ? number_format($campaign->target_families) : 'هدف غير محدد'); ?></strong></div><?php if($stats['progress'] !== null): ?><b><?php echo e($stats['progress']); ?>%</b><?php endif; ?></div>
        <div class="campaign-progress-track" role="progressbar" aria-valuenow="<?php echo e($stats['progress'] ?? 0); ?>" aria-valuemin="0" aria-valuemax="100"><span style="width: <?php echo e($stats['progress'] ?? 0); ?>%"></span></div>
    </section>

    <div class="detail-grid campaign-detail-grid">
        <section class="table-card detail-card">
            <div class="panel-head"><h3>بيانات المشروع</h3></div>
            <dl>
                <div><dt>الحالة</dt><dd><?php echo e($campaign->statusLabel()); ?></dd></div>
                <div><dt>الميزانية</dt><dd dir="ltr"><?php echo e($campaign->budget !== null ? number_format((float) $campaign->budget, 2).' '.$campaign->currency : '—'); ?></dd></div>
                <div><dt>مسؤول الحملة</dt><dd><?php echo e($campaign->manager?->name ?? '—'); ?></dd></div>
                <div><dt>منطقة التنفيذ</dt><dd><?php echo e($campaign->location ?? '—'); ?></dd></div>
                <div><dt>أضيفت بواسطة</dt><dd><?php echo e($campaign->createdBy?->name ?? 'النظام'); ?></dd></div>
                <div><dt>المدة</dt><dd dir="ltr"><?php echo e($campaign->start_date->diffInDays($campaign->end_date) + 1); ?> days</dd></div>
            </dl>
        </section>
        <section class="table-card detail-card campaign-funders-card">
            <div class="panel-head"><h3>الجهات الممولة والشريكة</h3></div>
            <div class="campaign-funder-list">
                <?php $__empty_1 = true; $__currentLoopData = $campaign->organizations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $organization): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('organizations.show', $organization)); ?>"><span><?php echo e(mb_substr($organization->name_ar, 0, 1)); ?></span><div><strong><?php echo e($organization->name_ar); ?></strong><small><?php echo e($organization->typeLabel()); ?></small></div></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="empty-state">لم تُربط جهة داعمة بهذه الحملة بعد.</p><?php endif; ?>
            </div>
        </section>
    </div>

    <section class="table-card record-list-card campaign-record-card">
        <div class="panel-head"><h3>أحدث التبرعات</h3><?php if(auth()->user()->hasPermission('donations.create')): ?><a href="<?php echo e(route('donations.create', ['campaign_id' => $campaign->id])); ?>" class="link-view">+ تبرع للحملة</a><?php endif; ?></div>
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table"><thead><tr><th>رقم التبرع</th><th>الجهة</th><th>النوع</th><th>القيمة</th><th>التاريخ</th><th>الحالة</th></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $campaign->donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr><td data-label="رقم التبرع" class="record-primary"><a href="<?php echo e(route('donations.show', $donation)); ?>"><strong dir="ltr"><?php echo e($donation->donation_number); ?></strong></a></td><td data-label="الجهة"><?php echo e($donation->organization->name_ar); ?></td><td data-label="النوع"><?php echo e($donation->typeLabel()); ?></td><td data-label="القيمة" dir="ltr"><?php echo e($donation->estimated_value !== null ? number_format((float) $donation->estimated_value, 2).' '.$donation->currency : '—'); ?></td><td data-label="التاريخ" dir="ltr"><?php echo e($donation->donation_date->format('Y-m-d')); ?></td><td data-label="الحالة"><span class="status-badge donation-status--<?php echo e($donation->status); ?>"><?php echo e($donation->statusLabel()); ?></span></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr class="empty-row"><td colspan="6">لا توجد تبرعات مرتبطة بهذه الحملة بعد.</td></tr><?php endif; ?>
        </tbody></table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>

    <section class="table-card record-list-card campaign-record-card">
        <div class="panel-head"><h3>أحدث التوزيعات</h3><?php if(auth()->user()->hasPermission('distributions.create')): ?><a href="<?php echo e(route('distributions.create', ['campaign_id' => $campaign->id])); ?>" class="link-view">+ توزيع للحملة</a><?php endif; ?></div>
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table"><thead><tr><th>العائلة</th><th>الصنف</th><th>الكمية</th><th>التاريخ</th><th>المسجل</th></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $campaign->distributions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $distribution): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr><td data-label="العائلة" class="record-primary"><a href="<?php echo e(route('families.show', $distribution->family)); ?>"><strong><?php echo e($distribution->family->family_name); ?></strong></a></td><td data-label="الصنف"><?php echo e($distribution->item?->item_name ?? 'صنف محذوف'); ?></td><td data-label="الكمية"><span class="quantity-badge"><?php echo e(number_format($distribution->quantity_distributed)); ?> وحدة</span></td><td data-label="التاريخ" dir="ltr"><?php echo e($distribution->distribution_date->format('Y-m-d')); ?></td><td data-label="المسجل"><?php echo e($distribution->user?->name ?? '—'); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr class="empty-row"><td colspan="5">لا توجد توزيعات مرتبطة بهذه الحملة بعد.</td></tr><?php endif; ?>
        </tbody></table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\campaigns\show.blade.php ENDPATH**/ ?>