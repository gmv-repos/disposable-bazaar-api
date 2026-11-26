<div class="row mb-3">
    <div class="col-sm-6">
        <h6 class="fw-bold mb-1">Customer Information</h6>
        <p class="mb-0 text-muted"><strong>Name:</strong> {{ $sell->customer->name ?? 'Walk-in Customer' }}</p>
        <p class="mb-0 text-muted"><strong>Phone:</strong> {{ $sell->customer->phone ?? 'N/A' }}</p>
        <p class="mb-0 text-muted"><strong>Address:</strong> {{ $sell->customer->address ?? 'N/A' }}</p>
    </div>
    <div class="col-sm-6 text-sm-end">
        <h6 class="fw-bold mb-1">Order Details</h6>
        <p class="mb-0 text-muted"><strong>Invoice No:</strong> {{ $sell->invoice_id }}</p>
        <p class="mb-0 text-muted"><strong>Date:</strong> {{ dateFormat($sell->created_at) }}</p>
        <p class="mb-0 text-muted">
            <strong>Payment Method:</strong> 
            @if ($sell->pay_method == 1)
                <span class="badge bg-info">Cash On Delivery</span>
            @elseif($sell->pay_method == 2)
                <span class="badge bg-success">Online Payment</span>
            @else
                <span>-</span>
            @endif
        </p>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-light">
            <tr>
                <th style="width: 50px;">#</th>
                <th>Product</th>
                <th>Pack / Variant</th>
                <th class="text-center">Price</th>
                <th class="text-center">QTY</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sell->sellDetail as $index => $detail)
                @php
                    $lineTotal = $detail->unit_sell_price * $detail->sale_quantity;
                    $attrs = is_string($detail->selected_attributes) ? json_decode($detail->selected_attributes, true) : $detail->selected_attributes;
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <div class="fw-bold">{{ $detail->productInfo->name ?? 'N/A' }}</div>
                        @if(!empty($attrs) && is_array($attrs))
                            <div class="selected-attrs mt-1 d-flex flex-wrap gap-1">
                                @php
                                    $displayMap = [
                                        'pack_size' => 'Pack',
                                        'size' => 'Size',
                                        'lid_name' => 'Lid',
                                        'color' => 'Color',
                                        'option' => 'Option'
                                    ];
                                    $hasPrinted = false;
                                @endphp
                                @foreach($displayMap as $mKey => $mLabel)
                                    @if(!empty($attrs[$mKey]))
                                        @php $hasPrinted = true; @endphp
                                        <span class="badge border" style="font-size: 11px; {{ $mKey === 'lid_name' ? 'color: #1E7773; background-color: #e6f4f3; border-color: #a3d9d6 !important;' : 'background-color: #f8f9fa; color: #212529;' }}">
                                            <strong>{{ $mLabel }}:</strong> {{ $attrs[$mKey] }}
                                        </span>
                                    @endif
                                @endforeach
                                @if(!$hasPrinted && !empty($attrs['summary']))
                                    <span class="badge bg-light text-dark border" style="font-size: 11px;">
                                        {{ $attrs['summary'] }}
                                    </span>
                                @endif
                            </div>
                        @elseif(!empty($detail->selected_attributes))
                            <div class="text-muted small mt-1">
                                {{ $detail->selected_attributes }}
                            </div>
                        @endif
                    </td>
                    <td>
                        {{ $detail->productVariant->variant->pack_size ?? ($detail->product_variant_id ?? 'Standard') }}
                    </td>
                    <td class="text-center">
                        Rs {{ priceFormat($detail->unit_sell_price) }}
                    </td>
                    <td class="text-center">
                        {{ $detail->sale_quantity }}
                    </td>
                    <td class="text-end fw-bold">
                        Rs {{ priceFormat($lineTotal) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot class="table-light">
            <tr>
                <td colspan="5" class="text-end fw-bold">Subtotal:</td>
                <td class="text-end fw-bold">Rs {{ priceFormat($sell->sellDetail->sum(function($d) { return $d->unit_sell_price * $d->sale_quantity; })) }}</td>
            </tr>
            @if ($sell->total_discount > 0)
                <tr>
                    <td colspan="5" class="text-end text-danger">Discount:</td>
                    <td class="text-end text-danger">- Rs {{ priceFormat($sell->total_discount) }}</td>
                </tr>
            @endif
            @if ($sell->shipping_cost > 0)
                <tr>
                    <td colspan="5" class="text-end">Shipping:</td>
                    <td class="text-end">+ Rs {{ priceFormat($sell->shipping_cost) }}</td>
                </tr>
            @endif
            <tr>
                <td colspan="5" class="text-end fs-6 fw-bold">Total Payable:</td>
                <td class="text-end fs-6 fw-bold text-primary">Rs {{ priceFormat($sell->total_payable_amount) }}</td>
            </tr>
        </tfoot>
    </table>
</div>
