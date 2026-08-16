<?php $__env->startSection('title', 'تعديل حساب المستخدم'); ?>

<?php $__env->startSection('content'); ?>
    <div class="entity-form-page user-profile-edit-page">
        <?php echo $__env->make('partials.form-hero', [
            'eyebrow' => 'بيانات حساب الفريق',
            'heading' => 'تعديل حساب '.$user->name,
            'description' => 'حدّث بيانات الدخول الأساسية. الدور والصلاحيات لهما شاشة مستقلة لتقليل التعديلات الحساسة بالخطأ.',
            'code' => 'ID',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="user-profile-edit-grid">
            <form action="<?php echo e(route('users.update', $user)); ?>" method="POST" class="form-card professional-form user-access-form">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <?php echo $__env->make('users._form', ['user' => $user], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div class="form-actions"><a href="<?php echo e(route('users.index')); ?>" class="btn-secondary">إلغاء</a><button type="submit" class="btn-primary">حفظ البيانات</button></div>
            </form>
            <aside class="user-security-card">
                <span class="user-status-badge <?php echo e($user->is_active ? 'is-active' : 'is-inactive'); ?>"><?php echo e($user->is_active ? 'حساب نشط' : 'حساب موقوف'); ?></span>
                <h3><?php echo e($user->roleLabel()); ?></h3>
                <p><?php echo e($user->roleDescription()); ?></p>
                <dl>
                    <div><dt>الصلاحيات الفعالة</dt><dd><?php echo e($user->permissionCount()); ?></dd></div>
                    <div><dt>نوع الصلاحيات</dt><dd><?php echo e($user->usesCustomPermissions() ? 'مخصصة' : 'افتراضية'); ?></dd></div>
                    <div><dt>آخر دخول</dt><dd><?php echo e($user->last_login_at?->format('Y-m-d H:i') ?? 'لم يسجل الدخول'); ?></dd></div>
                </dl>
                <?php if(auth()->user()->hasPermission('users.permissions')): ?>
                    <a href="<?php echo e(route('users.permissions', $user)); ?>" class="btn-secondary">فتح إدارة الصلاحيات</a>
                <?php endif; ?>
            </aside>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\users\edit.blade.php ENDPATH**/ ?>