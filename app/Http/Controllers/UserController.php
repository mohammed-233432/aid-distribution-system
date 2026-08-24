<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditTrail;
use App\Support\PermissionRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()->withCount('distributions')->latest();

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(fn ($users) => $users
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }
        if ($request->filled('role')) {
            $query->where('role', $request->string('role')->toString());
        }
        if ($request->input('status') === 'active') {
            $query->where('is_active', true);
        } elseif ($request->input('status') === 'inactive') {
            $query->where('is_active', false);
        }
        if ($request->input('permissions') === 'custom') {
            $query->whereNotNull('permission_overrides');
        }

        return view('users.index', [
            'users' => $query->paginate(config('aid.pagination_per_page', 8))->withQueryString(),
            'roles' => PermissionRegistry::roles(),
            'stats' => [
                'total' => User::count(),
                'active' => User::where('is_active', true)->count(),
                'inactive' => User::where('is_active', false)->count(),
                'custom' => User::whereNotNull('permission_overrides')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('users.create', $this->permissionFormData() + [
            'canAssignPermissions' => auth()->user()->hasPermission('users.permissions'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->createRules());
        if (! $request->user()->hasPermission('users.permissions')) {
            $validated['role'] = 'Distributor';
            $validated['permission_mode'] = 'role';
            $validated['permissions'] = [];
            $request->merge(['is_active' => '1']);
        }
        $overrides = $validated['permission_mode'] === 'custom'
            ? PermissionRegistry::overridesFor($validated['role'], $validated['permissions'] ?? [])
            : null;
        $this->ensureActiveAccountHasAccess($validated['role'], $request->boolean('is_active'), $overrides);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active'),
            'permission_overrides' => $overrides,
            'deactivated_at' => $request->boolean('is_active') ? null : now(),
            'deactivated_by' => $request->boolean('is_active') ? null : $request->user()->id,
        ]);

        AuditTrail::log('user.created', $user, [
            'role' => $user->role,
            'is_active' => $user->is_active,
            'custom_permissions' => $user->usesCustomPermissions(),
        ]);

        return redirect()->route('users.index')->with('success', 'تم إنشاء المستخدم وتطبيق صلاحياته بنجاح.');
    }

    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);
        $before = $user->only(['name', 'email']);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }
        $user->save();

        AuditTrail::log('user.profile_updated', $user, [
            'before' => $before,
            'after' => $user->only(['name', 'email']),
            'password_changed' => ! empty($validated['password']),
        ]);

        return redirect()->route('users.index')->with('success', 'تم تحديث بيانات الحساب.');
    }

    public function permissions(User $user): View
    {
        return view('users.permissions', $this->permissionFormData($user) + compact('user'));
    }

    public function updatePermissions(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate($this->permissionRules());
        $isActive = $request->boolean('is_active');
        $overrides = $validated['permission_mode'] === 'custom'
            ? PermissionRegistry::overridesFor($validated['role'], $validated['permissions'] ?? [])
            : null;
        $this->ensureActiveAccountHasAccess($validated['role'], $isActive, $overrides);

        if ($user->is($request->user())) {
            $unchanged = $validated['role'] === $user->role
                && $isActive === (bool) $user->is_active
                && ($overrides ?? []) === ($user->permission_overrides ?? []);

            if (! $unchanged) {
                throw ValidationException::withMessages([
                    'role' => 'لا يمكنك تغيير دور حسابك الحالي أو حالته أو صلاحياته من داخل جلستك.',
                ]);
            }
        }

        $this->ensureFullAdministratorRemains($user, $validated['role'], $isActive, $overrides);
        $before = [
            'role' => $user->role,
            'is_active' => (bool) $user->is_active,
            'permission_overrides' => $user->permission_overrides,
        ];

        $user->forceFill([
            'role' => $validated['role'],
            'is_active' => $isActive,
            'permission_overrides' => $overrides,
            'deactivated_at' => $isActive ? null : ($user->deactivated_at ?? now()),
            'deactivated_by' => $isActive ? null : $request->user()->id,
        ])->save();

        AuditTrail::log('user.permissions_updated', $user, [
            'before' => $before,
            'after' => [
                'role' => $user->role,
                'is_active' => (bool) $user->is_active,
                'permission_overrides' => $user->permission_overrides,
            ],
        ]);

        return redirect()->route('users.index')->with('success', 'تم تحديث الدور والصلاحيات وحالة الحساب.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'لا يمكنك تعطيل حسابك الحالي.');
        }
        if (! $user->is_active) {
            return back()->with('error', 'هذا الحساب موقوف مسبقاً.');
        }

        $this->ensureFullAdministratorRemains($user, $user->role, false, $user->permission_overrides);
        $user->update([
            'is_active' => false,
            'deactivated_at' => now(),
            'deactivated_by' => $request->user()->id,
        ]);
        AuditTrail::log('user.deactivated', $user, ['role' => $user->role]);

        return redirect()->route('users.index')->with('success', 'تم إيقاف الحساب مع الاحتفاظ بجميع سجلاته السابقة.');
    }

    public function restore(Request $request, User $user): RedirectResponse
    {
        if ($user->is_active) {
            return back()->with('error', 'هذا الحساب نشط بالفعل.');
        }

        $this->ensureActiveAccountHasAccess($user->role, true, $user->permission_overrides);
        $user->update([
            'is_active' => true,
            'deactivated_at' => null,
            'deactivated_by' => null,
        ]);
        AuditTrail::log('user.reactivated', $user, [
            'role' => $user->role,
            'reactivated_by' => $request->user()->id,
        ]);

        return redirect()->route('users.index', ['status' => 'inactive'])
            ->with('success', 'تمت إعادة تفعيل الحساب مع صلاحياته المحفوظة.');
    }

    private function permissionFormData(?User $user = null): array
    {
        $role = old('role', $user?->role ?? 'Distributor');
        $custom = old('permission_mode', $user?->usesCustomPermissions() ? 'custom' : 'role') === 'custom';
        $selected = old('permissions');
        if (! is_array($selected)) {
            $selected = $custom && $user ? $user->permissionKeys() : PermissionRegistry::defaultsForRole($role);
        }

        return [
            'roles' => PermissionRegistry::roles(),
            'permissionGroups' => PermissionRegistry::groups(),
            'roleDefaults' => collect(PermissionRegistry::roles())->mapWithKeys(
                fn ($definition, $roleKey) => [$roleKey => PermissionRegistry::defaultsForRole($roleKey)]
            )->all(),
            'selectedPermissions' => $selected,
            'permissionMode' => $custom ? 'custom' : 'role',
        ];
    }

    private function createRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ] + $this->permissionRules();
    }

    private function permissionRules(): array
    {
        return [
            'role' => ['required', Rule::in(array_keys(PermissionRegistry::roles()))],
            'is_active' => ['nullable', 'boolean'],
            'permission_mode' => ['required', Rule::in(['role', 'custom'])],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(PermissionRegistry::keys())],
        ];
    }

    private function ensureFullAdministratorRemains(User $target, string $role, bool $isActive, ?array $overrides): void
    {
        $targetWasFullAdministrator = $target->is_active
            && $target->role === 'Manager'
            && $target->hasPermission('users.permissions');
        $targetWillBeFullAdministrator = $isActive
            && $role === 'Manager'
            && (PermissionRegistry::resolved($role, $overrides)['users.permissions'] ?? false);

        if (! $targetWasFullAdministrator || $targetWillBeFullAdministrator) {
            return;
        }

        $anotherFullAdministratorExists = User::query()
            ->whereKeyNot($target->id)
            ->where('role', 'Manager')
            ->where('is_active', true)
            ->get()
            ->contains(fn (User $manager) => $manager->hasPermission('users.permissions'));

        if (! $anotherFullAdministratorExists) {
            throw ValidationException::withMessages([
                'role' => 'يجب أن يبقى مدير كامل واحد على الأقل لإدارة المستخدمين والصلاحيات.',
            ]);
        }
    }

    private function ensureActiveAccountHasAccess(string $role, bool $isActive, ?array $overrides): void
    {
        if ($isActive && ! in_array(true, PermissionRegistry::resolved($role, $overrides), true)) {
            throw ValidationException::withMessages([
                'permissions' => 'الحساب النشط يحتاج إلى صلاحية واحدة على الأقل. أضف صلاحية أو أوقف الحساب.',
            ]);
        }
    }
}
