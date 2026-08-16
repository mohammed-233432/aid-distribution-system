@extends('layouts.app')

@section('title', 'المخازن')

@section('content')
    <div class="page-toolbar">
        <p>إدارة مواقع التخزين والمخازن</p>
        @if(auth()->user()->hasPermission('warehouses.create'))<a href="{{ route('warehouses.create') }}" class="btn-primary">+ إضافة مخزن</a>@endif
    </div>

    <div class="table-card record-list-card warehouse-list-card mobile-limit-6">
        @include('partials.table-card-open')
        <table class="table-cards record-table">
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
                        <td data-label="اسم المخزن" class="record-primary"><strong>{{ $warehouse->warehouse_name }}</strong></td>
                        <td data-label="الموقع">{{ $warehouse->location ?? '—' }}</td>
                        <td data-label="عدد الأصناف">{{ $warehouse->inventories_count }}</td>
                        <td data-label="إجراءات" class="actions-cell">
                            <a href="{{ route('warehouses.show', $warehouse) }}" class="link-action link-view">عرض</a>
                            @if(auth()->user()->hasPermission('warehouses.update'))<a href="{{ route('warehouses.edit', $warehouse) }}" class="link-action link-edit">تعديل</a>@endif
                            @if(auth()->user()->hasPermission('warehouses.delete'))
                            <form action="{{ route('warehouses.destroy', $warehouse) }}" method="POST" class="inline" data-confirm="حذف هذا المخزن وجميع أصنافه؟">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link-action link-delete">حذف</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="5">لا توجد مخازن. @if(auth()->user()->hasPermission('warehouses.create'))<a href="{{ route('warehouses.create') }}" class="link-view">أضف أول مخزن</a>@endif</td>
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
