<?php $__env->startSection('title', 'الجهات الداعمة'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-toolbar">
        <p>إدارة الجهات المانحة والداعمة والشريكة وبيانات التواصل معها</p>
        <?php if(auth()->user()->hasPermission('organizations.create')): ?>
            <a href="<?php echo e(route('organizations.create')); ?>" class="btn-primary">+ إضافة جهة</a>
        <?php endif; ?>
    </div>

    <section class="stats-grid organization-stats" aria-label="ملخص الجهات">
        <article class="stat-card"><span class="stat-card__icon">ج</span><span class="stat-card__label">إجمالي الجهات</span><strong class="stat-card__value"><?php echo e(number_format($stats['total'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">ن</span><span class="stat-card__label">جهات نشطة</span><strong class="stat-card__value"><?php echo e(number_format($stats['active'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">م</span><span class="stat-card__label">جهات مانحة</span><strong class="stat-card__value"><?php echo e(number_format($stats['donors'])); ?></strong></article>
        <article class="stat-card"><span class="stat-card__icon">أ</span><span class="stat-card__label">جهات مؤرشفة</span><strong class="stat-card__value"><?php echo e(number_format($stats['archived'])); ?></strong></article>
    </section>

    <form method="GET" class="search-row organization-filters">
        <div class="search-field">
            <label for="organizationSearch">بحث</label>
            <input id="organizationSearch" name="search" value="<?php echo e(request('search')); ?>" placeholder="اسم الجهة أو رقم التسجيل">
        </div>
        <div class="search-field">
            <label for="organizationType">نوع الجهة</label>
            <select id="organizationType" name="type">
                <option value="">كل الأنواع</option>
                <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($value); ?>" <?php if(request('type') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="search-field">
            <label for="organizationStatus">الحالة</label>
            <select id="organizationStatus" name="status">
                <option value="">الحالية</option>
                <option value="active" <?php if(request('status') === 'active'): echo 'selected'; endif; ?>>النشطة</option>
                <option value="inactive" <?php if(request('status') === 'inactive'): echo 'selected'; endif; ?>>غير النشطة</option>
                <option value="archived" <?php if(request('status') === 'archived'): echo 'selected'; endif; ?>>المؤرشفة</option>
                <option value="all" <?php if(request('status') === 'all'): echo 'selected'; endif; ?>>الكل</option>
            </select>
        </div>
        <button type="submit" class="btn-primary">بحث</button>
        <a href="<?php echo e(route('organizations.index')); ?>" class="btn-secondary">إعادة ضبط</a>
    </form>

    <div class="table-card record-list-card organization-list-card mobile-limit-6">
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table">
            <thead>
                <tr>
                    <th>الجهة</th>
                    <th>النوع</th>
                    <th>الدولة</th>
                    <th>جهة التواصل</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $organizations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $organization): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td data-label="الجهة" class="record-primary">
                            <?php if($organization->trashed()): ?>
                                <strong><?php echo e($organization->name_ar); ?></strong>
                            <?php else: ?>
                                <a href="<?php echo e(route('organizations.show', $organization)); ?>"><strong><?php echo e($organization->name_ar); ?></strong></a>
                            <?php endif; ?>
                            <?php if($organization->name_en): ?><small class="record-secondary" dir="ltr"><?php echo e($organization->name_en); ?></small><?php endif; ?>
                        </td>
                        <td data-label="النوع"><span class="organization-type-badge"><?php echo e($organization->typeLabel()); ?></span></td>
                        <td data-label="الدولة"><?php echo e($organization->country ?? '—'); ?></td>
                        <td data-label="جهة التواصل">
                            <?php echo e($organization->primaryContact?->name ?? '—'); ?>

                            <?php if($organization->primaryContact?->job_title): ?><small class="record-secondary"><?php echo e($organization->primaryContact->job_title); ?></small><?php endif; ?>
                        </td>
                        <td data-label="الحالة">
                            <span class="status-badge <?php echo e($organization->trashed() ? 'status-badge--archived' : ($organization->is_active ? 'status-badge--active' : 'status-badge--inactive')); ?>"><?php echo e($organization->statusLabel()); ?></span>
                        </td>
                        <td data-label="إجراءات" class="actions-cell">
                            <?php if($organization->trashed()): ?>
                            <?php if(auth()->user()->hasPermission('organizations.archive')): ?>
                                    <form action="<?php echo e(route('organizations.restore', $organization->id)); ?>" method="POST" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="link-action link-edit">استعادة</button>
                                    </form>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="<?php echo e(route('organizations.show', $organization)); ?>" class="link-action link-view">عرض</a>
                            <?php if(auth()->user()->hasPermission('organizations.update')): ?>
                                <a href="<?php echo e(route('organizations.edit', $organization)); ?>" class="link-action link-edit">تعديل</a>
                            <?php endif; ?>
                            <?php if(auth()->user()->hasPermission('organizations.archive')): ?>
                                <form action="<?php echo e(route('organizations.destroy', $organization)); ?>" method="POST" class="inline" data-confirm="أرشفة هذه الجهة؟ ستبقى بياناتها محفوظة ويمكن استعادتها لاحقاً.">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="link-action link-delete">أرشفة</button>
                                    </form>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr class="empty-row"><td colspan="6">لا توجد جهات مطابقة للبحث.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($organizations->hasPages()): ?>
            <div class="table-pager"><?php echo e($organizations->links()); ?></div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\organizations\index.blade.php ENDPATH**/ ?>