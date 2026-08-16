@extends('layouts.app')

@section('title', 'إضافة حملة')

@section('content')
    <div class="entity-form-page">
        @include('partials.form-hero', [
            'eyebrow' => 'البرامج والمشاريع الممولة',
            'heading' => 'إنشاء حملة جديدة',
            'description' => 'حدّد مدة الحملة وهدفها وميزانيتها، واربط الجهات الممولة لتبدأ متابعة التبرعات والتوزيعات والنتائج من مكان واحد.',
            'code' => '12',
        ])
        <div class="form-workspace">
            <form action="{{ route('campaigns.store') }}" method="POST" class="form-card professional-form campaign-form">
                @csrf
                @include('campaigns._form', ['campaign' => null])
                <div class="form-actions">
                    <button type="submit" class="btn-primary">حفظ الحملة</button>
                    <a href="{{ route('campaigns.index') }}" class="btn-secondary">إلغاء</a>
                </div>
            </form>
            @include('partials.form-guide', [
                'badge' => 'حملة جديدة',
                'title' => 'من التمويل إلى الأثر',
                'text' => 'بعد الحفظ ستتمكن من ربط التبرعات والتوزيعات بالحملة ومقارنة عدد العائلات التي تم الوصول إليها مع الهدف المحدد.',
                'items' => ['اربط كل الجهات المشاركة.', 'حدّد هدفاً واقعياً للعائلات.', 'اختر العملة نفسها المستخدمة في الميزانية.'],
            ])
        </div>
    </div>
@endsection
