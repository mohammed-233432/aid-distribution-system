@extends('layouts.app')

@section('title', 'إضافة مخزن')

@section('content')
    <div class="entity-form-page">
        @include('partials.form-hero', [
            'eyebrow' => 'مواقع التخزين',
            'heading' => 'إضافة مخزن جديد',
            'description' => 'أنشئ موقع تخزين واضحاً لتجميع الأصناف ومتابعة الكميات وحركة التوزيع بسهولة.',
            'code' => '07',
        ])
        <div class="form-workspace">
        <form action="{{ route('warehouses.store') }}" method="POST" class="form-card professional-form warehouse-form">
            @csrf
            <div class="form-group">
                <label for="warehouse_name">اسم المخزن *</label>
                <input id="warehouse_name" type="text" name="warehouse_name" value="{{ old('warehouse_name') }}" required>
            </div>
            <div class="form-group">
                <label for="location">الموقع</label>
                <input id="location" type="text" name="location" value="{{ old('location') }}">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary">حفظ المخزن</button>
                <a href="{{ route('warehouses.index') }}" class="btn-secondary">إلغاء</a>
            </div>
        </form>
        @include('partials.form-guide', [
            'badge' => 'موقع جديد',
            'title' => 'اسم وموقع يسهل تمييزهما',
            'text' => 'سيظهر اسم المخزن في المخزون والتوزيعات والتقارير، فاختر اسماً واضحاً وغير مكرر.',
            'items' => ['استخدم اسماً قصيراً وواضحاً.', 'حدد المنطقة أو العنوان.', 'يمكن إضافة الأصناف بعد الحفظ.'],
        ])
        </div>
    </div>
@endsection
