@extends('layouts.app')

@section('title', $stockTransfer->transfer_number)

@section('content')
    <header class="transfer-hero section-gap">
        <div><span class="transfer-hero__eyebrow" dir="ltr">{{ $stockTransfer->transfer_number }}</span><h1>نقل مخزون بين المخازن</h1><div class="transfer-hero__route"><strong>{{ $stockTransfer->sourceWarehouse->warehouse_name }}</strong><span>←</span><strong>{{ $stockTransfer->destinationWarehouse->warehouse_name }}</strong></div></div>
        <div class="transfer-hero__actions"><span class="status-badge transfer-status--{{ $stockTransfer->status }}">{{ $stockTransfer->statusLabel() }}</span>@if($stockTransfer->isDraft() && auth()->user()->hasPermission('stock_transfers.update') && (auth()->user()->hasPermission('stock_transfers.cancel') || $stockTransfer->created_by === auth()->id()))<a href="{{ route('stock-transfers.edit', $stockTransfer) }}" class="btn-secondary">تعديل المسودة</a>@endif</div>
    </header>

    <section class="transfer-timeline" aria-label="مراحل النقل">
        <div class="is-complete"><span>1</span><strong>إنشاء الطلب</strong><small>{{ $stockTransfer->created_at->format('Y-m-d H:i') }}</small></div>
        <div class="{{ $stockTransfer->dispatched_at ? 'is-complete' : '' }}"><span>2</span><strong>إخراج الشحنة</strong><small>{{ $stockTransfer->dispatched_at?->format('Y-m-d H:i') ?? 'بانتظار الإرسال' }}</small></div>
        <div class="{{ $stockTransfer->received_at ? 'is-complete' : '' }}"><span>3</span><strong>تأكيد الاستلام</strong><small>{{ $stockTransfer->received_at?->format('Y-m-d H:i') ?? 'بانتظار الوصول' }}</small></div>
    </section>

    <section class="stats-grid transfer-summary">
        <article class="stat-card"><span class="stat-card__icon">ص</span><span class="stat-card__label">الأصناف</span><strong class="stat-card__value">{{ number_format($stockTransfer->items->count()) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">و</span><span class="stat-card__label">إجمالي الوحدات</span><strong class="stat-card__value">{{ number_format($unitsTotal) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">د</span><span class="stat-card__label">الدفعات المنقولة</span><strong class="stat-card__value">{{ number_format($batchesTotal) }}</strong></article>
        <article class="stat-card"><span class="stat-card__icon">ح</span><span class="stat-card__label">الحالة</span><strong class="stat-card__value transfer-stat-text">{{ $stockTransfer->statusLabel() }}</strong></article>
    </section>

    <div class="detail-grid transfer-detail-grid">
        <section class="table-card detail-card"><div class="panel-head"><h3>بيانات النقل</h3></div><dl>
            <div><dt>تاريخ النقل</dt><dd dir="ltr">{{ $stockTransfer->transfer_date->format('Y-m-d') }}</dd></div><div><dt>الوصول المتوقع</dt><dd dir="ltr">{{ $stockTransfer->expected_arrival_date?->format('Y-m-d') ?? '—' }}</dd></div><div><dt>أنشأها</dt><dd>{{ $stockTransfer->creator?->name ?? 'النظام' }}</dd></div><div><dt>أرسلها</dt><dd>{{ $stockTransfer->dispatcher?->name ?? '—' }}</dd></div><div><dt>استلمها</dt><dd>{{ $stockTransfer->receiver?->name ?? '—' }}</dd></div><div><dt>ألغيت بواسطة</dt><dd>{{ $stockTransfer->canceller?->name ?? '—' }}</dd></div>
        </dl></section>
        <section class="table-card detail-card"><div class="panel-head"><h3>الملاحظات</h3></div><div class="stock-count-notes"><span>ملاحظات الإرسال</span><p>{{ $stockTransfer->notes ?: 'لا توجد ملاحظات.' }}</p></div>@if($stockTransfer->receipt_notes)<div class="stock-count-notes"><span>ملاحظات الاستلام</span><p>{{ $stockTransfer->receipt_notes }}</p></div>@endif @if($stockTransfer->cancellation_reason)<div class="stock-count-notes stock-count-review-notes"><span>سبب الإلغاء</span><p>{{ $stockTransfer->cancellation_reason }}</p></div>@endif</section>
    </div>

    <section class="table-card record-list-card transfer-items-card"><div class="panel-head"><h3>أصناف الشحنة</h3><span>{{ number_format($unitsTotal) }} وحدة</span></div>@include('partials.table-card-open')<table class="table-cards record-table"><thead><tr><th>الصنف</th><th>الكمية</th><th>دفعات المصدر</th><th>الصنف في الوجهة</th></tr></thead><tbody>
        @foreach($stockTransfer->items as $item)<tr><td data-label="الصنف" class="record-primary"><strong>{{ $item->item_name }}</strong></td><td data-label="الكمية"><span class="quantity-badge">{{ number_format($item->quantity) }} وحدة</span></td><td data-label="دفعات المصدر">{{ number_format($item->batchAllocations->count()) }}</td><td data-label="الصنف في الوجهة">{{ $item->destinationInventory?->item_name ?? ($stockTransfer->isReceived() ? '—' : 'يُنشأ أو يُربط عند الاستلام') }}</td></tr>@endforeach
    </tbody></table>@include('partials.table-card-close')</section>

    @if($stockTransfer->isDraft() && auth()->user()->hasPermission('stock_transfers.dispatch'))
        <section class="transfer-action-card"><div><span>الخطوة التالية</span><h2>تأكيد خروج الشحنة</h2><p>سيخصم النظام الكميات من المصدر ويحفظ الدفعات المرسلة. تأكد من البنود قبل المتابعة.</p></div><form action="{{ route('stock-transfers.dispatch', $stockTransfer) }}" method="POST" data-confirm="تأكيد إخراج الشحنة وخصم الكميات من المخزن المصدر؟">@csrf<button type="submit" class="btn-primary">تأكيد الإرسال</button></form></section>
    @elseif($stockTransfer->isInTransit() && auth()->user()->hasPermission('stock_transfers.receive'))
        <section class="transfer-action-card"><div><span>الشحنة قيد النقل</span><h2>تأكيد وصولها إلى {{ $stockTransfer->destinationWarehouse->warehouse_name }}</h2><p>عند الاستلام ستضاف الكميات والدفعات إلى المخزن الوجهة تلقائياً.</p></div><form action="{{ route('stock-transfers.receive', $stockTransfer) }}" method="POST" class="transfer-receive-form" data-confirm="تأكيد استلام كامل الشحنة وإضافتها إلى المخزن الوجهة؟">@csrf<label for="receipt_notes">ملاحظات الاستلام</label><textarea id="receipt_notes" name="receipt_notes" rows="2"></textarea><button type="submit" class="btn-primary">تأكيد الاستلام</button></form></section>
    @endif

    @if(in_array($stockTransfer->status, ['draft', 'in_transit'], true) && auth()->user()->hasPermission('stock_transfers.cancel'))
        <section class="transfer-cancel-card"><div><strong>إلغاء عملية النقل</strong><p>{{ $stockTransfer->isInTransit() ? 'ستعاد الكميات والدفعات إلى المخزن المصدر.' : 'لن تتغير أي كمية لأن النقل ما زال مسودة.' }}</p></div><form action="{{ route('stock-transfers.cancel', $stockTransfer) }}" method="POST" data-confirm="إلغاء عملية النقل؟">@csrf<input name="cancellation_reason" required maxlength="2000" placeholder="اكتب سبب الإلغاء"><button type="submit" class="btn-danger">إلغاء النقل</button></form></section>
    @endif
@endsection
