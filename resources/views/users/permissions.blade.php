@extends('layouts.app')

@section('title', 'صلاحيات المستخدم')

@section('content')
    @php($permissionsLocked = $user->is(auth()->user()))
    <div class="entity-form-page user-access-page">
        <section class="permission-page-hero">
            <div class="permission-page-hero__identity">
                <span class="permission-page-avatar">{{ mb_substr($user->name, 0, 1) }}</span>
                <div>
                    <span>إدارة الوصول</span>
                    <h2>{{ $user->name }}</h2>
                    <p dir="ltr">{{ $user->email }}</p>
                </div>
            </div>
            <div class="permission-page-hero__meta">
                <span class="user-status-badge {{ $user->is_active ? 'is-active' : 'is-inactive' }}">{{ $user->is_active ? 'نشط' : 'موقوف' }}</span>
                <span>{{ $user->permissionCount() }} صلاحية فعالة</span>
                <span>{{ $user->usesCustomPermissions() ? 'وصول مخصص' : 'قالب الدور' }}</span>
            </div>
        </section>

        <form action="{{ route('users.permissions.update', $user) }}" method="POST" class="form-card professional-form user-access-form">
            @csrf @method('PUT')
            @include('users._permission-editor', ['permissionsLocked' => $permissionsLocked])
            <div class="user-access-form__actions">
                <div><strong>قاعدة أقل صلاحية</strong><span>امنح المستخدم ما يحتاجه لعمله فقط، وراجع الصلاحيات الحساسة بعناية.</span></div>
                <div>
                    <a href="{{ route('users.index') }}" class="btn-secondary">رجوع</a>
                    @unless($permissionsLocked)<button type="submit" class="btn-primary">حفظ الصلاحيات</button>@endunless
                </div>
            </div>
        </form>
    </div>
@endsection
