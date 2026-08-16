<?php $__env->startSection('title', 'سجل التوزيعات'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $exportQuery = collect($filters)->reject(fn ($value) => $value === null || $value === '')->all();
        $selectedWarehouse = $warehouses->firstWhere('id', $filters['warehouse_id']);
        $selectedCampaign = $campaigns->firstWhere('id', $filters['campaign_id']);
        $selectedItem = $items->firstWhere('id', $filters['item_id']);
        $selectedUser = $users->firstWhere('id', $filters['user_id']);
    ?>

    <section class="distribution-report-hero" aria-labelledby="distributionPageTitle">
        <div class="distribution-report-hero__copy">
            <span class="distribution-report-hero__eyebrow">المتابعة والتقارير</span>
            <h2 id="distributionPageTitle">سجل توزيع المساعدات</h2>
            <p>تابع العمليات، دقّق الكميات، ثم صدّر النتيجة المفلترة بالصيغة المناسبة.</p>
        </div>
        <?php if(auth()->user()->hasPermission('distributions.create')): ?><a href="<?php echo e(route('distributions.create')); ?>" class="btn-primary distribution-report-hero__action">+ توزيع جديد</a><?php endif; ?>
    </section>

    <section class="distribution-summary-grid" aria-label="ملخص النتائج المفلترة">
        <article class="distribution-summary-card">
            <span>عمليات التوزيع</span>
            <strong><?php echo e(number_format($summary['count'])); ?></strong>
            <small>عملية ضمن الفلاتر</small>
        </article>
        <article class="distribution-summary-card distribution-summary-card--accent">
            <span>إجمالي الوحدات</span>
            <strong><?php echo e(number_format($summary['quantity'])); ?></strong>
            <small>وحدة مساعدة</small>
        </article>
        <article class="distribution-summary-card">
            <span>العائلات المستفيدة</span>
            <strong><?php echo e(number_format($summary['families'])); ?></strong>
            <small>عائلة مختلفة</small>
        </article>
        <article class="distribution-summary-card">
            <span>تنوع الأصناف</span>
            <strong><?php echo e(number_format($summary['items'])); ?></strong>
            <small>صنف موزع</small>
        </article>
    </section>

    <section class="distribution-filter-shell" aria-labelledby="distributionFiltersTitle">
        <div class="distribution-filter-shell__head">
            <div>
                <span>بحث دقيق</span>
                <h3 id="distributionFiltersTitle">فلترة سجل التوزيعات</h3>
            </div>
            <small><?php echo e($filters['from']); ?> — <?php echo e($filters['to']); ?></small>
        </div>

        <form method="GET" class="distribution-smart-filters">
            <div class="distribution-primary-filters">
                <div class="search-field distribution-primary-search">
                    <label for="distributionSearch">بحث عام</label>
                    <input id="distributionSearch" name="search" value="<?php echo e($filters['search']); ?>" placeholder="عائلة، QR، صنف، حملة أو مستخدم">
                </div>
                <div class="search-field">
                    <label for="distributionFrom">من</label>
                    <input id="distributionFrom" type="date" name="from" lang="en-CA" dir="ltr" value="<?php echo e($filters['from']); ?>">
                </div>
                <div class="search-field">
                    <label for="distributionTo">إلى</label>
                    <input id="distributionTo" type="date" name="to" lang="en-CA" dir="ltr" value="<?php echo e($filters['to']); ?>">
                </div>
                <button type="submit" class="btn-primary distribution-filter-submit">تطبيق الفلاتر</button>
            </div>

            <details class="distribution-advanced-filters" <?php if($advancedActive): ?> open <?php endif; ?>>
                <summary>
                    <span>
                        <strong>فلاتر متقدمة</strong>
                        <small>المخزن، الحملة، الصنف، المسجل والكمية</small>
                    </span>
                    <span class="distribution-advanced-filters__toggle" aria-hidden="true">⌄</span>
                </summary>
                <div class="distribution-advanced-grid">
                    <div class="search-field">
                        <label for="distributionFamily">العائلة أو رمز QR</label>
                        <input id="distributionFamily" name="family" value="<?php echo e($filters['family']); ?>" placeholder="اسم العائلة أو الرمز">
                    </div>
                    <div class="search-field">
                        <label for="distributionWarehouse">المخزن</label>
                        <select id="distributionWarehouse" name="warehouse_id">
                            <option value="">كل المخازن</option>
                            <?php $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warehouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($warehouse->id); ?>" <?php if($filters['warehouse_id'] === $warehouse->id): echo 'selected'; endif; ?>><?php echo e($warehouse->warehouse_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="search-field">
                        <label for="distributionCampaign">الحملة</label>
                        <select id="distributionCampaign" name="campaign_id">
                            <option value="">كل الحملات</option>
                            <?php $__currentLoopData = $campaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campaign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($campaign->id); ?>" <?php if($filters['campaign_id'] === $campaign->id): echo 'selected'; endif; ?>>
                                    <?php echo e($campaign->name); ?><?php echo e($campaign->trashed() ? ' — مؤرشفة' : ''); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="search-field">
                        <label for="distributionItem">الصنف</label>
                        <select id="distributionItem" name="item_id">
                            <option value="">كل الأصناف</option>
                            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($item->id); ?>" <?php if($filters['item_id'] === $item->id): echo 'selected'; endif; ?>><?php echo e($item->item_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="search-field">
                        <label for="distributionUser">المسجل / الموزع</label>
                        <select id="distributionUser" name="user_id">
                            <option value="">كل المستخدمين</option>
                            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($user->id); ?>" <?php if($filters['user_id'] === $user->id): echo 'selected'; endif; ?>><?php echo e($user->name); ?> — <?php echo e($user->roleLabel()); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="search-field">
                        <label for="distributionQuantityMin">الكمية من</label>
                        <input id="distributionQuantityMin" type="number" min="0" name="quantity_min" value="<?php echo e($filters['quantity_min']); ?>" placeholder="0">
                    </div>
                    <div class="search-field">
                        <label for="distributionQuantityMax">الكمية إلى</label>
                        <input id="distributionQuantityMax" type="number" min="0" name="quantity_max" value="<?php echo e($filters['quantity_max']); ?>" placeholder="بدون حد">
                    </div>
                </div>
            </details>

            <div class="distribution-filter-footer">
                <p>النتيجة المعروضة والتصدير يستخدمان الفلاتر نفسها.</p>
                <a href="<?php echo e(route('distributions.index')); ?>" class="btn-secondary">إعادة ضبط الكل</a>
            </div>
        </form>

        <?php if($filters['search'] || $filters['family'] || $advancedActive): ?>
            <div class="distribution-active-filters" aria-label="الفلاتر النشطة">
                <span class="distribution-active-filters__label">الفلاتر النشطة</span>
                <?php if($filters['search']): ?><span>بحث: <?php echo e($filters['search']); ?></span><?php endif; ?>
                <?php if($filters['family']): ?><span>العائلة: <?php echo e($filters['family']); ?></span><?php endif; ?>
                <?php if($selectedWarehouse): ?><span>المخزن: <?php echo e($selectedWarehouse->warehouse_name); ?></span><?php endif; ?>
                <?php if($selectedCampaign): ?><span>الحملة: <?php echo e($selectedCampaign->name); ?></span><?php endif; ?>
                <?php if($selectedItem): ?><span>الصنف: <?php echo e($selectedItem->item_name); ?></span><?php endif; ?>
                <?php if($selectedUser): ?><span>المسجل: <?php echo e($selectedUser->name); ?></span><?php endif; ?>
                <?php if($filters['quantity_min'] !== null): ?><span>الكمية ≥ <?php echo e($filters['quantity_min']); ?></span><?php endif; ?>
                <?php if($filters['quantity_max'] !== null): ?><span>الكمية ≤ <?php echo e($filters['quantity_max']); ?></span><?php endif; ?>
            </div>
        <?php endif; ?>
    </section>

    <?php if(auth()->user()->hasPermission('reports.export')): ?>
    <section class="distribution-export-bar" aria-label="خيارات تصدير النتائج">
        <div>
            <span>تصدير النتائج الحالية</span>
            <strong><?php echo e(number_format($summary['count'])); ?> سجل مطابق</strong>
        </div>
        <div class="distribution-export-actions">
            <a href="<?php echo e(route('reports.distributions.xlsx', $exportQuery)); ?>" class="distribution-export-button distribution-export-button--xlsx">Excel <small>.xlsx</small></a>
            <a href="<?php echo e(route('reports.distributions.csv', $exportQuery)); ?>" class="distribution-export-button distribution-export-button--csv">CSV <small>للبيانات</small></a>
            <a href="<?php echo e(route('reports.distributions.pdf', $exportQuery)); ?>" class="distribution-export-button distribution-export-button--pdf">PDF <small>للطباعة</small></a>
        </div>
    </section>
    <?php endif; ?>

    <div class="table-card distribution-list-card mobile-limit-6">
        <div class="distribution-list-card__head">
            <div>
                <span>السجل التفصيلي</span>
                <h3>عمليات التوزيع</h3>
            </div>
            <small>صفحة <?php echo e($distributions->currentPage()); ?> من <?php echo e($distributions->lastPage()); ?></small>
        </div>
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards distribution-table">
            <thead>
                <tr>
                    <th>العائلة</th>
                    <th>الحملة</th>
                    <th>الصنف</th>
                    <th>المخزن</th>
                    <th>الكمية</th>
                    <th>التاريخ</th>
                    <th>المسجل</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $distributions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td data-label="العائلة">
                            <a href="<?php echo e(route('families.show', $dist->family)); ?>" class="link-view fw-semibold"><?php echo e($dist->family->family_name); ?></a>
                        </td>
                        <td data-label="الحملة">
                            <?php if($dist->campaign && !$dist->campaign->trashed()): ?>
                                <a href="<?php echo e(route('campaigns.show', $dist->campaign)); ?>" class="link-view"><?php echo e($dist->campaign->name); ?></a>
                            <?php else: ?>
                                <?php echo e($dist->campaign?->name ?? '—'); ?>

                            <?php endif; ?>
                        </td>
                        <td data-label="الصنف"><?php echo e($dist->item->item_name); ?></td>
                        <td data-label="المخزن"><?php echo e($dist->item->warehouse->warehouse_name); ?></td>
                        <td data-label="الكمية"><span class="quantity-badge"><?php echo e($dist->quantity_distributed); ?> وحدة</span></td>
                        <td data-label="التاريخ"><time class="distribution-date" datetime="<?php echo e($dist->distribution_date->format('Y-m-d')); ?>"><?php echo e($dist->distribution_date->format('Y-m-d')); ?></time></td>
                        <td data-label="المسجل"><?php echo e($dist->user->name ?? '—'); ?></td>
                        <td data-label="إجراءات" class="actions-cell">
                            <div class="distribution-actions">
                                <a href="<?php echo e(route('distributions.receipt', $dist)); ?>" class="distribution-action distribution-action--receipt" target="_blank" rel="noopener">السند</a>
                                <?php if(auth()->user()->canCancelDistribution()): ?>
                                    <form action="<?php echo e(route('distributions.destroy', $dist)); ?>" method="POST" data-confirm="إلغاء هذا التوزيع؟">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="distribution-action distribution-action--cancel">إلغاء</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr class="empty-row"><td colspan="8">لا توجد توزيعات مطابقة للفلاتر الحالية.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($distributions->hasPages()): ?>
            <div class="table-pager"><?php echo e($distributions->links()); ?></div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\distributions\index.blade.php ENDPATH**/ ?>