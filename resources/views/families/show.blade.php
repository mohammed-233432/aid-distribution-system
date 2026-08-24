@extends('layouts.app')

@section('title', $family->family_name)

@section('content')
    <div class="detail-grid">
        <div class="detail-card">
            <h3>بيانات العائلة</h3>
            <dl>
                <div>
                    <dt>عدد الأفراد</dt>
                    <dd>{{ $family->members_count }}</dd>
                </div>
                <div>
                    <dt>العنوان</dt>
                    <dd>{{ $family->address ?? '—' }}</dd>
                </div>
                <div>
                    <dt>احتياجات خاصة</dt>
                    <dd>{{ $family->special_needs ?? '—' }}</dd>
                </div>
                <div>
                    <dt>رمز QR</dt>
                    <dd class="text-code">{{ $family->qr_code }}</dd>
                </div>
            </dl>
            <div class="form-actions">
                <a href="{{ route('families.index', $family->trashed() ? ['status' => 'archived'] : []) }}" class="btn-secondary">العودة إلى العائلات</a>
                @if($family->trashed())
                    <span class="status-badge status-badge--archived">عائلة مؤرشفة</span>
                    @if(auth()->user()->hasPermission('families.delete'))
                        <form action="{{ route('families.restore', $family->id) }}" method="POST">@csrf<button class="btn-primary">استعادة العائلة</button></form>
                    @endif
                @elseif(auth()->user()->hasPermission('distributions.create'))
                    <a href="{{ route('distributions.create', ['family_id' => $family->id]) }}" class="btn-primary">توزيع مساعدة</a>
                @endif
                <a href="{{ route('families.qr', $family) }}" target="_blank" rel="noopener" class="btn-secondary">طباعة QR</a>
                @if (!$family->trashed() && auth()->user()->hasPermission('families.update'))
                    <a href="{{ route('families.edit', $family) }}" class="btn-secondary">تعديل</a>
                @endif
            </div>
        </div>

        <div class="table-card record-list-card family-history-card">
            <div class="panel-head">
                <h3>سجل التوزيعات</h3>
            </div>
            @if ($family->distributions->isEmpty())
                <p class="empty-state">لم تستلم مساعدات بعد.</p>
            @else
                @include('partials.table-card-open')
                <table class="table-cards record-table">
                    <thead>
                        <tr>
                            <th>الصنف</th>
                            <th>المخزن</th>
                            <th>الكمية</th>
                            <th>التاريخ</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($family->distributions as $dist)
                            <tr>
                                <td data-label="الصنف" class="record-primary"><strong>{{ $dist->item->item_name }}</strong></td>
                                <td data-label="المخزن">{{ $dist->item->warehouse->warehouse_name }}</td>
                                <td data-label="الكمية">{{ $dist->quantity_distributed }}</td>
                                <td data-label="التاريخ">{{ $dist->distribution_date->format('Y-m-d') }}</td>
                                <td data-label="الحالة"><span class="status-badge {{ $dist->isCancelled() ? 'status-badge--archived' : 'status-badge--active' }}">{{ $dist->isCancelled() ? 'ملغي' : 'مكتمل' }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @include('partials.table-card-close')
            @endif
        </div>
    </div>
@endsection
