@extends('layouts.app')

@section('title', 'المخازن')

@section('content')
    <div class="page-toolbar">
        <p>إدارة مواقع التخزين والمخازن</p>
        <a href="{{ route('warehouses.create') }}" class="btn-primary">+ إضافة مخزن</a>
    </div>

    <div class="table-card">
        @include('partials.table-card-open')
        <table class="table-cards">
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم المخزن</th>
                    <th>الموقع</th>
                    <th>عدد الأصناف</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($warehouses as $warehouse)
                    <tr>
                        <td data-label="#">{{ $warehouse->id }}</td>
                        <td data-label="اسم المخزن"><strong>{{ $warehouse->warehouse_name }}</strong></td>
                        <td data-label="الموقع">{{ $warehouse->location ?? '—' }}</td>
                        <td data-label="عدد الأصناف">{{ $warehouse->inventories_count }}</td>
                        <td data-label="إجراءات" class="actions-cell">
                            <a href="{{ route('warehouses.show', $warehouse) }}" class="link-action link-view">عرض</a>
                            <a href="{{ route('warehouses.edit', $warehouse) }}" class="link-action link-edit">تعديل</a>
                            <form action="{{ route('warehouses.destroy', $warehouse) }}" method="POST" class="inline" onsubmit="return confirm('حذف هذا المخزن وجميع أصنافه؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link-action link-delete">حذف</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="5">لا توجد مخازن. <a href="{{ route('warehouses.create') }}" class="link-view">أضف أول مخزن</a></td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
        @if ($warehouses->hasPages())
            <div class="table-pager">{{ $warehouses->links() }}</div>
        @endif
    </div>
@endsection
