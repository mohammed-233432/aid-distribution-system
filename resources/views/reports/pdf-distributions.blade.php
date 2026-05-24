<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 5px; text-align: right; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h1>تقرير التوزيعات</h1>
    <p>من {{ $from->format('Y-m-d') }} إلى {{ $to->format('Y-m-d') }} — {{ $distributions->count() }} سجل</p>
    <table>
        <tr>
            <th>التاريخ</th><th>العائلة</th><th>QR</th><th>الصنف</th><th>الكمية</th><th>المسجّل</th>
        </tr>
        @foreach ($distributions as $d)
            <tr>
                <td>{{ $d->distribution_date->format('Y-m-d') }}</td>
                <td>{{ $d->family->family_name }}</td>
                <td>{{ $d->family->qr_code }}</td>
                <td>{{ $d->item->item_name }}</td>
                <td>{{ $d->quantity_distributed }}</td>
                <td>{{ $d->user->name ?? '' }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>
