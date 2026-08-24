@if ($items->isEmpty())
    <p class="empty-state">{{ $empty }}</p>
@else
    @include('partials.table-card-open')
    <table class="table-cards dashboard-inventory-alert-table {{ !empty($showExpiry) ? 'is-expiry-list' : 'is-low-stock-list' }}">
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
                <tr class="dashboard-inventory-alert-row">
                    <td data-label="الصنف" class="dashboard-inventory-alert-item">
                        <strong>{{ $item->item_name }}</strong>
                    </td>
                    <td data-label="المخزن" class="dashboard-inventory-alert-warehouse">
                        <span class="dashboard-inventory-alert-meta">
                            @include('partials.icon', ['name' => 'warehouse'])
                            {{ $item->warehouse->warehouse_name }}
                        </span>
                    </td>
                    <td data-label="الكمية" class="dashboard-inventory-alert-quantity {{ $expired ?? false ? 'text-danger fw-semibold' : 'low-stock' }}">
                        <span class="quantity-badge {{ ($expired ?? false) ? 'quantity-badge--low' : '' }}">{{ $item->quantity }} وحدة</span>
                    </td>
                    @if (!empty($showExpiry))
                        <td data-label="الانتهاء" class="dashboard-inventory-alert-expiry">
                            <time datetime="{{ $item->expiry_date?->format('Y-m-d') }}">{{ $item->expiry_date?->format('Y-m-d') }}</time>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
    @include('partials.table-card-close')
@endif
