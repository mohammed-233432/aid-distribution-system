@extends('layouts.app')

@section('title', 'نقل مخزون جديد')

@section('content')
    <div class="entity-form-page transfer-form-page">
        @include('partials.form-hero', ['eyebrow' => 'حركة بين المخازن', 'heading' => 'إنشاء طلب نقل مخزون', 'description' => 'حدد المصدر والوجهة والأصناف. لن تُخصم الكميات قبل تأكيد إرسال الشحنة.', 'code' => '15'])
        <div class="form-workspace">
            <form action="{{ route('stock-transfers.store') }}" method="POST" class="form-card professional-form stock-transfer-form">@csrf @include('stock-transfers._form')<div class="form-actions"><button type="submit" class="btn-primary">حفظ مسودة النقل</button><a href="{{ route('stock-transfers.index') }}" class="btn-secondary">إلغاء</a></div></form>
            @include('partials.form-guide', ['badge' => 'نقل آمن', 'title' => 'الإرسال والاستلام خطوتان منفصلتان', 'text' => 'عند الإرسال تُحجز الدفعات وتخرج من المصدر، وعند تأكيد الاستلام تدخل إلى الوجهة بنفس معلومات الصلاحية.', 'items' => ['راجع الكمية المتاحة.', 'أكد خروج الشحنة.', 'أكد الاستلام عند وصولها.']])
        </div>
    </div>
@endsection

@include('stock-transfers._scripts')
