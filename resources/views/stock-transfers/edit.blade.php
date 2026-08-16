@extends('layouts.app')

@section('title', 'تعديل نقل المخزون')

@section('content')
    <div class="entity-form-page transfer-form-page">
        @include('partials.form-hero', ['eyebrow' => $stockTransfer->transfer_number, 'heading' => 'تعديل مسودة النقل', 'description' => 'يمكن تعديل المخازن والأصناف ما دامت الشحنة لم تخرج من المخزن المصدر.', 'code' => '15'])
        <div class="form-workspace">
            <form action="{{ route('stock-transfers.update', $stockTransfer) }}" method="POST" class="form-card professional-form stock-transfer-form">@csrf @method('PUT') @include('stock-transfers._form')<div class="form-actions"><button type="submit" class="btn-primary">حفظ التعديلات</button><a href="{{ route('stock-transfers.show', $stockTransfer) }}" class="btn-secondary">إلغاء</a></div></form>
            @include('partials.form-guide', ['badge' => 'مسودة قابلة للتعديل', 'title' => 'تحقق قبل الإرسال', 'text' => 'بعد تأكيد الإرسال ستُخصم الكميات من المصدر ولن يمكن تعديل بنود النقل.', 'items' => ['راجع المخزن الوجهة.', 'تأكد من كل صنف.', 'راجع إجمالي الكميات.']])
        </div>
    </div>
@endsection

@include('stock-transfers._scripts')
