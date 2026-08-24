@extends('layouts.app')

@section('title', 'الجهات الداعمة')

@section('content')
    <div class="page-toolbar">
        <p>إدارة الجهات المانحة والداعمة والشريكة وبيانات التواصل معها</p>
        @if (auth()->user()->hasPermission('organizations.create'))
            <a href="{{ route('organizations.create') }}" class="btn-primary">+ إضافة جهة</a>
        @endif
    </div>

    <section class="stats-grid organization-stats" aria-label="ملخص الجهات">
        <article class="stat-card"><span class="stat-card__icon">ج</span><span class="stat-card__label">إجمالي الجهات</span><strong class="stat-card__value">{{ number_format($stats['total']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ن</span><span class="stat-card__label">جهات نشطة</span><strong class="stat-card__value">{{ number_format($stats['active']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">م</span><span class="stat-card__label">جهات مانحة</span><strong class="stat-card__value">{{ number_format($stats['donors']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">أ</span><span class="stat-card__label">جهات مؤرشفة</span><strong class="stat-card__value">{{ number_format($stats['archived']) }}</strong></article>
    </section>

    <form method="GET" class="search-row organization-filters">
        <div class="search-field">
            <label for="organizationSearch">بحث</label>
            <input id="organizationSearch" name="search" value="{{ request('search') }}" placeholder="اسم الجهة أو رقم التسجيل">
        </div>
        <div class="search-field">
            <label for="organizationType">نوع الجهة</label>
            <select id="organizationType" name="type">
                <option value="">كل الأنواع</option>
                @foreach ($types as $value => $label)
                    <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="search-field">
            <label for="organizationStatus">الحالة</label>
            <select id="organizationStatus" name="status">
                <option value="">الحالية</option>
                <option value="active" @selected(request('status') === 'active')>النشطة</option>
                <option value="inactive" @selected(request('status') === 'inactive')>غير النشطة</option>
                <option value="archived" @selected(request('status') === 'archived')>المؤرشفة</option>
                <option value="all" @selected(request('status') === 'all')>الكل</option>
            </select>
        </div>
        <button type="submit" class="btn-primary">بحث</button>
        <a href="{{ route('organizations.index') }}" class="btn-secondary">إعادة ضبط</a>
    </form>

    <div class="table-card record-list-card organization-list-card mobile-limit-6">
        @include('partials.table-card-open', ['viewSwitcher' => true, 'viewKey' => 'organizations'])
        <table class="table-cards record-table">
            <thead>
                <tr>
                    <th>الجهة</th>
                    <th>النوع</th>
                    <th>الدولة</th>
                    <th>جهة التواصل</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($organizations as $organization)
                    <tr>
                        <td data-label="الجهة" class="record-primary">
                            @if ($organization->trashed())
                                <strong>{{ $organization->name_ar }}</strong>
                            @else
                                <a href="{{ route('organizations.show', $organization) }}"><strong>{{ $organization->name_ar }}</strong></a>
                            @endif
                            @if ($organization->name_en)<small class="record-secondary" dir="ltr">{{ $organization->name_en }}</small>@endif
                        </td>
                        <td data-label="النوع">
                            <span class="organization-type-badge">{{ $organization->typeLabel() }}</span>
                            <small class="record-secondary">{{ $organization->supportTypeLabel() }}</small>
                        </td>
                        <td data-label="الدولة">{{ $organization->country ?? '—' }}</td>
                        <td data-label="جهة التواصل">
                            {{ $organization->primaryContact?->name ?? '—' }}
                            @if ($organization->primaryContact?->job_title)<small class="record-secondary">{{ $organization->primaryContact->job_title }}</small>@endif
                        </td>
                        <td data-label="الحالة">
                            <span class="status-badge {{ $organization->trashed() ? 'status-badge--archived' : ($organization->is_active ? 'status-badge--active' : 'status-badge--inactive') }}">{{ $organization->statusLabel() }}</span>
                        </td>
                        <td data-label="إجراءات" class="actions-cell">
                            @php($hasHistory = $organization->donation_history_count > 0 || $organization->campaigns_count > 0 || $organization->sponsored_warehouses_count > 0)
                            @if ($organization->trashed())
                            @if (auth()->user()->hasPermission('organizations.archive'))
                                    <form action="{{ route('organizations.restore', $organization->id) }}" method="POST" class="inline">
                                        @csrf
                                        @include('partials.list-return')
                                        <button type="submit" class="link-action link-restore">@include('partials.icon', ['name' => 'restore'])<span>استعادة</span></button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('organizations.show', $organization) }}" class="link-action link-view">عرض</a>
                            @if (auth()->user()->hasPermission('organizations.update'))
                                <a href="{{ route('organizations.edit', $organization) }}" class="link-action link-edit">تعديل</a>
                            @endif
                            @if (auth()->user()->hasPermission('organizations.archive'))
                                <form action="{{ route('organizations.destroy', $organization) }}" method="POST" class="inline" data-confirm="{{ $hasHistory ? 'أرشفة الجهة مع الاحتفاظ بجميع سجلاتها وارتباطاتها؟' : 'حذف الجهة غير المستخدمة نهائيًا؟' }}">
                                        @csrf
                                        @method('DELETE')
                                        @include('partials.list-return')
                                        <button type="submit" class="link-action {{ $hasHistory ? 'link-archive' : 'link-delete' }}">@if($hasHistory) @include('partials.icon', ['name' => 'archive']) @endif<span>{{ $hasHistory ? 'أرشفة' : 'حذف نهائي' }}</span></button>
                                    </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="6">لا توجد جهات مطابقة للبحث.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
        @if ($organizations->hasPages())
            <div class="table-pager">{{ $organizations->links() }}</div>
        @endif
    </div>
@endsection
