@extends('layouts.app')

@section('title', 'دفعات المخزون')

@section('content')
    <div class="page-toolbar">
        <p>تتبّع مصدر كل دفعة وكميتها المتبقية وصلاحيتها وفق أولوية الصرف</p>
        @if(auth()->user()->hasPermission('donations.create'))<a href="{{ route('donations.create') }}" class="btn-primary">+ استلام تبرع</a>@endif
    </div>

    <section class="stats-grid batch-stats" aria-label="ملخص دفعات المخزون">
        <article class="stat-card"><span class="stat-card__icon">ك</span><span class="stat-card__label">الوحدات المتاحة</span><strong class="stat-card__value">{{ number_format($stats['available_quantity']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">د</span><span class="stat-card__label">الدفعات النشطة</span><strong class="stat-card__value">{{ number_format($stats['active']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ق</span><span class="stat-card__label">قريبة الانتهاء</span><strong class="stat-card__value">{{ number_format($stats['expiring']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">م</span><span class="stat-card__label">منتهية الصلاحية</span><strong class="stat-card__value">{{ number_format($stats['expired']) }}</strong></article>
    </section>

    <form method="GET" class="search-row batch-filters">
        <div class="search-field"><label for="batchSearch">بحث</label><input id="batchSearch" name="search" value="{{ request('search') }}" placeholder="رقم الدفعة أو اسم الصنف"></div>
        <div class="search-field"><label for="batchWarehouse">المخزن</label><select id="batchWarehouse" name="warehouse_id"><option value="">كل المخازن</option>@foreach($warehouses as $warehouse)<option value="{{ $warehouse->id }}" @selected((int) request('warehouse_id') === $warehouse->id)>{{ $warehouse->warehouse_name }}</option>@endforeach</select></div>
        <div class="search-field"><label for="batchStatus">الحالة</label><select id="batchStatus" name="status"><option value="">كل الحالات</option>@foreach($statuses as $value => $label)<option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>@endforeach</select></div>
        <div class="search-field"><label for="batchExpiry">الصلاحية</label><select id="batchExpiry" name="expiry"><option value="">الكل</option><option value="expired" @selected(request('expiry') === 'expired')>منتهية</option><option value="soon" @selected(request('expiry') === 'soon')>تنتهي قريباً</option><option value="valid" @selected(request('expiry') === 'valid')>صالحة</option></select></div>
        <button type="submit" class="btn-primary">تصفية</button>
        <a href="{{ route('inventory-batches.index') }}" class="btn-secondary">إعادة ضبط</a>
    </form>

    <div class="table-card record-list-card batch-list-card mobile-limit-6">
        @include('partials.table-card-open', ['viewSwitcher' => true, 'viewKey' => 'inventory-batches'])
        <table class="table-cards record-table"><thead><tr><th>الدفعة</th><th>الصنف</th><th>المخزن</th><th>المستلم</th><th>المتبقي</th><th>الانتهاء</th><th>الحالة</th><th>إجراءات</th></tr></thead><tbody>
            @forelse($batches as $batch)
                <tr>
                    <td data-label="الدفعة" class="record-primary"><a href="{{ route('inventory-batches.show', $batch) }}"><strong dir="ltr">{{ $batch->batch_number ?: '#'.$batch->id }}</strong></a></td>
                    <td data-label="الصنف">{{ $batch->inventory->item_name }}</td>
                    <td data-label="المخزن">{{ $batch->inventory->warehouse->warehouse_name }}</td>
                    <td data-label="المستلم">{{ number_format($batch->quantity_received) }}</td>
                    <td data-label="المتبقي"><span class="quantity-badge {{ $batch->quantity_remaining === 0 ? 'quantity-badge--low' : '' }}">{{ number_format($batch->quantity_remaining) }} وحدة</span></td>
                    <td data-label="الانتهاء" dir="ltr"><span class="{{ $batch->isExpired() ? 'batch-expired-date' : '' }}">{{ $batch->expiry_date?->format('Y-m-d') ?? 'بدون تاريخ' }}</span></td>
                    <td data-label="الحالة"><span class="status-badge batch-status--{{ $batch->status }} {{ $batch->isExpired() ? 'batch-status--expired' : '' }}">{{ $batch->isExpired() ? 'منتهية' : $batch->statusLabel() }}</span></td>
                    <td data-label="إجراءات" class="actions-cell"><a href="{{ route('inventory-batches.show', $batch) }}" class="link-action link-view">تفاصيل</a></td>
                </tr>
            @empty<tr class="empty-row"><td colspan="8">لا توجد دفعات مطابقة للبحث.</td></tr>@endforelse
        </tbody></table>
        @include('partials.table-card-close')
        @if($batches->hasPages())<div class="table-pager">{{ $batches->links() }}</div>@endif
    </div>
@endsection
