@if ($items->isEmpty())
    <p style="padding:1rem;font-size:0.85rem;color:#64748b;">{{ $empty }}</p>
@else
    @include('partials.table-card-open')
    <table class="table-cards">
        <thead>
            <tr>
                <th>الصنف</th>
                <th>المخزن</th>
                <th>الكمية</th>
                @if (!empty($showExpiry))
                    <th>الانتهاء</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td data-label="الصنف">{{ $item->item_name }}</td>
                    <td data-label="المخزن">{{ $item->warehouse->warehouse_name }}</td>
                    <td data-label="الكمية" style="{{ ($expired ?? false) ? 'color:#dc2626;font-weight:600;' : 'color:#d97706;font-weight:600;' }}">{{ $item->quantity }}</td>
                    @if (!empty($showExpiry))
                        <td data-label="الانتهاء">{{ $item->expiry_date?->format('Y-m-d') }}</td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
    @include('partials.table-card-close')
@endif
