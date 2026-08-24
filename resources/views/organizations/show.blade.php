@extends('layouts.app')

@section('title', $organization->name_ar)

@section('content')
    <header class="organization-hero section-gap">
        <div class="organization-hero__identity">
            <span class="organization-hero__mark" aria-hidden="true">{{ mb_substr($organization->name_ar, 0, 1) }}</span>
            <div>
                <span class="organization-hero__eyebrow">{{ $organization->typeLabel() }}</span>
                <h1>{{ $organization->name_ar }}</h1>
                @if ($organization->name_en)<p dir="ltr">{{ $organization->name_en }}</p>@endif
            </div>
        </div>
        <div class="organization-hero__actions">
            <span class="status-badge {{ $organization->is_active ? 'status-badge--active' : 'status-badge--inactive' }}">{{ $organization->statusLabel() }}</span>
            @if (auth()->user()->hasPermission('organizations.update'))
                <a href="{{ route('organizations.edit', $organization) }}" class="btn-secondary">تعديل البيانات</a>
            @endif
            <a href="{{ route('organizations.index') }}" class="btn-secondary">العودة إلى الجهات</a>
        </div>
    </header>

    <section class="stats-grid organization-stats" aria-label="ملخص الجهة">
        <article class="stat-card"><span class="stat-card__icon">ن</span><span class="stat-card__label">الحالة</span><strong class="stat-card__value organization-stat-text">{{ $organization->statusLabel() }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ت</span><span class="stat-card__label">التبرعات</span><strong class="stat-card__value">{{ number_format($donationStats['count']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ك</span><span class="stat-card__label">الوحدات المستلمة</span><strong class="stat-card__value">{{ number_format($donationStats['quantity']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ق</span><span class="stat-card__label">القيمة المسجلة</span><strong class="stat-card__value organization-stat-text">{{ number_format((float) $donationStats['value'], 2) }}</strong></article>
    </section>

    <div class="detail-grid organization-detail-grid">
        <section class="table-card detail-card">
            <div class="panel-head"><h3>بيانات الجهة</h3></div>
            <dl>
                <div><dt>النوع</dt><dd>{{ $organization->typeLabel() }}</dd></div>
                <div><dt>أسلوب الدعم</dt><dd>{{ $organization->supportTypeLabel() }}</dd></div>
                <div><dt>رقم التسجيل</dt><dd dir="ltr">{{ $organization->registration_number ?? '—' }}</dd></div>
                <div><dt>الهاتف</dt><dd dir="ltr">{{ $organization->phone ?? '—' }}</dd></div>
                <div><dt>البريد الإلكتروني</dt><dd dir="ltr">@if ($organization->email)<a href="mailto:{{ $organization->email }}" class="link-view">{{ $organization->email }}</a>@else — @endif</dd></div>
                <div><dt>الموقع الإلكتروني</dt><dd dir="ltr">@if ($organization->website)<a href="{{ $organization->website }}" target="_blank" rel="noopener" class="link-view">{{ $organization->website }}</a>@else — @endif</dd></div>
                <div><dt>العنوان</dt><dd>{{ $organization->address ?? '—' }}</dd></div>
                <div><dt>أضيفت بواسطة</dt><dd>{{ $organization->createdBy?->name ?? 'النظام' }}</dd></div>
            </dl>
        </section>

        <section class="table-card detail-card">
            <div class="panel-head"><h3>ملاحظات</h3></div>
            <p class="organization-notes">{{ $organization->notes ?: 'لا توجد ملاحظات مسجلة لهذه الجهة.' }}</p>
            <div class="organization-next-step"><span>ملخص الدعم</span><strong>{{ number_format($donationStats['received']) }} تبرعاً تم استلامه</strong><small>تظهر أدناه أحدث التبرعات المرتبطة بهذه الجهة.</small></div>
        </section>
    </div>

    <section class="table-card record-list-card organization-contacts-card">
        <div class="panel-head"><h3>جهات التواصل</h3></div>
        @include('partials.table-card-open')
        <table class="table-cards record-table">
            <thead><tr><th>الاسم</th><th>المسمى الوظيفي</th><th>الهاتف</th><th>البريد الإلكتروني</th><th>الصفة</th></tr></thead>
            <tbody>
                @forelse ($organization->contacts as $contact)
                    <tr>
                        <td data-label="الاسم" class="record-primary"><strong>{{ $contact->name }}</strong></td>
                        <td data-label="المسمى الوظيفي">{{ $contact->job_title ?? '—' }}</td>
                        <td data-label="الهاتف" dir="ltr">{{ $contact->phone ?? '—' }}</td>
                        <td data-label="البريد الإلكتروني" dir="ltr">@if ($contact->email)<a href="mailto:{{ $contact->email }}" class="link-view">{{ $contact->email }}</a>@else — @endif</td>
                        <td data-label="الصفة"><span class="organization-type-badge">{{ $contact->is_primary ? 'رئيسية' : 'إضافية' }}</span></td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="5">لا توجد جهة تواصل مسجلة.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
    </section>

    @if($organization->supportsVouchers())
    <section class="table-card record-list-card organization-donations-card">
        <div class="panel-head"><h3>المخازن المدعومة بالكبونات</h3></div>
        @include('partials.table-card-open')
        <table class="table-cards record-table"><thead><tr><th>المخزن</th><th>الموقع</th></tr></thead><tbody>
            @forelse($organization->sponsoredWarehouses as $sponsoredWarehouse)
                <tr><td data-label="المخزن" class="record-primary"><a href="{{ route('warehouses.show', $sponsoredWarehouse) }}"><strong>{{ $sponsoredWarehouse->warehouse_name }}</strong></a></td><td data-label="الموقع">{{ $sponsoredWarehouse->location ?? '—' }}</td></tr>
            @empty<tr class="empty-row"><td colspan="2">لم يُربط أي مخزن بهذه الجهة بعد — يتم الربط تلقائياً عند اعتماد استلام تبرع بكبونات مرتبط بمخزن.</td></tr>@endforelse
        </tbody></table>
        @include('partials.table-card-close')
    </section>
    @endif

    <section class="table-card record-list-card organization-donations-card">
        <div class="panel-head"><h3>أحدث التبرعات</h3>@if(auth()->user()->hasPermission('donations.create'))<a href="{{ route('donations.create', ['organization_id' => $organization->id]) }}" class="link-view">+ تبرع جديد</a>@endif</div>
        @include('partials.table-card-open')
        <table class="table-cards record-table"><thead><tr><th>رقم التبرع</th><th>النوع</th><th>المخزن</th><th>التاريخ</th><th>الحالة</th></tr></thead><tbody>
            @forelse($organization->donations as $donation)
                <tr><td data-label="رقم التبرع" class="record-primary"><a href="{{ route('donations.show', $donation) }}"><strong dir="ltr">{{ $donation->donation_number }}</strong></a></td><td data-label="النوع">{{ $donation->typeLabel() }}</td><td data-label="المخزن">{{ $donation->warehouse?->warehouse_name ?? 'لا ينطبق' }}</td><td data-label="التاريخ" dir="ltr">{{ $donation->donation_date->format('Y-m-d') }}</td><td data-label="الحالة"><span class="status-badge donation-status--{{ $donation->status }}">{{ $donation->statusLabel() }}</span></td></tr>
            @empty<tr class="empty-row"><td colspan="5">لا توجد تبرعات مرتبطة بهذه الجهة بعد.</td></tr>@endforelse
        </tbody></table>
        @include('partials.table-card-close')
    </section>

    <section class="table-card record-list-card organization-donations-card">
        <div class="panel-head"><h3>الحملات والمشاريع</h3>@if(auth()->user()->hasPermission('campaigns.create'))<a href="{{ route('campaigns.create') }}" class="link-view">+ حملة جديدة</a>@endif</div>
        @include('partials.table-card-open')
        <table class="table-cards record-table"><thead><tr><th>الحملة</th><th>الرمز</th><th>المدة</th><th>الهدف</th><th>الحالة</th></tr></thead><tbody>
            @forelse($organization->campaigns as $campaign)
                <tr><td data-label="الحملة" class="record-primary"><a href="{{ route('campaigns.show', $campaign) }}"><strong>{{ $campaign->name }}</strong></a></td><td data-label="الرمز" dir="ltr">{{ $campaign->code }}</td><td data-label="المدة" dir="ltr">{{ $campaign->start_date->format('Y-m-d') }} → {{ $campaign->end_date->format('Y-m-d') }}</td><td data-label="الهدف">{{ $campaign->target_families ? number_format($campaign->target_families).' عائلة' : '—' }}</td><td data-label="الحالة"><span class="status-badge campaign-status--{{ $campaign->status }}">{{ $campaign->statusLabel() }}</span></td></tr>
            @empty<tr class="empty-row"><td colspan="5">لا توجد حملات مرتبطة بهذه الجهة بعد.</td></tr>@endforelse
        </tbody></table>
        @include('partials.table-card-close')
    </section>
@endsection
