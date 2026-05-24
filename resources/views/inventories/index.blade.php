@extends('layouts.app')

@section('title', 'المخزون')

@section('content')
    <div class="page-toolbar">
        <form method="GET" class="filter-form" style="display:flex;flex-wrap:wrap;gap:0.5rem;align-items:flex-end;flex:1;">
            <div>
                <label style="display:block;font-size:0.7rem;color:#64748b;margin-bottom:0.2rem;">بحث</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="اسم الصنف..."
                       style="padding:0.45rem 0.65rem;border:1px solid #e2e8f0;border-radius:0.5rem;font-size:0.8rem;min-width:8rem;">
            </div>
            <div>
                <label style="display:block;font-size:0.7rem;color:#64748b;margin-bottom:0.2rem;">المخزن</label>
                <select name="warehouse_id" style="padding:0.45rem 0.65rem;border:1px solid #e2e8f0;border-radius:0.5rem;font-size:0.8rem;">
                    <option value="">الكل</option>
                    @foreach ($warehouses as $w)
                        <option value="{{ $w->id }}" @selected(request('warehouse_id') == $w->id)>{{ $w->warehouse_name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" style="padding:0.45rem 0.85rem;background:#334155;color:#fff;border:none;border-radius:0.5rem;font-size:0.8rem;cursor:pointer;">بحث</button>
            <a href="{{ route('inventories.index') }}" style="padding:0.45rem 0.85rem;border:1px solid #e2e8f0;border-radius:0.5rem;font-size:0.8rem;text-decoration:none;color:#334155;">إعادة</a>
        </form>
        <a href="{{ route('inventories.create') }}" class="btn-primary">+ إضافة صنف</a>
    </div>

    <div class="table-card">
        @include('partials.table-card-open')
        <table class="table-cards">
            <thead>
                <tr>
                    <th>الصنف</th>
                    <th>المخزن</th>
                    <th>الكمية</th>
                    <th>الانتهاء</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($inventories as $item)
                    <tr>
                        <td data-label="الصنف"><strong>{{ $item->item_name }}</strong></td>
                        <td data-label="المخزن">{{ $item->warehouse->warehouse_name }}</td>
                        <td data-label="الكمية" style="{{ $item->quantity < 50 ? 'color:#d97706;font-weight:600;' : '' }}">{{ $item->quantity }}</td>
                        <td data-label="الانتهاء">{{ $item->expiry_date?->format('Y-m-d') ?? '—' }}</td>
                        <td data-label="إجراءات" class="actions-cell">
                            <a href="{{ route('inventories.edit', $item) }}" class="link-action link-edit">تعديل</a>
                            <form action="{{ route('inventories.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('حذف هذا الصنف؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link-action link-delete">حذف</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="5">لا يوجد مخزون مسجّل.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
        @if ($inventories->hasPages())
            <div class="table-pager">{{ $inventories->links() }}</div>
        @endif
    </div>
@endsection
