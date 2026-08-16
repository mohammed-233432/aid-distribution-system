@if ($items->isEmpty())
    <p class="empty-state">{{ $empty }}</p>
@else
    @include('partials.table-card-open')
    <table class="table-cards">
        <thead>
            <tr>
                <th scope="col">الصنف</th>
                <th scope="col">المخزن</th>
                <th scope="col">الكمية</th>
                @if (!empty($showExpiry))
                    <th scope="col">الانتهاء</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td data-label="الصنف">{{ $item->item_name }}</td>
                    <td data-label="المخزن">{{ $item->warehouse->warehouse_name }}</td>
                    <td data-label="الكمية" class="{{ $expired ?? false ? 'text-danger fw-semibold' : 'low-stock' }}">
                        <span class="quantity-badge {{ ($expired ?? false) ? 'quantity-badge--low' : '' }}">{{ $item->quantity }}</span></td>
                    @if (!empty($showExpiry))
                        <td data-label="الانتهاء">{{ $item->expiry_date?->format('Y-m-d') }}</td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
    @include('partials.table-card-close')
@endif
