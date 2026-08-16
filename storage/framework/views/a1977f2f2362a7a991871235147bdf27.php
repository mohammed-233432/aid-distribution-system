<?php $__env->startSection('title', 'النسخ الاحتياطي'); ?>

<?php $__env->startSection('content'); ?>
    <section class="page-hero backup-hero">
        <div>
            <span class="eyebrow">حماية البيانات</span>
            <h1>النسخ الاحتياطي لقاعدة البيانات</h1>
            <p>تُنشأ نسخة تلقائية يوميًا الساعة <?php echo e($scheduleTime); ?>، ويحتفظ النظام بآخر <?php echo e($keep); ?> نسخة.</p>
        </div>
        <?php if(auth()->user()->hasPermission('backups.create')): ?>
            <form method="POST" action="<?php echo e(route('backups.store')); ?>"><?php echo csrf_field(); ?>
                <button type="submit" class="btn-primary">إنشاء نسخة الآن</button>
            </form>
        <?php endif; ?>
    </section>

    <div class="notice-card notice-card--warning section-gap">
        <strong>مهم:</strong> احتفظ دوريًا بنسخة منزّلة على جهاز أو قرص آخر. الاستعادة تستبدل البيانات الحالية بمحتوى النسخة المحددة.
    </div>

    <section class="table-card record-list-card section-gap">
        <div class="panel-head"><h2>النسخ المحفوظة</h2><span><?php echo e(count($backups)); ?> نسخة</span></div>
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table">
            <thead><tr><th>اسم الملف</th><th>تاريخ الإنشاء</th><th>الحجم</th><th>الإجراءات</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $backups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $backup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td data-label="اسم الملف" class="record-primary"><strong dir="ltr"><?php echo e($backup['name']); ?></strong></td>
                        <td data-label="تاريخ الإنشاء" dir="ltr"><?php echo e($backup['created_at']->format('Y-m-d H:i:s')); ?></td>
                        <td data-label="الحجم"><?php echo e(number_format($backup['size'] / 1024, 1)); ?> KB</td>
                        <td data-label="الإجراءات" class="actions-cell">
                            <a href="<?php echo e(route('backups.download', $backup['name'])); ?>" class="btn-secondary">تنزيل</a>
                            <?php if(auth()->user()->hasPermission('backups.restore')): ?>
                                <details class="inline-danger-action">
                                    <summary class="btn-secondary">استعادة</summary>
                                    <form method="POST" action="<?php echo e(route('backups.restore', $backup['name'])); ?>" class="backup-restore-form"><?php echo csrf_field(); ?>
                                        <p>ستُستبدل قاعدة البيانات الحالية. سيُنشئ النظام نسخة أمان أولًا.</p>
                                        <label>اكتب «استعادة» للتأكيد<input name="confirmation" required autocomplete="off"></label>
                                        <label>كلمة مرورك الحالية<input type="password" name="password" required autocomplete="current-password"></label>
                                        <button type="submit" class="btn-primary btn-danger">تنفيذ الاستعادة</button>
                                    </form>
                                </details>
                            <?php endif; ?>
                            <?php if(auth()->user()->hasPermission('backups.delete')): ?>
                                <form method="POST" action="<?php echo e(route('backups.destroy', $backup['name'])); ?>" onsubmit="return confirm('حذف هذه النسخة الاحتياطية؟')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="link-delete">حذف</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr class="empty-row"><td colspan="4">لا توجد نسخة احتياطية بعد.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\backups\index.blade.php ENDPATH**/ ?>