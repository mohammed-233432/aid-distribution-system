@extends('layouts.app')

@section('title', 'تعديل مسودة تبرع')

@section('content')
    <div class="entity-form-page donation-form-page">
        @include('partials.form-hero', [
            'eyebrow' => 'الدعم الوارد',
            'heading' => 'تعديل مسودة التبرع',
            'description' => 'راجع البيانات والأصناف قبل الاعتماد؛ بعد الاستلام تصبح العملية ثابتة لحماية حركة المخزون.',
            'code' => '12',
        ])
        <div class="form-workspace">
            <form action="{{ route('donations.update', $donation) }}" method="POST" class="form-card professional-form donation-form">
                @csrf @method('PUT')
                @include('donations._form')
                <div class="form-actions"><button type="submit" class="btn-primary">تحديث المسودة</button><a href="{{ route('donations.show', $donation) }}" class="btn-secondary">إلغاء</a></div>
            </form>
            @include('partials.form-guide', [
                'badge' => 'مراجعة التبرع',
                'title' => 'آخر فرصة لتعديل الأصناف',
                'text' => 'بعد اعتماد الاستلام ستضاف الكميات ويُقفل التعديل حتى يبقى سجل المخزون موثوقاً.',
                'items' => ['راجع رقم التبرع.', 'تحقق من الدفعات والصلاحية.', 'اعتمد فقط بعد الاستلام الفعلي.'],
            ])
        </div>
    </div>
@endsection

@include('donations._scripts')
