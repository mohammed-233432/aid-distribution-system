@extends('layouts.app')

@section('title', 'التقارير')

@section('content')
    <div class="detail-grid reports-export-grid section-gap">
        <div class="table-card detail-card report-export-card report-stock-card">
            <h3>تقرير المخزون</h3>
            <p class="card-intro">تقرير مخزون منخفض وأصناف قريبة من الانتهاء.</p>
            @if(auth()->user()->hasPermission('reports.export'))
            <div class="report-actions report-stock-actions">
                <a href="{{ route('reports.low-stock.pdf') }}" class="btn-primary btn-danger btn-export btn-export--pdf" data-export-link data-tooltip="تنزيل التقرير بصيغة PDF">
                    @include('partials.icon', ['name' => 'pdf'])
                    تحميل PDF
                </a>
                <a href="{{ route('reports.low-stock.xlsx') }}" class="btn-secondary btn-export btn-export--excel" data-export-link data-tooltip="تنزيل ملف قابل للتحرير في Excel">
                    @include('partials.icon', ['name' => 'excel'])
                    تصدير Excel
                </a>
            </div>
            @else
                <p class="hint-text">لديك صلاحية العرض فقط دون تنزيل الملفات.</p>
            @endif
        </div>

        <div class="table-card detail-card report-export-card report-distributions-card">
            <h3>تقرير التوزيعات</h3>
            <form method="GET" class="report-period-form section-compact">
                <div class="search-field">
                    <label for="from">من</label>
                    <input id="from" type="date" name="from" lang="en-CA" dir="ltr" value="{{ $from ?: now()->startOfMonth()->format('Y-m-d') }}">
                </div>
                <div class="search-field">
                    <label for="to">إلى</label>
                    <input id="to" type="date" name="to" lang="en-CA" dir="ltr" value="{{ $to ?: now()->format('Y-m-d') }}">
                </div>
                <button type="submit" class="btn-secondary">@include('partials.icon', ['name' => 'search']) عرض</button>
            </form>
            <div class="report-actions report-distribution-actions">
            @if(auth()->user()->hasPermission('reports.export'))
                <a href="{{ route('reports.distributions.pdf', ['from' => $from, 'to' => $to]) }}" class="btn-primary btn-danger btn-export btn-export--pdf" data-export-link data-tooltip="تقرير جاهز للطباعة">
                    @include('partials.icon', ['name' => 'pdf'])
                    تحميل PDF
                </a>
                <a href="{{ route('reports.distributions.csv', ['from' => $from, 'to' => $to]) }}" class="btn-secondary btn-export btn-export--csv" data-export-link data-tooltip="ملف بيانات CSV خفيف">
                    @include('partials.icon', ['name' => 'csv'])
                    تصدير CSV
                </a>
                <a href="{{ route('reports.distributions.xlsx', ['from' => $from, 'to' => $to]) }}" class="btn-secondary btn-export btn-export--excel" data-export-link data-tooltip="تنزيل ملف Excel منسق">
                    @include('partials.icon', ['name' => 'excel'])
                    تصدير Excel
                </a>
            @endif
            @if(auth()->user()->hasPermission('distributions.view'))
                <a href="{{ route('distributions.index', ['from' => $from, 'to' => $to]) }}" class="btn-secondary btn-export btn-export--filter" data-tooltip="فتح جميع خيارات تصفية التوزيعات">
                    @include('partials.icon', ['name' => 'filter'])
                    الفلاتر المتقدمة
                </a>
            @endif
            </div>
            <p class="hint-text report-period-summary">
                الفترة: {{ $from }} → {{ $to }} —
                <strong>{{ $summary['count'] }}</strong> توزيع،
                <strong>{{ $summary['total_qty'] }}</strong> وحدة
            </p>
        </div>
    </div>

    <div class="table-card record-list-card reports-list-card mobile-limit-5">
        <div class="panel-head"><h3>معاينة التوزيعات</h3></div>
        @include('partials.table-card-open', ['viewSwitcher' => true, 'viewKey' => 'reports-preview'])
        <table class="table-cards record-table">
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>العائلة</th>
                    <th>الصنف</th>
                    <th>الكمية</th>
                    <th>المسجّل</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($distributions as $d)
                    <tr>
                        <td data-label="التاريخ">{{ $d->distribution_date->format('Y-m-d') }}</td>
                        <td data-label="العائلة" class="record-primary"><strong>{{ $d->family->family_name }}</strong></td>
                        <td data-label="الصنف">{{ $d->item->item_name }}</td>
                        <td data-label="الكمية">{{ $d->quantity_distributed }}</td>
                        <td data-label="المسجّل">{{ $d->user->name ?? '—' }}</td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="5">لا توجد بيانات في هذه الفترة.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
        @if ($distributions->hasPages())
            <div class="table-pager">{{ $distributions->links() }}</div>
        @endif
    </div>
@endsection
