@extends('layouts.app')

@section('title', 'المستخدمون والصلاحيات')

@section('content')
    <section class="users-command-hero">
        <div>
            <span>التحكم بالوصول</span>
            <h2>المستخدمون والصلاحيات</h2>
            <p>إدارة حسابات الفريق، أدوارهم، حالتهم والصلاحيات الفعلية الممنوحة لكل مستخدم.</p>
        </div>
        @if(auth()->user()->hasPermission('users.create'))
            <a href="{{ route('users.create') }}" class="btn-primary">+ مستخدم جديد</a>
        @endif
    </section>

    <section class="users-security-stats" aria-label="ملخص حسابات المستخدمين">
        <article><span>إجمالي الحسابات</span><strong>{{ number_format($stats['total']) }}</strong><small>كل أعضاء الفريق</small></article>
        <article class="is-success"><span>الحسابات النشطة</span><strong>{{ number_format($stats['active']) }}</strong><small>يمكنها تسجيل الدخول</small></article>
        <article class="is-muted"><span>الحسابات الموقوفة</span><strong>{{ number_format($stats['inactive']) }}</strong><small>السجلات محفوظة</small></article>
        <article class="is-custom"><span>صلاحيات مخصصة</span><strong>{{ number_format($stats['custom']) }}</strong><small>خارج قالب الدور</small></article>
    </section>

    <form method="GET" class="users-filter-bar">
        <div class="search-field users-filter-bar__search"><label for="userSearch">بحث</label><input id="userSearch" name="search" value="{{ request('search') }}" placeholder="الاسم أو البريد الإلكتروني"></div>
        <div class="search-field"><label for="userRole">الدور</label><select id="userRole" name="role"><option value="">كل الأدوار</option>@foreach($roles as $key => $definition)<option value="{{ $key }}" @selected(request('role') === $key)>{{ $definition['label'] }}</option>@endforeach</select></div>
        <div class="search-field"><label for="userStatus">الحالة</label><select id="userStatus" name="status"><option value="">كل الحالات</option><option value="active" @selected(request('status') === 'active')>نشط</option><option value="inactive" @selected(request('status') === 'inactive')>موقوف</option></select></div>
        <div class="search-field"><label for="userPermissionMode">نوع الوصول</label><select id="userPermissionMode" name="permissions"><option value="">الكل</option><option value="custom" @selected(request('permissions') === 'custom')>صلاحيات مخصصة</option></select></div>
        <button class="btn-primary" type="submit">تصفية</button>
        <a href="{{ route('users.index') }}" class="btn-secondary">إعادة</a>
    </form>

    <section class="user-account-grid">
        @forelse($users as $user)
            <article class="user-account-card {{ $user->is_active ? '' : 'is-inactive' }}">
                <header>
                    <span class="user-account-card__avatar">{{ mb_substr($user->name, 0, 1) }}</span>
                    <div><h3>{{ $user->name }}</h3><p dir="ltr">{{ $user->email }}</p></div>
                    <span class="user-status-badge {{ $user->is_active ? 'is-active' : 'is-inactive' }}">{{ $user->is_active ? 'نشط' : 'موقوف' }}</span>
                </header>
                <div class="user-account-card__role">
                    <span>{{ $user->roleLabel() }}</span>
                    <small>{{ $user->usesCustomPermissions() ? 'صلاحيات مخصصة' : 'صلاحيات الدور' }}</small>
                </div>
                <dl>
                    <div><dt>الصلاحيات</dt><dd>{{ $user->permissionCount() }}</dd></div>
                    <div><dt>التوزيعات المسجلة</dt><dd>{{ number_format($user->distributions_count) }}</dd></div>
                    <div><dt>آخر دخول</dt><dd>{{ $user->last_login_at?->diffForHumans() ?? 'لم يدخل بعد' }}</dd></div>
                </dl>
                <footer>
                    @if(auth()->user()->hasPermission('users.permissions'))<a href="{{ route('users.permissions', $user) }}" class="user-card-action is-primary">الصلاحيات</a>@endif
                    @if(auth()->user()->hasPermission('users.update'))<a href="{{ route('users.edit', $user) }}" class="user-card-action">بيانات الحساب</a>@endif
                    @if(auth()->user()->hasPermission('users.deactivate') && $user->id !== auth()->id())
                        @if($user->is_active)
                            <form action="{{ route('users.destroy', $user) }}" method="POST" data-confirm="إيقاف حساب {{ $user->name }}؟ ستبقى سجلاته محفوظة.">@csrf @method('DELETE')<button type="submit" class="user-card-action is-danger">إيقاف</button></form>
                        @else
                            <form action="{{ route('users.restore', $user) }}" method="POST">@csrf<button type="submit" class="user-card-action">إعادة التفعيل</button></form>
                        @endif
                    @endif
                </footer>
            </article>
        @empty
            <div class="empty-state user-account-empty"><strong>لا توجد حسابات مطابقة</strong><span>غيّر خيارات البحث أو أعد ضبط الفلاتر.</span></div>
        @endforelse
    </section>

    @if($users->hasPages())<div class="table-pager users-pager">{{ $users->links() }}</div>@endif
@endsection
