@extends('layouts.app')

@section('title', 'المخازن')

@section('content')
    <div class="page-toolbar warehouse-toolbar">
        <div>
            <p>{{ $showArchived ? 'المخازن المؤرشفة وسجلها المحفوظ' : 'إدارة مواقع التخزين والمخازن' }}</p>
        </div>
        <div class="warehouse-toolbar__actions">
            <nav class="warehouse-status-switch" aria-label="حالة المخازن">
                <a href="{{ route('warehouses.index') }}" class="warehouse-status-option {{ !$showArchived ? 'is-active' : '' }}" @if(!$showArchived) aria-current="page" @endif>
                    <span class="warehouse-status-option__icon">@include('partials.icon', ['name' => 'warehouse'])</span>
                    <span>النشطة</span>
                </a>
                <a href="{{ route('warehouses.index', ['status' => 'archived']) }}" class="warehouse-status-option {{ $showArchived ? 'is-active' : '' }}" @if($showArchived) aria-current="page" @endif>
                    <span class="warehouse-status-option__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h18M5 7l1 14h12l1-14M9 11h6M10 3h4l1 4H9l1-4Z"/></svg></span>
                    <span>المؤرشفة</span>
                    <span class="warehouse-status-option__count">{{ $archivedCount }}</span>
                </a>
            </nav>
            @if(auth()->user()->hasPermission('warehouses.create'))
                <a href="{{ route('warehouses.create') }}" class="btn-primary warehouse-add-button">@include('partials.icon', ['name' => 'plus'])<span>إضافة مخزن</span></a>
            @endif
        </div>
    </div>

    <div class="table-card record-list-card warehouse-list-card mobile-limit-6">
        @include('partials.table-card-open', ['viewSwitcher' => true, 'viewKey' => 'warehouses', 'tableMinWidth' => 1000])
        <table class="table-cards record-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم المخزن</th>
                    <th>الموقع</th>
                    <th>عدد الأصناف</th>
                    <th>جهة الدعم</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($warehouses as $warehouse)
                    <tr>
                        <td data-label="#">{{ $warehouse->id }}</td>
                        <td data-label="اسم المخزن" class="record-primary"><strong>{{ $warehouse->warehouse_name }}</strong>@if($warehouse->isArchived()) <span class="status-badge status-badge--muted">مؤرشف</span>@endif</td>
                        <td data-label="الموقع">{{ $warehouse->location ?? '—' }}</td>
                        <td data-label="عدد الأصناف">{{ $warehouse->inventories_count }}</td>
                        <td data-label="جهة الدعم">
                            @if($warehouse->sponsorOrganization)
                                <span class="status-badge sponsor-badge" title="مدعوم بالكبونات من هذه الجهة">🎟️ {{ $warehouse->sponsorOrganization->name_ar }}</span>
                            @else
                                —
                            @endif
                        </td>
                        <td data-label="إجراءات" class="actions-cell">
                            <a href="{{ route('warehouses.show', $warehouse) }}" class="link-action link-view">عرض</a>
                            @if($warehouse->isArchived())
                                @if(auth()->user()->hasPermission('warehouses.delete'))
                                    <form action="{{ route('warehouses.restore', $warehouse->id) }}" method="POST" class="inline" data-confirm="إعادة تفعيل هذا المخزن وإظهاره في العمليات الجديدة؟">@csrf @include('partials.list-return')<button type="submit" class="link-action link-restore">@include('partials.icon', ['name' => 'restore'])<span>إعادة تفعيل</span></button></form>
                                @endif
                            @else
                                @if(auth()->user()->hasPermission('warehouses.update'))<a href="{{ route('warehouses.edit', $warehouse) }}" class="link-action link-edit">تعديل</a>@endif
                                @php
                                    $availableQuantity = (int) ($warehouse->available_quantity ?? 0);
                                    $hasHistory = $warehouse->inventory_history_count + $warehouse->donations_count + $warehouse->stock_counts_count + $warehouse->outgoing_transfers_count + $warehouse->incoming_transfers_count > 0;
                                @endphp
                                @if($availableQuantity > 0 && auth()->user()->hasPermission('stock_transfers.create'))
                                    <a href="{{ route('stock-transfers.create', ['source_warehouse_id' => $warehouse->id]) }}" class="link-action link-transfer" title="نقل {{ $availableQuantity }} وحدة متاحة إلى مخزن آخر">
                                        @include('partials.icon', ['name' => 'distribution'])
                                        <span>نقل المحتويات</span>
                                    </a>
                                @elseif(auth()->user()->hasPermission('warehouses.delete'))
                                    <form action="{{ route('warehouses.destroy', $warehouse) }}" method="POST" class="inline" data-confirm="{{ $hasHistory ? 'أرشفة هذا المخزن؟ ستبقى عملياته السابقة محفوظة ويمكن إعادة تفعيله لاحقًا.' : 'حذف هذا المخزن نهائيًا؟' }}">
                                        @csrf
                                        @method('DELETE')
                                        @include('partials.list-return')
                                        <button type="submit" class="link-action {{ $hasHistory ? 'link-archive' : 'link-delete' }}">@if($hasHistory) @include('partials.icon', ['name' => 'archive']) @endif<span>{{ $hasHistory ? 'أرشفة' : 'حذف نهائي' }}</span></button>
                                    </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="6">{{ $showArchived ? 'لا توجد مخازن مؤرشفة.' : 'لا توجد مخازن.' }} @if(!$showArchived && auth()->user()->hasPermission('warehouses.create'))<a href="{{ route('warehouses.create') }}" class="link-view">أضف أول مخزن</a>@endif</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
        @if ($warehouses->hasPages())
            <div class="table-pager">{{ $warehouses->links() }}</div>
        @endif
    </div>

    <style>
        .status-badge--muted{margin-inline-start:.4rem;background:#eef3f1;color:#607b74}
        .warehouse-toolbar{align-items:center}.warehouse-toolbar__actions{display:flex;align-items:center;gap:.75rem;flex:0 0 auto}
        .warehouse-status-switch{display:grid;grid-template-columns:repeat(2,minmax(8rem,1fr));gap:.3rem;padding:.32rem;border:1px solid #cfe2da;border-radius:1rem;background:#edf7f3;box-shadow:inset 0 1px 3px rgba(12,78,63,.08)}
        .warehouse-status-option{position:relative;display:flex;align-items:center;justify-content:center;gap:.45rem;min-height:3.05rem;padding:.55rem .8rem;border-radius:.78rem;color:#526f67;font-size:.83rem;font-weight:900;white-space:nowrap}
        .warehouse-status-option:hover{color:#08735f;background:rgba(255,255,255,.72)}
        .warehouse-status-option.is-active{background:linear-gradient(135deg,#119478,#08715f);color:#fff;box-shadow:0 7px 18px rgba(8,113,95,.23)}
        .warehouse-status-option__icon{display:grid;place-items:center;width:1.25rem;height:1.25rem}.warehouse-status-option__icon svg{width:100%;height:100%}
        .warehouse-status-option__count{display:grid;place-items:center;min-width:1.55rem;height:1.55rem;padding:0 .35rem;border-radius:999px;background:#fff;color:#08715f;font-size:.68rem;line-height:1}
        .warehouse-status-option.is-active .warehouse-status-option__count{background:rgba(255,255,255,.2);color:#fff}
        .warehouse-add-button{display:inline-flex;align-items:center;justify-content:center;gap:.45rem;min-height:3.7rem;padding-inline:1.15rem;white-space:nowrap}.warehouse-add-button svg{width:1.1rem;height:1.1rem}
        :root[data-theme="dark"] .warehouse-status-switch{border-color:var(--line);background:#102f2b;box-shadow:inset 0 1px 3px rgba(0,0,0,.25)}
        :root[data-theme="dark"] .warehouse-status-option{color:#a9c2ba}
        :root[data-theme="dark"] .warehouse-status-option:hover{background:#173c36;color:#d8ebe5}
        :root[data-theme="dark"] .warehouse-status-option.is-active{background:linear-gradient(135deg,#18a386,#0c7865);color:#fff}
        :root[data-theme="dark"] .warehouse-status-option__count{background:#244b44;color:#b9e8db}
        @media(max-width:1080px){.warehouse-toolbar{align-items:stretch}.warehouse-toolbar__actions{width:100%;justify-content:space-between}.warehouse-status-switch{flex:1}.warehouse-add-button{min-width:10rem}}
        @media(max-width:640px){.warehouse-toolbar{gap:.75rem}.warehouse-toolbar__actions{display:grid;grid-template-columns:1fr;gap:.65rem}.warehouse-status-switch{width:100%;grid-template-columns:1fr 1fr}.warehouse-status-option{min-width:0;padding-inline:.45rem}.warehouse-add-button{width:100%;min-height:3.25rem}.warehouse-status-option__icon{width:1.05rem;height:1.05rem}}
    </style>
@endsection
