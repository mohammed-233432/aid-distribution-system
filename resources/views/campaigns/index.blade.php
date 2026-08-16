@extends('layouts.app')

@section('title', 'الحملات والمشاريع')

@section('content')
    <div class="page-toolbar campaign-toolbar">
        <div><strong>الحملات والمشاريع الممولة</strong><p>متابعة التمويل والاستلام والتوزيع والأثر لكل مشروع.</p></div>
        @if (auth()->user()->hasPermission('campaigns.create'))
            <a href="{{ route('campaigns.create') }}" class="btn-primary">+ حملة جديدة</a>
        @endif
    </div>

    <section class="stats-grid campaign-stats" aria-label="ملخص الحملات">
        <article class="stat-card"><span class="stat-card__icon">ح</span><span class="stat-card__label">إجمالي الحملات</span><strong class="stat-card__value">{{ number_format($stats['total']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ن</span><span class="stat-card__label">حملات نشطة</span><strong class="stat-card__value">{{ number_format($stats['active']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">خ</span><span class="stat-card__label">قيد التخطيط</span><strong class="stat-card__value">{{ number_format($stats['planned']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ت</span><span class="stat-card__label">مكتملة</span><strong class="stat-card__value">{{ number_format($stats['completed']) }}</strong></article>
    </section>

    <form method="GET" class="search-row campaign-filters">
        <div class="search-field"><label for="campaignSearch">بحث</label><input id="campaignSearch" name="search" value="{{ request('search') }}" placeholder="اسم أو رمز أو منطقة الحملة"></div>
        <div class="search-field"><label for="campaignStatus">الحالة</label><select id="campaignStatus" name="status"><option value="">الحالية</option>@foreach($statuses as $value => $label)<option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>@endforeach<option value="archived" @selected(request('status') === 'archived')>المؤرشفة</option><option value="all" @selected(request('status') === 'all')>الكل</option></select></div>
        <div class="search-field"><label for="campaignOrganization">الجهة الداعمة</label><select id="campaignOrganization" name="organization_id"><option value="">كل الجهات</option>@foreach($organizations as $organization)<option value="{{ $organization->id }}" @selected((int) request('organization_id') === $organization->id)>{{ $organization->name_ar }}</option>@endforeach</select></div>
        <button type="submit" class="btn-primary">بحث</button>
        <a href="{{ route('campaigns.index') }}" class="btn-secondary">إعادة ضبط</a>
    </form>

    <div class="table-card record-list-card campaign-list-card mobile-limit-6">
        @include('partials.table-card-open')
        <table class="table-cards record-table">
            <thead><tr><th>الحملة</th><th>المدة</th><th>الجهات</th><th>الهدف</th><th>العمليات</th><th>الحالة</th><th>إجراءات</th></tr></thead>
            <tbody>
                @forelse($campaigns as $campaign)
                    <tr>
                        <td data-label="الحملة" class="record-primary">@if($campaign->trashed())<strong>{{ $campaign->name }}</strong>@else<a href="{{ route('campaigns.show', $campaign) }}"><strong>{{ $campaign->name }}</strong></a>@endif<small class="record-secondary" dir="ltr">{{ $campaign->code }}</small></td>
                        <td data-label="المدة"><span class="distribution-date">{{ $campaign->start_date->format('Y-m-d') }}</span><small class="record-secondary distribution-date">{{ $campaign->end_date->format('Y-m-d') }}</small></td>
                        <td data-label="الجهات">{{ $campaign->organizations->take(2)->pluck('name_ar')->join('، ') ?: '—' }}@if($campaign->organizations->count() > 2)<small class="record-secondary">+{{ $campaign->organizations->count() - 2 }} جهات</small>@endif</td>
                        <td data-label="الهدف">{{ $campaign->target_families ? number_format($campaign->target_families).' عائلة' : 'غير محدد' }}</td>
                        <td data-label="العمليات"><strong>{{ number_format($campaign->donations_count) }}</strong> تبرع<small class="record-secondary">{{ number_format($campaign->distributions_count) }} توزيع</small></td>
                        <td data-label="الحالة"><span class="status-badge campaign-status--{{ $campaign->trashed() ? 'archived' : $campaign->status }}">{{ $campaign->statusLabel() }}</span></td>
                        <td data-label="إجراءات" class="actions-cell">
                            <div class="campaign-row-actions">
                            @if($campaign->trashed())
                                @if(auth()->user()->hasPermission('campaigns.archive'))<form action="{{ route('campaigns.restore', $campaign->id) }}" method="POST" class="inline">@csrf<button class="link-action link-edit">استعادة</button></form>@endif
                            @else
                                <a href="{{ route('campaigns.show', $campaign) }}" class="link-action link-view">عرض</a>
                                @if(auth()->user()->hasPermission('campaigns.update'))<a href="{{ route('campaigns.edit', $campaign) }}" class="link-action link-edit">تعديل</a>@endif
                                @if(auth()->user()->hasPermission('campaigns.archive'))<form action="{{ route('campaigns.destroy', $campaign) }}" method="POST" class="inline" data-confirm="أرشفة هذه الحملة؟ ستبقى كل السجلات المرتبطة محفوظة.">@csrf @method('DELETE')<button class="link-action link-delete">أرشفة</button></form>@endif
                            @endif
                            </div>
                        </td>
                    </tr>
                @empty<tr class="empty-row"><td colspan="7">لا توجد حملات مطابقة للبحث.</td></tr>@endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
        @if($campaigns->hasPages())<div class="table-pager">{{ $campaigns->links() }}</div>@endif
    </div>
@endsection
