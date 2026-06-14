@extends('layouts.app')

@section('title', 'العائلات المستفيدة')

@section('content')
    <div class="page-toolbar">
        <form method="GET" style="display:flex;flex-wrap:wrap;gap:0.5rem;flex:1;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="بحث بالاسم أو QR..."
                   style="flex:1;min-width:10rem;padding:0.45rem 0.65rem;border:1px solid #e2e8f0;border-radius:0.5rem;font-size:0.8rem;">
            <button type="submit" style="padding:0.45rem 0.85rem;background:#334155;color:#fff;border:none;border-radius:0.5rem;font-size:0.8rem;">بحث</button>
        </form>
        @if (auth()->user()->canManageFamilies())
            <a href="{{ route('families.create') }}" class="btn-primary">+ تسجيل عائلة</a>
        @endif
    </div>

    <div class="table-card">
        @include('partials.table-card-open')
        <table class="table-cards">
            <thead>
                <tr>
                    <th>اسم العائلة</th>
                    <th>الأفراد</th>
                    <th>رمز QR</th>
                    <th>الاحتياجات</th>
                    <th>توزيعات</th>
                    <th>حالة هذا الشهر</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($families as $family)
                    <tr>
                        <td data-label="اسم العائلة"><strong>{{ $family->family_name }}</strong></td>
                        <td data-label="الأفراد">{{ $family->members_count }}</td>
                        <td data-label="QR" style="font-family:monospace;font-size:0.75rem;color:#059669;">{{ $family->qr_code }}</td>
                        <td data-label="الاحتياجات">{{ $family->special_needs ?? '—' }}</td>
                        <td data-label="توزيعات">{{ $family->distributions_count }}</td>
                        <td data-label="حالة هذا الشهر">
                            @if ($family->distributions_this_month_count > 0)
                                <span style="display:inline-block;padding:0.2rem 0.55rem;border-radius:9999px;background:#dcfce7;color:#166534;font-size:0.72rem;font-weight:600;">استلم هذا الشهر</span>
                            @else
                                <span style="display:inline-block;padding:0.2rem 0.55rem;border-radius:9999px;background:#fee2e2;color:#991b1b;font-size:0.72rem;font-weight:600;">لم يستلم</span>
                            @endif
                            @if ($family->distributions_max_distribution_date)
                                <div style="font-size:0.7rem;color:#64748b;margin-top:0.2rem;">آخر استلام: {{ \Illuminate\Support\Carbon::parse($family->distributions_max_distribution_date)->format('Y-m-d') }}</div>
                            @endif
                        </td>
                        <td data-label="إجراءات" class="actions-cell">
                            <a href="{{ route('families.show', $family) }}" class="link-action link-view">عرض</a>
                            <a href="{{ route('distributions.create', ['family_id' => $family->id]) }}" class="link-action" style="color:#047857;">تسجيل استلام</a>
                            <a href="{{ route('families.qr', $family) }}" class="link-action" style="color:#059669;" target="_blank">QR</a>
                            @if (auth()->user()->canManageFamilies())
                                <a href="{{ route('families.edit', $family) }}" class="link-action link-edit">تعديل</a>
                                <form action="{{ route('families.destroy', $family) }}" method="POST" class="inline" onsubmit="return confirm('حذف؟')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="link-action link-delete">حذف</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="7">لا توجد عائلات مسجّلة.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
        @if ($families->hasPages())
            <div class="table-pager">{{ $families->links() }}</div>
        @endif
    </div>
@endsection
