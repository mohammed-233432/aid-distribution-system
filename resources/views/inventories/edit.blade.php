@extends('layouts.app')

@section('title', 'تعديل صنف')

@section('content')
    <div class="entity-form-page">
        @include('partials.form-hero', [
            'eyebrow' => 'إدارة الأصناف والكميات',
            'heading' => 'تعديل بيانات الصنف',
            'description' => 'حدّث اسم الصنف أو موقعه وكميته وتاريخ انتهائه مع تسجيل التغيير في حركة المخزون.',
            'code' => '06',
        ])
        <div class="form-workspace">
        <form action="{{ route('inventories.update', $inventory) }}" method="POST" class="form-card professional-form inventory-form">
            @csrf
            @method('PUT')
            <div>
                <label for="item_name" class="block text-sm font-medium text-slate-700 mb-1">اسم الصنف *</label>
                <input id="item_name" type="text" name="item_name" value="{{ old('item_name', $inventory->item_name) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="warehouse_id" class="block text-sm font-medium text-slate-700 mb-1">المخزن *</label>
                <select id="warehouse_id" name="warehouse_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach ($warehouses as $w)
                        <option value="{{ $w->id }}" @selected(old('warehouse_id', $inventory->warehouse_id) == $w->id)>{{ $w->warehouse_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="quantity" class="block text-sm font-medium text-slate-700 mb-1">الكمية *</label>
                <input id="quantity" type="number" name="quantity" value="{{ old('quantity', $inventory->quantity) }}" min="0" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="expiry_date" class="block text-sm font-medium text-slate-700 mb-1">تاريخ الانتهاء</label>
                <input id="expiry_date" type="date" name="expiry_date" value="{{ old('expiry_date', $inventory->expiry_date?->format('Y-m-d')) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary">تحديث الصنف</button>
                <a href="{{ route('inventories.index') }}" class="btn-secondary">إلغاء</a>
            </div>
        </form>
        @include('partials.form-guide', [
            'badge' => 'تحديث المخزون',
            'title' => 'راجع الكمية قبل الحفظ',
            'text' => 'تعديل الكمية يؤثر مباشرة على المتاح للتوزيع وعلى تقارير المخزون المنخفض.',
            'items' => ['تحقق من الرصيد الفعلي.', 'راجع المخزن المرتبط.', 'حدّث تاريخ الانتهاء عند الحاجة.'],
        ])
        </div>
    </div>
@endsection
