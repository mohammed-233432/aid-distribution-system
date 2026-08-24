@extends('layouts.app')

@section('title', 'سجل النشاط')

@section('content')
    <header class="activity-hero section-gap">
        <div class="activity-hero__copy">
            <span class="activity-hero__eyebrow">المراقبة والتدقيق</span>
            <h1 class="page-title">سجل النشاط</h1>
            <p class="page-subtitle">متابعة حركات المخزون والعمليات الإدارية.</p>
        </div>
        <span class="activity-hero__mark" aria-hidden="true">س</span>
    </header>

    <form method="GET" class="form-actions activity-filters section-gap">
        <div class="search-field"><label for="from">من</label><input id="from" type="date" name="from" lang="en-CA" dir="ltr" value="{{ request('from') ?: now()->startOfMonth()->format('Y-m-d') }}"></div>
        <div class="search-field"><label for="to">إلى</label><input id="to" type="date" name="to" lang="en-CA" dir="ltr" value="{{ request('to') ?: now()->format('Y-m-d') }}"></div>
        <button class="btn-primary">تطبيق</button>
        <a href="{{ route('activity.index') }}" class="btn-secondary">إعادة ضبط</a>
    </form>

    <section class="table-card record-list-card activity-list-card section-gap">
        <div class="panel-head"><h3>حركات المخزون</h3></div>
        @include('partials.table-card-open', ['viewSwitcher' => true, 'viewKey' => 'activity-movements'])
        <table class="table-cards record-table activity-table activity-movements-table">
            <thead><tr><th>التاريخ</th><th>الصنف</th><th>الحركة</th><th>الكمية</th><th>المستخدم</th></tr></thead>
            <tbody>
                @forelse($movements as $row)
                    <tr>
                        <td data-label="التاريخ">
                            <time class="activity-time" datetime="{{ $row->created_at->toIso8601String() }}">
                                <strong>{{ $row->created_at->format('Y-m-d') }}</strong>
                                <small>{{ $row->created_at->format('H:i') }}</small>
                            </time>
                        </td>
                        <td data-label="الصنف" class="record-primary"><strong>{{ $row->inventory->item_name ?? 'صنف محذوف' }}</strong></td>
                        <td data-label="الحركة">{{ $row->typeLabel() }}</td>
                        <td data-label="الكمية">
                            <span class="activity-change {{ $row->quantity_change < 0 ? 'activity-change--negative' : 'activity-change--positive' }}">{{ $row->quantity_change > 0 ? '+' : '' }}{{ $row->quantity_change }}</span>
                            <small class="activity-cell-note">الرصيد {{ $row->balance_after }}</small>
                        </td>
                        <td data-label="المستخدم">{{ $row->user->name ?? 'النظام' }}</td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="5">لا توجد حركات بعد.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
        @if($movements->hasPages())<div class="table-pager">{{ $movements->links() }}</div>@endif
    </section>

    <section class="table-card record-list-card activity-list-card">
        <div class="panel-head"><h3>سجل التدقيق</h3></div>
        @include('partials.table-card-open', ['viewSwitcher' => true, 'viewKey' => 'activity-audit'])
        <table class="table-cards record-table activity-table activity-audit-table">
            <thead><tr><th>الوقت</th><th>العملية</th><th>المستخدم</th></tr></thead>
            <tbody>
                @forelse($audits as $row)
                    <tr>
                        <td data-label="الوقت">
                            <time class="activity-time" datetime="{{ $row->created_at->toIso8601String() }}">
                                <strong>{{ $row->created_at->format('Y-m-d') }}</strong>
                                <small>{{ $row->created_at->format('H:i') }}</small>
                            </time>
                        </td>
                        <td data-label="العملية" class="record-primary"><strong>{{ str_replace('.', ' · ', $row->event) }}</strong></td>
                        <td data-label="المستخدم">
                            <span>{{ $row->user->name ?? 'النظام' }}</span>
                            @if($row->ip_address)<small class="activity-cell-note" dir="ltr">{{ $row->ip_address }}</small>@endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="3">لا يوجد سجل تدقيق بعد.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
        @if($audits->hasPages())<div class="table-pager">{{ $audits->links() }}</div>@endif
    </section>
@endsection
