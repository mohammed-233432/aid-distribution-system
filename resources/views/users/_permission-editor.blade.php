@php
    $permissionsLocked = $permissionsLocked ?? false;
    $activeValue = old('is_active', isset($user) ? (int) $user->is_active : 1);
@endphp

<section class="permission-editor" data-permission-editor data-role-defaults='@json($roleDefaults)'>
    <div class="user-form-section__head">
        <span class="user-form-section__number">02</span>
        <div>
            <h3>الدور وحالة الحساب</h3>
            <p>اختر القالب الأقرب لمهام المستخدم، ثم خصّص الاستثناءات عند الحاجة فقط.</p>
        </div>
    </div>

    @if($permissionsLocked)
        <div class="permission-lock-notice">
            <strong>حماية الحساب الحالي</strong>
            <span>يمكنك مراجعة صلاحياتك، لكن لا يمكنك تعديل دورك أو صلاحياتك من داخل جلستك الحالية.</span>
        </div>
        <input type="hidden" name="role" value="{{ $user->role }}">
        <input type="hidden" name="is_active" value="1">
        <input type="hidden" name="permission_mode" value="{{ $permissionMode }}">
        @if($permissionMode === 'custom')
            @foreach($selectedPermissions as $permission)<input type="hidden" name="permissions[]" value="{{ $permission }}">@endforeach
        @endif
    @endif

    <div class="permission-role-grid">
        @foreach($roles as $roleKey => $definition)
            <label class="permission-role-card">
                <input type="radio" name="role" value="{{ $roleKey }}" @checked(old('role', $user->role ?? 'Distributor') === $roleKey) @disabled($permissionsLocked)>
                <span class="permission-role-card__mark">{{ mb_substr($definition['label'], 0, 1) }}</span>
                <span class="permission-role-card__copy">
                    <strong>{{ $definition['label'] }}</strong>
                    <small>{{ $definition['description'] }}</small>
                </span>
                <span class="permission-role-card__count">{{ count($roleDefaults[$roleKey]) }} صلاحية</span>
            </label>
        @endforeach
    </div>

    <div class="account-status-control">
        <div>
            <strong>حالة الحساب</strong>
            <span>الحساب الموقوف لا يستطيع تسجيل الدخول، مع بقاء جميع عملياته محفوظة.</span>
        </div>
        <label class="status-switch">
            <input type="hidden" name="is_active" value="0" @disabled($permissionsLocked)>
            <input type="checkbox" name="is_active" value="1" @checked((bool) $activeValue) @disabled($permissionsLocked)>
            <span aria-hidden="true"></span>
            <b data-status-label>{{ $activeValue ? 'نشط' : 'موقوف' }}</b>
        </label>
    </div>

    <div class="permission-mode-row">
        <label class="permission-mode-option">
            <input type="radio" name="permission_mode" value="role" @checked($permissionMode === 'role') @disabled($permissionsLocked)>
            <span><strong>صلاحيات الدور الافتراضية</strong><small>الخيار الآمن والمفضل لمعظم المستخدمين.</small></span>
        </label>
        <label class="permission-mode-option">
            <input type="radio" name="permission_mode" value="custom" @checked($permissionMode === 'custom') @disabled($permissionsLocked)>
            <span><strong>صلاحيات مخصصة</strong><small>إضافة أو إزالة صلاحيات لهذا المستخدم فقط.</small></span>
        </label>
        <div class="permission-selection-summary">
            <span>الصلاحيات الفعالة</span>
            <strong data-permission-count>{{ count($selectedPermissions) }}</strong>
        </div>
    </div>

    <div class="permission-groups">
        @foreach($permissionGroups as $groupKey => $group)
            <details class="permission-group" data-permission-group @if($loop->first) open @endif>
                <summary>
                    <div>
                        <h4>{{ $group['label'] }}</h4>
                        <p>{{ $group['description'] }}</p>
                    </div>
                    <div class="permission-group__summary-meta">
                        <span><b data-group-count>0</b> / {{ count($group['permissions']) }}</span>
                        <i aria-hidden="true"></i>
                    </div>
                </summary>
                <div class="permission-group__body">
                        @unless($permissionsLocked)
                        <div class="permission-group__tools">
                            <button type="button" data-group-select>تحديد الكل</button>
                            <button type="button" data-group-clear>مسح</button>
                        </div>
                        @endunless
                    <div class="permission-check-grid">
                    @foreach($group['permissions'] as $permissionKey => $permission)
                        <label class="permission-check">
                            <input type="checkbox" name="permissions[]" value="{{ $permissionKey }}" @checked(in_array($permissionKey, $selectedPermissions, true)) @disabled($permissionsLocked || $permissionMode === 'role')>
                            <span class="permission-check__box" aria-hidden="true">✓</span>
                            <span>
                                <strong>{{ $permission['label'] }}</strong>
                                <small>{{ $permission['hint'] }}</small>
                            </span>
                        </label>
                    @endforeach
                    </div>
                </div>
            </details>
        @endforeach
    </div>
</section>

@unless($permissionsLocked)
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
@endunless
