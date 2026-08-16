@extends('layouts.app')

@section('title', 'تفاصيل التبرع')

@section('content')
    <header class="donation-hero section-gap">
        <div>
            <span class="donation-hero__eyebrow">{{ $donation->typeLabel() }}</span>
            <h1 dir="ltr">{{ $donation->donation_number }}</h1>
            <p>مقدم من @if($donation->organization->trashed())<span>{{ $donation->organization->name_ar }} — مؤرشفة</span>@else<a href="{{ route('organizations.show', $donation->organization) }}">{{ $donation->organization->name_ar }}</a>@endif</p>
        </div>
        <div class="donation-hero__actions">
            <span class="status-badge donation-status--{{ $donation->status }}">{{ $donation->statusLabel() }}</span>
            @if($donation->isDraft())
                @if(auth()->user()->hasPermission('donations.update'))<a href="{{ route('donations.edit', $donation) }}" class="btn-secondary">تعديل المسودة</a>@endif
                @if(auth()->user()->hasPermission('donations.receive'))<form action="{{ route('donations.receive', $donation) }}" method="POST" data-confirm="اعتماد استلام التبرع وإضافة جميع الكميات إلى المخزون؟ لا يمكن تعديل العملية بعد ذلك.">@csrf<button type="submit" class="btn-primary">اعتماد الاستلام</button></form>@endif
            @endif
        </div>
    </header>

    <section class="stats-grid donation-stats" aria-label="ملخص التبرع">
        <article class="stat-card"><span class="stat-card__icon">ص</span><span class="stat-card__label">عدد الأصناف</span><strong class="stat-card__value">{{ number_format($donation->items->count()) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ك</span><span class="stat-card__label">إجمالي الوحدات</span><strong class="stat-card__value">{{ number_format($donation->items->sum('quantity')) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ق</span><span class="stat-card__label">القيمة التقديرية</span><strong class="stat-card__value donation-value">{{ $donation->estimated_value !== null ? number_format((float) $donation->estimated_value, 2).' '.$donation->currency : '—' }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ت</span><span class="stat-card__label">تاريخ التبرع</span><strong class="stat-card__value donation-value" dir="ltr">{{ $donation->donation_date->format('Y-m-d') }}</strong></article>
    </section>

    <div class="detail-grid donation-detail-grid">
        <section class="table-card detail-card"><div class="panel-head"><h3>بيانات التبرع</h3></div><dl>
            <div><dt>الجهة</dt><dd>@if($donation->organization->trashed()){{ $donation->organization->name_ar }} — مؤرشفة@else<a href="{{ route('organizations.show', $donation->organization) }}" class="link-view">{{ $donation->organization->name_ar }}</a>@endif</dd></div>
            <div><dt>الحملة</dt><dd>@if($donation->campaign && !$donation->campaign->trashed())<a href="{{ route('campaigns.show', $donation->campaign) }}" class="link-view">{{ $donation->campaign->name }}</a>@else{{ $donation->campaign?->name ?? 'تبرع عام' }}@endif</dd></div>
            <div><dt>النوع</dt><dd>{{ $donation->typeLabel() }}</dd></div>
            <div><dt>مخزن الاستلام</dt><dd>{{ $donation->warehouse?->warehouse_name ?? 'لا ينطبق' }}</dd></div>
            <div><dt>أنشأها</dt><dd>{{ $donation->createdBy?->name ?? 'النظام' }}</dd></div>
            <div><dt>اعتمدها</dt><dd>{{ $donation->receivedBy?->name ?? 'لم تعتمد بعد' }}</dd></div>
            <div><dt>وقت الاعتماد</dt><dd dir="ltr">{{ $donation->received_at?->format('Y-m-d H:i') ?? '—' }}</dd></div>
        </dl></section>
        <section class="table-card detail-card"><div class="panel-head"><h3>الملاحظات</h3></div><p class="organization-notes">{{ $donation->notes ?: 'لا توجد ملاحظات مسجلة.' }}</p>
            @if($donation->isDraft())<div class="donation-review-note"><strong>مسودة بانتظار الاعتماد</strong><span>لم تتغير كميات المخزون بعد. راجع الأصناف ثم اعتمد الاستلام.</span></div>@else<div class="donation-review-note donation-review-note--received"><strong>تم تحديث المخزون</strong><span>أضيفت الكميات وسُجلت حركة مستقلة لكل صنف.</span></div>@endif
        </section>
    </div>

    @if($donation->donation_type === 'in_kind')
        <section class="table-card record-list-card donation-items-card">
            <div class="panel-head"><h3>أصناف التبرع</h3></div>
            @include('partials.table-card-open')
            <table class="table-cards record-table"><thead><tr><th>الصنف</th><th>الكمية</th><th>قيمة الوحدة</th><th>رقم الدفعة</th><th>الانتهاء</th><th>ملاحظة</th></tr></thead><tbody>
                @forelse($donation->items as $item)
                    <tr><td data-label="الصنف" class="record-primary"><strong>{{ $item->item_name }}</strong></td><td data-label="الكمية"><span class="quantity-badge">{{ number_format($item->quantity) }} وحدة</span></td><td data-label="قيمة الوحدة">{{ $item->unit_value !== null ? number_format((float) $item->unit_value, 2).' '.$donation->currency : '—' }}</td><td data-label="رقم الدفعة" dir="ltr">@if($item->inventoryBatch)<a href="{{ route('inventory-batches.show', $item->inventoryBatch) }}" class="link-view">{{ $item->inventoryBatch->batch_number }}</a>@else{{ $item->batch_number ?? '—' }}@endif</td><td data-label="الانتهاء" dir="ltr">{{ $item->expiry_date?->format('Y-m-d') ?? '—' }}</td><td data-label="ملاحظة">{{ $item->notes ?? '—' }}</td></tr>
                @empty<tr class="empty-row"><td colspan="6">لا توجد أصناف في هذه المسودة.</td></tr>@endforelse
            </tbody></table>
            @include('partials.table-card-close')
        </section>
    @endif
@endsection
