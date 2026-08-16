<?php $__env->startSection('title', 'صلاحيات المستخدم'); ?>

<?php $__env->startSection('content'); ?>
    <?php ($permissionsLocked = $user->is(auth()->user())); ?>
    <div class="entity-form-page user-access-page">
        <section class="permission-page-hero">
            <div class="permission-page-hero__identity">
                <span class="permission-page-avatar"><?php echo e(mb_substr($user->name, 0, 1)); ?></span>
                <div>
                    <span>إدارة الوصول</span>
                    <h2><?php echo e($user->name); ?></h2>
                    <p dir="ltr"><?php echo e($user->email); ?></p>
                </div>
            </div>
            <div class="permission-page-hero__meta">
                <span class="user-status-badge <?php echo e($user->is_active ? 'is-active' : 'is-inactive'); ?>"><?php echo e($user->is_active ? 'نشط' : 'موقوف'); ?></span>
                <span><?php echo e($user->permissionCount()); ?> صلاحية فعالة</span>
                <span><?php echo e($user->usesCustomPermissions() ? 'وصول مخصص' : 'قالب الدور'); ?></span>
            </div>
        </section>

        <form action="<?php echo e(route('users.permissions.update', $user)); ?>" method="POST" class="form-card professional-form user-access-form">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <?php echo $__env->make('users._permission-editor', ['permissionsLocked' => $permissionsLocked], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div class="user-access-form__actions">
                <div><strong>قاعدة أقل صلاحية</strong><span>امنح المستخدم ما يحتاجه لعمله فقط، وراجع الصلاحيات الحساسة بعناية.</span></div>
                <div>
                    <a href="<?php echo e(route('users.index')); ?>" class="btn-secondary">رجوع</a>
                    <?php if (! ($permissionsLocked)): ?><button type="submit" class="btn-primary">حفظ الصلاحيات</button><?php endif; ?>
                </div>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\users\permissions.blade.php ENDPATH**/ ?>