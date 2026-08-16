@extends('layouts.app')

@section('title', 'تعديل حساب المستخدم')

@section('content')
    <div class="entity-form-page user-profile-edit-page">
        @include('partials.form-hero', [
            'eyebrow' => 'بيانات حساب الفريق',
            'heading' => 'تعديل حساب '.$user->name,
            'description' => 'حدّث بيانات الدخول الأساسية. الدور والصلاحيات لهما شاشة مستقلة لتقليل التعديلات الحساسة بالخطأ.',
            'code' => 'ID',
        ])
        <div class="user-profile-edit-grid">
            <form action="{{ route('users.update', $user) }}" method="POST" class="form-card professional-form user-access-form">
                @csrf @method('PUT')
                @include('users._form', ['user' => $user])
                <div class="form-actions"><a href="{{ route('users.index') }}" class="btn-secondary">إلغاء</a><button type="submit" class="btn-primary">حفظ البيانات</button></div>
            </form>
            <aside class="user-security-card">
                <span class="user-status-badge {{ $user->is_active ? 'is-active' : 'is-inactive' }}">{{ $user->is_active ? 'حساب نشط' : 'حساب موقوف' }}</span>
                <h3>{{ $user->roleLabel() }}</h3>
                <p>{{ $user->roleDescription() }}</p>
                <dl>
                    <div><dt>الصلاحيات الفعالة</dt><dd>{{ $user->permissionCount() }}</dd></div>
                    <div><dt>نوع الصلاحيات</dt><dd>{{ $user->usesCustomPermissions() ? 'مخصصة' : 'افتراضية' }}</dd></div>
                    <div><dt>آخر دخول</dt><dd>{{ $user->last_login_at?->format('Y-m-d H:i') ?? 'لم يسجل الدخول' }}</dd></div>
                </dl>
                @if(auth()->user()->hasPermission('users.permissions'))
                    <a href="{{ route('users.permissions', $user) }}" class="btn-secondary">فتح إدارة الصلاحيات</a>
                @endif
            </aside>
        </div>
    </div>
@endsection
