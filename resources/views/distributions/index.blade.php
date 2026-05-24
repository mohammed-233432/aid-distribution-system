@extends('layouts.app')

@section('title', 'سجل التوزيعات')

@section('content')
    <div class="page-toolbar">
        <p>كل عمليات توزيع المساعدات</p>
        <a href="{{ route('distributions.create') }}" class="btn-primary">+ توزيع جديد</a>
    </div>

    <div class="table-card">
        @include('partials.table-card-open')
        <table class="table-cards">
            <thead>
                <tr>
                    <th>العائلة</th>
                    <th>الصنف</th>
                    <th>المخزن</th>
                    <th>الكمية</th>
                    <th>التاريخ</th>
                    <th>المسجّل</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($distributions as $dist)
                    <tr>
                        <td data-label="العائلة">
                            <a href="{{ route('families.show', $dist->family) }}" class="link-view" style="font-weight:600;">{{ $dist->family->family_name }}</a>
                        </td>
                        <td data-label="الصنف">{{ $dist->item->item_name }}</td>
                        <td data-label="المخزن">{{ $dist->item->warehouse->warehouse_name }}</td>
                        <td data-label="الكمية"><strong>{{ $dist->quantity_distributed }}</strong></td>
                        <td data-label="التاريخ">{{ $dist->distribution_date->format('Y-m-d') }}</td>
                        <td data-label="المسجّل">{{ $dist->user->name ?? '—' }}</td>
                        <td data-label="إجراءات" class="actions-cell">
                            @if (auth()->user()->canCancelDistribution())
                                <form action="{{ route('distributions.destroy', $dist) }}" method="POST" onsubmit="return confirm('إلغاء التوزيع؟')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="link-action link-delete">إلغاء</button>
                                </form>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="7">لا توجد توزيعات.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
        @if ($distributions->hasPages())
            <div class="table-pager">{{ $distributions->links() }}</div>
        @endif
    </div>
@endsection
