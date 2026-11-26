@foreach ($salesOrder->items as $salesOrderItem)

    @php
        $productinfo = $salesOrderItem->product;
        $pack_size_qty = $salesOrderItem->itemVariant->variant->pack_size ?? 0;

        $brandList = \App\Models\Stock::with('brand')
            ->where('product_id', $productinfo->id)
            ->get();
    @endphp

    @if (
            $salesOrderItem->delivered_quantity >= $salesOrderItem->quantity || 
             $pack_size_qty > $productinfo->available_quantity
        )
        @continue
    @endif

   

    <tr class="productItem text-center">
        <input type="hidden" name="salesOrderItemIDs[]" value="{{ $salesOrderItem->id }}">
        <input type="hidden" name="itemID[]" class="itemID" value="{{ $productinfo->id }}">
        <input type="hidden" class="availableQuantity" value="{{ $productinfo->available_quantity }}">
        @php
            $attrs = is_string($salesOrderItem->selected_attributes) ? json_decode($salesOrderItem->selected_attributes, true) : $salesOrderItem->selected_attributes;
            $attrsJson = !empty($attrs) ? (is_array($attrs) ? json_encode($attrs) : $attrs) : '';
            $configKey = !empty($attrs['config_key']) ? $attrs['config_key'] : ('so_' . $salesOrderItem->id);
            $summary = !empty($attrs['summary']) ? $attrs['summary'] : '';
        @endphp
        <input type="hidden" name="itemConfigKey[]" class="itemConfigKey" value="{{ $configKey }}">
        <input type="hidden" name="itemAttributesJson[]" class="itemAttributesJson" value="{{ $attrsJson }}">
        <input type="hidden" name="itemAttributesSummary[]" class="itemAttributesSummary" value="{{ $summary }}">

        <td>
            <img class="pimgst" src="{{ asset($productinfo->image_path ?: 'assets/adminPanel/images/dummy.png') }}"
                alt="{{$productinfo->name}}">
        </td>
        <td class="text-start">
            <div class="fw-bold">{{ $productinfo->name }}</div>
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
            @endif
        </td>
        <td>
            <select class="form-select form-select-sm itemBrand" name="itemBrand[]">
                @foreach($brandList as $blRow)
                    <option value="{{ $blRow->brand->id }}" {{ $salesOrderItem->brand_id == $blRow->brand->id ? 'selected' : '' }}>
                        {{ $blRow->brand->name }}
                    </option>
                @endforeach
            </select>
        </td>

        <td>
            <select class="form-select form-select-sm itemSellVariant" name="itemSellVariant[]"
                onchange="itemVariantChange(this)">
                <option value="custom">Custom</option>
                @foreach($productinfo->productVariants as $productVariant)                   
                    <option value="{{ $productVariant->id }}" itemSellVariantPrice="{{ $productVariant->price }}"
                        @if($productVariant->variant->pack_size > $productinfo->available_quantity) disabled @endif
                        {{ $salesOrderItem->product_variant_id ? 'selected' : '' }}>
                        {{ $productVariant->variant->pack_size }}
                    </option>
                @endforeach
            </select>

        </td>

        <td>
            <input class="form-control form-control-sm mb-1 itemSellPrice" name="itemSellPrice[]" oninput="countTotal()"
                type="number" value="{{ $salesOrderItem->sell_price  }}">
            <small class="itemPPPrice"></small>
        </td>

        <td>
            <div class="d-flex">
                <button type="button" class="btn plussub" onclick="itemQTYChange(this,'p')">+</button>
                @php
                   $remainingQTY = $salesOrderItem->quantity - $salesOrderItem->delivered_quantity;
                @endphp
                <input class="form-control form-control-sm w-25 mx-2 itemQTY"  value="{{ $remainingQTY }}" name="itemQTY[]"
                    oninput="itemQtyCheckOnInput(this)" type="text" value="1">

                <button type="button" class="btn plussub" onclick="itemQTYChange(this,'s')">-</button>
            </div>

        </td>
        <td>
            {{ $salesOrderItem->quantity }}
        </td>
        <td>
            {{ $salesOrderItem->delivered_quantity }}
        </td>

        <td class="d-none">
            <strong class="totalPieces"></strong>
        </td>

        <td>
            <strong class="itemTotalPrice"></strong>
        </td>

        <td>
            <span onclick="removeItem(this)">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="feather feather-x text-primary">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </span>
        </td>
    </tr>
@endforeach