@extends('layouts.app')

@section('title', 'جرد المخزون')

@section('content')
    <div class="page-toolbar">
        <div><strong>جلسات الجرد الفعلي</strong><p>مقارنة الرصيد المسجل بالكميات الموجودة فعلياً واعتماد التسويات بأمان.</p></div>
        @if(auth()->user()->hasPermission('stock_counts.create'))<a href="{{ route('stock-counts.create') }}" class="btn-primary">+ جرد جديد</a>@endif
    </div>

    <section class="stats-grid stock-count-stats" aria-label="ملخص جلسات الجرد">
        <article class="stat-card"><span class="stat-card__icon">ج</span><span class="stat-card__label">إجمالي الجلسات</span><strong class="stat-card__value">{{ number_format($stats['total']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">م</span><span class="stat-card__label">مسودات</span><strong class="stat-card__value">{{ number_format($stats['draft']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ر</span><span class="stat-card__label">بانتظار الاعتماد</span><strong class="stat-card__value">{{ number_format($stats['submitted']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">✓</span><span class="stat-card__label">تم اعتمادها</span><strong class="stat-card__value">{{ number_format($stats['approved']) }}</strong></article>
    </section>

    <form method="GET" class="search-row stock-count-filters">
        <div class="search-field"><label for="countSearch">بحث</label><input id="countSearch" name="search" value="{{ request('search') }}" placeholder="رقم الجرد أو اسم المخزن"></div>
        <div class="search-field"><label for="countWarehouse">المخزن</label><select id="countWarehouse" name="warehouse_id"><option value="">كل المخازن</option>@foreach($warehouses as $warehouse)<option value="{{ $warehouse->id }}" @selected((int) request('warehouse_id') === $warehouse->id)>{{ $warehouse->warehouse_name }}</option>@endforeach</select></div>
        <div class="search-field"><label for="countStatus">الحالة</label><select id="countStatus" name="status"><option value="">كل الحالات</option>@foreach($statuses as $value => $label)<option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>@endforeach</select></div>
        <button type="submit" class="btn-primary">تصفية</button>
        <a href="{{ route('stock-counts.index') }}" class="btn-secondary">إعادة ضبط</a>
    </form>

    <section class="table-card record-list-card stock-count-list-card">
        @include('partials.table-card-open', ['viewSwitcher' => true, 'viewKey' => 'stock-counts'])
        <table class="table-cards record-table">
            <thead><tr><th>رقم الجرد</th><th>المخزن</th><th>تاريخ الجرد</th><th>الأصناف</th><th>الفروقات</th><th>الحالة</th><th>المنشئ</th><th>إجراءات</th></tr></thead>
            <tbody>
                @forelse($counts as $count)
                    <tr>
                        <td data-label="رقم الجرد" class="record-primary"><a href="{{ route('stock-counts.show', $count) }}"><strong dir="ltr">{{ $count->count_number }}</strong></a></td>
                        <td data-label="المخزن">{{ $count->warehouse->warehouse_name }}</td>
                        <td data-label="تاريخ الجرد" dir="ltr">{{ $count->counted_at->format('Y-m-d') }}</td>
                        <td data-label="الأصناف">{{ number_format($count->items_count) }} صنف</td>
                        <td data-label="الفروقات"><span class="quantity-badge {{ $count->differences_count > 0 ? 'quantity-badge--low' : '' }}">{{ number_format($count->differences_count) }}</span></td>
                        <td data-label="الحالة"><span class="status-badge stock-count-status--{{ $count->status }}">{{ $count->statusLabel() }}</span></td>
                        <td data-label="المنشئ">{{ $count->creator?->name ?? 'النظام' }}</td>
                        <td data-label="إجراءات" class="actions-cell"><a href="{{ route('stock-counts.show', $count) }}" class="link-action link-view">عرض</a>@if($count->isDraft() && auth()->user()->hasPermission('stock_counts.update') && (auth()->user()->hasPermission('stock_counts.approve') || $count->created_by === auth()->id()))<a href="{{ route('stock-counts.edit', $count) }}" class="link-action link-edit">إكمال</a>@endif</td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="8">لا توجد جلسات جرد مطابقة.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
        @if($counts->hasPages())<div class="table-pager">{{ $counts->links() }}</div>@endif
    </section>
@endsection
