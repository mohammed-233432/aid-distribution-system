@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
    <div class="dashboard-shell">
        <section class="dashboard-hero">
            <div>
                <span class="dashboard-eyebrow">نظرة عامة</span>
                <h1>مرحباً، {{ auth()->user()->name }}</h1>
                <p>تابع المخزون، الأسر المستفيدة، وحركة التوزيع من مكان واحد.</p>
            </div>
            <div class="dashboard-hero__actions">
                @if(auth()->user()->hasPermission('distributions.create'))<a href="{{ route('distributions.create') }}" class="btn-secondary">@include('partials.icon', ['name' => 'plus']) تسجيل توزيع</a>@endif
                @if(auth()->user()->hasPermission('donations.create'))
                    <a href="{{ route('donations.create') }}" class="dashboard-hero__link">@include('partials.icon', ['name' => 'gift']) تسجيل تبرع</a>
                @endif
            </div>
        </section>

        @if(auth()->user()->hasPermission('alerts.view'))
            <section class="dashboard-alerts-card">
                <div class="dashboard-alerts-card__head">
                    <div><span>مراقبة ذكية</span><h2>الحالات التي تحتاج انتباهك</h2></div>
                    <div class="dashboard-alerts-card__count"><strong>{{ number_format($alertSummary['critical'] + $alertSummary['warning']) }}</strong><span>عاجل وتحذير</span></div>
                    <a href="{{ route('alerts.index') }}">فتح مركز التنبيهات ←</a>
                </div>
                <div class="dashboard-alerts-list">
                    @forelse($priorityAlerts as $alert)
                        <a href="{{ $alert['url'] }}" class="dashboard-alert dashboard-alert--{{ $alert['severity'] }}">
                            <span class="dashboard-alert__signal">{{ $alert['severity'] === 'critical' ? '!' : ($alert['severity'] === 'warning' ? '△' : 'i') }}</span>
                            <span><b>{{ $alert['title'] }}</b><small>{{ $alert['subject'] }}{{ $alert['location'] ? ' — '.$alert['location'] : '' }}</small></span>
                            <i aria-hidden="true">←</i>
                        </a>
                    @empty
                        <div class="dashboard-alerts-empty">لا توجد حالات تحتاج إلى متابعة حالياً.</div>
                    @endforelse
                </div>
            </section>
        @endif

        @if(auth()->user()->hasPermission('distributions.view'))
        <section class="table-card">
            <div class="panel-head dashboard-chart-head">
                <div><span class="panel-kicker">@include('partials.icon', ['name' => 'chart']) النشاط الأسبوعي</span><h3>التوزيعات خلال آخر 7 أيام</h3></div>
                <div class="dashboard-chart-summary"><span><b>{{ number_format($distributionTrend->sum()) }}</b> إجمالي</span><span><b>{{ number_format($distributionTrend->sum() / 7, 1) }}</b> متوسط يومي</span>@if(auth()->user()->hasPermission('reports.view'))<a href="{{ route('reports.index') }}" class="link-view">التقارير</a>@endif</div>
            </div>
            <div class="activity-bars" aria-label="مخطط التوزيعات الأسبوعي">
                @php($peak = max(1, $distributionTrend->max() ?? 0))
                @for($offset = 6; $offset >= 0; $offset--)
                    @php($day = now()->subDays($offset)->format('Y-m-d'))
                    @php($count = $distributionTrend[$day] ?? 0)
                    <div class="activity-bars__item"><span class="activity-bars__value">{{ $count }}</span><div class="activity-bars__track"><span style="height: {{ max(4, round(($count / $peak) * 100)) }}%"></span></div><small>{{ now()->subDays($offset)->format('d/m') }}</small></div>
                @endfor
            </div>
        </section>
        @endif

        @if ($maxPerMonth > 0)
            <div class="alert alert-info">الحد الأقصى لتوزيع المساعدة لكل عائلة: <strong>{{ $maxPerMonth }}</strong> مرة شهرياً.</div>
        @endif

        <section class="stats-grid" aria-label="ملخص النظام">
            @if(auth()->user()->hasPermission('inventories.view'))
            <article class="stat-card"><span class="stat-card__icon">@include('partials.icon', ['name' => 'stock'])</span><span class="stat-card__label">إجمالي المخزون</span><strong class="stat-card__value">{{ number_format($stats['totalStock']) }}</strong></article>
            @endif
            @if(auth()->user()->hasPermission('families.view'))
            <article class="stat-card"><span class="stat-card__icon">@include('partials.icon', ['name' => 'family'])</span><span class="stat-card__label">الأسر المسجلة</span><strong class="stat-card__value">{{ number_format($stats['families']) }}</strong></article>
            @endif
            @if(auth()->user()->hasPermission('distributions.view'))
            <article class="stat-card"><span class="stat-card__icon">@include('partials.icon', ['name' => 'distribution'])</span><span class="stat-card__label">توزيعات اليوم</span><strong class="stat-card__value">{{ number_format($visibleDistributionsToday) }}</strong></article>
            @endif
            @if(auth()->user()->hasPermission('warehouses.view'))
            <article class="stat-card"><span class="stat-card__icon">@include('partials.icon', ['name' => 'warehouse'])</span><span class="stat-card__label">المخازن</span><strong class="stat-card__value">{{ number_format($stats['warehouses']) }}</strong></article>
            @endif
        </section>

        @if(auth()->user()->hasPermission('inventories.view'))
        <section class="dashboard-grid">
            <div class="table-card">
                <div class="panel-head"><h3>مخزون منخفض ({{ number_format($lowStockThreshold) }} أو أقل)</h3>@if(auth()->user()->hasPermission('alerts.view'))<a href="{{ route('alerts.index', ['type' => 'stock']) }}" class="link-view">كل التنبيهات</a>@endif</div>
                @include('partials.inventory-table', ['items' => $lowStock, 'empty' => 'لا توجد أصناف منخفضة المخزون.'])
            </div>
            <div class="table-card dashboard-mobile-limit-3">
                <div class="panel-head"><h3>ينتهي خلال {{ $warningDays }} يوماً</h3>@if(auth()->user()->hasPermission('reports.export'))<a href="{{ route('reports.low-stock.pdf') }}" class="link-view">تصدير PDF</a>@endif</div>
                @include('partials.inventory-table', ['items' => $expiringSoon, 'empty' => 'لا توجد أصناف قريبة الانتهاء.', 'showExpiry' => true])
            </div>
        </section>
        @endif

        @if(auth()->user()->hasPermission('distributions.view'))
        <section class="table-card recent-distributions-card dashboard-mobile-limit-3">
            <div class="panel-head"><h3>آخر التوزيعات</h3><a href="{{ route('distributions.index') }}" class="link-view">كل التوزيعات</a></div>
            @if ($recentDistributions->isEmpty())
                <p class="empty-state">لم تُسجّل توزيعات بعد.</p>
            @else
                @include('partials.table-card-open')
                <table class="table-cards"><thead><tr><th scope="col">العائلة</th><th scope="col">الصنف</th><th scope="col">الكمية</th><th scope="col">التاريخ</th></tr></thead><tbody>
                    @foreach ($recentDistributions as $dist)
                        <tr><td data-label="العائلة">{{ $dist->family->family_name }}</td><td data-label="الصنف">{{ $dist->item->item_name }}</td><td data-label="الكمية">{{ $dist->quantity_distributed }}</td><td data-label="التاريخ">{{ $dist->distribution_date->format('Y-m-d') }}</td></tr>
                    @endforeach
                </tbody></table>
                @include('partials.table-card-close')
            @endif
        </section>
        @endif
    </div>
@endsection
