@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
    @if ($maxPerMonth > 0)
        <div class="alert" style="background:#eff6ff;border-color:#bfdbfe;color:#1d4ed8;margin-bottom:1rem;">
            الحد الأقصى للتوزيع لكل عائلة: <strong>{{ $maxPerMonth }}</strong> مرة شهرياً
        </div>
    @endif

    <div class="stats-grid">
        <div class="stat-box" style="--accent:#059669;"><p>المخازن</p><strong style="color:#059669;">{{ $stats['warehouses'] }}</strong></div>
        <div class="stat-box" style="--accent:#2563eb;"><p>العائلات</p><strong style="color:#2563eb;">{{ $stats['families'] }}</strong></div>
        <div class="stat-box" style="--accent:#d97706;"><p>أصناف</p><strong style="color:#d97706;">{{ $stats['items'] }}</strong></div>
        <div class="stat-box" style="--accent:#7c3aed;"><p>الوحدات</p><strong style="color:#7c3aed;">{{ number_format($stats['totalStock']) }}</strong></div>
        <div class="stat-box" style="--accent:#e11d48;"><p>التوزيعات</p><strong style="color:#e11d48;">{{ $stats['distributions'] }}</strong></div>
        <div class="stat-box" style="--accent:#0d9488;"><p>اليوم</p><strong style="color:#0d9488;">{{ $stats['distributionsToday'] }}</strong></div>
    </div>

    <div class="dash-grid">
        <div class="table-card">
            <div class="panel-head">
                <h3>مخزون منخفض (&lt; 50)</h3>
                @if (auth()->user()->canManageInventory())
                    <a href="{{ route('inventories.index') }}" class="link-view" style="font-size:0.75rem;">عرض الكل</a>
                @endif
            </div>
            @include('partials.inventory-table', ['items' => $lowStock, 'empty' => 'لا توجد أصناف منخفضة.'])
        </div>

        <div class="table-card">
            <div class="panel-head">
                <h3>تنتهي خلال {{ $warningDays }} يوماً</h3>
                <a href="{{ route('reports.low-stock.pdf') }}" class="link-view" style="font-size:0.75rem;">PDF</a>
            </div>
            @include('partials.inventory-table', ['items' => $expiringSoon, 'empty' => 'لا توجد أصناف قريبة الانتهاء.', 'showExpiry' => true])
        </div>
    </div>

    @if ($expired->isNotEmpty())
        <div class="table-card" style="border-color:#fecaca;margin-bottom:1rem;">
            <div class="panel-head" style="background:#fef2f2;">
                <h3 style="color:#b91c1c;">أصناف منتهية</h3>
            </div>
            @include('partials.inventory-table', ['items' => $expired, 'empty' => '', 'showExpiry' => true, 'expired' => true])
        </div>
    @endif

    <div class="table-card">
        <div class="panel-head">
            <h3>آخر التوزيعات</h3>
            <a href="{{ route('distributions.create') }}" class="btn-primary" style="font-size:0.75rem;padding:0.35rem 0.65rem;">توزيع جديد</a>
        </div>
        @if ($recentDistributions->isEmpty())
            <p style="padding:1rem;font-size:0.85rem;color:#64748b;">لم تُسجَّل توزيعات بعد.</p>
        @else
            @include('partials.table-card-open')
            <table class="table-cards">
                <thead>
                    <tr>
                        <th>العائلة</th>
                        <th>الصنف</th>
                        <th>الكمية</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentDistributions as $dist)
                        <tr>
                            <td data-label="العائلة">{{ $dist->family->family_name }}</td>
                            <td data-label="الصنف">{{ $dist->item->item_name }}</td>
                            <td data-label="الكمية">{{ $dist->quantity_distributed }}</td>
                            <td data-label="التاريخ">{{ $dist->distribution_date->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @include('partials.table-card-close')
        @endif
    </div>
@endsection
