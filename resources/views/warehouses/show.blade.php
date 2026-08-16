@extends('layouts.app')

@section('title', $warehouse->warehouse_name)

@section('content')
    <div class="page-toolbar">
        <p>الموقع: {{ $warehouse->location ?? 'غير محدد' }}</p>
        <div class="form-actions">
            @if(auth()->user()->hasPermission('inventories.create'))<a href="{{ route('inventories.create', ['warehouse_id' => $warehouse->id]) }}" class="btn-primary">+ إضافة صنف</a>@endif
            @if(auth()->user()->hasPermission('warehouses.update'))<a href="{{ route('warehouses.edit', $warehouse) }}" class="btn-secondary">تعديل</a>@endif
        </div>
    </div>

    <div class="table-card record-list-card warehouse-items-card">
        @include('partials.table-card-open')
        <table class="table-cards record-table">
            <thead>
                <tr>
                    <th>الصنف</th>
                    <th>الكمية</th>
                    <th>الانتهاء</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($warehouse->inventories as $item)
                    <tr>
                        <td data-label="الصنف" class="record-primary"><strong>{{ $item->item_name }}</strong></td>
                        <td data-label="الكمية" class="{{ $item->quantity <= $lowStockThreshold ? 'low-stock' : '' }}">
                            {{ $item->quantity }}</td>
                        <td data-label="الانتهاء">{{ $item->expiry_date?->format('Y-m-d') ?? '—' }}</td>
                        <td data-label="إجراءات" class="actions-cell">
                            <a href="{{ route('inventories.show', $item) }}" class="link-action link-view">عرض</a>
                            @if(auth()->user()->hasPermission('inventories.update'))<a href="{{ route('inventories.edit', $item) }}" class="link-action link-edit">تعديل</a>@endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="4">لا يوجد مخزون في هذا المخزن.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
    </div>
@endsection
