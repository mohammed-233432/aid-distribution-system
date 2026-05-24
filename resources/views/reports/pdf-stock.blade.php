<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 6px; text-align: right; }
        th { background: #f0f0f0; }
        h1 { font-size: 18px; }
        h2 { font-size: 14px; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>تقرير المخزون — {{ date('Y-m-d') }}</h1>

    <h2>مخزون منخفض (أقل من 50)</h2>
    <table>
        <tr><th>الصنف</th><th>المخزن</th><th>الكمية</th></tr>
        @forelse ($items as $i)
            <tr><td>{{ $i->item_name }}</td><td>{{ $i->warehouse->warehouse_name }}</td><td>{{ $i->quantity }}</td></tr>
        @empty
            <tr><td colspan="3">لا يوجد</td></tr>
        @endforelse
    </table>

    <h2>قريبة الانتهاء</h2>
    <table>
        <tr><th>الصنف</th><th>المخزن</th><th>الكمية</th><th>الانتهاء</th></tr>
        @forelse ($expiring as $i)
            <tr>
                <td>{{ $i->item_name }}</td>
                <td>{{ $i->warehouse->warehouse_name }}</td>
                <td>{{ $i->quantity }}</td>
                <td>{{ $i->expiry_date?->format('Y-m-d') }}</td>
            </tr>
        @empty
            <tr><td colspan="4">لا يوجد</td></tr>
        @endforelse
    </table>
</body>
</html>
