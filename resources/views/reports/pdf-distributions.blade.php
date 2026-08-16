<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <style>
        @page { footer: reportFooter; }
        body {
            margin: 0;
            font-family: dejavusans, sans-serif;
            direction: rtl;
            text-align: right;
            color: #173b32;
            font-size: 8.4pt;
        }
        .brand-line { height: 5px; margin-bottom: 14px; background: #0b8069; }
        .header { width: 100%; border-collapse: collapse; }
        .header td { vertical-align: top; border: 0; padding: 0; }
        .header h1 { margin: 0; color: #123c32; font-size: 20pt; }
        .header p { margin: 4px 0 0; color: #668078; font-size: 8.5pt; }
        .header .period { text-align: left; direction: ltr; }
        .period-box {
            display: inline-block;
            padding: 7px 10px;
            border: 1px solid #cfe3db;
            border-radius: 7px;
            background: #f3f9f6;
            color: #315a4f;
            font-weight: bold;
        }
        .stats { width: 100%; margin: 14px 0 10px; border-collapse: separate; border-spacing: 6px 0; }
        .stats td {
            width: 25%;
            padding: 9px 11px;
            border: 1px solid #d5e7df;
            border-radius: 7px;
            background: #f7fbf9;
        }
        .stats td.accent { border-color: #0b8069; background: #0b8069; }
        .stats span { display: block; color: #758b84; font-size: 7pt; }
        .stats strong { display: block; margin-top: 3px; color: #123c32; font-size: 15pt; }
        .stats .accent span { color: #d5f4e9; }
        .stats .accent strong { color: #fff; }
        .filters { margin: 0 0 10px; padding: 7px 9px; border: 1px solid #dfece7; background: #fafdfc; }
        .filters strong { color: #0b8069; }
        .filter-pill { display: inline-block; margin: 2px 3px; padding: 3px 6px; border: 1px solid #d5e7df; border-radius: 10px; color: #46665d; }
        .notice { margin: 8px 0; padding: 6px 8px; border-right: 3px solid #d78a1f; background: #fff8e9; color: #7b5318; }
        .records { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .records th, .records td { padding: 5px 6px; border: 1px solid #d9e6e1; vertical-align: middle; }
        .records th { background: #e7f3ee; color: #225347; font-weight: bold; font-size: 7.5pt; }
        .records td { color: #274a41; font-size: 7.2pt; }
        .records tr:nth-child(even) td { background: #f9fcfb; }
        .records .date { direction: ltr; text-align: center; width: 9%; }
        .records .family { width: 18%; font-weight: bold; }
        .records .campaign { width: 15%; }
        .records .item { width: 17%; }
        .records .warehouse { width: 14%; }
        .records .quantity { width: 7%; text-align: center; font-weight: bold; color: #08705a; }
        .records .user { width: 13%; }
        .empty { padding: 18px !important; text-align: center; color: #71877f !important; }
        .footer { width: 100%; color: #71877f; font-size: 7pt; border-top: 1px solid #dce8e3; }
        .footer td { padding-top: 5px; border: 0; }
        .footer .page { text-align: left; direction: ltr; }
    </style>
</head>
<body>
    <htmlpagefooter name="reportFooter">
        <table class="footer">
            <tr>
                <td>منظومة عون لإدارة وتوزيع المساعدات</td>
                <td class="page">Page {PAGENO} / {nbpg}</td>
            </tr>
        </table>
    </htmlpagefooter>

    <div class="brand-line"></div>
    <table class="header">
        <tr>
            <td>
                <h1>تقرير التوزيعات</h1>
                <p>تقرير مفصل لعمليات توزيع المساعدات وفق الفلاتر المختارة</p>
            </td>
            <td class="period">
                <span class="period-box">{{ $from->format('Y-m-d') }} - {{ $to->format('Y-m-d') }}</span>
                <p>Generated: {{ now()->format('Y-m-d H:i') }}</p>
            </td>
        </tr>
    </table>

    <table class="stats">
        <tr>
            <td><span>عمليات التوزيع</span><strong>{{ number_format($summary['count']) }}</strong></td>
            <td class="accent"><span>إجمالي الوحدات</span><strong>{{ number_format($summary['quantity']) }}</strong></td>
            <td><span>العائلات المستفيدة</span><strong>{{ number_format($summary['families']) }}</strong></td>
            <td><span>الأصناف المختلفة</span><strong>{{ number_format($summary['items']) }}</strong></td>
        </tr>
    </table>

    @if(count($filterLabels))
        <div class="filters">
            <strong>الفلاتر الإضافية:</strong>
            @foreach($filterLabels as $label)
                <span class="filter-pill">{{ $label }}</span>
            @endforeach
        </div>
    @endif

    @if (!empty($truncated))
        <div class="notice">يعرض ملف PDF أول {{ number_format($limit) }} سجل من أصل {{ number_format($total) }}. استخدم Excel أو CSV للحصول على جميع النتائج.</div>
    @endif

    <table class="records">
        <thead>
            <tr>
                <th class="date">التاريخ</th>
                <th class="family">العائلة</th>
                <th class="campaign">الحملة</th>
                <th class="item">الصنف</th>
                <th class="warehouse">المخزن</th>
                <th class="quantity">الكمية</th>
                <th class="user">المسجل</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($distributions as $distribution)
                <tr>
                    <td class="date">{{ $distribution->distribution_date->format('Y-m-d') }}</td>
                    <td class="family">{{ $distribution->family->family_name }}</td>
                    <td class="campaign">{{ $distribution->campaign?->name ?? '—' }}</td>
                    <td class="item">{{ $distribution->item->item_name }}</td>
                    <td class="warehouse">{{ $distribution->item->warehouse->warehouse_name }}</td>
                    <td class="quantity">{{ number_format($distribution->quantity_distributed) }}</td>
                    <td class="user">{{ $distribution->user?->name ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">لا توجد توزيعات مطابقة للفلاتر المختارة.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
