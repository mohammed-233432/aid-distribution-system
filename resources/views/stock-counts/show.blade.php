@extends('layouts.app')

@section('title', $stockCount->count_number)

@section('content')
    <header class="stock-count-hero section-gap">
        <div><span class="stock-count-hero__eyebrow">{{ $stockCount->warehouse->warehouse_name }}</span><h1>جلسة جرد المخزون</h1><p dir="ltr">{{ $stockCount->count_number }}</p></div>
        <div class="stock-count-hero__actions">
            <span class="status-badge stock-count-status--{{ $stockCount->status }}">{{ $stockCount->statusLabel() }}</span>
            @if($stockCount->isDraft() && auth()->user()->hasPermission('stock_counts.update') && (auth()->user()->hasPermission('stock_counts.approve') || $stockCount->created_by === auth()->id()))<a href="{{ route('stock-counts.edit', $stockCount) }}" class="btn-secondary">إدخال الجرد</a>@endif
        </div>
    </header>

    <section class="stats-grid stock-count-summary" aria-label="ملخص الجرد">
        <article class="stat-card"><span class="stat-card__icon">ص</span><span class="stat-card__label">الأصناف</span><strong class="stat-card__value">{{ number_format($summary['items_count']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ن</span><span class="stat-card__label">رصيد النظام</span><strong class="stat-card__value">{{ number_format($summary['system_total']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ف</span><span class="stat-card__label">فروقات الأصناف</span><strong class="stat-card__value">{{ number_format($summary['differences_count']) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">±</span><span class="stat-card__label">صافي الفرق</span><strong class="stat-card__value {{ $summary['net_difference'] < 0 ? 'stock-count-negative' : '' }}">{{ $summary['net_difference'] > 0 ? '+' : '' }}{{ number_format($summary['net_difference']) }}</strong></article>
    </section>

    <div class="detail-grid stock-count-detail-grid">
        <section class="table-card detail-card">
            <div class="panel-head"><h3>بيانات الجلسة</h3></div>
            <dl>
                <div><dt>المخزن</dt><dd>{{ $stockCount->warehouse->warehouse_name }}</dd></div>
                <div><dt>تاريخ الجرد</dt><dd dir="ltr">{{ $stockCount->counted_at->format('Y-m-d') }}</dd></div>
                <div><dt>أنشأها</dt><dd>{{ $stockCount->creator?->name ?? 'النظام' }}</dd></div>
                <div><dt>أرسلها</dt><dd>{{ $stockCount->submitter?->name ?? '—' }}</dd></div>
                <div><dt>راجعها</dt><dd>{{ $stockCount->reviewer?->name ?? '—' }}</dd></div>
                <div><dt>وقت المراجعة</dt><dd dir="ltr">{{ $stockCount->reviewed_at?->format('Y-m-d H:i') ?? '—' }}</dd></div>
            </dl>
        </section>
        <section class="table-card detail-card">
            <div class="panel-head"><h3>الملاحظات</h3></div>
            <div class="stock-count-notes"><span>ملاحظات الجرد</span><p>{{ $stockCount->notes ?: 'لا توجد ملاحظات.' }}</p></div>
            @if($stockCount->review_notes)<div class="stock-count-notes stock-count-review-notes"><span>ملاحظات المراجعة</span><p>{{ $stockCount->review_notes }}</p></div>@endif
        </section>
    </div>

    <section class="table-card record-list-card stock-count-items-card">
        <div class="panel-head"><h3>نتيجة الأصناف</h3><span>{{ $summary['counted_items'] }} من {{ $summary['items_count'] }} تم عدّها</span></div>
        @include('partials.table-card-open')
        <table class="table-cards record-table">
            <thead><tr><th>الصنف</th><th>رصيد النظام</th><th>الكمية الفعلية</th><th>الفرق</th><th>السبب</th></tr></thead>
            <tbody>
                @foreach($stockCount->items as $item)
                    <tr>
                        <td data-label="الصنف" class="record-primary"><strong>{{ $item->item_name }}</strong></td>
                        <td data-label="رصيد النظام">{{ number_format($item->system_quantity) }}</td>
                        <td data-label="الكمية الفعلية">{{ $item->actual_quantity === null ? '—' : number_format($item->actual_quantity) }}</td>
                        <td data-label="الفرق"><span class="stock-count-difference {{ $item->difference < 0 ? 'is-negative' : ($item->difference > 0 ? 'is-positive' : '') }}">{{ $item->difference === null ? '—' : ($item->difference > 0 ? '+' : '').number_format($item->difference) }}</span></td>
                        <td data-label="السبب">{{ $item->reason ?: '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @include('partials.table-card-close')
    </section>

    @if($stockCount->isSubmitted() && auth()->user()->canApproveStockCounts())
        <section class="stock-count-review-card">
            <div class="stock-count-review-card__copy"><span>قرار المدير</span><h2>راجع الفروقات قبل اعتماد التسوية</h2><p>الاعتماد يحدّث المخزون ودفعاته ويسجل حركة لكل صنف مختلف. الرفض لا يغير أي كمية.</p></div>
            <div class="stock-count-review-actions">
                <form action="{{ route('stock-counts.approve', $stockCount) }}" method="POST" data-confirm="اعتماد الجرد وتحديث أرصدة المخزون؟">@csrf<label for="approveNotes">ملاحظة الاعتماد</label><textarea id="approveNotes" name="review_notes" rows="2"></textarea><button type="submit" class="btn-primary">اعتماد وتنفيذ التسوية</button></form>
                <form action="{{ route('stock-counts.reject', $stockCount) }}" method="POST" data-confirm="رفض جلسة الجرد دون تعديل المخزون؟">@csrf<label for="rejectNotes">سبب الرفض *</label><textarea id="rejectNotes" name="review_notes" rows="2" required></textarea><button type="submit" class="btn-danger">رفض الجرد</button></form>
            </div>
        </section>
    @endif

    @if($stockCount->isDraft() && auth()->user()->hasPermission('stock_counts.delete'))
        <form action="{{ route('stock-counts.destroy', $stockCount) }}" method="POST" class="stock-count-delete-form" data-confirm="حذف مسودة الجرد نهائياً؟">@csrf @method('DELETE')<button type="submit" class="btn-danger">حذف المسودة</button></form>
    @endif
@endsection
