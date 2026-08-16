<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: dejavusans, sans-serif;
            font-size: 11pt;
            direction: rtl;
            text-align: right;
            color: #1e293b;
        }
        h1 { font-size: 16pt; color: #047857; margin-bottom: 4px; }
        h2 { font-size: 12pt; margin-top: 18px; margin-bottom: 8px; color: #334155; }
        .meta { font-size: 10pt; color: #64748b; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: right; }
        th { background: #ecfdf5; color: #065f46; font-weight: bold; }
        tr:nth-child(even) td { background: #f8fafc; }
        .empty { text-align: center; color: #94a3b8; padding: 12px; }
    </style>
</head>
<body>
    <h1>تقرير المخزون</h1>
    <p class="meta">تاريخ التقرير: {{ date('Y-m-d') }} — نظام توزيع المساعدات</p>

    <h2>مخزون منخفض ({{ number_format($lowStockThreshold) }} وحدة أو أقل)</h2>
    <table>
        <thead>
            <tr>
                <th>الصنف</th>
                <th>المخزن</th>
                <th>الكمية</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $i)
                <tr>
                    <td>{{ $i->item_name }}</td>
                    <td>{{ $i->warehouse->warehouse_name }}</td>
                    <td>{{ $i->quantity }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="empty">لا توجد أصناف منخفضة</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>أصناف تنتهي خلال {{ number_format($expiryWarningDays) }} يوماً</h2>
    <table>
        <thead>
            <tr>
                <th>الصنف</th>
                <th>المخزن</th>
                <th>الكمية</th>
                <th>تاريخ الانتهاء</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($expiring as $i)
                <tr>
                    <td>{{ $i->item_name }}</td>
                    <td>{{ $i->warehouse->warehouse_name }}</td>
                    <td>{{ $i->quantity }}</td>
                    <td>{{ $i->expiry_date?->format('Y-m-d') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">لا توجد أصناف قريبة الانتهاء</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
