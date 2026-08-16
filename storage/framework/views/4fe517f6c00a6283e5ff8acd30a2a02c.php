<?php $__env->startSection('title', 'الحملات والمشاريع'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-toolbar campaign-toolbar">
        <div><strong>الحملات والمشاريع الممولة</strong><p>متابعة التمويل والاستلام والتوزيع والأثر لكل مشروع.</p></div>
        <?php if(auth()->user()->hasPermission('campaigns.create')): ?>
            <a href="<?php echo e(route('campaigns.create')); ?>" class="btn-primary">+ حملة جديدة</a>
        <?php endif; ?>
    </div>

    <section class="stats-grid campaign-stats" aria-label="ملخص الحملات">
        <article class="stat-card"><span class="stat-card__icon">ح</span><span class="stat-card__label">إجمالي الحملات</span><strong class="stat-card__value"><?php echo e(number_format($stats['total'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ن</span><span class="stat-card__label">حملات نشطة</span><strong class="stat-card__value"><?php echo e(number_format($stats['active'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">خ</span><span class="stat-card__label">قيد التخطيط</span><strong class="stat-card__value"><?php echo e(number_format($stats['planned'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ت</span><span class="stat-card__label">مكتملة</span><strong class="stat-card__value"><?php echo e(number_format($stats['completed'])); ?></strong></article>
    </section>

    <form method="GET" class="search-row campaign-filters">
        <div class="search-field"><label for="campaignSearch">بحث</label><input id="campaignSearch" name="search" value="<?php echo e(request('search')); ?>" placeholder="اسم أو رمز أو منطقة الحملة"></div>
        <div class="search-field"><label for="campaignStatus">الحالة</label><select id="campaignStatus" name="status"><option value="">الحالية</option><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(request('status') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><option value="archived" <?php if(request('status') === 'archived'): echo 'selected'; endif; ?>>المؤرشفة</option><option value="all" <?php if(request('status') === 'all'): echo 'selected'; endif; ?>>الكل</option></select></div>
        <div class="search-field"><label for="campaignOrganization">الجهة الداعمة</label><select id="campaignOrganization" name="organization_id"><option value="">كل الجهات</option><?php $__currentLoopData = $organizations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $organization): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($organization->id); ?>" <?php if((int) request('organization_id') === $organization->id): echo 'selected'; endif; ?>><?php echo e($organization->name_ar); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <button type="submit" class="btn-primary">بحث</button>
        <a href="<?php echo e(route('campaigns.index')); ?>" class="btn-secondary">إعادة ضبط</a>
    </form>

    <div class="table-card record-list-card campaign-list-card mobile-limit-6">
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table">
            <thead><tr><th>الحملة</th><th>المدة</th><th>الجهات</th><th>الهدف</th><th>العمليات</th><th>الحالة</th><th>إجراءات</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $campaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campaign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td data-label="الحملة" class="record-primary"><?php if($campaign->trashed()): ?><strong><?php echo e($campaign->name); ?></strong><?php else: ?><a href="<?php echo e(route('campaigns.show', $campaign)); ?>"><strong><?php echo e($campaign->name); ?></strong></a><?php endif; ?><small class="record-secondary" dir="ltr"><?php echo e($campaign->code); ?></small></td>
                        <td data-label="المدة"><span class="distribution-date"><?php echo e($campaign->start_date->format('Y-m-d')); ?></span><small class="record-secondary distribution-date"><?php echo e($campaign->end_date->format('Y-m-d')); ?></small></td>
                        <td data-label="الجهات"><?php echo e($campaign->organizations->take(2)->pluck('name_ar')->join('، ') ?: '—'); ?><?php if($campaign->organizations->count() > 2): ?><small class="record-secondary">+<?php echo e($campaign->organizations->count() - 2); ?> جهات</small><?php endif; ?></td>
                        <td data-label="الهدف"><?php echo e($campaign->target_families ? number_format($campaign->target_families).' عائلة' : 'غير محدد'); ?></td>
                        <td data-label="العمليات"><strong><?php echo e(number_format($campaign->donations_count)); ?></strong> تبرع<small class="record-secondary"><?php echo e(number_format($campaign->distributions_count)); ?> توزيع</small></td>
                        <td data-label="الحالة"><span class="status-badge campaign-status--<?php echo e($campaign->trashed() ? 'archived' : $campaign->status); ?>"><?php echo e($campaign->statusLabel()); ?></span></td>
                        <td data-label="إجراءات" class="actions-cell">
                            <div class="campaign-row-actions">
                            <?php if($campaign->trashed()): ?>
                                <?php if(auth()->user()->hasPermission('campaigns.archive')): ?><form action="<?php echo e(route('campaigns.restore', $campaign->id)); ?>" method="POST" class="inline"><?php echo csrf_field(); ?><button class="link-action link-edit">استعادة</button></form><?php endif; ?>
                            <?php else: ?>
                                <a href="<?php echo e(route('campaigns.show', $campaign)); ?>" class="link-action link-view">عرض</a>
                                <?php if(auth()->user()->hasPermission('campaigns.update')): ?><a href="<?php echo e(route('campaigns.edit', $campaign)); ?>" class="link-action link-edit">تعديل</a><?php endif; ?>
                                <?php if(auth()->user()->hasPermission('campaigns.archive')): ?><form action="<?php echo e(route('campaigns.destroy', $campaign)); ?>" method="POST" class="inline" data-confirm="أرشفة هذه الحملة؟ ستبقى كل السجلات المرتبطة محفوظة."><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="link-action link-delete">أرشفة</button></form><?php endif; ?>
                            <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr class="empty-row"><td colspan="7">لا توجد حملات مطابقة للبحث.</td></tr><?php endif; ?>
            </tbody>
        </table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($campaigns->hasPages()): ?><div class="table-pager"><?php echo e($campaigns->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views/campaigns/index.blade.php ENDPATH**/ ?>