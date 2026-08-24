@extends('layouts.app')

@section('title', 'النسخ الاحتياطي')

@section('content')
    <section class="page-hero backup-hero">
        <div>
            <span class="eyebrow">حماية البيانات</span>
            <h1>النسخ الاحتياطي لقاعدة البيانات</h1>
            <p>تُنشأ نسخة تلقائية يوميًا الساعة {{ $scheduleTime }}، ويحتفظ النظام بآخر {{ $keep }} نسخة.</p>
        </div>
        @if(auth()->user()->hasPermission('backups.create'))
            <form method="POST" action="{{ route('backups.store') }}">@csrf
                <button type="submit" class="btn-primary">إنشاء نسخة الآن</button>
            </form>
        @endif
    </section>

    <div class="notice-card notice-card--warning section-gap">
        <strong>مهم:</strong> احتفظ دوريًا بنسخة منزّلة على جهاز أو قرص آخر. الاستعادة تستبدل البيانات الحالية بمحتوى النسخة المحددة.
    </div>

    <section class="table-card record-list-card section-gap">
        <div class="panel-head"><h2>النسخ المحفوظة</h2><span>{{ count($backups) }} نسخة</span></div>
        @include('partials.table-card-open', ['viewSwitcher' => true, 'viewKey' => 'backups'])
        <table class="table-cards record-table">
            <thead><tr><th>اسم الملف</th><th>تاريخ الإنشاء</th><th>الحجم</th><th>الإجراءات</th></tr></thead>
            <tbody>
                @forelse($backups as $backup)
                    <tr>
                        <td data-label="اسم الملف" class="record-primary"><strong dir="ltr">{{ $backup['name'] }}</strong></td>
                        <td data-label="تاريخ الإنشاء" dir="ltr">{{ $backup['created_at']->format('Y-m-d H:i:s') }}</td>
                        <td data-label="الحجم">{{ number_format($backup['size'] / 1024, 1) }} KB</td>
                        <td data-label="الإجراءات" class="actions-cell">
                            <a href="{{ route('backups.download', $backup['name']) }}" class="btn-secondary">تنزيل</a>
                            @if(auth()->user()->hasPermission('backups.restore'))
                                <details class="inline-danger-action">
                                    <summary class="btn-secondary">استعادة</summary>
                                    <form method="POST" action="{{ route('backups.restore', $backup['name']) }}" class="backup-restore-form">@csrf
                                        <p>ستُستبدل قاعدة البيانات الحالية. سيُنشئ النظام نسخة أمان أولًا.</p>
                                        <label>اكتب «استعادة» للتأكيد<input name="confirmation" required autocomplete="off"></label>
                                        <label>كلمة مرورك الحالية<input type="password" name="password" required autocomplete="current-password"></label>
                                        <button type="submit" class="btn-primary btn-danger">تنفيذ الاستعادة</button>
                                    </form>
                                </details>
                            @endif
                            @if(auth()->user()->hasPermission('backups.delete'))
                                <form method="POST" action="{{ route('backups.destroy', $backup['name']) }}" data-confirm="حذف هذه النسخة الاحتياطية نهائيًا؟ لن تتمكن من استعادتها بعد ذلك.">@csrf @method('DELETE')
                                    <button type="submit" class="link-delete">حذف النسخة</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="4">لا توجد نسخة احتياطية بعد.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.table-card-close')
    </section>
@endsection
