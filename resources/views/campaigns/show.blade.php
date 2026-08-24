@extends('layouts.app')

@section('title', $campaign->name)

@section('content')
    <header class="campaign-hero section-gap">
        <div class="campaign-hero__content">
            <span class="campaign-hero__eyebrow" dir="ltr">{{ $campaign->code }}</span>
            <h1>{{ $campaign->name }}</h1>
            <p>{{ $campaign->description ?: 'حملة مسجلة لمتابعة التمويل والتبرعات والتوزيعات والأثر.' }}</p>
            <div class="campaign-hero__meta">
                <span>{{ $campaign->location ?: 'كل المناطق' }}</span>
                <span dir="ltr">{{ $campaign->start_date->format('Y-m-d') }} → {{ $campaign->end_date->format('Y-m-d') }}</span>
                <span>{{ $campaign->manager?->name ?: 'دون مسؤول محدد' }}</span>
            </div>
        </div>
        <div class="campaign-hero__actions">
            <span class="status-badge campaign-status--{{ $campaign->status }}">{{ $campaign->statusLabel() }}</span>
            @if(auth()->user()->hasPermission('campaigns.update'))<a href="{{ route('campaigns.edit', $campaign) }}" class="btn-secondary">تعديل الحملة</a>@endif
            <a href="{{ route('campaigns.index') }}" class="btn-secondary">العودة إلى الحملات</a>
        </div>
    </header>

    <section class="stats-grid campaign-stats" aria-label="مؤشرات الحملة">
        <article class="stat-card"><span class="stat-card__icon">ق</span><span class="stat-card__label">قيمة مستلمة</span><strong class="stat-card__value campaign-stat-value">{{ number_format((float) $stats['received_value'], 2) }} <small>{{ $campaign->currency }}</small></strong></article>
        <article class="stat-card"><span class="stat-card__icon">و</span><span class="stat-card__label">وحدات مستلمة</span><strong class="stat-card__value">{{ number_format($stats['received_units']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ص</span><span class="stat-card__label">وحدات موزعة</span><strong class="stat-card__value">{{ number_format($stats['distributed_units']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ع</span><span class="stat-card__label">عائلات مستفيدة</span><strong class="stat-card__value">{{ number_format($stats['families_reached']) }}</strong></article>
    </section>

    <section class="campaign-progress-card">
        <div class="campaign-progress-card__head"><div><span>تقدم الوصول للعائلات</span><strong>{{ number_format($stats['families_reached']) }} من {{ $campaign->target_families ? number_format($campaign->target_families) : 'هدف غير محدد' }}</strong></div>@if($stats['progress'] !== null)<b>{{ $stats['progress'] }}%</b>@endif</div>
        <div class="campaign-progress-track" role="progressbar" aria-valuenow="{{ $stats['progress'] ?? 0 }}" aria-valuemin="0" aria-valuemax="100"><span style="width: {{ $stats['progress'] ?? 0 }}%"></span></div>
    </section>

    <div class="detail-grid campaign-detail-grid">
        <section class="table-card detail-card">
            <div class="panel-head"><h3>بيانات المشروع</h3></div>
            <dl>
                <div><dt>الحالة</dt><dd>{{ $campaign->statusLabel() }}</dd></div>
                <div><dt>الميزانية</dt><dd dir="ltr">{{ $campaign->budget !== null ? number_format((float) $campaign->budget, 2).' '.$campaign->currency : '—' }}</dd></div>
                <div><dt>مسؤول الحملة</dt><dd>{{ $campaign->manager?->name ?? '—' }}</dd></div>
                <div><dt>منطقة التنفيذ</dt><dd>{{ $campaign->location ?? '—' }}</dd></div>
                <div><dt>أضيفت بواسطة</dt><dd>{{ $campaign->createdBy?->name ?? 'النظام' }}</dd></div>
                <div><dt>المدة</dt><dd dir="ltr">{{ $campaign->start_date->diffInDays($campaign->end_date) + 1 }} days</dd></div>
            </dl>
        </section>
        <section class="table-card detail-card campaign-funders-card">
            <div class="panel-head"><h3>الجهات الممولة والشريكة</h3></div>
            <div class="campaign-funder-list">
                @forelse($campaign->organizations as $organization)
                    <a href="{{ route('organizations.show', $organization) }}"><span>{{ mb_substr($organization->name_ar, 0, 1) }}</span><div><strong>{{ $organization->name_ar }}</strong><small>{{ $organization->typeLabel() }}</small></div></a>
                @empty<p class="empty-state">لم تُربط جهة داعمة بهذه الحملة بعد.</p>@endforelse
            </div>
        </section>
    </div>

    <section class="table-card record-list-card campaign-record-card">
        <div class="panel-head"><h3>أحدث التبرعات</h3>@if(auth()->user()->hasPermission('donations.create'))<a href="{{ route('donations.create', ['campaign_id' => $campaign->id]) }}" class="link-view">+ تبرع للحملة</a>@endif</div>
        @include('partials.table-card-open')
        <table class="table-cards record-table"><thead><tr><th>رقم التبرع</th><th>الجهة</th><th>النوع</th><th>القيمة</th><th>التاريخ</th><th>الحالة</th></tr></thead><tbody>
            @forelse($campaign->donations as $donation)
                <tr><td data-label="رقم التبرع" class="record-primary"><a href="{{ route('donations.show', $donation) }}"><strong dir="ltr">{{ $donation->donation_number }}</strong></a></td><td data-label="الجهة">{{ $donation->organization->name_ar }}</td><td data-label="النوع">{{ $donation->typeLabel() }}</td><td data-label="القيمة" dir="ltr">{{ $donation->estimated_value !== null ? number_format((float) $donation->estimated_value, 2).' '.$donation->currency : '—' }}</td><td data-label="التاريخ" dir="ltr">{{ $donation->donation_date->format('Y-m-d') }}</td><td data-label="الحالة"><span class="status-badge donation-status--{{ $donation->status }}">{{ $donation->statusLabel() }}</span></td></tr>
            @empty<tr class="empty-row"><td colspan="6">لا توجد تبرعات مرتبطة بهذه الحملة بعد.</td></tr>@endforelse
        </tbody></table>
        @include('partials.table-card-close')
    </section>

    <section class="table-card record-list-card campaign-record-card">
        <div class="panel-head"><h3>أحدث التوزيعات</h3>@if(auth()->user()->hasPermission('distributions.create'))<a href="{{ route('distributions.create', ['campaign_id' => $campaign->id]) }}" class="link-view">+ توزيع للحملة</a>@endif</div>
        @include('partials.table-card-open')
        <table class="table-cards record-table"><thead><tr><th>العائلة</th><th>الصنف</th><th>الكمية</th><th>التاريخ</th><th>المسجل</th></tr></thead><tbody>
            @forelse($campaign->distributions as $distribution)
                <tr><td data-label="العائلة" class="record-primary"><a href="{{ route('families.show', $distribution->family) }}"><strong>{{ $distribution->family->family_name }}</strong></a></td><td data-label="الصنف">{{ $distribution->item?->item_name ?? 'صنف محذوف' }}</td><td data-label="الكمية"><span class="quantity-badge">{{ number_format($distribution->quantity_distributed) }} وحدة</span></td><td data-label="التاريخ" dir="ltr">{{ $distribution->distribution_date->format('Y-m-d') }}</td><td data-label="المسجل">{{ $distribution->user?->name ?? '—' }}</td></tr>
            @empty<tr class="empty-row"><td colspan="5">لا توجد توزيعات مرتبطة بهذه الحملة بعد.</td></tr>@endforelse
        </tbody></table>
        @include('partials.table-card-close')
    </section>
@endsection
