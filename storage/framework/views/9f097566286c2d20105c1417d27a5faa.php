<?php $__env->startSection('title', 'مستخدم جديد'); ?>

<?php $__env->startSection('content'); ?>
    <div class="entity-form-page user-access-page">
        <?php echo $__env->make('partials.form-hero', [
            'eyebrow' => 'إدارة الفريق والصلاحيات',
            'heading' => 'إنشاء حساب مستخدم',
            'description' => 'أنشئ الحساب وحدد دوره وحالته ونطاق وصوله بدقة قبل منحه بيانات الدخول.',
            'code' => 'AC',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <form action="<?php echo e(route('users.store')); ?>" method="POST" class="form-card professional-form user-access-form">
            <?php echo csrf_field(); ?>
            <?php echo $__env->make('users._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php if($canAssignPermissions): ?>
                <?php echo $__env->make('users._permission-editor', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php else: ?>
                <section class="permission-editor">
                    <div class="permission-lock-notice"><strong>إنشاء آمن</strong><span>سيُنشأ الحساب كموزع ميداني بصلاحيات الدور الافتراضية. إدارة الأدوار المتقدمة تحتاج إلى صلاحية إدارة الصلاحيات.</span></div>
                    <input type="hidden" name="role" value="Distributor"><input type="hidden" name="is_active" value="1"><input type="hidden" name="permission_mode" value="role">
                </section>
            <?php endif; ?>
            <div class="user-access-form__actions">
                <div><strong>راجع الصلاحيات قبل الحفظ</strong><span>يمكن تعديلها لاحقاً من صفحة إدارة الصلاحيات.</span></div>
                <div><a href="<?php echo e(route('users.index')); ?>" class="btn-secondary">إلغاء</a><button type="submit" class="btn-primary">إنشاء الحساب</button></div>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views/users/create.blade.php ENDPATH**/ ?>