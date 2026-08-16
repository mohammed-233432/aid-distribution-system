<?php $__env->startSection('title', 'المستخدمون والصلاحيات'); ?>

<?php $__env->startSection('content'); ?>
    <section class="users-command-hero">
        <div>
            <span>التحكم بالوصول</span>
            <h2>المستخدمون والصلاحيات</h2>
            <p>إدارة حسابات الفريق، أدوارهم، حالتهم والصلاحيات الفعلية الممنوحة لكل مستخدم.</p>
        </div>
        <?php if(auth()->user()->hasPermission('users.create')): ?>
            <a href="<?php echo e(route('users.create')); ?>" class="btn-primary">+ مستخدم جديد</a>
        <?php endif; ?>
    </section>

    <section class="users-security-stats" aria-label="ملخص حسابات المستخدمين">
        <article><span>إجمالي الحسابات</span><strong><?php echo e(number_format($stats['total'])); ?></strong><small>كل أعضاء الفريق</small></article>
        <article class="is-success"><span>الحسابات النشطة</span><strong><?php echo e(number_format($stats['active'])); ?></strong><small>يمكنها تسجيل الدخول</small></article>
        <article class="is-muted"><span>الحسابات الموقوفة</span><strong><?php echo e(number_format($stats['inactive'])); ?></strong><small>السجلات محفوظة</small></article>
        <article class="is-custom"><span>صلاحيات مخصصة</span><strong><?php echo e(number_format($stats['custom'])); ?></strong><small>خارج قالب الدور</small></article>
    </section>

    <form method="GET" class="users-filter-bar">
        <div class="search-field users-filter-bar__search"><label for="userSearch">بحث</label><input id="userSearch" name="search" value="<?php echo e(request('search')); ?>" placeholder="الاسم أو البريد الإلكتروني"></div>
        <div class="search-field"><label for="userRole">الدور</label><select id="userRole" name="role"><option value="">كل الأدوار</option><?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $definition): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($key); ?>" <?php if(request('role') === $key): echo 'selected'; endif; ?>><?php echo e($definition['label']); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="search-field"><label for="userStatus">الحالة</label><select id="userStatus" name="status"><option value="">كل الحالات</option><option value="active" <?php if(request('status') === 'active'): echo 'selected'; endif; ?>>نشط</option><option value="inactive" <?php if(request('status') === 'inactive'): echo 'selected'; endif; ?>>موقوف</option></select></div>
        <div class="search-field"><label for="userPermissionMode">نوع الوصول</label><select id="userPermissionMode" name="permissions"><option value="">الكل</option><option value="custom" <?php if(request('permissions') === 'custom'): echo 'selected'; endif; ?>>صلاحيات مخصصة</option></select></div>
        <button class="btn-primary" type="submit">تصفية</button>
        <a href="<?php echo e(route('users.index')); ?>" class="btn-secondary">إعادة</a>
    </form>

    <section class="user-account-grid">
        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="user-account-card <?php echo e($user->is_active ? '' : 'is-inactive'); ?>">
                <header>
                    <span class="user-account-card__avatar"><?php echo e(mb_substr($user->name, 0, 1)); ?></span>
                    <div><h3><?php echo e($user->name); ?></h3><p dir="ltr"><?php echo e($user->email); ?></p></div>
                    <span class="user-status-badge <?php echo e($user->is_active ? 'is-active' : 'is-inactive'); ?>"><?php echo e($user->is_active ? 'نشط' : 'موقوف'); ?></span>
                </header>
                <div class="user-account-card__role">
                    <span><?php echo e($user->roleLabel()); ?></span>
                    <small><?php echo e($user->usesCustomPermissions() ? 'صلاحيات مخصصة' : 'صلاحيات الدور'); ?></small>
                </div>
                <dl>
                    <div><dt>الصلاحيات</dt><dd><?php echo e($user->permissionCount()); ?></dd></div>
                    <div><dt>التوزيعات المسجلة</dt><dd><?php echo e(number_format($user->distributions_count)); ?></dd></div>
                    <div><dt>آخر دخول</dt><dd><?php echo e($user->last_login_at?->diffForHumans() ?? 'لم يدخل بعد'); ?></dd></div>
                </dl>
                <footer>
                    <?php if(auth()->user()->hasPermission('users.permissions')): ?><a href="<?php echo e(route('users.permissions', $user)); ?>" class="user-card-action is-primary">الصلاحيات</a><?php endif; ?>
                    <?php if(auth()->user()->hasPermission('users.update')): ?><a href="<?php echo e(route('users.edit', $user)); ?>" class="user-card-action">بيانات الحساب</a><?php endif; ?>
                    <?php if(auth()->user()->hasPermission('users.deactivate') && $user->is_active && $user->id !== auth()->id()): ?>
                        <form action="<?php echo e(route('users.destroy', $user)); ?>" method="POST" data-confirm="إيقاف حساب <?php echo e($user->name); ?>؟ ستبقى سجلاته محفوظة."><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button type="submit" class="user-card-action is-danger">إيقاف</button></form>
                    <?php endif; ?>
                </footer>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state user-account-empty"><strong>لا توجد حسابات مطابقة</strong><span>غيّر خيارات البحث أو أعد ضبط الفلاتر.</span></div>
        <?php endif; ?>
    </section>

    <?php if($users->hasPages()): ?><div class="table-pager users-pager"><?php echo e($users->links()); ?></div><?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views/users/index.blade.php ENDPATH**/ ?>