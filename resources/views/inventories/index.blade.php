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
            <div class="search-field">
                <label for="inventoryStatus">الحالة</label>
                <select id="inventoryStatus" name="status">
                    <option value="" @selected(! request('status'))>النشطة</option>
                    <option value="archived" @selected(request('status') === 'archived')>المؤرشفة ({{ number_format($archivedCount) }})</option>
                    <option value="all" @selected(request('status') === 'all')>الكل</option>
                </select>
            </div>
            <button type="submit" class="btn-secondary">بحث</button>
            <a href="{{ route('inventories.index') }}" class="btn-secondary">إعادة</a>
        </form>
        @if(auth()->user()->hasPermission('inventories.create'))<a href="{{ route('inventories.create') }}" class="btn-primary">+ إضافة صنف</a>@endif
    </div>

    <div class="table-card record-list-card inventory-list-card mobile-limit-6">
        @include('partials.table-card-open', ['viewSwitcher' => true, 'viewKey' => 'inventories'])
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
                        <td data-label="الصنف" class="record-primary">
                            @if($item->trashed())
                                <strong>{{ $item->item_name }}</strong> <span class="status-badge status-badge--archived">مؤرشف</span>
                            @else
                                <a href="{{ route('inventories.show', $item) }}"><strong>{{ $item->item_name }}</strong></a>
                            @endif
                        </td>
                        <td data-label="المخزن">{{ $item->warehouse->warehouse_name }}</td>
                        <td data-label="الكمية" class="{{ $item->quantity <= $lowStockThreshold ? 'low-stock' : '' }}">
                            <span class="quantity-badge {{ $item->quantity <= $lowStockThreshold ? 'quantity-badge--low' : '' }}">{{ $item->quantity }} {{ $item->quantity <= $lowStockThreshold ? 'منخفض' : 'متاح' }}</span></td>
                        <td data-label="الانتهاء">{{ $item->expiry_date?->format('Y-m-d') ?? '—' }}</td>
                        <td data-label="الدفعات"><a href="{{ route('inventory-batches.index', ['inventory_id' => $item->id]) }}" class="link-view">{{ number_format($item->batches_count) }} دفعة</a></td>
                        <td data-label="إجراءات" class="actions-cell">
                            @php
                                $hasHistory = $item->stock_movements_exists
                                    || $item->distributions_exists
                                    || $item->donation_items_exists
                                    || $item->batches_exists
                                    || $item->stock_count_items_exists
                                    || $item->outgoing_transfer_items_exists
                                    || $item->incoming_transfer_items_exists;
                                $transferableQuantity = (int) ($item->distributable_quantity ?? 0);
                            @endphp
                            @if($item->trashed())
                                @if(auth()->user()->hasPermission('inventories.delete'))
                                    <form action="{{ route('inventories.restore', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @include('partials.list-return')
                                        <button type="submit" class="link-action link-restore">@include('partials.icon', ['name' => 'restore'])<span>استعادة</span></button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('inventories.show', $item) }}" class="link-action link-view">عرض</a>
                                @if(auth()->user()->hasPermission('inventories.update'))<a href="{{ route('inventories.edit', $item) }}" class="link-action link-edit">تعديل</a>@endif
                                @if($item->quantity > 0)
                                    @if($transferableQuantity > 0 && auth()->user()->hasPermission('stock_transfers.create'))
                                        <a href="{{ route('stock-transfers.create', ['source_warehouse_id' => $item->warehouse_id, 'inventory_id' => $item->id]) }}"
                                            class="link-action link-transfer" title="نقل {{ number_format($transferableQuantity) }} وحدة متاحة إلى مخزن آخر">
                                            @include('partials.icon', ['name' => 'distribution'])
                                            <span>نقل الرصيد</span>
                                        </a>
                                    @elseif(auth()->user()->hasPermission('inventories.update'))
                                        <a href="{{ route('inventories.edit', $item) }}" class="link-action link-balance" title="لا توجد دفعات صالحة للنقل؛ سوِّ الرصيد أولًا">
                                            @include('partials.icon', ['name' => 'stock'])
                                            <span>تسوية الرصيد</span>
                                        </a>
                                    @endif
                                @elseif(auth()->user()->hasPermission('inventories.delete'))
                                    <form action="{{ route('inventories.destroy', $item) }}" method="POST" class="inline"
                                        data-confirm="{{ $hasHistory ? 'أرشفة هذا الصنف مع الاحتفاظ بجميع حركاته السابقة؟' : 'حذف هذا الصنف غير المستخدم نهائيًا؟' }}">
                                        @csrf
                                        @method('DELETE')
                                        @include('partials.list-return')
                                        <button type="submit" class="link-action {{ $hasHistory ? 'link-archive' : 'link-delete' }}">
                                            @if($hasHistory) @include('partials.icon', ['name' => 'archive']) @endif
                                            <span>{{ $hasHistory ? 'أرشفة' : 'حذف نهائي' }}</span>
                                        </button>
                                    </form>
                                @endif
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
