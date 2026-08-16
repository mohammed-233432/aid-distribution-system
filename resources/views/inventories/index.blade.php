@extends('layouts.app')

@section('title', 'المخزون')

@section('content')
    <div class="page-toolbar">
        <form method="GET" class="search-row">
            <div class="search-field">
                <label for="itemSearch">بحث</label>
                <input id="itemSearch" type="text" name="search" value="{{ request('search') }}" placeholder="اسم الصنف...">
            </div>
            <div class="search-field">
                <label for="warehouseFilter">المخزن</label>
                <select id="warehouseFilter" name="warehouse_id">
                    <option value="">الكل</option>
                    @foreach ($warehouses as $w)
                        <option value="{{ $w->id }}" @selected(request('warehouse_id') == $w->id)>{{ $w->warehouse_name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-secondary">بحث</button>
            <a href="{{ route('inventories.index') }}" class="btn-secondary">إعادة</a>
        </form>
        @if(auth()->user()->hasPermission('inventories.create'))<a href="{{ route('inventories.create') }}" class="btn-primary">+ إضافة صنف</a>@endif
    </div>

    <div class="table-card record-list-card inventory-list-card mobile-limit-6">
        @include('partials.table-card-open')
        <table class="table-cards record-table">
            <thead>
                <tr>
                    <th>الصنف</th>
                    <th>المخزن</th>
                    <th>الكمية</th>
                    <th>الانتهاء</th>
                    <th>الدفعات</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($inventories as $item)
                    <tr>
                        <td data-label="الصنف" class="record-primary"><a href="{{ route('inventories.show', $item) }}"><strong>{{ $item->item_name }}</strong></a></td>
                        <td data-label="المخزن">{{ $item->warehouse->warehouse_name }}</td>
                        <td data-label="الكمية" class="{{ $item->quantity <= $lowStockThreshold ? 'low-stock' : '' }}">
                            <span class="quantity-badge {{ $item->quantity <= $lowStockThreshold ? 'quantity-badge--low' : '' }}">{{ $item->quantity }} {{ $item->quantity <= $lowStockThreshold ? 'منخفض' : 'متاح' }}</span></td>
                        <td data-label="الانتهاء">{{ $item->expiry_date?->format('Y-m-d') ?? '—' }}</td>
                        <td data-label="الدفعات"><a href="{{ route('inventory-batches.index', ['inventory_id' => $item->id]) }}" class="link-view">{{ number_format($item->batches_count) }} دفعة</a></td>
                        <td data-label="إجراءات" class="actions-cell">
                            <a href="{{ route('inventories.show', $item) }}" class="link-action link-view">عرض</a>
                            @if(auth()->user()->hasPermission('inventories.update'))<a href="{{ route('inventories.edit', $item) }}" class="link-action link-edit">تعديل</a>@endif
                            @if(auth()->user()->hasPermission('inventories.delete'))
                            <form action="{{ route('inventories.destroy', $item) }}" method="POST" class="inline"
                                data-confirm="حذف هذا الصنف؟">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link-action link-delete">حذف</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="6">لا يوجد مخزون مسجّل.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
        @if ($inventories->hasPages())
            <div class="table-pager">{{ $inventories->links() }}</div>
        @endif
    </div>
@endsection
