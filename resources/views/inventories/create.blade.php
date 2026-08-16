@extends('layouts.app')

@section('title', 'إضافة صنف للمخزون')

@section('content')
    <div class="entity-form-page">
        @include('partials.form-hero', [
            'eyebrow' => 'إدارة الأصناف والكميات',
            'heading' => 'إضافة صنف إلى المخزون',
            'description' => 'اربط الصنف بالمخزن الصحيح وسجّل الكمية وتاريخ الانتهاء لتبقى حركة المخزون دقيقة.',
            'code' => '05',
        ])
        <div class="form-workspace">
        <form action="{{ route('inventories.store') }}" method="POST" class="form-card professional-form inventory-form">
            @csrf
            <div>
                <label for="item_name" class="block text-sm font-medium text-slate-700 mb-1">اسم الصنف *</label>
                <input id="item_name" type="text" name="item_name" value="{{ old('item_name') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label for="warehouse_id" class="block text-sm font-medium text-slate-700 mb-1">المخزن *</label>
                <select id="warehouse_id" name="warehouse_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">اختر المخزن</option>
                    @foreach ($warehouses as $w)
                        <option value="{{ $w->id }}" @selected(old('warehouse_id', request('warehouse_id')) == $w->id)>{{ $w->warehouse_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="quantity" class="block text-sm font-medium text-slate-700 mb-1">الكمية *</label>
                <input id="quantity" type="number" name="quantity" value="{{ old('quantity', 0) }}" min="0" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="expiry_date" class="block text-sm font-medium text-slate-700 mb-1">تاريخ الانتهاء</label>
                <input id="expiry_date" type="date" name="expiry_date" value="{{ old('expiry_date') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary">حفظ الصنف</button>
                <a href="{{ route('inventories.index') }}" class="btn-secondary">إلغاء</a>
            </div>
        </form>
        @include('partials.form-guide', [
            'badge' => 'تسجيل صنف',
            'title' => 'مخزون دقيق من البداية',
            'text' => 'اختيار المخزن والكمية الصحيحة يساعد على تجنب أخطاء التوزيع والتنبيهات غير الدقيقة.',
            'items' => ['استخدم اسماً واضحاً للصنف.', 'اختر موقع التخزين الصحيح.', 'أدخل تاريخ الانتهاء عند توفره.'],
        ])
        </div>
    </div>
@endsection
