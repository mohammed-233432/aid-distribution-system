<?php $__env->startSection('title', 'مركز التنبيهات'); ?>

<?php $__env->startSection('content'); ?>
    <section class="alerts-hero">
        <div>
            <span class="alerts-hero__eyebrow"><i aria-hidden="true"></i> مراقبة مباشرة</span>
            <h1>مركز التنبيهات الذكي</h1>
            <p>رتّب الحالات التي تحتاج تدخلاً، وانتقل مباشرة إلى الصنف أو الدفعة أو الشحنة المرتبطة بها.</p>
        </div>
        <div class="alerts-hero__summary">
            <span>إجمالي الحالات الحالية</span>
            <strong><?php echo e(number_format($summary['total'])); ?></strong>
            <?php if(auth()->user()->hasPermission('alerts.settings')): ?>
                <a href="#alertSettings">ضبط قواعد التنبيه</a>
            <?php endif; ?>
        </div>
    </section>

    <section class="stats-grid alert-stats" aria-label="ملخص التنبيهات">
        <article class="stat-card alert-stat alert-stat--critical"><span class="stat-card__icon">!</span><span class="stat-card__label">حالات حرجة</span><strong class="stat-card__value"><?php echo e(number_format($summary['critical'])); ?></strong><small>تحتاج تدخلاً عاجلاً</small></article>
        <article class="stat-card alert-stat alert-stat--warning"><span class="stat-card__icon">△</span><span class="stat-card__label">تحذيرات</span><strong class="stat-card__value"><?php echo e(number_format($summary['warning'])); ?></strong><small>يفضل التعامل معها قريباً</small></article>
        <article class="stat-card alert-stat alert-stat--info"><span class="stat-card__icon">i</span><span class="stat-card__label">للمتابعة</span><strong class="stat-card__value"><?php echo e(number_format($summary['info'])); ?></strong><small>ملاحظات تشغيلية</small></article>
        <article class="stat-card"><span class="stat-card__icon">✓</span><span class="stat-card__label">نطاق المراقبة</span><strong class="stat-card__value">5</strong><small>أقسام مترابطة</small></article>
    </section>

    <form method="GET" class="search-row alert-filters">
        <div class="search-field"><label for="alertSearch">بحث</label><input id="alertSearch" name="search" value="<?php echo e(request('search')); ?>" placeholder="صنف، مخزن، شحنة أو عائلة"></div>
        <div class="search-field"><label for="alertSeverity">الأولوية</label><select id="alertSeverity" name="severity"><option value="">كل الأولويات</option><?php $__currentLoopData = $severities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(request('severity') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="search-field"><label for="alertType">القسم</label><select id="alertType" name="type"><option value="">كل الأقسام</option><?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(request('type') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="search-field"><label for="alertWarehouse">المخزن</label><select id="alertWarehouse" name="warehouse_id"><option value="">كل المخازن</option><?php $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warehouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($warehouse->id); ?>" <?php if((int) request('warehouse_id') === $warehouse->id): echo 'selected'; endif; ?>><?php echo e($warehouse->warehouse_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <button type="submit" class="btn-primary">تطبيق</button>
        <a href="<?php echo e(route('alerts.index')); ?>" class="btn-secondary">إعادة ضبط</a>
    </form>

    <section class="alert-center-list" aria-label="قائمة التنبيهات">
        <div class="alert-center-list__head">
            <div><span>نتائج المراقبة</span><h2><?php echo e(number_format($alerts->total())); ?> تنبيه مطابق</h2></div>
            <small>مرتبة تلقائياً حسب الأولوية</small>
        </div>
        <div class="alert-items">
            <?php $__empty_1 = true; $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="alert-item alert-item--<?php echo e($alert['severity']); ?>">
                    <div class="alert-item__signal" aria-hidden="true"><span><?php echo e($alert['severity'] === 'critical' ? '!' : ($alert['severity'] === 'warning' ? '△' : 'i')); ?></span></div>
                    <div class="alert-item__body">
                        <div class="alert-item__labels"><span class="alert-severity alert-severity--<?php echo e($alert['severity']); ?>"><?php echo e($severities[$alert['severity']]); ?></span><span class="alert-type"><?php echo e($types[$alert['type']]); ?></span></div>
                        <h3><?php echo e($alert['title']); ?></h3>
                        <p><?php echo e($alert['description']); ?></p>
                        <div class="alert-item__meta"><span><b>العنصر:</b> <?php echo e($alert['subject']); ?></span><?php if($alert['location']): ?><span><b>الموقع:</b> <?php echo e($alert['location']); ?></span><?php endif; ?><span dir="ltr"><b>التاريخ:</b> <?php echo e($alert['date']->format('Y-m-d')); ?></span></div>
                    </div>
                    <a href="<?php echo e($alert['url']); ?>" class="alert-item__action"><?php echo e($alert['action']); ?> <span aria-hidden="true">←</span></a>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="alert-empty"><span aria-hidden="true">✓</span><h2>لا توجد تنبيهات مطابقة</h2><p>جميع الحالات ضمن الحدود المحددة أو لا تطابق عوامل التصفية الحالية.</p><a href="<?php echo e(route('alerts.index')); ?>" class="btn-secondary">عرض جميع التنبيهات</a></div>
            <?php endif; ?>
        </div>
        <?php if($alerts->hasPages()): ?><div class="table-pager"><?php echo e($alerts->links()); ?></div><?php endif; ?>
    </section>

    <?php if(auth()->user()->hasPermission('alerts.settings')): ?>
        <details id="alertSettings" class="alert-settings-card" <?php if($errors->any()): ?> open <?php endif; ?>>
            <summary><span><b>إعدادات قواعد التنبيه</b><small>تُطبق هذه الحدود على لوحة التحكم ومركز التنبيهات</small></span><i aria-hidden="true">⌄</i></summary>
            <form action="<?php echo e(route('alerts.settings.update')); ?>" method="POST" class="alert-settings-form"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <label><span>حد المخزون المنخفض</span><input type="number" name="low_stock_threshold" min="1" max="1000000" value="<?php echo e(old('low_stock_threshold', $settings['low_stock_threshold'])); ?>" required><small>يظهر التحذير عند بلوغ هذه الكمية أو أقل.</small></label>
                <label><span>تنبيه الصلاحية قبل</span><div class="input-with-unit"><input type="number" name="expiry_warning_days" min="1" max="365" value="<?php echo e(old('expiry_warning_days', $settings['expiry_warning_days'])); ?>" required><b>يوم</b></div><small>عدد الأيام المتبقية قبل ظهور تنبيه الدفعة.</small></label>
                <label><span>فترة سماح تأخر الشحنة</span><div class="input-with-unit"><input type="number" name="transfer_overdue_grace_days" min="0" max="30" value="<?php echo e(old('transfer_overdue_grace_days', $settings['transfer_overdue_grace_days'])); ?>" required><b>يوم</b></div><small>بعد موعد الوصول تتحول الشحنة إلى حالة حرجة.</small></label>
                <label><span>انتظار اعتماد الجرد</span><div class="input-with-unit"><input type="number" name="stock_count_review_days" min="0" max="30" value="<?php echo e(old('stock_count_review_days', $settings['stock_count_review_days'])); ?>" required><b>يوم</b></div><small>بعدها يتحول تنبيه الجرد من متابعة إلى تحذير.</small></label>
                <label><span>المسودة القديمة بعد</span><div class="input-with-unit"><input type="number" name="stale_transfer_draft_days" min="1" max="90" value="<?php echo e(old('stale_transfer_draft_days', $settings['stale_transfer_draft_days'])); ?>" required><b>يوم</b></div><small>للتذكير بمسودات النقل التي لم تُرسل.</small></label>
                <div class="alert-settings-form__action"><button type="submit" class="btn-primary">حفظ الإعدادات</button><p>لن تعدّل الإعدادات أي كمية؛ هي تغيّر توقيت ظهور التنبيه فقط.</p></div>
            </form>
        </details>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views/alerts/index.blade.php ENDPATH**/ ?>