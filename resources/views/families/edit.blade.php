@extends('layouts.app')

@section('title', 'تعديل عائلة')

@section('content')
    <div class="entity-form-page">
        @include('partials.form-hero', [
            'eyebrow' => 'ملف المستفيدين',
            'heading' => 'تعديل بيانات العائلة',
            'description' => 'حدّث عدد الأفراد أو العنوان والاحتياجات مع الحفاظ على سجل التوزيعات السابق.',
            'code' => '04',
        ])
        <div class="form-workspace">
        <form action="{{ route('families.update', $family) }}" method="POST" class="form-card professional-form family-form">
            @csrf
            @method('PUT')
            <div>
                <label for="family_name" class="block text-sm font-medium text-slate-700 mb-1">اسم العائلة *</label>
                <input id="family_name" type="text" name="family_name" value="{{ old('family_name', $family->family_name) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="members_count" class="block text-sm font-medium text-slate-700 mb-1">عدد الأفراد *</label>
                <input id="members_count" type="number" name="members_count" value="{{ old('members_count', $family->members_count) }}" min="1" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="family_address" class="block text-sm font-medium text-slate-700 mb-1">العنوان</label>
                <input id="family_address" type="text" name="address" value="{{ old('address', $family->address) }}" autocomplete="street-address"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="special_needs" class="block text-sm font-medium text-slate-700 mb-1">احتياجات خاصة</label>
                <input id="special_needs" type="text" name="special_needs" value="{{ old('special_needs', $family->special_needs) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="qr_code" class="block text-sm font-medium text-slate-700 mb-1">رمز QR</label>
                <input id="qr_code" type="text" name="qr_code" value="{{ old('qr_code', $family->qr_code) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary">تحديث العائلة</button>
                <a href="{{ route('families.index') }}" class="btn-secondary">إلغاء</a>
            </div>
        </form>
        @include('partials.form-guide', [
            'badge' => 'تحديث الملف',
            'title' => 'حافظ على البيانات محدثة',
            'text' => 'أي تعديل هنا ينعكس على البحث والتقارير المستقبلية ولا يحذف سجل المساعدات السابق.',
            'items' => ['راجع عدد الأفراد.', 'حدّث العنوان عند تغيّره.', 'لا تغيّر رمز QR إلا عند الحاجة.'],
        ])
        </div>
    </div>
@endsection
