@extends('layouts.app')

@section('title', 'العائلات المستفيدة')

@section('content')
    <div class="page-toolbar family-toolbar">
        <form method="GET" class="search-row">
            <div class="search-field">
                <label for="familySearch">بحث</label>
                <input id="familySearch" type="text" name="search" value="{{ request('search') }}" placeholder="بحث بالاسم أو العنوان...">
            </div>
            <button type="submit" class="btn-secondary">بحث</button>
        </form>
        <div class="family-toolbar__actions">
            <nav class="family-status-switch" aria-label="حالة العائلات">
                <a href="{{ route('families.index') }}" class="family-status-option {{ !$showArchived ? 'is-active' : '' }}" @if(!$showArchived) aria-current="page" @endif>
                    <span class="family-status-option__icon">@include('partials.icon', ['name' => 'family'])</span>
                    <span>النشطة</span>
                </a>
                <a href="{{ route('families.index', ['status' => 'archived']) }}" class="family-status-option {{ $showArchived ? 'is-active' : '' }}" @if($showArchived) aria-current="page" @endif>
                    <span class="family-status-option__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h18M5 7l1 14h12l1-14M9 11h6M10 3h4l1 4H9l1-4Z"/></svg></span>
                    <span>المؤرشفة</span>
                    <span class="family-status-option__count">{{ $archivedCount }}</span>
                </a>
            </nav>
            @if (auth()->user()->hasPermission('families.create'))
                <a href="{{ route('families.create') }}" class="btn-primary family-add-button">@include('partials.icon', ['name' => 'plus'])<span>تسجيل عائلة</span></a>
            @endif
        </div>
    </div>

    <div class="table-card record-list-card families-list-card">
        @include('partials.table-card-open', ['viewSwitcher' => true, 'viewKey' => 'families'])
        <table class="table-cards record-table">
            <thead>
                <tr>
                    <th>اسم العائلة</th>
                    <th>الأفراد</th>
                    <th>الاحتياجات</th>
                    <th>توزيعات</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($families as $family)
                    <tr>
                        <td data-label="اسم العائلة" class="record-primary"><strong>{{ $family->family_name }}</strong></td>
                        <td data-label="الأفراد">{{ $family->members_count }}</td>
                        <td data-label="الاحتياجات">{{ $family->special_needs ?? '—' }}</td>
                        <td data-label="توزيعات">{{ $family->distributions_count }}</td>
                        <td data-label="إجراءات" class="actions-cell">
                            @php($hasHistory = $family->distribution_history_count > 0)
                            <a href="{{ route('families.show', $family->id) }}" class="link-action link-view">عرض</a>
                            @if (!$family->trashed() && auth()->user()->hasPermission('families.update'))
                                <a href="{{ route('families.edit', $family) }}" class="link-action link-edit">تعديل</a>
                            @endif
                            @if (auth()->user()->hasPermission('families.delete'))
                                @if($family->trashed())
                                    <form action="{{ route('families.restore', $family->id) }}" method="POST" class="inline">
                                        @csrf
                                        @include('partials.list-return')
                                        <button type="submit" class="link-action link-restore">@include('partials.icon', ['name' => 'restore'])<span>استعادة</span></button>
                                    </form>
                                @else
                                    <form action="{{ route('families.destroy', $family) }}" method="POST" class="inline"
                                        data-confirm="{{ $hasHistory ? 'أرشفة العائلة؟ سيبقى سجل توزيعاتها محفوظًا.' : 'حذف العائلة غير المستخدمة نهائيًا؟' }}">
                                        @csrf @method('DELETE')
                                        @include('partials.list-return')
                                        <button type="submit" class="link-action {{ $hasHistory ? 'link-archive' : 'link-delete' }}">@if($hasHistory) @include('partials.icon', ['name' => 'archive']) @endif<span>{{ $hasHistory ? 'أرشفة' : 'حذف نهائي' }}</span></button>
                                    </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="5">{{ $showArchived ? 'لا توجد عائلات مؤرشفة.' : 'لا توجد عائلات مسجّلة.' }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
        @if ($families->count() > 6)
            <button type="button" class="families-expand-button" data-families-expand aria-expanded="false">
                عرض باقي العائلات في هذه الصفحة
            </button>
        @endif
        @if ($families->hasPages())
            <div class="table-pager">{{ $families->links() }}</div>
        @endif
    </div>
@endsection

@push('styles')
<style>
    .family-toolbar{align-items:center}.family-toolbar>.search-row{flex:1 1 34rem}.family-toolbar__actions{display:flex;align-items:center;gap:.75rem;flex:0 0 auto}.family-status-switch{display:grid;grid-template-columns:repeat(2,minmax(8rem,1fr));gap:.3rem;padding:.32rem;border:1px solid #cfe2da;border-radius:1rem;background:#edf7f3;box-shadow:inset 0 1px 3px rgba(12,78,63,.08)}.family-status-option{position:relative;display:flex;align-items:center;justify-content:center;gap:.45rem;min-height:3.05rem;padding:.55rem .8rem;border-radius:.78rem;color:#526f67;font-size:.83rem;font-weight:900;white-space:nowrap}.family-status-option:hover{color:#08735f;background:rgba(255,255,255,.72)}.family-status-option.is-active{background:linear-gradient(135deg,#119478,#08715f);color:#fff;box-shadow:0 7px 18px rgba(8,113,95,.23)}.family-status-option__icon{display:grid;place-items:center;width:1.25rem;height:1.25rem}.family-status-option__icon svg{width:100%;height:100%}.family-status-option__count{display:grid;place-items:center;min-width:1.55rem;height:1.55rem;padding:0 .35rem;border-radius:999px;background:#fff;color:#08715f;font-size:.68rem;line-height:1}.family-status-option.is-active .family-status-option__count{background:rgba(255,255,255,.2);color:#fff}.family-add-button{display:inline-flex;align-items:center;justify-content:center;gap:.45rem;min-height:3.7rem;padding-inline:1.15rem;white-space:nowrap}.family-add-button svg{width:1.1rem;height:1.1rem}
    :root[data-theme="dark"] .family-status-switch{border-color:var(--line);background:#102f2b;box-shadow:inset 0 1px 3px rgba(0,0,0,.25)}:root[data-theme="dark"] .family-status-option{color:#a9c2ba}:root[data-theme="dark"] .family-status-option:hover{background:#173c36;color:#d8ebe5}:root[data-theme="dark"] .family-status-option.is-active{background:linear-gradient(135deg,#18a386,#0c7865);color:#fff}:root[data-theme="dark"] .family-status-option__count{background:#244b44;color:#b9e8db}
    @media(max-width:1080px){.family-toolbar{align-items:stretch}.family-toolbar>.search-row{flex:0 0 auto;height:auto;min-height:0}.family-toolbar__actions{width:100%;justify-content:space-between}.family-status-switch{flex:1}.family-add-button{min-width:10rem}}
    @media(max-width:640px){.family-toolbar{gap:.75rem}.family-toolbar>.search-row{display:grid;grid-template-columns:minmax(0,1fr);gap:.65rem;padding:0}.family-toolbar__actions{display:grid;grid-template-columns:1fr;gap:.65rem}.family-status-switch{width:100%;grid-template-columns:1fr 1fr}.family-status-option{min-width:0;padding-inline:.45rem}.family-add-button{width:100%;min-height:3.25rem}.family-status-option__icon{width:1.05rem;height:1.05rem}}
</style>
@endpush

@push('scripts')
<script>
    document.querySelector('[data-families-expand]')?.addEventListener('click', function () {
        const card = document.querySelector('.families-list-card');
        const expanded = card.classList.toggle('is-expanded');
        this.setAttribute('aria-expanded', String(expanded));
        this.textContent = expanded ? 'عرض عناصر أقل' : 'عرض باقي العائلات في هذه الصفحة';
    });
</script>
@endpush
