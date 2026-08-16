@extends('layouts.app')

@section('title', $inventory->item_name)

@section('content')
    @php
        $nextExpiryBatch = $activeBatches->first(fn ($batch) => $batch->expiry_date !== null);
        $trackedQuantity = (int) $activeBatches->sum('quantity_remaining');
    @endphp

    <header class="inventory-profile-hero inventory-profile-hero--{{ $stockState['key'] }}">
        <div class="inventory-profile-hero__main">
            <span class="inventory-profile-hero__eyebrow">ملف الصنف — {{ $inventory->warehouse->warehouse_name }}</span>
            <h1>{{ $inventory->item_name }}</h1>
            <div class="inventory-profile-hero__meta">
                <span><b>المخزن</b> {{ $inventory->warehouse->warehouse_name }}</span>
                <span><b>الموقع</b> {{ $inventory->warehouse->location ?: 'غير محدد' }}</span>
                <span><b>أقرب صلاحية</b> <i dir="ltr">{{ $nextExpiryBatch?->expiry_date?->format('Y-m-d') ?? '—' }}</i></span>
            </div>
        </div>
        <div class="inventory-profile-hero__quantity"><span>الرصيد الحالي</span><strong>{{ number_format($inventory->quantity) }}</strong><small>وحدة متاحة</small></div>
        <div class="inventory-profile-hero__actions"><span class="inventory-health inventory-health--{{ $stockState['key'] }}">{{ $stockState['label'] }}</span>@if(auth()->user()->hasPermission('inventories.update'))<a href="{{ route('inventories.edit', $inventory) }}" class="btn-secondary">تعديل الصنف</a>@endif<a href="{{ route('inventories.index') }}" class="inventory-hero-link">كل المخزون</a></div>
    </header>

    <section class="stats-grid inventory-profile-stats" aria-label="ملخص الصنف">
        <article class="stat-card"><span class="stat-card__icon">د</span><span class="stat-card__label">الدفعات النشطة</span><strong class="stat-card__value">{{ number_format($activeBatches->count()) }}</strong><small>{{ number_format($trackedQuantity) }} وحدة متتبعة</small></article>
        <article class="stat-card"><span class="stat-card__icon">ص</span><span class="stat-card__label">إجمالي ما وُزّع</span><strong class="stat-card__value">{{ number_format($distributedTotal) }}</strong><small>{{ number_format($outflowLast30Days) }} خلال 30 يوماً</small></article>
        <article class="stat-card"><span class="stat-card__icon">و</span><span class="stat-card__label">وارد من التبرعات</span><strong class="stat-card__value">{{ number_format($receivedTotal) }}</strong><small>{{ number_format($donationItems->count()) }} سجلات حديثة</small></article>
        <article class="stat-card"><span class="stat-card__icon">ي</span><span class="stat-card__label">تغطية الرصيد المقدرة</span><strong class="stat-card__value">{{ $estimatedRunwayDays === null ? '—' : number_format($estimatedRunwayDays) }}</strong><small>{{ $estimatedRunwayDays === null ? 'لا يوجد صرف حديث' : 'يوم وفق آخر 30 يوماً' }}</small></article>
    </section>

    <section class="inventory-insight-grid">
        <article class="inventory-health-card">
            <div class="panel-head"><h3>سلامة الرصيد والدفعات</h3><a href="{{ route('alerts.index', ['search' => $inventory->item_name]) }}" class="link-view">التنبيهات</a></div>
            <div class="inventory-health-card__body">
                <div class="inventory-stock-gauge inventory-stock-gauge--{{ $stockState['key'] }}"><span>الحالة</span><strong>{{ $stockState['label'] }}</strong><small>حد الانخفاض: {{ number_format($lowStockThreshold) }}</small></div>
                <dl class="inventory-health-list">
                    <div><dt>الرصيد المسجل</dt><dd>{{ number_format($inventory->quantity) }}</dd></div>
                    <div class="{{ $trackedQuantity !== $inventory->quantity ? 'is-alert' : '' }}"><dt>رصيد الدفعات</dt><dd>{{ number_format($trackedQuantity) }}</dd></div>
                    <div class="{{ $expiredBatches->sum('quantity_remaining') > 0 ? 'is-danger' : '' }}"><dt>منتهي الصلاحية</dt><dd>{{ number_format($expiredBatches->sum('quantity_remaining')) }}</dd></div>
                    <div class="{{ $expiringBatches->sum('quantity_remaining') > 0 ? 'is-warning' : '' }}"><dt>ينتهي خلال {{ $expiryWarningDays }} يوماً</dt><dd>{{ number_format($expiringBatches->sum('quantity_remaining')) }}</dd></div>
                </dl>
            </div>
        </article>

        <article class="inventory-trend-card">
            <div class="panel-head"><h3>الصرف خلال آخر 6 أشهر</h3><span>{{ number_format($distributionTrend->sum('quantity')) }} وحدة</span></div>
            <div class="inventory-trend-bars" aria-label="رسم توزيع الكميات شهرياً">
                @foreach($distributionTrend as $month)
                    <div class="inventory-trend-bars__item"><span>{{ number_format($month['quantity']) }}</span><div><i style="height: {{ max(5, round(($month['quantity'] / $trendPeak) * 100)) }}%"></i></div><small dir="ltr">{{ $month['label'] }}</small></div>
                @endforeach
            </div>
        </article>
    </section>

    <section class="table-card record-list-card inventory-batches-profile">
        <div class="panel-head"><div><span class="panel-kicker">FEFO</span><h3>دفعات الصنف</h3></div><a href="{{ route('inventory-batches.index', ['inventory_id' => $inventory->id]) }}" class="link-view">عرض كل الدفعات</a></div>
        @include('partials.table-card-open')
        <table class="table-cards record-table"><thead><tr><th>رقم الدفعة</th><th>المستلم</th><th>المتبقي</th><th>نسبة المتبقي</th><th>الصلاحية</th><th>الحالة</th><th>تفاصيل</th></tr></thead><tbody>
            @forelse($batches as $batch)
                @php($remainingPercent = $batch->quantity_received > 0 ? round(($batch->quantity_remaining / $batch->quantity_received) * 100) : 0)
                <tr><td data-label="رقم الدفعة" class="record-primary"><strong dir="ltr">{{ $batch->batch_number ?: '#'.$batch->id }}</strong></td><td data-label="المستلم">{{ number_format($batch->quantity_received) }}</td><td data-label="المتبقي"><span class="quantity-badge">{{ number_format($batch->quantity_remaining) }}</span></td><td data-label="نسبة المتبقي"><div class="batch-balance-progress"><span style="width: {{ min(100, $remainingPercent) }}%"></span></div><small>{{ $remainingPercent }}%</small></td><td data-label="الصلاحية" dir="ltr" class="{{ $batch->isExpired() ? 'text-danger' : '' }}">{{ $batch->expiry_date?->format('Y-m-d') ?? '—' }}</td><td data-label="الحالة"><span class="status-badge batch-status--{{ $batch->status }} {{ $batch->isExpired() ? 'batch-status--expired' : '' }}">{{ $batch->isExpired() ? 'منتهية' : $batch->statusLabel() }}</span></td><td data-label="تفاصيل"><a href="{{ route('inventory-batches.show', $batch) }}" class="link-view">عرض</a></td></tr>
            @empty<tr class="empty-row"><td colspan="7">لا توجد دفعات مسجلة لهذا الصنف.</td></tr>@endforelse
        </tbody></table>
        @include('partials.table-card-close')
    </section>

    <section class="inventory-operations-grid">
        <article class="table-card record-list-card">
            <div class="panel-head"><h3>آخر التوزيعات</h3><a href="{{ route('distributions.index', ['search' => $inventory->item_name]) }}" class="link-view">كل التوزيعات</a></div>
            @include('partials.table-card-open')<table class="table-cards record-table compact-record-table"><thead><tr><th>العائلة</th><th>الكمية</th><th>التاريخ</th><th>الحملة</th></tr></thead><tbody>
                @forelse($distributions as $distribution)<tr><td data-label="العائلة" class="record-primary"><a href="{{ route('families.show', $distribution->family) }}"><strong>{{ $distribution->family->family_name }}</strong></a></td><td data-label="الكمية"><span class="quantity-badge">{{ number_format($distribution->quantity_distributed) }}</span></td><td data-label="التاريخ" dir="ltr">{{ $distribution->distribution_date->format('Y-m-d') }}</td><td data-label="الحملة">{{ $distribution->campaign?->name ?? '—' }}</td></tr>@empty<tr class="empty-row"><td colspan="4">لم يسجل توزيع لهذا الصنف بعد.</td></tr>@endforelse
            </tbody></table>@include('partials.table-card-close')
        </article>

        <article class="table-card record-list-card">
            <div class="panel-head"><h3>مصادر التوريد</h3><span>{{ number_format($receivedTotal) }} وحدة</span></div>
            @include('partials.table-card-open')<table class="table-cards record-table compact-record-table"><thead><tr><th>رقم التبرع</th><th>الجهة</th><th>الكمية</th><th>التاريخ</th></tr></thead><tbody>
                @forelse($donationItems as $item)<tr><td data-label="رقم التبرع" class="record-primary"><a href="{{ route('donations.show', $item->donation) }}"><strong dir="ltr">{{ $item->donation->donation_number }}</strong></a></td><td data-label="الجهة">{{ $item->donation->organization?->name_ar ?? $item->donation->organization?->name_en ?? '—' }}</td><td data-label="الكمية"><span class="quantity-badge">{{ number_format($item->quantity) }}</span></td><td data-label="التاريخ" dir="ltr">{{ $item->donation->donation_date->format('Y-m-d') }}</td></tr>@empty<tr class="empty-row"><td colspan="4">لا توجد توريدات مرتبطة بهذا الصنف.</td></tr>@endforelse
            </tbody></table>@include('partials.table-card-close')
        </article>
    </section>

    <section class="table-card record-list-card inventory-transfer-history">
        <div class="panel-head"><h3>النقل بين المخازن</h3><a href="{{ route('stock-transfers.index', ['search' => $inventory->item_name]) }}" class="link-view">كل عمليات النقل</a></div>
        @include('partials.table-card-open')<table class="table-cards record-table"><thead><tr><th>رقم النقل</th><th>الاتجاه</th><th>المسار</th><th>الكمية</th><th>التاريخ</th><th>الحالة</th></tr></thead><tbody>
            @forelse($transferItems as $item)
                @php($incoming = $item->destination_inventory_id === $inventory->id)
                <tr><td data-label="رقم النقل" class="record-primary"><a href="{{ route('stock-transfers.show', $item->stockTransfer) }}"><strong dir="ltr">{{ $item->stockTransfer->transfer_number }}</strong></a></td><td data-label="الاتجاه"><span class="transfer-direction transfer-direction--{{ $incoming ? 'in' : 'out' }}">{{ $incoming ? 'وارد' : 'صادر' }}</span></td><td data-label="المسار">{{ $item->stockTransfer->sourceWarehouse->warehouse_name }} ← {{ $item->stockTransfer->destinationWarehouse->warehouse_name }}</td><td data-label="الكمية">{{ number_format($item->quantity) }}</td><td data-label="التاريخ" dir="ltr">{{ $item->stockTransfer->transfer_date->format('Y-m-d') }}</td><td data-label="الحالة"><span class="status-badge transfer-status--{{ $item->stockTransfer->status }}">{{ $item->stockTransfer->statusLabel() }}</span></td></tr>
            @empty<tr class="empty-row"><td colspan="6">لا توجد عمليات نقل مرتبطة بهذا الصنف.</td></tr>@endforelse
        </tbody></table>@include('partials.table-card-close')
    </section>

    <section class="inventory-movement-card">
        <div class="panel-head"><div><span class="panel-kicker">Audit trail</span><h3>سجل حركة الكمية</h3></div><span>{{ number_format($movements->count()) }} حركة حديثة</span></div>
        <div class="inventory-movement-list">
            @forelse($movements as $movement)
                <article class="inventory-movement inventory-movement--{{ $movement->quantity_change > 0 ? 'in' : ($movement->quantity_change < 0 ? 'out' : 'neutral') }}">
                    <span class="inventory-movement__marker">{{ $movement->quantity_change > 0 ? '+' : ($movement->quantity_change < 0 ? '−' : '•') }}</span>
                    <div><span>{{ $movement->typeLabel() }}</span><h4>{{ $movement->note ?: 'حركة مخزون مسجلة' }}</h4><small>{{ $movement->user?->name ?? 'النظام' }} — <i dir="ltr">{{ $movement->created_at->format('Y-m-d H:i') }}</i></small></div>
                    <div class="inventory-movement__numbers"><strong dir="ltr">{{ $movement->quantity_change > 0 ? '+' : '' }}{{ number_format($movement->quantity_change) }}</strong><span>الرصيد بعد الحركة: {{ number_format($movement->balance_after) }}</span></div>
                </article>
            @empty<div class="alert-empty"><span>•</span><h2>لا توجد حركات مسجلة</h2><p>ستظهر هنا كل زيادة أو صرف أو نقل أو تسوية جرد.</p></div>@endforelse
        </div>
    </section>
@endsection
