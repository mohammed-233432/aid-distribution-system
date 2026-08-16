@extends('layouts.app')

@section('title', 'تسجيل تبرع')

@section('content')
    <div class="entity-form-page donation-form-page">
        @include('partials.form-hero', [
            'eyebrow' => 'الدعم الوارد',
            'heading' => 'تسجيل تبرع جديد',
            'description' => 'أنشئ مسودة للتبرع، أضف الأصناف والكميات، ثم راجعها قبل اعتماد دخولها إلى المخزون.',
            'code' => '11',
        ])
        <div class="form-workspace">
            <form action="{{ route('donations.store') }}" method="POST" class="form-card professional-form donation-form">
                @csrf
                @include('donations._form', ['donation' => null])
                <div class="form-actions"><button type="submit" class="btn-primary">حفظ المسودة</button><a href="{{ route('donations.index') }}" class="btn-secondary">إلغاء</a></div>
            </form>
            @include('partials.form-guide', [
                'badge' => 'مسودة تبرع',
                'title' => 'المخزون لا يتغير قبل الاعتماد',
                'text' => 'احفظ البيانات أولاً، راجع الجهة والمخزن والكميات، ثم استخدم زر اعتماد الاستلام من صفحة التفاصيل.',
                'items' => ['اختر الجهة الداعمة.', 'تأكد من مخزن كل صنف.', 'راجع الكميات قبل الاعتماد.'],
            ])
        </div>
    </div>
@endsection

@include('donations._scripts')
