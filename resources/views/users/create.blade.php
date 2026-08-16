@extends('layouts.app')

@section('title', 'مستخدم جديد')

@section('content')
    <div class="entity-form-page user-access-page">
        @include('partials.form-hero', [
            'eyebrow' => 'إدارة الفريق والصلاحيات',
            'heading' => 'إنشاء حساب مستخدم',
            'description' => 'أنشئ الحساب وحدد دوره وحالته ونطاق وصوله بدقة قبل منحه بيانات الدخول.',
            'code' => 'AC',
        ])
        <form action="{{ route('users.store') }}" method="POST" class="form-card professional-form user-access-form">
            @csrf
            @include('users._form')
            @if($canAssignPermissions)
                @include('users._permission-editor')
            @else
                <section class="permission-editor">
                    <div class="permission-lock-notice"><strong>إنشاء آمن</strong><span>سيُنشأ الحساب كموزع ميداني بصلاحيات الدور الافتراضية. إدارة الأدوار المتقدمة تحتاج إلى صلاحية إدارة الصلاحيات.</span></div>
                    <input type="hidden" name="role" value="Distributor"><input type="hidden" name="is_active" value="1"><input type="hidden" name="permission_mode" value="role">
                </section>
            @endif
            <div class="user-access-form__actions">
                <div><strong>راجع الصلاحيات قبل الحفظ</strong><span>يمكن تعديلها لاحقاً من صفحة إدارة الصلاحيات.</span></div>
                <div><a href="{{ route('users.index') }}" class="btn-secondary">إلغاء</a><button type="submit" class="btn-primary">إنشاء الحساب</button></div>
            </div>
        </form>
    </div>
@endsection
