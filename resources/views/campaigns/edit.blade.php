@extends('layouts.app')

@section('title', 'تعديل الحملة')

@section('content')
    <div class="entity-form-page">
        @include('partials.form-hero', [
            'eyebrow' => $campaign->code,
            'heading' => 'تعديل '.$campaign->name,
            'description' => 'حدّث المدة والهدف والتمويل والجهات المرتبطة مع الإبقاء على سجل التبرعات والتوزيعات كما هو.',
            'code' => '12',
        ])
        <div class="form-workspace">
            <form action="{{ route('campaigns.update', $campaign) }}" method="POST" class="form-card professional-form campaign-form">
                @csrf
                @method('PUT')
                @include('campaigns._form')
                <div class="form-actions">
                    <button type="submit" class="btn-primary">حفظ التعديلات</button>
                    <a href="{{ route('campaigns.show', $campaign) }}" class="btn-secondary">إلغاء</a>
                </div>
            </form>
            @include('partials.form-guide', [
                'badge' => 'تحديث الحملة',
                'title' => 'حافظ على دقة مؤشرات التنفيذ',
                'text' => 'تغيير الهدف أو المدة ينعكس مباشرة على بطاقة التقدم، أما السجلات السابقة فتبقى محفوظة وقابلة للتدقيق.',
                'items' => ['راجع حالة الحملة.', 'حدّث الهدف عند اعتماد خطة جديدة.', 'أضف الجهات الشريكة الجديدة.'],
            ])
        </div>
    </div>
@endsection
