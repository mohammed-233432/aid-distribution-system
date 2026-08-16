@extends('layouts.app')

@section('title', 'التبرعات')

@section('content')
    <div class="page-toolbar">
        <p>تسجيل الدعم الوارد من الجهات واعتماد إضافته إلى المخزون</p>
        @if(auth()->user()->hasPermission('donations.create'))<a href="{{ route('donations.create') }}" class="btn-primary">+ تسجيل تبرع</a>@endif
    </div>

    <section class="stats-grid donation-stats" aria-label="ملخص التبرعات">
        <article class="stat-card"><span class="stat-card__icon">ت</span><span class="stat-card__label">إجمالي التبرعات</span><strong class="stat-card__value">{{ number_format($stats['total']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">م</span><span class="stat-card__label">مسودات للمراجعة</span><strong class="stat-card__value">{{ number_format($stats['draft']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">س</span><span class="stat-card__label">تم استلامها</span><strong class="stat-card__value">{{ number_format($stats['received']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ق</span><span class="stat-card__label">القيمة المسجلة</span><strong class="stat-card__value donation-value">{{ number_format((float) $stats['value'], 2) }}</strong></article>
    </section>

    <form method="GET" class="search-row donation-filters">
        <div class="search-field"><label for="donationSearch">بحث</label><input id="donationSearch" name="search" value="{{ request('search') }}" placeholder="رقم التبرع أو اسم الجهة"></div>
        <div class="search-field"><label for="donationOrganization">الجهة</label><select id="donationOrganization" name="organization_id"><option value="">كل الجهات</option>@foreach($organizations as $organization)<option value="{{ $organization->id }}" @selected((int) request('organization_id') === $organization->id)>{{ $organization->name_ar }}</option>@endforeach</select></div>
        <div class="search-field"><label for="donationCampaign">الحملة</label><select id="donationCampaign" name="campaign_id"><option value="">كل الحملات</option>@foreach($campaigns as $campaign)<option value="{{ $campaign->id }}" @selected((int) request('campaign_id') === $campaign->id)>{{ $campaign->name }}</option>@endforeach</select></div>
        <div class="search-field"><label for="donationWarehouse">المخزن</label><select id="donationWarehouse" name="warehouse_id"><option value="">كل المخازن</option>@foreach($warehouses as $warehouse)<option value="{{ $warehouse->id }}" @selected((int) request('warehouse_id') === $warehouse->id)>{{ $warehouse->warehouse_name }}</option>@endforeach</select></div>
        <div class="search-field"><label for="donationType">النوع</label><select id="donationType" name="donation_type"><option value="">كل الأنواع</option>@foreach($types as $value => $label)<option value="{{ $value }}" @selected(request('donation_type') === $value)>{{ $label }}</option>@endforeach</select></div>
        <div class="search-field"><label for="donationStatus">الحالة</label><select id="donationStatus" name="status"><option value="">كل الحالات الحالية</option><option value="draft" @selected(request('status') === 'draft')>مسودة</option><option value="received" @selected(request('status') === 'received')>تم الاستلام</option><option value="cancelled" @selected(request('status') === 'cancelled')>ملغي</option><option value="archived" @selected(request('status') === 'archived')>مؤرشف</option><option value="all" @selected(request('status') === 'all')>الكل</option></select></div>
        <button type="submit" class="btn-primary">تصفية</button>
        <a href="{{ route('donations.index') }}" class="btn-secondary">إعادة ضبط</a>
    </form>

    <div class="table-card record-list-card donation-list-card mobile-limit-6">
        @include('partials.table-card-open')
        <table class="table-cards record-table">
            <thead><tr><th>رقم التبرع</th><th>الجهة</th><th>الحملة</th><th>النوع</th><th>المخزن</th><th>الكمية</th><th>التاريخ</th><th>الحالة</th><th>إجراءات</th></tr></thead>
            <tbody>
                @forelse($donations as $donation)
                    <tr>
                        <td data-label="رقم التبرع" class="record-primary">
                            @if($donation->trashed())<strong dir="ltr">{{ $donation->donation_number }}</strong>@else<a href="{{ route('donations.show', $donation) }}"><strong dir="ltr">{{ $donation->donation_number }}</strong></a>@endif
                        </td>
                        <td data-label="الجهة">{{ $donation->organization->name_ar }}</td>
                        <td data-label="الحملة">@if($donation->campaign && !$donation->campaign->trashed())<a href="{{ route('campaigns.show', $donation->campaign) }}" class="link-view">{{ $donation->campaign->name }}</a>@else{{ $donation->campaign?->name ?? '—' }}@endif</td>
                        <td data-label="النوع"><span class="organization-type-badge">{{ $donation->typeLabel() }}</span></td>
                        <td data-label="المخزن">{{ $donation->warehouse?->warehouse_name ?? 'لا ينطبق' }}</td>
                        <td data-label="الكمية"><span class="quantity-badge">{{ number_format((int) ($donation->items_sum_quantity ?? 0)) }} وحدة</span></td>
                        <td data-label="التاريخ" dir="ltr">{{ $donation->donation_date->format('Y-m-d') }}</td>
                        <td data-label="الحالة"><span class="status-badge donation-status--{{ $donation->trashed() ? 'archived' : $donation->status }}">{{ $donation->statusLabel() }}</span></td>
                        <td data-label="إجراءات" class="actions-cell">
                            <div class="donation-row-actions">
                            @if($donation->trashed())
                                @if(auth()->user()->hasPermission('donations.archive'))<form action="{{ route('donations.restore', $donation->id) }}" method="POST" class="inline">@csrf<button type="submit" class="link-action link-edit">استعادة</button></form>@endif
                            @else
                                <a href="{{ route('donations.show', $donation) }}" class="link-action link-view">عرض</a>
                                @if($donation->isDraft() && auth()->user()->hasPermission('donations.update'))<a href="{{ route('donations.edit', $donation) }}" class="link-action link-edit">تعديل</a>@endif
                                @if($donation->isDraft() && auth()->user()->hasPermission('donations.archive'))
                                    <form action="{{ route('donations.destroy', $donation) }}" method="POST" class="inline" data-confirm="أرشفة مسودة التبرع؟">@csrf @method('DELETE')<button type="submit" class="link-action link-delete">أرشفة</button></form>
                                @endif
                            @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="9">لا توجد تبرعات مطابقة للبحث.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
        @if($donations->hasPages())<div class="table-pager">{{ $donations->links() }}</div>@endif
    </div>
@endsection
