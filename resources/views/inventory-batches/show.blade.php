@extends('layouts.app')

@section('title', 'تفاصيل دفعة المخزون')

@section('content')
    <header class="donation-hero batch-hero section-gap">
        <div><span class="donation-hero__eyebrow">دفعة مخزون — {{ $batch->inventory->warehouse->warehouse_name }}</span><h1 dir="ltr">{{ $batch->batch_number ?: '#'.$batch->id }}</h1><p>{{ $batch->inventory->item_name }}</p></div>
        <div class="donation-hero__actions"><span class="status-badge batch-status--{{ $batch->status }} {{ $batch->isExpired() ? 'batch-status--expired' : '' }}">{{ $batch->isExpired() ? 'منتهية الصلاحية' : $batch->statusLabel() }}</span><a href="{{ route('inventory-batches.index', ['inventory_id' => $batch->inventory_id]) }}" class="btn-secondary">كل دفعات الصنف</a></div>
    </header>

    <section class="stats-grid batch-stats" aria-label="ملخص الدفعة">
        <article class="stat-card"><span class="stat-card__icon">و</span><span class="stat-card__label">الكمية المستلمة</span><strong class="stat-card__value">{{ number_format($batch->quantity_received) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ب</span><span class="stat-card__label">الكمية المتبقية</span><strong class="stat-card__value">{{ number_format($batch->quantity_remaining) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ص</span><span class="stat-card__label">الكمية المصروفة</span><strong class="stat-card__value">{{ number_format(max(0, $batch->quantity_received - $batch->quantity_remaining)) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ت</span><span class="stat-card__label">تاريخ الانتهاء</span><strong class="stat-card__value donation-value" dir="ltr">{{ $batch->expiry_date?->format('Y-m-d') ?? '—' }}</strong></article>
    </section>

    <div class="detail-grid batch-detail-grid">
        <section class="table-card detail-card"><div class="panel-head"><h3>بيانات الدفعة</h3></div><dl>
            <div><dt>الصنف</dt><dd>{{ $batch->inventory->item_name }}</dd></div>
            <div><dt>المخزن</dt><dd>{{ $batch->inventory->warehouse->warehouse_name }}</dd></div>
            <div><dt>تاريخ الاستلام</dt><dd dir="ltr">{{ $batch->received_at->format('Y-m-d H:i') }}</dd></div>
            <div><dt>أدخلها</dt><dd>{{ $batch->createdBy?->name ?? 'النظام' }}</dd></div>
            <div><dt>المصدر</dt><dd>
                @if($batch->source instanceof \App\Models\Donation)
                    <a href="{{ route('donations.show', $batch->source) }}" class="link-view">تبرع {{ $batch->source->donation_number }}</a>
                @elseif($batch->source instanceof \App\Models\Inventory)
                    تعديل أو رصيد يدوي
                @else
                    رصيد سابق للنظام
                @endif
            </dd></div>
        </dl></section>
        <section class="table-card detail-card"><div class="panel-head"><h3>ملاحظات الدفعة</h3></div><p class="organization-notes">{{ $batch->notes ?: 'لا توجد ملاحظات مسجلة.' }}</p><div class="batch-fefo-note"><strong>أولوية الصرف FEFO</strong><span>يصرف النظام الدفعات الأقرب انتهاءً أولاً، ثم الدفعات التي لا تحمل تاريخ صلاحية.</span></div></section>
    </div>

    <section class="table-card record-list-card batch-allocations-card">
        <div class="panel-head"><h3>التوزيعات التي استهلكت من الدفعة</h3></div>
        @include('partials.table-card-open')
        <table class="table-cards record-table"><thead><tr><th>العائلة</th><th>الكمية</th><th>تاريخ التوزيع</th><th>الموزع</th><th>السند</th></tr></thead><tbody>
            @forelse($batch->allocations as $allocation)
                @if($allocation->distribution)
                    <tr><td data-label="العائلة" class="record-primary"><strong>{{ $allocation->distribution->family->family_name }}</strong></td><td data-label="الكمية"><span class="quantity-badge">{{ number_format($allocation->quantity) }} وحدة</span></td><td data-label="تاريخ التوزيع" dir="ltr">{{ $allocation->distribution->distribution_date->format('Y-m-d') }}</td><td data-label="الموزع">{{ $allocation->distribution->user?->name ?? '—' }}</td><td data-label="السند"><a href="{{ route('distributions.receipt', $allocation->distribution) }}" class="link-view" target="_blank" rel="noopener">عرض السند</a></td></tr>
                @endif
            @empty<tr class="empty-row"><td colspan="5">لم يُصرف من هذه الدفعة بعد.</td></tr>@endforelse
        </tbody></table>
        @include('partials.table-card-close')
    </section>
@endsection
