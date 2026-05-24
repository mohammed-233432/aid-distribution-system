@extends('layouts.app')

@section('title', 'توزيع مساعدة')

@section('content')
    <div class="max-w-2xl space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <h3 class="font-semibold mb-3">البحث بالرمز QR</h3>
            <form method="GET" action="{{ route('distributions.create') }}" class="flex gap-2">
                <input type="text" name="qr_code" value="{{ request('qr_code') }}" placeholder="امسح أو أدخل رمز QR..."
                       class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono">
                <button type="submit" class="bg-slate-700 text-white px-4 py-2 rounded-lg text-sm">بحث</button>
            </form>
            @if (!empty($qrLookupMessage))
                <p class="mt-2 text-sm {{ str_contains($qrLookupMessage, 'تم العثور') ? 'text-emerald-700' : 'text-red-600' }}">{{ $qrLookupMessage }}</p>
            @endif
        </div>

        <form action="{{ route('distributions.store') }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
            @csrf
            <p class="text-sm text-slate-600">يُخصم المخزون تلقائياً. الحد الشهري: {{ config('aid.max_distributions_per_family_per_month', 0) ?: 'بدون حد' }} توزيع/عائلة.</p>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">العائلة *</label>
                <select name="family_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">اختر العائلة</option>
                    @foreach ($families as $f)
                        <option value="{{ $f->id }}" @selected(old('family_id', $selectedFamilyId) == $f->id)>
                            {{ $f->family_name }} — {{ $f->qr_code }} ({{ $f->members_count }} أفراد)
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">الصنف *</label>
                <select name="item_id" id="item_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">اختر الصنف</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" data-qty="{{ $item->quantity }}" @selected(old('item_id') == $item->id)>
                            {{ $item->item_name }} — {{ $item->warehouse->warehouse_name }} ({{ $item->quantity }})
                        </option>
                    @endforeach
                </select>
                <p id="qty-hint" class="text-xs text-slate-500 mt-1"></p>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">الكمية *</label>
                <input type="number" name="quantity_distributed" id="quantity_distributed" value="{{ old('quantity_distributed', 1) }}" min="1" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">تاريخ التوزيع *</label>
                <input type="date" name="distribution_date" value="{{ old('distribution_date', date('Y-m-d')) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-emerald-700 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-emerald-800">تسجيل التوزيع</button>
                <a href="{{ route('distributions.index') }}" class="px-5 py-2 rounded-lg text-sm border border-slate-300 hover:bg-slate-50">إلغاء</a>
            </div>
        </form>
    </div>
    <script>
        const itemSelect = document.getElementById('item_id');
        const hint = document.getElementById('qty-hint');
        const qtyInput = document.getElementById('quantity_distributed');
        function updateHint() {
            const opt = itemSelect.selectedOptions[0];
            if (opt?.dataset.qty) {
                hint.textContent = 'المتوفر: ' + opt.dataset.qty;
                qtyInput.max = opt.dataset.qty;
            } else {
                hint.textContent = '';
                qtyInput.removeAttribute('max');
            }
        }
        itemSelect.addEventListener('change', updateHint);
        updateHint();
    </script>
@endsection
