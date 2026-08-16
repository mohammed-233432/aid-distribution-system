<?php $__env->startSection('title', $organization->name_ar); ?>

<?php $__env->startSection('content'); ?>
    <header class="organization-hero section-gap">
        <div class="organization-hero__identity">
            <span class="organization-hero__mark" aria-hidden="true"><?php echo e(mb_substr($organization->name_ar, 0, 1)); ?></span>
            <div>
                <span class="organization-hero__eyebrow"><?php echo e($organization->typeLabel()); ?></span>
                <h1><?php echo e($organization->name_ar); ?></h1>
                <?php if($organization->name_en): ?><p dir="ltr"><?php echo e($organization->name_en); ?></p><?php endif; ?>
            </div>
        </div>
        <div class="organization-hero__actions">
            <span class="status-badge <?php echo e($organization->is_active ? 'status-badge--active' : 'status-badge--inactive'); ?>"><?php echo e($organization->statusLabel()); ?></span>
            <?php if(auth()->user()->hasPermission('organizations.update')): ?>
                <a href="<?php echo e(route('organizations.edit', $organization)); ?>" class="btn-secondary">تعديل البيانات</a>
            <?php endif; ?>
        </div>
    </header>

    <section class="stats-grid organization-stats" aria-label="ملخص الجهة">
        <article class="stat-card"><span class="stat-card__icon">ن</span><span class="stat-card__label">الحالة</span><strong class="stat-card__value organization-stat-text"><?php echo e($organization->statusLabel()); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ت</span><span class="stat-card__label">التبرعات</span><strong class="stat-card__value"><?php echo e(number_format($donationStats['count'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ك</span><span class="stat-card__label">الوحدات المستلمة</span><strong class="stat-card__value"><?php echo e(number_format($donationStats['quantity'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ق</span><span class="stat-card__label">القيمة المسجلة</span><strong class="stat-card__value organization-stat-text"><?php echo e(number_format((float) $donationStats['value'], 2)); ?></strong></article>
    </section>

    <div class="detail-grid organization-detail-grid">
        <section class="table-card detail-card">
            <div class="panel-head"><h3>بيانات الجهة</h3></div>
            <dl>
                <div><dt>النوع</dt><dd><?php echo e($organization->typeLabel()); ?></dd></div>
                <div><dt>رقم التسجيل</dt><dd dir="ltr"><?php echo e($organization->registration_number ?? '—'); ?></dd></div>
                <div><dt>الهاتف</dt><dd dir="ltr"><?php echo e($organization->phone ?? '—'); ?></dd></div>
                <div><dt>البريد الإلكتروني</dt><dd dir="ltr"><?php if($organization->email): ?><a href="mailto:<?php echo e($organization->email); ?>" class="link-view"><?php echo e($organization->email); ?></a><?php else: ?> — <?php endif; ?></dd></div>
                <div><dt>الموقع الإلكتروني</dt><dd dir="ltr"><?php if($organization->website): ?><a href="<?php echo e($organization->website); ?>" target="_blank" rel="noopener" class="link-view"><?php echo e($organization->website); ?></a><?php else: ?> — <?php endif; ?></dd></div>
                <div><dt>العنوان</dt><dd><?php echo e($organization->address ?? '—'); ?></dd></div>
                <div><dt>أضيفت بواسطة</dt><dd><?php echo e($organization->createdBy?->name ?? 'النظام'); ?></dd></div>
            </dl>
        </section>

        <section class="table-card detail-card">
            <div class="panel-head"><h3>ملاحظات</h3></div>
            <p class="organization-notes"><?php echo e($organization->notes ?: 'لا توجد ملاحظات مسجلة لهذه الجهة.'); ?></p>
            <div class="organization-next-step"><span>ملخص الدعم</span><strong><?php echo e(number_format($donationStats['received'])); ?> تبرعاً تم استلامه</strong><small>تظهر أدناه أحدث التبرعات المرتبطة بهذه الجهة.</small></div>
        </section>
    </div>

    <section class="table-card record-list-card organization-contacts-card">
        <div class="panel-head"><h3>جهات التواصل</h3></div>
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table">
            <thead><tr><th>الاسم</th><th>المسمى الوظيفي</th><th>الهاتف</th><th>البريد الإلكتروني</th><th>الصفة</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $organization->contacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td data-label="الاسم" class="record-primary"><strong><?php echo e($contact->name); ?></strong></td>
                        <td data-label="المسمى الوظيفي"><?php echo e($contact->job_title ?? '—'); ?></td>
                        <td data-label="الهاتف" dir="ltr"><?php echo e($contact->phone ?? '—'); ?></td>
                        <td data-label="البريد الإلكتروني" dir="ltr"><?php if($contact->email): ?><a href="mailto:<?php echo e($contact->email); ?>" class="link-view"><?php echo e($contact->email); ?></a><?php else: ?> — <?php endif; ?></td>
                        <td data-label="الصفة"><span class="organization-type-badge"><?php echo e($contact->is_primary ? 'رئيسية' : 'إضافية'); ?></span></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr class="empty-row"><td colspan="5">لا توجد جهة تواصل مسجلة.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>

    <section class="table-card record-list-card organization-donations-card">
        <div class="panel-head"><h3>أحدث التبرعات</h3><?php if(auth()->user()->hasPermission('donations.create')): ?><a href="<?php echo e(route('donations.create', ['organization_id' => $organization->id])); ?>" class="link-view">+ تبرع جديد</a><?php endif; ?></div>
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table"><thead><tr><th>رقم التبرع</th><th>النوع</th><th>المخزن</th><th>التاريخ</th><th>الحالة</th></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $organization->donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr><td data-label="رقم التبرع" class="record-primary"><a href="<?php echo e(route('donations.show', $donation)); ?>"><strong dir="ltr"><?php echo e($donation->donation_number); ?></strong></a></td><td data-label="النوع"><?php echo e($donation->typeLabel()); ?></td><td data-label="المخزن"><?php echo e($donation->warehouse?->warehouse_name ?? 'لا ينطبق'); ?></td><td data-label="التاريخ" dir="ltr"><?php echo e($donation->donation_date->format('Y-m-d')); ?></td><td data-label="الحالة"><span class="status-badge donation-status--<?php echo e($donation->status); ?>"><?php echo e($donation->statusLabel()); ?></span></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr class="empty-row"><td colspan="5">لا توجد تبرعات مرتبطة بهذه الجهة بعد.</td></tr><?php endif; ?>
        </tbody></table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>

    <section class="table-card record-list-card organization-donations-card">
        <div class="panel-head"><h3>الحملات والمشاريع</h3><?php if(auth()->user()->hasPermission('campaigns.create')): ?><a href="<?php echo e(route('campaigns.create')); ?>" class="link-view">+ حملة جديدة</a><?php endif; ?></div>
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table"><thead><tr><th>الحملة</th><th>الرمز</th><th>المدة</th><th>الهدف</th><th>الحالة</th></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $organization->campaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campaign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr><td data-label="الحملة" class="record-primary"><a href="<?php echo e(route('campaigns.show', $campaign)); ?>"><strong><?php echo e($campaign->name); ?></strong></a></td><td data-label="الرمز" dir="ltr"><?php echo e($campaign->code); ?></td><td data-label="المدة" dir="ltr"><?php echo e($campaign->start_date->format('Y-m-d')); ?> → <?php echo e($campaign->end_date->format('Y-m-d')); ?></td><td data-label="الهدف"><?php echo e($campaign->target_families ? number_format($campaign->target_families).' عائلة' : '—'); ?></td><td data-label="الحالة"><span class="status-badge campaign-status--<?php echo e($campaign->status); ?>"><?php echo e($campaign->statusLabel()); ?></span></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr class="empty-row"><td colspan="5">لا توجد حملات مرتبطة بهذه الجهة بعد.</td></tr><?php endif; ?>
        </tbody></table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\organizations\show.blade.php ENDPATH**/ ?>