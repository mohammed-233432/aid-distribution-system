@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
    @php
        $dashboardUpdatedAt = now();
    @endphp
    <div class="dashboard-shell">
        <section class="dashboard-hero">
            <div>
                <span class="dashboard-eyebrow">نظرة عامة</span>
                <h1>مرحباً، {{ auth()->user()->name }}</h1>
                <p>تابع المخزون، الأسر المستفيدة، وحركة التوزيع من مكان واحد.</p>
                <span class="dashboard-last-updated">
                    <i aria-hidden="true"></i>
                    آخر تحديث للبيانات:
                    <time datetime="{{ $dashboardUpdatedAt->toIso8601String() }}">{{ $dashboardUpdatedAt->locale('ar')->translatedFormat('j F Y، H:i') }}</time>
                </span>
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
            @php
                $trendPeak = max(1, $distributionTrend->max() ?? 0);
                $trendPoints = [];
                for ($offset = 0; $offset <= 6; $offset++) {
                    $day = now()->subDays($offset)->format('Y-m-d');
                    $count = $distributionTrend[$day] ?? 0;
                    $trendPoints[] = [
                        'x' => 30 + 75 * $offset,
                        'y' => 112 - (int) round(($count / $trendPeak) * 80),
                        'count' => $count,
                        'label' => now()->subDays($offset)->format('d/m'),
                        'isToday' => $offset === 0,
                    ];
                }
                $trendLine = collect($trendPoints)->map(fn ($p) => "{$p['x']},{$p['y']}")->implode(' ');
                $trendArea = $trendLine.' 480,120 30,120';
            @endphp
            <svg viewBox="0 0 560 150" class="dash-line-chart" role="img" aria-label="مخطط خطي لعدد التوزيعات في آخر سبعة أيام">
                <defs>
                    <linearGradient id="weeklyTrendFill" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="var(--accent)" stop-opacity=".16" />
                        <stop offset="100%" stop-color="var(--accent)" stop-opacity="0" />
                    </linearGradient>
                </defs>
                <line x1="20" y1="112" x2="540" y2="112" class="dash-line-chart__grid" />
                <line x1="20" y1="72" x2="540" y2="72" class="dash-line-chart__grid" />
                <line x1="20" y1="32" x2="540" y2="32" class="dash-line-chart__grid" />
                <line x1="30" y1="20" x2="30" y2="130" class="dash-line-chart__today-line" />
                <polygon points="{{ $trendArea }}" fill="url(#weeklyTrendFill)"></polygon>
                <polyline points="{{ $trendLine }}" class="dash-line-chart__line" fill="none"></polyline>
                @foreach($trendPoints as $p)
                    @if($p['isToday'])
                        <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="8" class="dash-line-chart__today-dot"></circle>
                        <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="3" class="dash-line-chart__today-dot-core"></circle>
                    @else
                        <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="4.5" class="dash-line-chart__dot"></circle>
                    @endif
                    <text x="{{ $p['x'] }}" y="{{ max(18, $p['y'] - 10) }}" class="dash-line-chart__value">{{ $p['count'] }}</text>
                    <text x="{{ $p['x'] }}" y="140" class="dash-line-chart__date {{ $p['isToday'] ? 'is-today' : '' }}">{{ $p['label'] }}</text>
                @endforeach
                <rect x="6" y="8" width="48" height="20" rx="10" class="dash-line-chart__today-badge-bg"></rect>
                <text x="30" y="22" class="dash-line-chart__today-badge-text">اليوم</text>
            </svg>
            <p class="dash-line-chart__caption">كل نقطة تمثّل عدد التوزيعات في ذلك اليوم. النقطة اليمنى المؤطّرة هي اليوم، والرسم يُقرأ من اليمين (الأحدث) إلى اليسار (الأقدم).</p>
        </section>
        @endif

        @if ($kpis)
        <section class="dash-kpi-row" aria-label="مؤشرات أداء الشهر الحالي">
            <article class="dash-kpi-card">
                <div class="dash-kpi-card__head">
                    <span class="dash-kpi-card__label">@include('partials.icon', ['name' => 'distribution']) وحدات موزعة هذا الشهر</span>
                    @php($trendDirection = $kpis['changePercent'] > 0 ? 'up' : ($kpis['changePercent'] < 0 ? 'down' : 'flat'))
                    <span class="dash-kpi-trend dash-kpi-trend--{{ $trendDirection }}">
                        {{ $trendDirection === 'up' ? '▲' : ($trendDirection === 'down' ? '▼' : '—') }}
                        {{ number_format(abs($kpis['changePercent'])) }}%
                    </span>
                </div>
                <div class="dash-kpi-card__value-row"><strong class="dash-kpi-card__value">{{ number_format($kpis['unitsThisMonth']) }}</strong></div>
                <p class="dash-kpi-card__note">مقابل {{ number_format($kpis['unitsLastMonth']) }} وحدة الشهر الماضي.</p>
            </article>
            <article class="dash-kpi-card">
                <div class="dash-kpi-card__head"><span class="dash-kpi-card__label">@include('partials.icon', ['name' => 'family']) تغطية الأسر هذا الشهر</span></div>
                <div class="dash-kpi-card__value-row">
                    <strong class="dash-kpi-card__value">{{ $kpis['coveragePercent'] }}%</strong>
                    <span class="dash-kpi-card__note">{{ number_format($kpis['familiesServed']) }} من {{ number_format($kpis['totalFamilies']) }} عائلة</span>
                </div>
                <div class="dash-kpi-progress"><span style="width: {{ min(100, $kpis['coveragePercent']) }}%"></span></div>
            </article>
            @if($inventoryHealth)
            <article class="dash-kpi-card health-ring-card">
                @php($healthTotal = max(1, $inventoryHealth['healthy'] + $inventoryHealth['lowStock'] + $inventoryHealth['outOfStock']))
                @php($healthyDeg = round($inventoryHealth['healthy'] / $healthTotal * 100))
                @php($lowDeg = round($inventoryHealth['lowStock'] / $healthTotal * 100))
                <div class="health-ring" style="background: conic-gradient(var(--accent) 0% {{ $healthyDeg }}%, var(--warning) {{ $healthyDeg }}% {{ $healthyDeg + $lowDeg }}%, var(--danger) {{ $healthyDeg + $lowDeg }}% 100%)">
                    <span>{{ $inventoryHealth['healthyPercent'] }}%</span>
                </div>
                <ul class="health-legend">
                    <li><i style="background: var(--accent)"></i> سليم — {{ number_format($inventoryHealth['healthy']) }}</li>
                    <li><i style="background: var(--warning)"></i> منخفض — {{ number_format($inventoryHealth['lowStock']) }}</li>
                    <li><i style="background: var(--danger)"></i> نافد — {{ number_format($inventoryHealth['outOfStock']) }}</li>
                </ul>
            </article>
            @endif
        </section>

        <section class="dashboard-grid">
            <div class="table-card">
                <div class="panel-head"><h3>@include('partials.icon', ['name' => 'stock']) أكثر الأصناف توزيعاً هذا الشهر</h3></div>
                @if($kpis['topItems']->isEmpty())
                    <p class="empty-state">لا توجد توزيعات مسجلة هذا الشهر بعد.</p>
                @else
                    <div class="mini-bar-list">
                        @foreach($kpis['topItems'] as $row)
                            <div class="mini-bar-list__row">
                                <span class="mini-bar-list__label">{{ $row->item->item_name ?? 'صنف محذوف' }}</span>
                                <span class="mini-bar-list__track"><span style="width: {{ max(4, round($row->total / $kpis['topItemsPeak'] * 100)) }}%"></span></span>
                                <span class="mini-bar-list__value">{{ number_format($row->total) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="table-card">
                <div class="panel-head"><h3>@include('partials.icon', ['name' => 'warehouse']) التوزيع حسب المخزن هذا الشهر</h3></div>
                @if($kpis['warehouseBreakdown']->isEmpty())
                    <p class="empty-state">لا توجد توزيعات مسجلة هذا الشهر بعد.</p>
                @else
                    <div class="mini-bar-list">
                        @foreach($kpis['warehouseBreakdown'] as $row)
                            <div class="mini-bar-list__row">
                                <span class="mini-bar-list__label">{{ $row->warehouse_name }}</span>
                                <span class="mini-bar-list__track"><span style="width: {{ max(4, round($row->total / $kpis['warehousePeak'] * 100)) }}%"></span></span>
                                <span class="mini-bar-list__value">{{ number_format($row->total) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
        @endif

        @if($donationBalance)
        <section class="table-card">
            <div class="panel-head">
                <h3>@include('partials.icon', ['name' => 'gift']) ميزان التبرعات والتوزيع هذا الشهر</h3>
                @if(auth()->user()->hasPermission('reports.view'))
                    <a href="{{ route('reports.index') }}" class="link-view">عرض التقارير ←</a>
                @endif
            </div>
            <div class="balance-tiles">
                <div class="balance-tile balance-tile--in {{ $donationBalance['receivedSeverity'] === 'severe' ? 'is-severe' : '' }}">
                    <div class="balance-tile__head">
                        <span class="balance-tile__icon">@include('partials.icon', ['name' => 'gift'])</span>
                        <span class="dash-kpi-trend dash-kpi-trend--{{ $donationBalance['receivedTrendDirection'] }} {{ $donationBalance['receivedSeverity'] === 'severe' ? 'dash-kpi-trend--severe' : '' }}">
                            @if($donationBalance['receivedTrendDirection'] === 'up') ▲
                            @elseif($donationBalance['receivedTrendDirection'] === 'down') ▼
                            @else — @endif
                            {{ number_format(abs($donationBalance['receivedChangePercent'])) }}%
                            @if($donationBalance['receivedSeverity'] === 'severe')
                                {{ $donationBalance['receivedTrendDirection'] === 'up' ? 'ارتفاع حاد' : 'تراجع حاد' }}
                            @endif
                        </span>
                    </div>
                    <p class="balance-tile__label">تبرعات مستلمة</p>
                    <p class="balance-tile__value">{{ number_format($donationBalance['received']) }}</p>
                    <div class="balance-tile__spark-wrap">
                    <svg viewBox="0 0 120 56" class="balance-tile__spark" preserveAspectRatio="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="sparkFillReceived" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" class="balance-tile__spark-stop-start balance-tile__spark-stop-start--{{ $donationBalance['receivedSparkTone'] }}"></stop>
                                <stop offset="100%" class="balance-tile__spark-stop-end balance-tile__spark-stop-end--{{ $donationBalance['receivedSparkTone'] }}"></stop>
                            </linearGradient>
                        </defs>
                        <path d="{{ $donationBalance['receivedSpark']['path'] }} L {{ $donationBalance['receivedSpark']['lastX'] }},56 L 0,56 Z" fill="url(#sparkFillReceived)"></path>
                        <path d="{{ $donationBalance['receivedSpark']['path'] }}" class="balance-tile__spark-line balance-tile__spark-line--{{ $donationBalance['receivedSparkTone'] }}" fill="none"></path>
                        @if($donationBalance['receivedSpark']['peakX'] !== null)
                            <circle cx="{{ $donationBalance['receivedSpark']['peakX'] }}" cy="{{ $donationBalance['receivedSpark']['peakY'] }}" r="3" class="balance-tile__spark-peak balance-tile__spark-peak--{{ $donationBalance['receivedSparkTone'] }}"></circle>
                        @endif
                        <circle cx="{{ $donationBalance['receivedSpark']['lastX'] }}" cy="{{ $donationBalance['receivedSpark']['lastY'] }}" r="3.5" class="balance-tile__spark-dot balance-tile__spark-dot--{{ $donationBalance['receivedSparkTone'] }}"></circle>
                    </svg>
                    </div>
                    <p class="balance-tile__caption">
                        من <b>{{ number_format($donationBalance['receivedLastMonth']) }}</b> وحدة في {{ $donationBalance['lastMonthLabel'] }}
                        إلى <b>{{ number_format($donationBalance['received']) }}</b> في {{ $donationBalance['currentMonthLabel'] }}
                        <span class="balance-tile__caption-tag">({{ $donationBalance['receivedTrendDirection'] === 'up' ? 'ارتفاع' : ($donationBalance['receivedTrendDirection'] === 'down' ? 'تراجع' : 'استقرار') }}
                        {{ number_format(abs($donationBalance['receivedChangePercent'])) }}%)</span>
                    </p>
                </div>
                <div class="balance-tile balance-tile--out {{ $donationBalance['distributedSeverity'] === 'severe' ? 'is-severe' : '' }}">
                    <div class="balance-tile__head">
                        <span class="balance-tile__icon">@include('partials.icon', ['name' => 'distribution'])</span>
                        <span class="dash-kpi-trend dash-kpi-trend--{{ $donationBalance['distributedTrendDirection'] }} {{ $donationBalance['distributedSeverity'] === 'severe' ? 'dash-kpi-trend--severe' : '' }}">
                            @if($donationBalance['distributedTrendDirection'] === 'up') ▲
                            @elseif($donationBalance['distributedTrendDirection'] === 'down') ▼
                            @else — @endif
                            {{ number_format(abs($donationBalance['distributedChangePercent'])) }}%
                            @if($donationBalance['distributedSeverity'] === 'severe')
                                {{ $donationBalance['distributedTrendDirection'] === 'up' ? 'ارتفاع حاد' : 'تراجع حاد' }}
                            @endif
                        </span>
                    </div>
                    <p class="balance-tile__label">وحدات موزّعة</p>
                    <p class="balance-tile__value">{{ number_format($donationBalance['distributed']) }}</p>
                    <div class="balance-tile__spark-wrap">
                    <svg viewBox="0 0 120 56" class="balance-tile__spark" preserveAspectRatio="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="sparkFillDistributed" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" class="balance-tile__spark-stop-start balance-tile__spark-stop-start--{{ $donationBalance['distributedSparkTone'] }}"></stop>
                                <stop offset="100%" class="balance-tile__spark-stop-end balance-tile__spark-stop-end--{{ $donationBalance['distributedSparkTone'] }}"></stop>
                            </linearGradient>
                        </defs>
                        <path d="{{ $donationBalance['distributedSpark']['path'] }} L {{ $donationBalance['distributedSpark']['lastX'] }},56 L 0,56 Z" fill="url(#sparkFillDistributed)"></path>
                        <path d="{{ $donationBalance['distributedSpark']['path'] }}" class="balance-tile__spark-line balance-tile__spark-line--{{ $donationBalance['distributedSparkTone'] }}" fill="none"></path>
                        @if($donationBalance['distributedSpark']['peakX'] !== null)
                            <circle cx="{{ $donationBalance['distributedSpark']['peakX'] }}" cy="{{ $donationBalance['distributedSpark']['peakY'] }}" r="3" class="balance-tile__spark-peak balance-tile__spark-peak--{{ $donationBalance['distributedSparkTone'] }}"></circle>
                        @endif
                        <circle cx="{{ $donationBalance['distributedSpark']['lastX'] }}" cy="{{ $donationBalance['distributedSpark']['lastY'] }}" r="3.5" class="balance-tile__spark-dot balance-tile__spark-dot--{{ $donationBalance['distributedSparkTone'] }}"></circle>
                    </svg>
                    </div>
                    <p class="balance-tile__caption">
                        من <b>{{ number_format($donationBalance['distributedLastMonth']) }}</b> وحدة في {{ $donationBalance['lastMonthLabel'] }}
                        إلى <b>{{ number_format($donationBalance['distributed']) }}</b> في {{ $donationBalance['currentMonthLabel'] }}
                        <span class="balance-tile__caption-tag">({{ $donationBalance['distributedTrendDirection'] === 'up' ? 'ارتفاع' : ($donationBalance['distributedTrendDirection'] === 'down' ? 'تراجع' : 'استقرار') }}
                        {{ number_format(abs($donationBalance['distributedChangePercent'])) }}%)</span>
                    </p>
                </div>
            </div>
            @php($net = $donationBalance['received'] - $donationBalance['distributed'])
            <div class="balance-net {{ $net < 0 ? 'is-negative' : '' }}">
                <span class="balance-net__arrow">{{ $net >= 0 ? '↑' : '↓' }}</span>
                @if($net >= 0)
                    الرصيد الصافي هذا الشهر: <strong>+{{ number_format($net) }}</strong> وحدة مضافة للمخزون.
                @else
                    الرصيد الصافي هذا الشهر: <strong>{{ number_format($net) }}</strong> وحدة — التوزيع تجاوز التبرعات المستلمة.
                @endif
            </div>
        </section>
        @endif

        @if ($maxPerMonth > 0)
            <div class="alert alert-info">الحد الأقصى لتوزيع المساعدة لكل عائلة: <strong>{{ $maxPerMonth }}</strong> مرة شهرياً.</div>
        @endif

        <section class="stats-grid" aria-label="ملخص النظام">
            @if(auth()->user()->hasPermission('inventories.view'))
            <a href="{{ route('inventories.index') }}" class="stat-card stat-card--link" aria-label="عرض المخزون؛ الإجمالي {{ number_format($stats['totalStock']) }}">
                <span class="stat-card__icon">@include('partials.icon', ['name' => 'stock'])</span><span class="stat-card__label">إجمالي المخزون</span><strong class="stat-card__value">{{ number_format($stats['totalStock']) }}</strong><span class="stat-card__link-hint" aria-hidden="true">←</span>
            </a>
            @endif
            @if(auth()->user()->hasPermission('families.view'))
            <a href="{{ route('families.index') }}" class="stat-card stat-card--link" aria-label="عرض الأسر المسجلة؛ الإجمالي {{ number_format($stats['families']) }}">
                <span class="stat-card__icon">@include('partials.icon', ['name' => 'family'])</span><span class="stat-card__label">الأسر المسجلة</span><strong class="stat-card__value">{{ number_format($stats['families']) }}</strong><span class="stat-card__link-hint" aria-hidden="true">←</span>
            </a>
            @endif
            @if(auth()->user()->hasPermission('distributions.view'))
            <a href="{{ route('distributions.index', ['from' => today()->toDateString(), 'to' => today()->toDateString()]) }}" class="stat-card stat-card--link" aria-label="عرض توزيعات اليوم؛ الإجمالي {{ number_format($visibleDistributionsToday) }}">
                <span class="stat-card__icon">@include('partials.icon', ['name' => 'distribution'])</span><span class="stat-card__label">توزيعات اليوم</span><strong class="stat-card__value">{{ number_format($visibleDistributionsToday) }}</strong><span class="stat-card__link-hint" aria-hidden="true">←</span>
            </a>
            @endif
            @if(auth()->user()->hasPermission('warehouses.view'))
            <a href="{{ route('warehouses.index') }}" class="stat-card stat-card--link" aria-label="عرض المخازن؛ الإجمالي {{ number_format($stats['warehouses']) }}">
                <span class="stat-card__icon">@include('partials.icon', ['name' => 'warehouse'])</span><span class="stat-card__label">المخازن</span><strong class="stat-card__value">{{ number_format($stats['warehouses']) }}</strong><span class="stat-card__link-hint" aria-hidden="true">←</span>
            </a>
            @endif
        </section>

        @if(auth()->user()->hasPermission('inventories.view'))
        <section class="dashboard-grid dashboard-inventory-alerts">
            <div class="table-card dashboard-inventory-panel dashboard-inventory-panel--low">
                <div class="panel-head"><h3>مخزون منخفض ({{ number_format($lowStockThreshold) }} أو أقل)</h3>@if(auth()->user()->hasPermission('alerts.view'))<a href="{{ route('alerts.index', ['type' => 'stock']) }}" class="link-view">كل التنبيهات</a>@endif</div>
                @include('partials.inventory-table', ['items' => $lowStock, 'empty' => 'لا توجد أصناف منخفضة المخزون.'])
            </div>
            <div class="table-card dashboard-mobile-limit-3 dashboard-inventory-panel dashboard-inventory-panel--expiry">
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
                <table class="table-cards dashboard-recent-table"><thead><tr><th scope="col">العائلة</th><th scope="col">الصنف</th><th scope="col">الكمية</th><th scope="col">التاريخ</th></tr></thead><tbody>
                    @foreach ($recentDistributions as $dist)
                        <tr class="dashboard-recent-row">
                            <td data-label="العائلة" class="dashboard-recent-family"><strong>{{ $dist->family->family_name }}</strong></td>
                            <td data-label="الصنف" class="dashboard-recent-item"><span>{{ $dist->item->item_name }}</span></td>
                            <td data-label="الكمية" class="dashboard-recent-quantity"><span class="quantity-badge">{{ $dist->quantity_distributed }} وحدة</span></td>
                            <td data-label="التاريخ" class="dashboard-recent-date"><time datetime="{{ $dist->distribution_date->format('Y-m-d') }}">{{ $dist->distribution_date->format('Y-m-d') }}</time></td>
                        </tr>
                    @endforeach
                </tbody></table>
                @include('partials.table-card-close')
            @endif
        </section>
        @endif
    </div>
@endsection
