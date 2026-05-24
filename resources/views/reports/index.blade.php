@extends('layouts.app')

@section('title', 'التقارير')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <h3 class="font-semibold mb-4">تصدير البيانات</h3>
            <div class="space-y-2 text-sm">
                <a href="{{ route('reports.inventory.csv') }}" class="block text-emerald-700 hover:underline">مخزون كامل (Excel/CSV)</a>
                <a href="{{ route('reports.low-stock.pdf') }}" class="block text-emerald-700 hover:underline">مخزون منخفض + انتهاء (PDF)</a>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm lg:col-span-2">
            <h3 class="font-semibold mb-4">تقرير التوزيعات حسب التاريخ</h3>
            <form method="GET" class="flex flex-wrap gap-2 items-end mb-4">
                <div>
                    <label class="text-xs text-slate-500">من</label>
                    <input type="date" name="from" value="{{ $from }}" class="rounded-lg border px-3 py-2 text-sm block">
                </div>
                <div>
                    <label class="text-xs text-slate-500">إلى</label>
                    <input type="date" name="to" value="{{ $to }}" class="rounded-lg border px-3 py-2 text-sm block">
                </div>
                <button type="submit" class="bg-slate-700 text-white px-4 py-2 rounded-lg text-sm">عرض</button>
            </form>
            <div class="flex flex-wrap gap-2 text-sm">
                <a href="{{ route('reports.distributions.csv', ['from' => $from, 'to' => $to]) }}"
                   class="bg-emerald-700 text-white px-3 py-1.5 rounded-lg">CSV</a>
                <a href="{{ route('reports.distributions.pdf', ['from' => $from, 'to' => $to]) }}"
                   class="bg-red-700 text-white px-3 py-1.5 rounded-lg">PDF</a>
            </div>
            <p class="mt-3 text-sm text-slate-600">
                الفترة: {{ $from }} → {{ $to }} —
                <strong>{{ $summary['count'] }}</strong> توزيع،
                <strong>{{ $summary['total_qty'] }}</strong> وحدة إجمالاً
            </p>
        </div>
    </div>

    <div class="table-card">
        @include('partials.table-card-open')
        <table class="table-cards">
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
                        <td data-label="العائلة">{{ $d->family->family_name }}</td>
                        <td data-label="الصنف">{{ $d->item->item_name }}</td>
                        <td data-label="الكمية">{{ $d->quantity_distributed }}</td>
                        <td data-label="المسجّل">{{ $d->user->name ?? '—' }}</td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="5">لا توجد بيانات في هذه الفترة.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
        @if ($distributions->hasPages())
            <div class="table-pager">{{ $distributions->links() }}</div>
        @endif
    </div>
@endsection
