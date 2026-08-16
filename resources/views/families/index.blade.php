@extends('layouts.app')

@section('title', 'العائلات المستفيدة')

@section('content')
    <div class="page-toolbar">
        <form method="GET" class="search-row">
            <div class="search-field">
                <label for="familySearch">بحث</label>
                <input id="familySearch" type="text" name="search" value="{{ request('search') }}" placeholder="بحث بالاسم أو العنوان...">
            </div>
            <button type="submit" class="btn-secondary">بحث</button>
        </form>
        @if (auth()->user()->hasPermission('families.create'))
            <a href="{{ route('families.create') }}" class="btn-primary">+ تسجيل عائلة</a>
        @endif
    </div>

    <div class="table-card record-list-card families-list-card">
        @include('partials.table-card-open')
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
                            <a href="{{ route('families.show', $family) }}" class="link-action link-view">عرض</a>
                            @if (auth()->user()->hasPermission('families.update'))
                                <a href="{{ route('families.edit', $family) }}" class="link-action link-edit">تعديل</a>
                            @endif
                            @if (auth()->user()->hasPermission('families.delete'))
                                <form action="{{ route('families.destroy', $family) }}" method="POST" class="inline"
                                    data-confirm="حذف هذه العائلة؟">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="link-action link-delete">حذف</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="5">لا توجد عائلات مسجّلة.</td>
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
