@extends('layouts.app')

@section('title', $family->family_name)

@section('content')
    <div class="family-show-grid" style="display:grid;gap:1rem;grid-template-columns:1fr;">
    <style>@media(min-width:1024px){.family-show-grid{grid-template-columns:minmax(240px,1fr) 2fr;}}</style>
        <div class="table-card" style="padding:1.25rem;">
            <h3 class="font-semibold text-lg mb-4">بيانات العائلة</h3>
            <div class="mb-4">
                @if ($receivedThisMonth)
                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">استلم هذا الشهر</span>
                @else
                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">لم يستلم هذا الشهر</span>
                @endif
                @if ($lastDistributionDate)
                    <div class="text-xs text-slate-500 mt-1">آخر استلام: {{ $lastDistributionDate->format('Y-m-d') }}</div>
                @endif
            </div>
            <dl class="space-y-3 text-sm">
                <div><dt class="text-slate-500">عدد الأفراد</dt><dd class="font-medium">{{ $family->members_count }}</dd></div>
                <div><dt class="text-slate-500">العنوان</dt><dd>{{ $family->address ?? '—' }}</dd></div>
                <div><dt class="text-slate-500">احتياجات خاصة</dt><dd>{{ $family->special_needs ?? '—' }}</dd></div>
                <div><dt class="text-slate-500">رمز QR</dt><dd class="font-mono text-emerald-700">{{ $family->qr_code }}</dd></div>
            </dl>
            <div class="mt-4 flex flex-wrap gap-2">
                <a href="{{ route('distributions.create', ['family_id' => $family->id]) }}" class="bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-emerald-800">توزيع مساعدة</a>
                <a href="{{ route('families.qr', $family) }}" target="_blank" class="bg-slate-700 text-white px-4 py-2 rounded-lg text-sm">طباعة QR</a>
                @if (auth()->user()->canManageFamilies())
                    <a href="{{ route('families.edit', $family) }}" class="border border-slate-300 px-4 py-2 rounded-lg text-sm">تعديل</a>
                @endif
            </div>
        </div>

        <div class="table-card">
            <div class="panel-head"><h3>سجل التوزيعات</h3></div>
            @if ($family->distributions->isEmpty())
                <p style="padding:1rem;font-size:0.85rem;color:#64748b;">لم تستلم مساعدات بعد.</p>
            @else
                @include('partials.table-card-open')
                <table class="table-cards">
                    <thead>
                        <tr>
                            <th>الصنف</th>
                            <th>المخزن</th>
                            <th>الكمية</th>
                            <th>التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($family->distributions as $dist)
                            <tr>
                                <td data-label="الصنف">{{ $dist->item->item_name }}</td>
                                <td data-label="المخزن">{{ $dist->item->warehouse->warehouse_name }}</td>
                                <td data-label="الكمية">{{ $dist->quantity_distributed }}</td>
                                <td data-label="التاريخ">{{ $dist->distribution_date->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @include('partials.table-card-close')
            @endif
        </div>
    </div>
@endsection
