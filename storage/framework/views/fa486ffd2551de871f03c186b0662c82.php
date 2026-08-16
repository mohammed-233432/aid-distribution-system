<?php $__env->startSection('title', 'التبرعات'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-toolbar">
        <p>تسجيل الدعم الوارد من الجهات واعتماد إضافته إلى المخزون</p>
        <?php if(auth()->user()->hasPermission('donations.create')): ?><a href="<?php echo e(route('donations.create')); ?>" class="btn-primary">+ تسجيل تبرع</a><?php endif; ?>
    </div>

    <section class="stats-grid donation-stats" aria-label="ملخص التبرعات">
        <article class="stat-card"><span class="stat-card__icon">ت</span><span class="stat-card__label">إجمالي التبرعات</span><strong class="stat-card__value"><?php echo e(number_format($stats['total'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">م</span><span class="stat-card__label">مسودات للمراجعة</span><strong class="stat-card__value"><?php echo e(number_format($stats['draft'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">س</span><span class="stat-card__label">تم استلامها</span><strong class="stat-card__value"><?php echo e(number_format($stats['received'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ق</span><span class="stat-card__label">القيمة المسجلة</span><strong class="stat-card__value donation-value"><?php echo e(number_format((float) $stats['value'], 2)); ?></strong></article>
    </section>

    <form method="GET" class="search-row donation-filters">
        <div class="search-field"><label for="donationSearch">بحث</label><input id="donationSearch" name="search" value="<?php echo e(request('search')); ?>" placeholder="رقم التبرع أو اسم الجهة"></div>
        <div class="search-field"><label for="donationOrganization">الجهة</label><select id="donationOrganization" name="organization_id"><option value="">كل الجهات</option><?php $__currentLoopData = $organizations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $organization): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($organization->id); ?>" <?php if((int) request('organization_id') === $organization->id): echo 'selected'; endif; ?>><?php echo e($organization->name_ar); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="search-field"><label for="donationCampaign">الحملة</label><select id="donationCampaign" name="campaign_id"><option value="">كل الحملات</option><?php $__currentLoopData = $campaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campaign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($campaign->id); ?>" <?php if((int) request('campaign_id') === $campaign->id): echo 'selected'; endif; ?>><?php echo e($campaign->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="search-field"><label for="donationWarehouse">المخزن</label><select id="donationWarehouse" name="warehouse_id"><option value="">كل المخازن</option><?php $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warehouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($warehouse->id); ?>" <?php if((int) request('warehouse_id') === $warehouse->id): echo 'selected'; endif; ?>><?php echo e($warehouse->warehouse_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="search-field"><label for="donationType">النوع</label><select id="donationType" name="donation_type"><option value="">كل الأنواع</option><?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(request('donation_type') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="search-field"><label for="donationStatus">الحالة</label><select id="donationStatus" name="status"><option value="">كل الحالات الحالية</option><option value="draft" <?php if(request('status') === 'draft'): echo 'selected'; endif; ?>>مسودة</option><option value="received" <?php if(request('status') === 'received'): echo 'selected'; endif; ?>>تم الاستلام</option><option value="cancelled" <?php if(request('status') === 'cancelled'): echo 'selected'; endif; ?>>ملغي</option><option value="archived" <?php if(request('status') === 'archived'): echo 'selected'; endif; ?>>مؤرشف</option><option value="all" <?php if(request('status') === 'all'): echo 'selected'; endif; ?>>الكل</option></select></div>
        <button type="submit" class="btn-primary">تصفية</button>
        <a href="<?php echo e(route('donations.index')); ?>" class="btn-secondary">إعادة ضبط</a>
    </form>

    <div class="table-card record-list-card donation-list-card mobile-limit-6">
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table">
            <thead><tr><th>رقم التبرع</th><th>الجهة</th><th>الحملة</th><th>النوع</th><th>المخزن</th><th>الكمية</th><th>التاريخ</th><th>الحالة</th><th>إجراءات</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td data-label="رقم التبرع" class="record-primary">
                            <?php if($donation->trashed()): ?><strong dir="ltr"><?php echo e($donation->donation_number); ?></strong><?php else: ?><a href="<?php echo e(route('donations.show', $donation)); ?>"><strong dir="ltr"><?php echo e($donation->donation_number); ?></strong></a><?php endif; ?>
                        </td>
                        <td data-label="الجهة"><?php echo e($donation->organization->name_ar); ?></td>
                        <td data-label="الحملة"><?php if($donation->campaign && !$donation->campaign->trashed()): ?><a href="<?php echo e(route('campaigns.show', $donation->campaign)); ?>" class="link-view"><?php echo e($donation->campaign->name); ?></a><?php else: ?><?php echo e($donation->campaign?->name ?? '—'); ?><?php endif; ?></td>
                        <td data-label="النوع"><span class="organization-type-badge"><?php echo e($donation->typeLabel()); ?></span></td>
                        <td data-label="المخزن"><?php echo e($donation->warehouse?->warehouse_name ?? 'لا ينطبق'); ?></td>
                        <td data-label="الكمية"><span class="quantity-badge"><?php echo e(number_format((int) ($donation->items_sum_quantity ?? 0))); ?> وحدة</span></td>
                        <td data-label="التاريخ" dir="ltr"><?php echo e($donation->donation_date->format('Y-m-d')); ?></td>
                        <td data-label="الحالة"><span class="status-badge donation-status--<?php echo e($donation->trashed() ? 'archived' : $donation->status); ?>"><?php echo e($donation->statusLabel()); ?></span></td>
                        <td data-label="إجراءات" class="actions-cell">
                            <div class="donation-row-actions">
                            <?php if($donation->trashed()): ?>
                                <?php if(auth()->user()->hasPermission('donations.archive')): ?><form action="<?php echo e(route('donations.restore', $donation->id)); ?>" method="POST" class="inline"><?php echo csrf_field(); ?><button type="submit" class="link-action link-edit">استعادة</button></form><?php endif; ?>
                            <?php else: ?>
                                <a href="<?php echo e(route('donations.show', $donation)); ?>" class="link-action link-view">عرض</a>
                                <?php if($donation->isDraft() && auth()->user()->hasPermission('donations.update')): ?><a href="<?php echo e(route('donations.edit', $donation)); ?>" class="link-action link-edit">تعديل</a><?php endif; ?>
                                <?php if($donation->isDraft() && auth()->user()->hasPermission('donations.archive')): ?>
                                    <form action="<?php echo e(route('donations.destroy', $donation)); ?>" method="POST" class="inline" data-confirm="أرشفة مسودة التبرع؟"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button type="submit" class="link-action link-delete">أرشفة</button></form>
                                <?php endif; ?>
                            <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr class="empty-row"><td colspan="9">لا توجد تبرعات مطابقة للبحث.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($donations->hasPages()): ?><div class="table-pager"><?php echo e($donations->links()); ?></div><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views/donations/index.blade.php ENDPATH**/ ?>