<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>بطاقة QR — {{ $family->family_name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Cairo', sans-serif; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-6">
    <div class="bg-white rounded-2xl shadow-lg p-10 text-center max-w-sm w-full border border-slate-200">
        <p class="text-xs text-slate-500 mb-1">نظام توزيع المساعدات</p>
        <h1 class="text-xl font-bold text-slate-800 mb-4">{{ $family->family_name }}</h1>
        <div class="flex justify-center mb-4">
            {!! \SimpleSoftwareIo\QrCode\Facades\QrCode::size(200)->margin(1)->generate($family->qr_code) !!}
        </div>
        <p class="font-mono text-lg font-bold text-emerald-800 tracking-wider">{{ $family->qr_code }}</p>
        <p class="text-sm text-slate-600 mt-3">{{ $family->members_count }} أفراد</p>
        @if ($family->address)
            <p class="text-sm text-slate-500 mt-1">{{ $family->address }}</p>
        @endif
        @if ($family->special_needs)
            <p class="text-xs text-amber-700 mt-2 bg-amber-50 rounded px-2 py-1">{{ $family->special_needs }}</p>
        @endif
        <div class="mt-8 flex gap-2 justify-center no-print">
            <button onclick="window.print()" class="bg-emerald-700 text-white px-5 py-2 rounded-lg text-sm">طباعة</button>
            <a href="{{ route('families.show', $family) }}" class="border border-slate-300 px-5 py-2 rounded-lg text-sm">رجوع</a>
        </div>
    </div>
</body>
</html>
