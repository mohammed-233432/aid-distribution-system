@extends('layouts.app')

@section('title', 'تعديل مخزن')

@section('content')
    <div class="entity-form-page">
        @include('partials.form-hero', [
            'eyebrow' => 'مواقع التخزين',
            'heading' => 'تعديل بيانات المخزن',
            'description' => 'حدّث اسم الموقع أو عنوانه مع الحفاظ على الأصناف وحركات المخزون المرتبطة به.',
            'code' => '08',
        ])
        <div class="form-workspace">
        <form action="{{ route('warehouses.update', $warehouse) }}" method="POST" class="form-card professional-form warehouse-form">
            @csrf
            @method('PUT')
            <div>
                <label for="warehouse_name" class="block text-sm font-medium text-slate-700 mb-1">اسم المخزن *</label>
                <input id="warehouse_name" type="text" name="warehouse_name" value="{{ old('warehouse_name', $warehouse->warehouse_name) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label for="location" class="block text-sm font-medium text-slate-700 mb-1">الموقع</label>
                <input id="location" type="text" name="location" value="{{ old('location', $warehouse->location) }}" autocomplete="street-address"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary">تحديث المخزن</button>
                <a href="{{ route('warehouses.index') }}" class="btn-secondary">إلغاء</a>
            </div>
        </form>
        @include('partials.form-guide', [
            'badge' => 'تحديث الموقع',
            'title' => 'التعديل لا يؤثر على الأصناف',
            'text' => 'يمكن تغيير الاسم والموقع مع بقاء كميات الأصناف وسجلات التوزيع مرتبطة بالمخزن.',
            'items' => ['تحقق من الاسم الجديد.', 'اكتب موقعاً مفهوماً للفريق.', 'راجع التغيير قبل الحفظ.'],
        ])
        </div>
    </div>
@endsection
