@extends('layouts.app')

@section('title', 'المستخدمون')

@section('content')
    <div class="page-toolbar">
        <p>إدارة حسابات الفريق</p>
        <a href="{{ route('users.create') }}" class="btn-primary">+ مستخدم</a>
    </div>
    <div class="table-card">
        @include('partials.table-card-open')
        <table class="table-cards">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>البريد</th>
                    <th>الدور</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td data-label="الاسم">{{ $user->name }}</td>
                        <td data-label="البريد">{{ $user->email }}</td>
                        <td data-label="الدور">{{ $user->roleLabel() }}</td>
                        <td data-label="إجراءات" class="actions-cell">
                            <a href="{{ route('users.edit', $user) }}" class="link-action link-edit">تعديل</a>
                            @if ($user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('حذف؟')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="link-action link-delete">حذف</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @include('partials.table-card-close')
        <div class="table-pager">{{ $users->links() }}</div>
    </div>
    <p style="margin-top:1rem;font-size:0.8rem;color:#64748b;padding:0.75rem;background:#f8fafc;border-radius:0.5rem;border:1px solid #e2e8f0;">
        <strong>الأدوار:</strong> مدير — أمين مخزن — موزّع
    </p>
@endsection
