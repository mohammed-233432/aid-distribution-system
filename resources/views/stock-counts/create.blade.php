@extends('layouts.app')

@section('title', 'فتح جرد جديد')

@section('content')
    <div class="entity-form-page stock-count-create-page">
        @include('partials.form-hero', [
            'eyebrow' => 'الرقابة على المخزون',
            'heading' => 'فتح جلسة جرد فعلي',
            'description' => 'اختر المخزن وسيجهز النظام قائمة بكل الأصناف مع أرصدتها الحالية لإدخال الكميات الموجودة فعلياً.',
            'code' => '14',
        ])
        <div class="form-workspace">
            <form action="{{ route('stock-counts.store') }}" method="POST" class="form-card professional-form stock-count-create-form">
                @csrf
                <div class="form-group">
                    <label for="warehouse_id">المخزن *</label>
                    <select id="warehouse_id" name="warehouse_id" required>
                        <option value="">اختر المخزن</option>
                        @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" @selected((int) old('warehouse_id') === $warehouse->id)>{{ $warehouse->warehouse_name }} — {{ number_format($warehouse->inventories_count) }} صنف</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="counted_at">تاريخ الجرد *</label>
                    <input id="counted_at" type="date" name="counted_at" lang="en-CA" dir="ltr" max="{{ now()->format('Y-m-d') }}" value="{{ old('counted_at', now()->format('Y-m-d')) }}" required>
                </div>
                <div class="form-group form-span-2">
                    <label for="notes">ملاحظات الجلسة</label>
                    <textarea id="notes" name="notes" rows="3" placeholder="مثال: الجرد الشهري بحضور مسؤول المخزن">{{ old('notes') }}</textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">فتح الجرد وتحميل الأصناف</button>
                    <a href="{{ route('stock-counts.index') }}" class="btn-secondary">إلغاء</a>
                </div>
            </form>
            @include('partials.form-guide', [
                'badge' => 'جلسة محمية',
                'title' => 'لا يتغير المخزون عند فتح الجرد',
                'text' => 'يأخذ النظام لقطة من الرصيد الحالي. أدخل الواقع الفعلي ثم أرسل الجلسة للمدير؛ التسوية لا تنفذ قبل الاعتماد.',
                'items' => ['اختر مخزناً واحداً.', 'عدّ كل صنف فعلياً.', 'دوّن سبب أي عجز أو زيادة.'],
            ])
        </div>
    </div>
@endsection
