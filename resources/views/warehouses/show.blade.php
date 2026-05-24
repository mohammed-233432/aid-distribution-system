@extends('layouts.app')

@section('title', $warehouse->warehouse_name)

@section('content')
    <div class="page-toolbar">
        <p>الموقع: {{ $warehouse->location ?? 'غير محدد' }}</p>
        <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
            <a href="{{ route('inventories.create', ['warehouse_id' => $warehouse->id]) }}" class="btn-primary">+ إضافة صنف</a>
            <a href="{{ route('warehouses.edit', $warehouse) }}" style="padding:0.45rem 1rem;border:1px solid #e2e8f0;border-radius:0.5rem;font-size:0.8rem;text-decoration:none;color:#334155;">تعديل</a>
        </div>
    </div>

    <div class="table-card">
        @include('partials.table-card-open')
        <table class="table-cards">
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
                        <td data-label="الصنف"><strong>{{ $item->item_name }}</strong></td>
                        <td data-label="الكمية" style="{{ $item->quantity < 50 ? 'color:#d97706;font-weight:600;' : '' }}">{{ $item->quantity }}</td>
                        <td data-label="الانتهاء">{{ $item->expiry_date?->format('Y-m-d') ?? '—' }}</td>
                        <td data-label="إجراءات">
                            <a href="{{ route('inventories.edit', $item) }}" class="link-action link-edit">تعديل</a>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="4">لا يوجد مخزون في هذا المخزن.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
    </div>
@endsection
