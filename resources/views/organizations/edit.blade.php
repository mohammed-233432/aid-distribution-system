@extends('layouts.app')

@section('title', 'تعديل جهة داعمة')

@section('content')
    <div class="entity-form-page">
        @include('partials.form-hero', [
            'eyebrow' => 'الشركاء والمانحون',
            'heading' => 'تعديل بيانات الجهة',
            'description' => 'حدّث معلومات الجهة وحالتها وبيانات مسؤول التواصل مع الاحتفاظ بسجل التغييرات.',
            'code' => '10',
        ])
        <div class="form-workspace">
            <form action="{{ route('organizations.update', $organization) }}" method="POST" class="form-card professional-form organization-form">
                @csrf
                @method('PUT')
                @include('organizations._form')
                <div class="form-actions">
                    <button type="submit" class="btn-primary">تحديث الجهة</button>
                    <a href="{{ route('organizations.show', $organization) }}" class="btn-secondary">إلغاء</a>
                </div>
            </form>
            @include('partials.form-guide', [
                'badge' => 'تحديث الجهة',
                'title' => 'التغييرات موثقة تلقائياً',
                'text' => 'أي تعديل على البيانات الأساسية يسجل في سجل التدقيق لمعرفة من غيّر المعلومات ومتى.',
                'items' => ['راجع حالة الجهة.', 'حدّث وسيلة التواصل.', 'استخدم الأرشفة عند توقف التعامل.'],
            ])
        </div>
    </div>
@endsection
