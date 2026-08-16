@extends('layouts.app')

@section('title', 'إضافة جهة داعمة')

@section('content')
    <div class="entity-form-page">
        @include('partials.form-hero', [
            'eyebrow' => 'الشركاء والمانحون',
            'heading' => 'إضافة جهة جديدة',
            'description' => 'سجّل بيانات الجهة المانحة أو الداعمة ومعلومات التواصل الأساسية لتجهيز ربطها بالتبرعات والحملات.',
            'code' => '09',
        ])
        <div class="form-workspace">
            <form action="{{ route('organizations.store') }}" method="POST" class="form-card professional-form organization-form">
                @csrf
                @include('organizations._form', ['organization' => null, 'primaryContact' => null])
                <div class="form-actions">
                    <button type="submit" class="btn-primary">حفظ الجهة</button>
                    <a href="{{ route('organizations.index') }}" class="btn-secondary">إلغاء</a>
                </div>
            </form>
            @include('partials.form-guide', [
                'badge' => 'جهة جديدة',
                'title' => 'بيانات واضحة وقابلة للتتبع',
                'text' => 'ستستخدم هذه البيانات لاحقاً لربط التبرعات والدفعات والحملات والتقارير بالجهة الصحيحة.',
                'items' => ['اختر نوع الجهة بدقة.', 'اكتب الاسم الرسمي بالعربية.', 'أضف مسؤول التواصل عند توفره.'],
            ])
        </div>
    </div>
@endsection
