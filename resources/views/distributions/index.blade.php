@extends('layouts.app')

@section('title', 'سجل التوزيعات')

@section('content')
    @php
        $exportQuery = collect($filters)->reject(fn ($value) => $value === null || $value === '')->all();
        $selectedWarehouse = $warehouses->firstWhere('id', $filters['warehouse_id']);
        $selectedCampaign = $campaigns->firstWhere('id', $filters['campaign_id']);
        $selectedItem = $items->firstWhere('id', $filters['item_id']);
        $selectedUser = $users->firstWhere('id', $filters['user_id']);
    @endphp

    <section class="distribution-report-hero" aria-labelledby="distributionPageTitle">
        <div class="distribution-report-hero__copy">
            <span class="distribution-report-hero__eyebrow">المتابعة والتقارير</span>
            <h2 id="distributionPageTitle">سجل توزيع المساعدات</h2>
            <p>تابع العمليات، دقّق الكميات، ثم صدّر النتيجة المفلترة بالصيغة المناسبة.</p>
        </div>
        @if(auth()->user()->hasPermission('distributions.create'))<a href="{{ route('distributions.create') }}" class="btn-primary distribution-report-hero__action">+ توزيع جديد</a>@endif
    </section>

    <section class="distribution-summary-grid" aria-label="ملخص النتائج المفلترة">
        <article class="distribution-summary-card">
            <span>عمليات التوزيع</span>
            <strong>{{ number_format($summary['count']) }}</strong>
            <small>عملية ضمن الفلاتر</small>
        </article>
        <article class="distribution-summary-card distribution-summary-card--accent">
            <span>إجمالي الوحدات</span>
            <strong>{{ number_format($summary['quantity']) }}</strong>
            <small>وحدة مساعدة</small>
        </article>
        <article class="distribution-summary-card">
            <span>العائلات المستفيدة</span>
            <strong>{{ number_format($summary['families']) }}</strong>
            <small>عائلة مختلفة</small>
        </article>
        <article class="distribution-summary-card">
            <span>تنوع الأصناف</span>
            <strong>{{ number_format($summary['items']) }}</strong>
            <small>صنف موزع</small>
        </article>
    </section>

    <section class="distribution-filter-shell" aria-labelledby="distributionFiltersTitle">
        <div class="distribution-filter-shell__head">
            <div>
                <span>بحث دقيق</span>
                <h3 id="distributionFiltersTitle">فلترة سجل التوزيعات</h3>
            </div>
            <small>{{ $filters['from'] }} — {{ $filters['to'] }}</small>
        </div>

        <form method="GET" class="distribution-smart-filters">
            <div class="distribution-primary-filters">
                <div class="search-field distribution-primary-search">
                    <label for="distributionSearch">بحث عام</label>
                    <input id="distributionSearch" name="search" value="{{ $filters['search'] }}" placeholder="عائلة، QR، صنف، حملة أو مستخدم">
                </div>
                <div class="search-field">
                    <label for="distributionFrom">من</label>
                    <input id="distributionFrom" type="date" name="from" lang="en-CA" dir="ltr" value="{{ $filters['from'] }}">
                </div>
                <div class="search-field">
                    <label for="distributionTo">إلى</label>
                    <input id="distributionTo" type="date" name="to" lang="en-CA" dir="ltr" value="{{ $filters['to'] }}">
                </div>
                <button type="submit" class="btn-primary distribution-filter-submit">تطبيق الفلاتر</button>
            </div>

            <details class="distribution-advanced-filters" @if($advancedActive) open @endif>
                <summary>
                    <span>
                        <strong>فلاتر متقدمة</strong>
                        <small>المخزن، الحملة، الصنف، المسجل والكمية</small>
                    </span>
                    <span class="distribution-advanced-filters__toggle" aria-hidden="true">⌄</span>
                </summary>
                <div class="distribution-advanced-grid">
                    <div class="search-field">
                        <label for="distributionStatus">حالة السجل</label>
                        <select id="distributionStatus" name="status">
                            <option value="completed" @selected($filters['status'] === 'completed')>التوزيعات المكتملة</option>
                            <option value="cancelled" @selected($filters['status'] === 'cancelled')>التوزيعات الملغية</option>
                            <option value="all" @selected($filters['status'] === 'all')>الكل</option>
                        </select>
                    </div>
                    <div class="search-field">
                        <label for="distributionFamily">العائلة أو رمز QR</label>
                        <input id="distributionFamily" name="family" value="{{ $filters['family'] }}" placeholder="اسم العائلة أو الرمز">
                    </div>
                    <div class="search-field">
                        <label for="distributionWarehouse">المخزن</label>
                        <select id="distributionWarehouse" name="warehouse_id">
                            <option value="">كل المخازن</option>
                            @foreach ($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}" @selected($filters['warehouse_id'] === $warehouse->id)>{{ $warehouse->warehouse_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="search-field">
                        <label for="distributionCampaign">الحملة</label>
                        <select id="distributionCampaign" name="campaign_id">
                            <option value="">كل الحملات</option>
                            @foreach($campaigns as $campaign)
                                <option value="{{ $campaign->id }}" @selected($filters['campaign_id'] === $campaign->id)>
                                    {{ $campaign->name }}{{ $campaign->trashed() ? ' — مؤرشفة' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="search-field">
                        <label for="distributionItem">الصنف</label>
                        <select id="distributionItem" name="item_id">
                            <option value="">كل الأصناف</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" @selected($filters['item_id'] === $item->id)>{{ $item->item_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="search-field">
                        <label for="distributionUser">المسجل / الموزع</label>
                        <select id="distributionUser" name="user_id">
                            <option value="">كل المستخدمين</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" @selected($filters['user_id'] === $user->id)>{{ $user->name }} — {{ $user->roleLabel() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="search-field">
                        <label for="distributionQuantityMin">الكمية من</label>
                        <input id="distributionQuantityMin" type="number" min="0" name="quantity_min" value="{{ $filters['quantity_min'] }}" placeholder="0">
                    </div>
                    <div class="search-field">
                        <label for="distributionQuantityMax">الكمية إلى</label>
                        <input id="distributionQuantityMax" type="number" min="0" name="quantity_max" value="{{ $filters['quantity_max'] }}" placeholder="بدون حد">
                    </div>
                </div>
            </details>

            <div class="distribution-filter-footer">
                <p>النتيجة المعروضة والتصدير يستخدمان الفلاتر نفسها.</p>
                <a href="{{ route('distributions.index') }}" class="btn-secondary">إعادة ضبط الكل</a>
            </div>
        </form>

        @if($filters['search'] || $filters['family'] || $advancedActive)
            <div class="distribution-active-filters" aria-label="الفلاتر النشطة">
                <span class="distribution-active-filters__label">الفلاتر النشطة</span>
                @if($filters['search'])<span>بحث: {{ $filters['search'] }}</span>@endif
                @if($filters['family'])<span>العائلة: {{ $filters['family'] }}</span>@endif
                @if($selectedWarehouse)<span>المخزن: {{ $selectedWarehouse->warehouse_name }}</span>@endif
                @if($selectedCampaign)<span>الحملة: {{ $selectedCampaign->name }}</span>@endif
                @if($selectedItem)<span>الصنف: {{ $selectedItem->item_name }}</span>@endif
                @if($selectedUser)<span>المسجل: {{ $selectedUser->name }}</span>@endif
                @if($filters['status'] !== 'completed')<span>الحالة: {{ $filters['status'] === 'cancelled' ? 'ملغية' : 'الكل' }}</span>@endif
                @if($filters['quantity_min'] !== null)<span>الكمية ≥ {{ $filters['quantity_min'] }}</span>@endif
                @if($filters['quantity_max'] !== null)<span>الكمية ≤ {{ $filters['quantity_max'] }}</span>@endif
            </div>
        @endif
    </section>

    @if(auth()->user()->hasPermission('reports.export'))
    <section class="distribution-export-bar" aria-label="خيارات تصدير النتائج">
        <div>
            <span>تصدير النتائج الحالية</span>
            <strong>{{ number_format($summary['count']) }} سجل مطابق</strong>
        </div>
        <div class="distribution-export-actions">
            <a href="{{ route('reports.distributions.xlsx', $exportQuery) }}" class="distribution-export-button distribution-export-button--xlsx">Excel <small>.xlsx</small></a>
            <a href="{{ route('reports.distributions.csv', $exportQuery) }}" class="distribution-export-button distribution-export-button--csv">CSV <small>للبيانات</small></a>
            <a href="{{ route('reports.distributions.pdf', $exportQuery) }}" class="distribution-export-button distribution-export-button--pdf">PDF <small>للطباعة</small></a>
        </div>
    </section>
    @endif

    <div class="table-card distribution-list-card mobile-limit-6">
        <div class="distribution-list-card__head">
            <div>
                <span>السجل التفصيلي</span>
                <h3>عمليات التوزيع</h3>
            </div>
            <small>صفحة {{ $distributions->currentPage() }} من {{ $distributions->lastPage() }}</small>
        </div>
        @include('partials.table-card-open', ['viewSwitcher' => true, 'viewKey' => 'distributions'])
        <table class="table-cards distribution-table">
            <thead>
                <tr>
                    <th>العائلة</th>
                    <th>الحملة</th>
                    <th>الصنف</th>
                    <th>المخزن</th>
                    <th>الكمية</th>
                    <th>التاريخ</th>
                    <th>المسجل</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($distributions as $dist)
                    <tr>
                        <td data-label="العائلة" class="record-primary">
                            <a href="{{ route('families.show', $dist->family) }}" class="link-view fw-semibold">{{ $dist->family->family_name }}</a>
                        </td>
                        <td data-label="الحملة">
                            @if($dist->campaign && !$dist->campaign->trashed())
                                <a href="{{ route('campaigns.show', $dist->campaign) }}" class="link-view">{{ $dist->campaign->name }}</a>
                            @else
                                {{ $dist->campaign?->name ?? '—' }}
                            @endif
                        </td>
                        <td data-label="الصنف">{{ $dist->item->item_name }}</td>
                        <td data-label="المخزن">{{ $dist->item->warehouse->warehouse_name }}</td>
                        <td data-label="الكمية">
                            <span class="quantity-badge">{{ $dist->quantity_distributed }} وحدة</span>
                            @if($dist->isCancelled())<span class="status-badge status-badge--archived">ملغي</span>@endif
                        </td>
                        <td data-label="التاريخ"><time class="distribution-date" datetime="{{ $dist->distribution_date->format('Y-m-d') }}">{{ $dist->distribution_date->format('Y-m-d') }}</time></td>
                        <td data-label="المسجل">{{ $dist->user->name ?? '—' }}</td>
                        <td data-label="إجراءات" class="actions-cell">
                            <div class="distribution-actions">
                                <a href="{{ route('distributions.receipt', $dist) }}" class="distribution-action distribution-action--receipt" target="_blank" rel="noopener">إيصال</a>
                                @if (!$dist->isCancelled() && auth()->user()->canCancelDistribution())
                                    <form action="{{ route('distributions.destroy', $dist) }}" method="POST" data-distribution-cancel>
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="cancellation_reason">
                                        <button type="button" class="distribution-action distribution-action--cancel" data-open-distribution-cancel>إلغاء</button>
                                    </form>
                                @elseif($dist->isCancelled())
                                    <span class="distribution-action distribution-action--cancel" title="{{ $dist->cancellation_reason }}">ملغي</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="8">لا توجد توزيعات مطابقة للفلاتر الحالية.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
        @if ($distributions->hasPages())
            <div class="table-pager">{{ $distributions->links() }}</div>
        @endif
    </div>

    <dialog class="confirm-dialog distribution-cancel-dialog" id="distributionCancelDialog" aria-labelledby="distributionCancelTitle" aria-describedby="distributionCancelDescription">
        <div class="confirm-dialog__card">
            <div class="confirm-dialog__icon" aria-hidden="true">!</div>
            <div class="distribution-cancel-dialog__heading">
                <span>تصحيح سجل التوزيع</span>
                <h2 id="distributionCancelTitle">إلغاء عملية التوزيع</h2>
            </div>
            <p id="distributionCancelDescription">ستُعاد الكمية إلى المخزون، وستبقى العملية محفوظة في السجل بحالة «ملغي» مع سبب الإلغاء.</p>
            <label for="distributionCancellationReason">سبب الإلغاء <small>مطلوب</small></label>
            <textarea id="distributionCancellationReason" rows="4" minlength="3" maxlength="1000" placeholder="مثال: تم تسجيل الكمية أو العائلة بالخطأ"></textarea>
            <small class="distribution-cancel-dialog__error" id="distributionCancelError" role="alert" hidden>اكتب سببًا واضحًا من 3 أحرف على الأقل.</small>
            <div class="confirm-dialog__actions">
                <button type="button" class="btn-secondary" data-close-distribution-cancel>تراجع</button>
                <button type="button" class="btn-danger" data-confirm-distribution-cancel>تأكيد الإلغاء</button>
            </div>
        </div>
    </dialog>
@endsection

@push('styles')
<style>
    .distribution-cancel-dialog{width:min(31rem,calc(100vw - 1.5rem))}.distribution-cancel-dialog__heading{margin-top:-2.8rem;margin-inline-start:3.6rem;margin-bottom:1rem}.distribution-cancel-dialog__heading>span{display:block;margin-bottom:.2rem;color:var(--text-muted);font-size:.72rem;font-weight:850}.distribution-cancel-dialog label{display:flex;align-items:center;justify-content:space-between;gap:.75rem;margin-bottom:.45rem;color:var(--text-primary);font-size:.82rem;font-weight:900}.distribution-cancel-dialog label small{color:var(--danger);font-size:.65rem}.distribution-cancel-dialog textarea{display:block;width:100%;min-height:7rem;padding:.85rem 1rem;resize:vertical;border:1px solid #bfd5ca;border-radius:.8rem;background:#fff;color:var(--text-primary);font:inherit;line-height:1.65}.distribution-cancel-dialog textarea:focus{outline:0;border-color:var(--accent);box-shadow:0 0 0 3px rgba(18,113,91,.12)}.distribution-cancel-dialog textarea.is-invalid{border-color:var(--danger)!important;box-shadow:0 0 0 3px rgba(180,35,24,.1)!important}.distribution-cancel-dialog__error{display:block;margin:.45rem 0 0;color:var(--danger);font-size:.7rem;font-weight:800}.distribution-cancel-dialog__error[hidden]{display:none}.distribution-cancel-dialog .confirm-dialog__actions{margin-top:1.15rem}:root[data-theme="dark"] .distribution-cancel-dialog textarea{border-color:var(--line);background:var(--surface-soft);color:var(--text-primary)}
    @media(max-width:430px){.distribution-cancel-dialog__heading{margin-top:0;margin-inline-start:0}.distribution-cancel-dialog .confirm-dialog__icon{margin-bottom:.75rem}.distribution-cancel-dialog textarea{min-height:6.5rem}}
</style>
@endpush

@push('scripts')
<script>
    (() => {
        const dialog = document.getElementById('distributionCancelDialog');
        const reasonField = document.getElementById('distributionCancellationReason');
        const error = document.getElementById('distributionCancelError');
        let pendingForm = null;

        const resetDialog = () => {
            reasonField.value = '';
            reasonField.classList.remove('is-invalid');
            error.hidden = true;
            pendingForm = null;
        };

        document.querySelectorAll('[data-open-distribution-cancel]').forEach((button) => {
            button.addEventListener('click', () => {
                pendingForm = button.closest('[data-distribution-cancel]');
                if (!pendingForm) return;
                dialog.showModal();
                window.setTimeout(() => reasonField.focus(), 50);
            });
        });

        dialog.querySelector('[data-close-distribution-cancel]').addEventListener('click', () => dialog.close());
        dialog.querySelector('[data-confirm-distribution-cancel]').addEventListener('click', () => {
            const reason = reasonField.value.trim();
            if (reason.length < 3) {
                reasonField.classList.add('is-invalid');
                error.hidden = false;
                reasonField.focus();
                return;
            }
            if (!pendingForm) return;
            pendingForm.querySelector('[name="cancellation_reason"]').value = reason;
            pendingForm.requestSubmit();
        });
        reasonField.addEventListener('input', () => {
            if (reasonField.value.trim().length >= 3) {
                reasonField.classList.remove('is-invalid');
                error.hidden = true;
            }
        });
        dialog.addEventListener('close', resetDialog);
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close();
        });
    })();
</script>
@endpush
