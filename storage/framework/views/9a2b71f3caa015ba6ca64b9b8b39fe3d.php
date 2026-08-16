<?php
    $permissionsLocked = $permissionsLocked ?? false;
    $activeValue = old('is_active', isset($user) ? (int) $user->is_active : 1);
?>

<section class="permission-editor" data-permission-editor data-role-defaults='<?php echo json_encode($roleDefaults, 15, 512) ?>'>
    <div class="user-form-section__head">
        <span class="user-form-section__number">02</span>
        <div>
            <h3>الدور وحالة الحساب</h3>
            <p>اختر القالب الأقرب لمهام المستخدم، ثم خصّص الاستثناءات عند الحاجة فقط.</p>
        </div>
    </div>

    <?php if($permissionsLocked): ?>
        <div class="permission-lock-notice">
            <strong>حماية الحساب الحالي</strong>
            <span>يمكنك مراجعة صلاحياتك، لكن لا يمكنك تعديل دورك أو صلاحياتك من داخل جلستك الحالية.</span>
        </div>
        <input type="hidden" name="role" value="<?php echo e($user->role); ?>">
        <input type="hidden" name="is_active" value="1">
        <input type="hidden" name="permission_mode" value="<?php echo e($permissionMode); ?>">
        <?php if($permissionMode === 'custom'): ?>
            <?php $__currentLoopData = $selectedPermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><input type="hidden" name="permissions[]" value="<?php echo e($permission); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    <?php endif; ?>

    <div class="permission-role-grid">
        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roleKey => $definition): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <label class="permission-role-card">
                <input type="radio" name="role" value="<?php echo e($roleKey); ?>" <?php if(old('role', $user->role ?? 'Distributor') === $roleKey): echo 'checked'; endif; ?> <?php if($permissionsLocked): echo 'disabled'; endif; ?>>
                <span class="permission-role-card__mark"><?php echo e(mb_substr($definition['label'], 0, 1)); ?></span>
                <span class="permission-role-card__copy">
                    <strong><?php echo e($definition['label']); ?></strong>
                    <small><?php echo e($definition['description']); ?></small>
                </span>
                <span class="permission-role-card__count"><?php echo e(count($roleDefaults[$roleKey])); ?> صلاحية</span>
            </label>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="account-status-control">
        <div>
            <strong>حالة الحساب</strong>
            <span>الحساب الموقوف لا يستطيع تسجيل الدخول، مع بقاء جميع عملياته محفوظة.</span>
        </div>
        <label class="status-switch">
            <input type="hidden" name="is_active" value="0" <?php if($permissionsLocked): echo 'disabled'; endif; ?>>
            <input type="checkbox" name="is_active" value="1" <?php if((bool) $activeValue): echo 'checked'; endif; ?> <?php if($permissionsLocked): echo 'disabled'; endif; ?>>
            <span aria-hidden="true"></span>
            <b data-status-label><?php echo e($activeValue ? 'نشط' : 'موقوف'); ?></b>
        </label>
    </div>

    <div class="permission-mode-row">
        <label class="permission-mode-option">
            <input type="radio" name="permission_mode" value="role" <?php if($permissionMode === 'role'): echo 'checked'; endif; ?> <?php if($permissionsLocked): echo 'disabled'; endif; ?>>
            <span><strong>صلاحيات الدور الافتراضية</strong><small>الخيار الآمن والمفضل لمعظم المستخدمين.</small></span>
        </label>
        <label class="permission-mode-option">
            <input type="radio" name="permission_mode" value="custom" <?php if($permissionMode === 'custom'): echo 'checked'; endif; ?> <?php if($permissionsLocked): echo 'disabled'; endif; ?>>
            <span><strong>صلاحيات مخصصة</strong><small>إضافة أو إزالة صلاحيات لهذا المستخدم فقط.</small></span>
        </label>
        <div class="permission-selection-summary">
            <span>الصلاحيات الفعالة</span>
            <strong data-permission-count><?php echo e(count($selectedPermissions)); ?></strong>
        </div>
    </div>

    <div class="permission-groups">
        <?php $__currentLoopData = $permissionGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupKey => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <details class="permission-group" data-permission-group <?php if($loop->first): ?> open <?php endif; ?>>
                <summary>
                    <div>
                        <h4><?php echo e($group['label']); ?></h4>
                        <p><?php echo e($group['description']); ?></p>
                    </div>
                    <div class="permission-group__summary-meta">
                        <span><b data-group-count>0</b> / <?php echo e(count($group['permissions'])); ?></span>
                        <i aria-hidden="true"></i>
                    </div>
                </summary>
                <div class="permission-group__body">
                        <?php if (! ($permissionsLocked)): ?>
                        <div class="permission-group__tools">
                            <button type="button" data-group-select>تحديد الكل</button>
                            <button type="button" data-group-clear>مسح</button>
                        </div>
                        <?php endif; ?>
                    <div class="permission-check-grid">
                    <?php $__currentLoopData = $group['permissions']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permissionKey => $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="permission-check">
                            <input type="checkbox" name="permissions[]" value="<?php echo e($permissionKey); ?>" <?php if(in_array($permissionKey, $selectedPermissions, true)): echo 'checked'; endif; ?> <?php if($permissionsLocked || $permissionMode === 'role'): echo 'disabled'; endif; ?>>
                            <span class="permission-check__box" aria-hidden="true">✓</span>
                            <span>
                                <strong><?php echo e($permission['label']); ?></strong>
                                <small><?php echo e($permission['hint']); ?></small>
                            </span>
                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </details>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<?php if (! ($permissionsLocked)): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var editor = document.querySelector('[data-permission-editor]');
    if (!editor) return;
    var defaults = JSON.parse(editor.dataset.roleDefaults || '{}');
    var roleInputs = Array.from(editor.querySelectorAll('input[name="role"]'));
    var modeInputs = Array.from(editor.querySelectorAll('input[name="permission_mode"]'));
    var permissionInputs = Array.from(editor.querySelectorAll('input[name="permissions[]"]'));
    var statusInput = editor.querySelector('input[name="is_active"][type="checkbox"]');
    var statusLabel = editor.querySelector('[data-status-label]');

    function selectedRole() {
        var selected = roleInputs.find(function (input) { return input.checked; });
        return selected ? selected.value : 'Distributor';
    }
    function customMode() {
        var selected = modeInputs.find(function (input) { return input.checked; });
        return selected && selected.value === 'custom';
    }
    function applyRoleDefaults() {
        var allowed = defaults[selectedRole()] || [];
        permissionInputs.forEach(function (input) {
            input.checked = allowed.indexOf(input.value) !== -1;
        });
    }
    function refresh() {
        var custom = customMode();
        if (!custom) applyRoleDefaults();
        permissionInputs.forEach(function (input) { input.disabled = !custom; });
        editor.querySelectorAll('[data-permission-group]').forEach(function (group) {
            var checked = group.querySelectorAll('input[name="permissions[]"]:checked').length;
            var counter = group.querySelector('[data-group-count]');
            if (counter) counter.textContent = checked;
        });
        var total = editor.querySelector('[data-permission-count]');
        if (total) total.textContent = permissionInputs.filter(function (input) { return input.checked; }).length;
        editor.classList.toggle('is-custom', custom);
    }

    roleInputs.forEach(function (input) { input.addEventListener('change', refresh); });
    modeInputs.forEach(function (input) { input.addEventListener('change', refresh); });
    permissionInputs.forEach(function (input) { input.addEventListener('change', refresh); });
    editor.querySelectorAll('[data-group-select]').forEach(function (button) {
        button.addEventListener('click', function () {
            button.closest('[data-permission-group]').querySelectorAll('input[name="permissions[]"]').forEach(function (input) { input.checked = true; });
            refresh();
        });
    });
    editor.querySelectorAll('[data-group-clear]').forEach(function (button) {
        button.addEventListener('click', function () {
            button.closest('[data-permission-group]').querySelectorAll('input[name="permissions[]"]').forEach(function (input) { input.checked = false; });
            refresh();
        });
    });
    if (statusInput) statusInput.addEventListener('change', function () {
        statusLabel.textContent = statusInput.checked ? 'نشط' : 'موقوف';
    });
    refresh();
});
</script>
<?php endif; ?>
<?php /**PATH C:\laragon\www\aiddistribution-2\resources\views/users/_permission-editor.blade.php ENDPATH**/ ?>