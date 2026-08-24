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
        @include('partials.table-card-open', ['viewSwitcher' => true, 'viewKey' => 'campaigns'])
        <table class="table-cards record-table">
            <thead><tr><th>الحملة</th><th>المدة</th><th>الجهات</th><th>الهدف</th><th>العمليات</th><th>الحالة</th><th>إجراءات</th></tr></thead>
            <tbody>
                @forelse($campaigns as $campaign)
                    <tr>
                        <td data-label="الحملة" class="record-primary">@if($campaign->trashed())<strong>{{ $campaign->name }}</strong>@else<a href="{{ route('campaigns.show', $campaign) }}"><strong>{{ $campaign->name }}</strong></a>@endif<small class="record-secondary" dir="ltr">{{ $campaign->code }}</small></td>
                        <td data-label="المدة"><span class="distribution-date">{{ $campaign->start_date->format('Y-m-d') }}</span><small class="record-secondary distribution-date">{{ $campaign->end_date->format('Y-m-d') }}</small></td>
                        <td data-label="الجهات">
                            @if($campaign->organizations->isEmpty())
                                <span class="campaign-organizations-empty">—</span>
                            @else
                                <div class="campaign-organizations">
                                    @foreach($campaign->organizations->take(2) as $organization)
                                        <span title="{{ $organization->name_ar }}">{{ $organization->name_ar }}</span>
                                    @endforeach
                                    @if($campaign->organizations->count() > 2)
                                        <small>+{{ $campaign->organizations->count() - 2 }} جهات</small>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td data-label="الهدف">{{ $campaign->target_families ? number_format($campaign->target_families).' عائلة' : 'غير محدد' }}</td>
                        <td data-label="العمليات"><strong>{{ number_format($campaign->donations_count) }}</strong> تبرع<small class="record-secondary">{{ number_format($campaign->distributions_count) }} توزيع</small></td>
                        <td data-label="الحالة"><span class="status-badge campaign-status--{{ $campaign->trashed() ? 'archived' : $campaign->status }}">{{ $campaign->statusLabel() }}</span></td>
                        <td data-label="إجراءات" class="actions-cell">
                            @php($hasHistory = $campaign->donation_history_count > 0 || $campaign->distributions_count > 0)
                            <div class="campaign-row-actions">
                            @if($campaign->trashed())
                                @if(auth()->user()->hasPermission('campaigns.archive'))<form action="{{ route('campaigns.restore', $campaign->id) }}" method="POST" class="inline">@csrf @include('partials.list-return')<button class="link-action link-restore">@include('partials.icon', ['name' => 'restore'])<span>استعادة</span></button></form>@endif
                            @else
                                <a href="{{ route('campaigns.show', $campaign) }}" class="link-action link-view">عرض</a>
                                @if(auth()->user()->hasPermission('campaigns.update'))<a href="{{ route('campaigns.edit', $campaign) }}" class="link-action link-edit">تعديل</a>@endif
                                @if(auth()->user()->hasPermission('campaigns.archive'))<form action="{{ route('campaigns.destroy', $campaign) }}" method="POST" class="inline" data-confirm="{{ $hasHistory ? 'أرشفة الحملة مع الاحتفاظ بالتبرعات والتوزيعات المرتبطة بها؟' : 'حذف الحملة غير المستخدمة نهائيًا؟' }}">@csrf @method('DELETE') @include('partials.list-return')<button class="link-action {{ $hasHistory ? 'link-archive' : 'link-delete' }}">@if($hasHistory) @include('partials.icon', ['name' => 'archive']) @endif<span>{{ $hasHistory ? 'أرشفة' : 'حذف نهائي' }}</span></button></form>@endif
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

@push('styles')
<style>
    .campaign-list-card .record-table th:nth-child(1){width:19%}.campaign-list-card .record-table th:nth-child(2){width:13%}.campaign-list-card .record-table th:nth-child(3){width:23%}.campaign-list-card .record-table th:nth-child(4){width:10%}.campaign-list-card .record-table th:nth-child(5){width:10%}.campaign-list-card .record-table th:nth-child(6){width:9%}.campaign-list-card .record-table th:nth-child(7){width:16%}
    .campaign-list-card .record-table tbody td{min-width:0;white-space:normal;overflow:hidden;overflow-wrap:anywhere}.campaign-list-card .record-table tbody td:nth-child(2),.campaign-list-card .record-table tbody td:nth-child(4),.campaign-list-card .record-table tbody td:nth-child(5),.campaign-list-card .record-table tbody td:nth-child(6){white-space:nowrap}.campaign-organizations{display:flex;align-items:flex-start;flex-wrap:wrap;gap:.35rem;max-width:100%}.campaign-organizations>span{display:block;max-width:100%;padding:.28rem .48rem;border:1px solid #d6e7df;border-radius:.55rem;background:#f5faf8;color:#315e52;font-size:.67rem;font-weight:750;line-height:1.55;white-space:normal;overflow-wrap:anywhere}.campaign-organizations>small{display:inline-flex;align-items:center;padding:.22rem .4rem;border-radius:999px;background:#e4f4ee;color:#08745f;font-size:.61rem;font-weight:900}.campaign-organizations-empty{color:var(--text-muted)}
    :root[data-theme="dark"] .campaign-organizations>span{border-color:var(--line);background:#153832;color:#c9ddd7}:root[data-theme="dark"] .campaign-organizations>small{background:#17483c;color:#70d7bc}
    @media(max-width:1125px){.campaign-list-card .record-table tbody td:nth-child(2),.campaign-list-card .record-table tbody td:nth-child(4),.campaign-list-card .record-table tbody td:nth-child(5),.campaign-list-card .record-table tbody td:nth-child(6){white-space:normal}}
</style>
@endpush
