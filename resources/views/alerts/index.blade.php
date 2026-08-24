@extends('layouts.app')

@section('title', 'مركز التنبيهات')

@section('content')
    <section class="alerts-hero">
        <div>
            <span class="alerts-hero__eyebrow"><i aria-hidden="true"></i> مراقبة مباشرة</span>
            <h1>مركز التنبيهات الذكي</h1>
            <p>رتّب الحالات التي تحتاج تدخلاً، وانتقل مباشرة إلى الصنف أو الدفعة أو الشحنة المرتبطة بها.</p>
        </div>
        <div class="alerts-hero__summary">
            <span>إجمالي الحالات الحالية</span>
            <strong>{{ number_format($summary['total']) }}</strong>
            @if(auth()->user()->hasPermission('alerts.settings'))
                <a href="#alertSettings">ضبط قواعد التنبيه</a>
            @endif
        </div>
    </section>

    <section class="stats-grid alert-stats" aria-label="ملخص التنبيهات">
        <article class="stat-card alert-stat alert-stat--critical"><span class="stat-card__icon">!</span><span class="stat-card__label">حالات حرجة</span><strong class="stat-card__value">{{ number_format($summary['critical']) }}</strong><small>تحتاج تدخلاً عاجلاً</small></article>
        <article class="stat-card alert-stat alert-stat--warning"><span class="stat-card__icon">△</span><span class="stat-card__label">تحذيرات</span><strong class="stat-card__value">{{ number_format($summary['warning']) }}</strong><small>يفضل التعامل معها قريباً</small></article>
        <article class="stat-card alert-stat alert-stat--info"><span class="stat-card__icon">i</span><span class="stat-card__label">للمتابعة</span><strong class="stat-card__value">{{ number_format($summary['info']) }}</strong><small>ملاحظات تشغيلية</small></article>
        <article class="stat-card"><span class="stat-card__icon">✓</span><span class="stat-card__label">نطاق المراقبة</span><strong class="stat-card__value">5</strong><small>أقسام مترابطة</small></article>
    </section>

    <form method="GET" class="search-row alert-filters">
        <div class="search-field"><label for="alertSearch">بحث</label><input id="alertSearch" name="search" value="{{ request('search') }}" placeholder="صنف، مخزن، شحنة أو عائلة"></div>
        <div class="search-field"><label for="alertSeverity">الأولوية</label><select id="alertSeverity" name="severity"><option value="">كل الأولويات</option>@foreach($severities as $value => $label)<option value="{{ $value }}" @selected(request('severity') === $value)>{{ $label }}</option>@endforeach</select></div>
        <div class="search-field"><label for="alertType">القسم</label><select id="alertType" name="type"><option value="">كل الأقسام</option>@foreach($types as $value => $label)<option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>@endforeach</select></div>
        <div class="search-field"><label for="alertWarehouse">المخزن</label><select id="alertWarehouse" name="warehouse_id"><option value="">كل المخازن</option>@foreach($warehouses as $warehouse)<option value="{{ $warehouse->id }}" @selected((int) request('warehouse_id') === $warehouse->id)>{{ $warehouse->warehouse_name }}</option>@endforeach</select></div>
        <button type="submit" class="btn-primary">تطبيق</button>
        <a href="{{ route('alerts.index') }}" class="btn-secondary">إعادة ضبط</a>
    </form>

    <section class="alert-center-list" aria-label="قائمة التنبيهات">
        <div class="alert-center-list__head">
            <div><span>نتائج المراقبة</span><h2>{{ number_format($alerts->total()) }} تنبيه مطابق</h2></div>
            <small>مرتبة تلقائياً حسب الأولوية</small>
        </div>
        <div class="alert-items">
            @forelse($alerts as $alert)
                <article class="alert-item alert-item--{{ $alert['severity'] }}">
                    <div class="alert-item__signal" aria-hidden="true"><span>{{ $alert['severity'] === 'critical' ? '!' : ($alert['severity'] === 'warning' ? '△' : 'i') }}</span></div>
                    <div class="alert-item__body">
                        <div class="alert-item__labels"><span class="alert-severity alert-severity--{{ $alert['severity'] }}">{{ $severities[$alert['severity']] }}</span><span class="alert-type">{{ $types[$alert['type']] }}</span></div>
                        <h3>{{ $alert['title'] }}</h3>
                        <p>{{ $alert['description'] }}</p>
                        <div class="alert-item__meta"><span><b>العنصر:</b> {{ $alert['subject'] }}</span>@if($alert['location'])<span><b>الموقع:</b> {{ $alert['location'] }}</span>@endif<span dir="ltr"><b>التاريخ:</b> {{ $alert['date']->format('Y-m-d') }}</span></div>
                    </div>
                    <a href="{{ $alert['url'] }}" class="alert-item__action">{{ $alert['action'] }} <span aria-hidden="true">←</span></a>
                </article>
            @empty
                <div class="alert-empty"><span aria-hidden="true">✓</span><h2>لا توجد تنبيهات مطابقة</h2><p>جميع الحالات ضمن الحدود المحددة أو لا تطابق عوامل التصفية الحالية.</p><a href="{{ route('alerts.index') }}" class="btn-secondary">عرض جميع التنبيهات</a></div>
            @endforelse
        </div>
        @if($alerts->hasPages())<div class="table-pager">{{ $alerts->links() }}</div>@endif
    </section>

    @if(auth()->user()->hasPermission('alerts.settings'))
        <div id="alertSettings" class="alert-settings-card {{ $errors->any() ? 'is-open' : '' }}">
            <button type="button" class="alert-settings-toggle" id="alertSettingsToggle" aria-expanded="{{ $errors->any() ? 'true' : 'false' }}" aria-controls="alertSettingsPanel">
                <span class="alert-settings-toggle__lead">
                    <span class="alert-settings-toggle__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="6" x2="20" y2="6"/><circle cx="9" cy="6" r="2" fill="currentColor" stroke="none"/><line x1="4" y1="12" x2="20" y2="12"/><circle cx="15" cy="12" r="2" fill="currentColor" stroke="none"/><line x1="4" y1="18" x2="20" y2="18"/><circle cx="7" cy="18" r="2" fill="currentColor" stroke="none"/></svg>
                    </span>
                    <span class="alert-settings-toggle__text"><small>التحكم بالمراقبة</small><b>قواعد التنبيه الذكية</b><span>حدّد متى تتحول الحالات التشغيلية إلى تنبيه يحتاج المتابعة.</span></span>
                </span>
                <span class="alert-settings-toggle__aside">
                    <span class="alert-settings-toggle__count"><b>5</b><small>قواعد مفعّلة</small></span>
                    <span class="alert-settings-toggle__chevron" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m8 10 4 4 4-4"/></svg></span>
                </span>
            </button>
            <div class="alert-settings-collapse" id="alertSettingsPanel">
                <div class="alert-settings-collapse__inner">
                    <form action="{{ route('alerts.settings.update') }}" method="POST" class="alert-settings-form">@csrf @method('PUT')
                        <div class="alert-settings-form__intro">
                            <div><span>قواعد المراقبة</span><h3>متى يظهر التنبيه؟</h3><p>اضبط الحدود حسب سرعة عمل الفريق وطبيعة المخزون.</p></div>
                            <span class="alert-settings-form__safe"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3 5 6v5c0 4.6 2.9 8.1 7 10 4.1-1.9 7-5.4 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-4"/></svg> لا تغيّر هذه القواعد أرصدة المخزون</span>
                        </div>
                        <div class="alert-settings-grid">
                            <label class="alert-rule-card">
                                <span class="alert-rule-card__head"><i>01</i><span><b>حد المخزون المنخفض</b><small>المخزون</small></span></span>
                                <span class="alert-rule-card__field"><input type="number" name="low_stock_threshold" min="1" max="1000000" value="{{ old('low_stock_threshold', $settings['low_stock_threshold']) }}" required><em>وحدة</em></span>
                                <small class="alert-rule-card__help">يظهر التحذير عند وصول الرصيد إلى هذه الكمية أو أقل.</small>
                            </label>
                            <label class="alert-rule-card">
                                <span class="alert-rule-card__head"><i>02</i><span><b>تنبيه الصلاحية قبل</b><small>دفعات المخزون</small></span></span>
                                <span class="alert-rule-card__field"><input type="number" name="expiry_warning_days" min="1" max="365" value="{{ old('expiry_warning_days', $settings['expiry_warning_days']) }}" required><em>يوم</em></span>
                                <small class="alert-rule-card__help">عدد الأيام المتبقية قبل ظهور تنبيه انتهاء الدفعة.</small>
                            </label>
                            <label class="alert-rule-card">
                                <span class="alert-rule-card__head"><i>03</i><span><b>سماح تأخر الشحنة</b><small>نقل المخزون</small></span></span>
                                <span class="alert-rule-card__field"><input type="number" name="transfer_overdue_grace_days" min="0" max="30" value="{{ old('transfer_overdue_grace_days', $settings['transfer_overdue_grace_days']) }}" required><em>يوم</em></span>
                                <small class="alert-rule-card__help">بعد موعد الوصول تتحول الشحنة المتأخرة إلى حالة حرجة.</small>
                            </label>
                            <label class="alert-rule-card">
                                <span class="alert-rule-card__head"><i>04</i><span><b>انتظار اعتماد الجرد</b><small>جرد المخزون</small></span></span>
                                <span class="alert-rule-card__field"><input type="number" name="stock_count_review_days" min="0" max="30" value="{{ old('stock_count_review_days', $settings['stock_count_review_days']) }}" required><em>يوم</em></span>
                                <small class="alert-rule-card__help">بعدها ينتقل تنبيه الجرد من المتابعة إلى التحذير.</small>
                            </label>
                            <label class="alert-rule-card">
                                <span class="alert-rule-card__head"><i>05</i><span><b>المسودة القديمة بعد</b><small>مسودات النقل</small></span></span>
                                <span class="alert-rule-card__field"><input type="number" name="stale_transfer_draft_days" min="1" max="90" value="{{ old('stale_transfer_draft_days', $settings['stale_transfer_draft_days']) }}" required><em>يوم</em></span>
                                <small class="alert-rule-card__help">للتذكير بمسودات النقل التي لم يجرِ إرسالها بعد.</small>
                            </label>
                        </div>
                        <div class="alert-settings-form__action"><p><b>جاهز للحفظ</b><span>ستُطبق الحدود الجديدة مباشرة على لوحة التحكم ومركز التنبيهات.</span></p><button type="submit" class="btn-primary"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 4h12l2 2v14H5V4Z"/><path d="M8 4v6h8V4M8 20v-6h8v6"/></svg> حفظ القواعد</button></div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('styles')
<style>
    .alert-settings-card{border:1px solid #d7e7e0!important;border-radius:1.35rem!important;background:#fff!important;box-shadow:0 14px 40px rgba(18,70,57,.08)!important}.alert-settings-card.is-open{border-color:#b9d9cd!important;box-shadow:0 20px 50px rgba(18,70,57,.12)!important}.alert-settings-toggle{min-height:6rem!important;padding:1.15rem 1.35rem!important;border-bottom:1px solid transparent!important;background:linear-gradient(135deg,#fff 0%,#f5fbf8 100%)!important}.alert-settings-card.is-open .alert-settings-toggle{border-bottom-color:#dcebe5!important}.alert-settings-toggle:hover{background:linear-gradient(135deg,#fbfefd,#edf8f4)!important}.alert-settings-toggle__lead{gap:1rem!important}.alert-settings-toggle__icon{width:3.15rem!important;height:3.15rem!important;border:1px solid #cce9df;border-radius:1rem!important;background:linear-gradient(145deg,#e7f7f1,#d8f0e7)!important;box-shadow:inset 0 1px 0 #fff;color:#07806a!important;transform:none!important}.alert-settings-toggle__icon svg{width:1.45rem!important;height:1.45rem!important}.alert-settings-toggle__text{gap:.08rem!important}.alert-settings-toggle__text>small{color:#0c8a72!important;font-size:.63rem!important;font-weight:900;letter-spacing:.02em}.alert-settings-toggle__text>b{font-size:1.05rem!important;line-height:1.45}.alert-settings-toggle__text>span{color:var(--text-muted);font-size:.7rem;line-height:1.6}.alert-settings-toggle__aside{display:flex;align-items:center;gap:.75rem;flex:none}.alert-settings-toggle__count{display:flex;align-items:center;gap:.4rem;padding:.48rem .7rem;border:1px solid #d7e8e1;border-radius:.75rem;background:#fff;color:#60766f}.alert-settings-toggle__count b{color:#087a66;font-size:1rem}.alert-settings-toggle__count small{font-size:.63rem;font-weight:850}.alert-settings-toggle__chevron{width:2.55rem!important;height:2.55rem!important;border:1px solid #d8e7e1!important;border-radius:.8rem!important;background:#fff!important;color:#45675e!important}.alert-settings-toggle__chevron svg{width:1.15rem;height:1.15rem}.alert-settings-card.is-open .alert-settings-toggle__chevron{border-color:#b9dacc!important;background:#e7f6f0!important;color:#087a66!important}.alert-settings-form{display:block!important;padding:0!important;background:#f4f9f7!important}.alert-settings-form__intro{display:flex;align-items:center;justify-content:space-between;gap:1rem;padding:1.1rem 1.35rem;border-bottom:1px solid #dfece6}.alert-settings-form__intro>div>span{color:#0b8a72;font-size:.62rem;font-weight:900}.alert-settings-form__intro h3{margin:.12rem 0;color:var(--text-primary);font-size:.92rem}.alert-settings-form__intro p{margin:0;color:var(--text-muted);font-size:.67rem}.alert-settings-form__safe{display:inline-flex;align-items:center;gap:.42rem;padding:.48rem .7rem;border:1px solid #cae4da;border-radius:999px;background:#fff;color:#327061;font-size:.62rem;font-weight:850;white-space:nowrap}.alert-settings-form__safe svg{width:1rem;height:1rem;color:#0b9277}.alert-settings-grid{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:.8rem;padding:1rem 1.15rem}.alert-rule-card{grid-column:span 2!important;display:flex!important;flex-direction:column;gap:.75rem!important;min-width:0;min-height:11.5rem;padding:1rem!important;border:1px solid #dbe9e3!important;border-radius:1rem!important;background:#fff!important;box-shadow:0 5px 16px rgba(20,66,54,.035);transition:transform .2s ease,border-color .2s ease,box-shadow .2s ease!important}.alert-rule-card:nth-child(n+4){grid-column:span 3!important}.alert-rule-card:hover{transform:translateY(-2px);border-color:#b9d9cd!important;box-shadow:0 10px 24px rgba(20,66,54,.08)}.alert-rule-card:focus-within{transform:translateY(-2px);border-color:#0d9277!important;box-shadow:0 0 0 3px rgba(13,146,119,.1),0 10px 24px rgba(20,66,54,.07)!important}.alert-rule-card__head{display:flex;align-items:center;gap:.7rem}.alert-rule-card__head>i{display:grid;place-items:center;width:2.25rem;height:2.25rem;flex:none;border-radius:.72rem;background:#e7f5f0;color:#087a66;font-size:.66rem;font-style:normal;font-weight:950}.alert-rule-card__head>span{display:grid;gap:.08rem;min-width:0}.alert-rule-card__head b{color:var(--text-primary);font-size:.76rem;line-height:1.45}.alert-rule-card__head small{color:#789087;font-size:.58rem;font-weight:750}.alert-rule-card__field{display:grid;grid-template-columns:minmax(0,1fr)auto;overflow:hidden;border:1px solid #c9ddd5;border-radius:.82rem;background:#fbfdfc}.alert-rule-card__field input{width:100%!important;min-width:0!important;height:3.2rem!important;min-height:3.2rem!important;padding:.6rem .85rem!important;border:0!important;border-radius:0!important;background:transparent!important;color:#153f34!important;font-size:1.05rem!important;font-weight:900;text-align:start}.alert-rule-card__field input:focus{box-shadow:none!important}.alert-rule-card__field em{display:grid;place-items:center;min-width:4rem;padding:.5rem .75rem;border-inline-start:1px solid #d5e4de;background:#eef5f2;color:#5f776f;font-size:.65rem;font-style:normal;font-weight:900}.alert-rule-card__help{margin-top:auto;color:var(--text-muted)!important;font-size:.61rem!important;line-height:1.65!important}.alert-settings-form__action{display:flex!important;align-items:center!important;justify-content:space-between;gap:1rem!important;padding:1rem 1.2rem!important;border-top:1px solid #dceae4;background:#fff}.alert-settings-form__action p{display:grid;gap:.1rem;margin:0!important}.alert-settings-form__action p b{color:var(--text-primary);font-size:.72rem}.alert-settings-form__action p span{color:var(--text-muted);font-size:.62rem}.alert-settings-form__action .btn-primary{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;min-width:10.5rem;min-height:3.1rem;box-shadow:0 8px 18px rgba(10,132,108,.18)}.alert-settings-form__action .btn-primary svg{width:1rem;height:1rem}
    :root[data-theme="dark"] .alert-settings-card{border-color:var(--line)!important;background:var(--surface)!important}:root[data-theme="dark"] .alert-settings-toggle{background:linear-gradient(135deg,#15352f,#102923)!important}:root[data-theme="dark"] .alert-settings-toggle:hover{background:linear-gradient(135deg,#193d35,#123029)!important}:root[data-theme="dark"] .alert-settings-toggle__icon,:root[data-theme="dark"] .alert-settings-toggle__count,:root[data-theme="dark"] .alert-settings-toggle__chevron,:root[data-theme="dark"] .alert-settings-form__safe{border-color:var(--line)!important;background:#173b34!important;color:#b7d2ca!important}:root[data-theme="dark"] .alert-settings-form,:root[data-theme="dark"] .alert-settings-form__intro{border-color:var(--line);background:#102a25!important}:root[data-theme="dark"] .alert-rule-card{border-color:var(--line)!important;background:#15332d!important}:root[data-theme="dark"] .alert-rule-card__head>i{background:#1b493f;color:#72d5bd}:root[data-theme="dark"] .alert-rule-card__field{border-color:#31534b;background:#102923}:root[data-theme="dark"] .alert-rule-card__field input{color:#effaf6!important}:root[data-theme="dark"] .alert-rule-card__field em{border-color:#31534b;background:#1b3d36;color:#acc1ba}:root[data-theme="dark"] .alert-settings-form__action{border-color:var(--line);background:#14312b}
    @media(max-width:900px){.alert-settings-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.alert-rule-card,.alert-rule-card:nth-child(n+4){grid-column:auto!important}.alert-settings-toggle__count{display:none}}
    @media(max-width:640px){.alert-settings-toggle{min-height:5rem!important;padding:.9rem!important}.alert-settings-toggle__icon{width:2.7rem!important;height:2.7rem!important}.alert-settings-toggle__text>span{display:none}.alert-settings-toggle__text>b{font-size:.86rem!important}.alert-settings-form__intro{align-items:flex-start;flex-direction:column;padding:.9rem}.alert-settings-form__safe{white-space:normal}.alert-settings-grid{grid-template-columns:minmax(0,1fr);padding:.75rem}.alert-rule-card{min-height:0}.alert-settings-form__action{align-items:stretch!important;flex-direction:column!important}.alert-settings-form__action .btn-primary{width:100%;min-width:0}.alert-settings-toggle__aside{gap:.4rem}}
</style>
@endpush

@push('scripts')
<script>
    (function() {
        var card = document.getElementById('alertSettings');
        var toggle = document.getElementById('alertSettingsToggle');
        if (!card || !toggle) return;

        toggle.addEventListener('click', function() {
            var willOpen = !card.classList.contains('is-open');
            card.classList.toggle('is-open', willOpen);
            toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            if (willOpen) card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    })();
</script>
@endpush
