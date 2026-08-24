@extends('layouts.app')

@section('title', 'نقل المخزون')

@section('content')
    <div class="page-toolbar"><div><strong>حركة الأصناف بين المخازن</strong><p>متابعة الشحنات من المسودة حتى خروجها واستلامها في المخزن الوجهة.</p></div>@if(auth()->user()->hasPermission('stock_transfers.create'))<a href="{{ route('stock-transfers.create') }}" class="btn-primary">+ نقل جديد</a>@endif</div>

    <section class="stats-grid transfer-stats" aria-label="ملخص نقل المخزون">
        <article class="stat-card"><span class="stat-card__icon">ن</span><span class="stat-card__label">إجمالي النقلات</span><strong class="stat-card__value">{{ number_format($stats['total']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">م</span><span class="stat-card__label">مسودات</span><strong class="stat-card__value">{{ number_format($stats['draft']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">←</span><span class="stat-card__label">قيد النقل</span><strong class="stat-card__value">{{ number_format($stats['in_transit']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">✓</span><span class="stat-card__label">تم استلامها</span><strong class="stat-card__value">{{ number_format($stats['received']) }}</strong></article>
    </section>

    <form method="GET" class="search-row transfer-filters">
        <div class="search-field"><label for="transferSearch">بحث</label><input id="transferSearch" name="search" value="{{ request('search') }}" placeholder="رقم النقل أو اسم الصنف"></div>
        <div class="search-field"><label for="transferWarehouse">المخزن</label><select id="transferWarehouse" name="warehouse_id"><option value="">كل المخازن</option>@foreach($warehouses as $warehouse)<option value="{{ $warehouse->id }}" @selected((int) request('warehouse_id') === $warehouse->id)>{{ $warehouse->warehouse_name }}</option>@endforeach</select></div>
        <div class="search-field"><label for="transferStatus">الحالة</label><select id="transferStatus" name="status"><option value="">كل الحالات</option>@foreach($statuses as $value => $label)<option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>@endforeach</select></div>
        <button type="submit" class="btn-primary">تصفية</button><a href="{{ route('stock-transfers.index') }}" class="btn-secondary">إعادة ضبط</a>
    </form>

    <section class="table-card record-list-card transfer-list-card">
        @include('partials.table-card-open', ['viewSwitcher' => true, 'viewKey' => 'stock-transfers'])
        <table class="table-cards record-table"><thead><tr><th>رقم النقل</th><th>المسار</th><th>التاريخ</th><th>الأصناف</th><th>الوحدات</th><th>الحالة</th><th>المنشئ</th><th>إجراءات</th></tr></thead><tbody>
            @forelse($transfers as $transfer)
                <tr>
                    <td data-label="رقم النقل" class="record-primary"><a href="{{ route('stock-transfers.show', $transfer) }}"><strong dir="ltr">{{ $transfer->transfer_number }}</strong></a></td>
                    <td data-label="المسار"><span class="transfer-route-inline">{{ $transfer->sourceWarehouse->warehouse_name }} <b>←</b> {{ $transfer->destinationWarehouse->warehouse_name }}</span></td>
                    <td data-label="التاريخ" dir="ltr">{{ $transfer->transfer_date->format('Y-m-d') }}</td>
                    <td data-label="الأصناف">{{ number_format($transfer->items_count) }} صنف</td>
                    <td data-label="الوحدات"><span class="quantity-badge">{{ number_format($transfer->units_total ?? 0) }}</span></td>
                    <td data-label="الحالة"><span class="status-badge transfer-status--{{ $transfer->status }}">{{ $transfer->statusLabel() }}</span></td>
                    <td data-label="المنشئ">{{ $transfer->creator?->name ?? 'النظام' }}</td>
                    <td data-label="إجراءات" class="actions-cell">
                        <div class="transfer-row-actions">
                            <a href="{{ route('stock-transfers.show', $transfer) }}" class="link-action link-view">عرض</a>
                            @if($transfer->isDraft() && auth()->user()->hasPermission('stock_transfers.update') && (auth()->user()->hasPermission('stock_transfers.cancel') || $transfer->created_by === auth()->id()))
                                <a href="{{ route('stock-transfers.edit', $transfer) }}" class="link-action link-edit">تعديل</a>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty<tr class="empty-row"><td colspan="8">لا توجد عمليات نقل مطابقة.</td></tr>@endforelse
        </tbody></table>
        @include('partials.table-card-close')
        @if($transfers->hasPages())<div class="table-pager">{{ $transfers->links() }}</div>@endif
    </section>
@endsection
