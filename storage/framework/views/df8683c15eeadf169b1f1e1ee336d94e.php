<?php $__env->startSection('title', 'لوحة التحكم'); ?>

<?php $__env->startSection('content'); ?>
    <div class="dashboard-shell">
        <section class="dashboard-hero">
            <div>
                <span class="dashboard-eyebrow">نظرة عامة</span>
                <h1>مرحباً، <?php echo e(auth()->user()->name); ?></h1>
                <p>تابع المخزون، الأسر المستفيدة، وحركة التوزيع من مكان واحد.</p>
            </div>
            <div class="dashboard-hero__actions">
                <?php if(auth()->user()->hasPermission('distributions.create')): ?><a href="<?php echo e(route('distributions.create')); ?>" class="btn-secondary"><?php echo $__env->make('partials.icon', ['name' => 'plus'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> تسجيل توزيع</a><?php endif; ?>
                <?php if(auth()->user()->hasPermission('donations.create')): ?>
                    <a href="<?php echo e(route('donations.create')); ?>" class="dashboard-hero__link"><?php echo $__env->make('partials.icon', ['name' => 'gift'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> تسجيل تبرع</a>
                <?php endif; ?>
            </div>
        </section>

        <?php if(auth()->user()->hasPermission('alerts.view')): ?>
            <section class="dashboard-alerts-card">
                <div class="dashboard-alerts-card__head">
                    <div><span>مراقبة ذكية</span><h2>الحالات التي تحتاج انتباهك</h2></div>
                    <div class="dashboard-alerts-card__count"><strong><?php echo e(number_format($alertSummary['critical'] + $alertSummary['warning'])); ?></strong><span>عاجل وتحذير</span></div>
                    <a href="<?php echo e(route('alerts.index')); ?>">فتح مركز التنبيهات ←</a>
                </div>
                <div class="dashboard-alerts-list">
                    <?php $__empty_1 = true; $__currentLoopData = $priorityAlerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e($alert['url']); ?>" class="dashboard-alert dashboard-alert--<?php echo e($alert['severity']); ?>">
                            <span class="dashboard-alert__signal"><?php echo e($alert['severity'] === 'critical' ? '!' : ($alert['severity'] === 'warning' ? '△' : 'i')); ?></span>
                            <span><b><?php echo e($alert['title']); ?></b><small><?php echo e($alert['subject']); ?><?php echo e($alert['location'] ? ' — '.$alert['location'] : ''); ?></small></span>
                            <i aria-hidden="true">←</i>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="dashboard-alerts-empty">لا توجد حالات تحتاج إلى متابعة حالياً.</div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if(auth()->user()->hasPermission('distributions.view')): ?>
        <section class="table-card">
            <div class="panel-head dashboard-chart-head">
                <div><span class="panel-kicker"><?php echo $__env->make('partials.icon', ['name' => 'chart'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> النشاط الأسبوعي</span><h3>التوزيعات خلال آخر 7 أيام</h3></div>
                <div class="dashboard-chart-summary"><span><b><?php echo e(number_format($distributionTrend->sum())); ?></b> إجمالي</span><span><b><?php echo e(number_format($distributionTrend->sum() / 7, 1)); ?></b> متوسط يومي</span><?php if(auth()->user()->hasPermission('reports.view')): ?><a href="<?php echo e(route('reports.index')); ?>" class="link-view">التقارير</a><?php endif; ?></div>
            </div>
            <div class="activity-bars" aria-label="مخطط التوزيعات الأسبوعي">
                <?php ($peak = max(1, $distributionTrend->max() ?? 0)); ?>
                <?php for($offset = 6; $offset >= 0; $offset--): ?>
                    <?php ($day = now()->subDays($offset)->format('Y-m-d')); ?>
                    <?php ($count = $distributionTrend[$day] ?? 0); ?>
                    <div class="activity-bars__item"><span class="activity-bars__value"><?php echo e($count); ?></span><div class="activity-bars__track"><span style="height: <?php echo e(max(4, round(($count / $peak) * 100))); ?>%"></span></div><small><?php echo e(now()->subDays($offset)->format('d/m')); ?></small></div>
                <?php endfor; ?>
            </div>
        </section>
        <?php endif; ?>

        <?php if($maxPerMonth > 0): ?>
            <div class="alert alert-info">الحد الأقصى لتوزيع المساعدة لكل عائلة: <strong><?php echo e($maxPerMonth); ?></strong> مرة شهرياً.</div>
        <?php endif; ?>

        <section class="stats-grid" aria-label="ملخص النظام">
            <?php if(auth()->user()->hasPermission('inventories.view')): ?>
            <article class="stat-card"><span class="stat-card__icon"><?php echo $__env->make('partials.icon', ['name' => 'stock'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span><span class="stat-card__label">إجمالي المخزون</span><strong class="stat-card__value"><?php echo e(number_format($stats['totalStock'])); ?></strong></article>
            <?php endif; ?>
            <?php if(auth()->user()->hasPermission('families.view')): ?>
            <article class="stat-card"><span class="stat-card__icon"><?php echo $__env->make('partials.icon', ['name' => 'family'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span><span class="stat-card__label">الأسر المسجلة</span><strong class="stat-card__value"><?php echo e(number_format($stats['families'])); ?></strong></article>
            <?php endif; ?>
            <?php if(auth()->user()->hasPermission('distributions.view')): ?>
            <article class="stat-card"><span class="stat-card__icon"><?php echo $__env->make('partials.icon', ['name' => 'distribution'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span><span class="stat-card__label">توزيعات اليوم</span><strong class="stat-card__value"><?php echo e(number_format($visibleDistributionsToday)); ?></strong></article>
            <?php endif; ?>
            <?php if(auth()->user()->hasPermission('warehouses.view')): ?>
            <article class="stat-card"><span class="stat-card__icon"><?php echo $__env->make('partials.icon', ['name' => 'warehouse'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span><span class="stat-card__label">المخازن</span><strong class="stat-card__value"><?php echo e(number_format($stats['warehouses'])); ?></strong></article>
            <?php endif; ?>
        </section>

        <?php if(auth()->user()->hasPermission('inventories.view')): ?>
        <section class="dashboard-grid">
            <div class="table-card">
                <div class="panel-head"><h3>مخزون منخفض (<?php echo e(number_format($lowStockThreshold)); ?> أو أقل)</h3><?php if(auth()->user()->hasPermission('alerts.view')): ?><a href="<?php echo e(route('alerts.index', ['type' => 'stock'])); ?>" class="link-view">كل التنبيهات</a><?php endif; ?></div>
                <?php echo $__env->make('partials.inventory-table', ['items' => $lowStock, 'empty' => 'لا توجد أصناف منخفضة المخزون.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <div class="table-card dashboard-mobile-limit-3">
                <div class="panel-head"><h3>ينتهي خلال <?php echo e($warningDays); ?> يوماً</h3><?php if(auth()->user()->hasPermission('reports.export')): ?><a href="<?php echo e(route('reports.low-stock.pdf')); ?>" class="link-view">تصدير PDF</a><?php endif; ?></div>
                <?php echo $__env->make('partials.inventory-table', ['items' => $expiringSoon, 'empty' => 'لا توجد أصناف قريبة الانتهاء.', 'showExpiry' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </section>
        <?php endif; ?>

        <?php if(auth()->user()->hasPermission('distributions.view')): ?>
        <section class="table-card recent-distributions-card dashboard-mobile-limit-3">
            <div class="panel-head"><h3>آخر التوزيعات</h3><a href="<?php echo e(route('distributions.index')); ?>" class="link-view">كل التوزيعات</a></div>
            <?php if($recentDistributions->isEmpty()): ?>
                <p class="empty-state">لم تُسجّل توزيعات بعد.</p>
            <?php else: ?>
                <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <table class="table-cards"><thead><tr><th scope="col">العائلة</th><th scope="col">الصنف</th><th scope="col">الكمية</th><th scope="col">التاريخ</th></tr></thead><tbody>
                    <?php $__currentLoopData = $recentDistributions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr><td data-label="العائلة"><?php echo e($dist->family->family_name); ?></td><td data-label="الصنف"><?php echo e($dist->item->item_name); ?></td><td data-label="الكمية"><?php echo e($dist->quantity_distributed); ?></td><td data-label="التاريخ"><?php echo e($dist->distribution_date->format('Y-m-d')); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody></table>
                <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>
        </section>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\dashboard.blade.php ENDPATH**/ ?>