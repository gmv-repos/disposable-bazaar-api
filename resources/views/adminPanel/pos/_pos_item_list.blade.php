@php
    $brandList = isset($brandList) && count($brandList) > 0 ? $brandList : DB::table('brands')->where('status', 1)->get();
    $configKey = $configKey ?? ('prod_' . $productinfo->id . ($selectedVariantId ? '_v' . $selectedVariantId : ''));
@endphp
<tr class="productItem text-center" data-config-key="{{ $configKey }}">
    <input type="hidden" name="itemID[]" class="itemID" value="{{ $productinfo->id }}">
    <input type="hidden" class="availableQuantity" value="{{ $productinfo->available_quantity }}">
    <input type="hidden" name="itemConfigKey[]" class="itemConfigKey" value="{{ $configKey }}">
    <input type="hidden" name="itemAttributesJson[]" class="itemAttributesJson" value="{{ isset($selectedAttributesJson) ? (is_array($selectedAttributesJson) ? json_encode($selectedAttributesJson) : $selectedAttributesJson) : '' }}">
    <input type="hidden" name="itemAttributesSummary[]" class="itemAttributesSummary" value="{{ $selectedAttributesSummary ?? '' }}">

    <td>
        <img class="pimgst" src="{{ asset($productinfo->image_path ?: 'assets/adminPanel/images/dummy.png') }}" alt="{{$productinfo->name}}">
    </td>
    <td class="text-start">        
        <div class="fw-bold">{{ $productinfo->name }}</div>
        @if(!empty($selectedAttributes) && is_array($selectedAttributes))
            <div class="selected-attrs mt-1 d-flex flex-wrap gap-1">
                @php
                    $displayKeys = [
                        'pack_size' => 'Pack',
                        'size' => 'Size',
                        'lid_name' => 'Lid',
                        'color' => 'Color',
                        'option' => 'Option'
                    ];
                @endphp
                @foreach($displayKeys as $k => $label)
                    @if(!empty($selectedAttributes[$k]))
                        <span class="badge border" style="font-size: 11px; {{ $k === 'lid_name' ? 'color: #1E7773; background-color: #e6f4f3; border-color: #a3d9d6 !important;' : 'background-color: #f8f9fa; color: #212529;' }}">
                            <strong>{{ $label }}:</strong> {{ $selectedAttributes[$k] }}
                        </span>
                    @endif
                @endforeach
            </div>
        @elseif(!empty($selectedAttributesSummary))
            <div class="selected-attrs mt-1">
                <span class="badge bg-light text-dark border" style="font-size: 11px;">
                    {{ $selectedAttributesSummary }}
                </span>
            </div>
        @endif
    </td>
    <td>
        <select class="form-select form-select-sm itemBrand" name="itemBrand[]">
            @foreach($brandList as $blRow)
                @php
                    $bid = isset($blRow->brand) ? $blRow->brand->id : ($blRow->id ?? null);
                    $bname = isset($blRow->brand) ? $blRow->brand->name : ($blRow->name ?? '');
                    $isSelected = ($selectedBrandId ?? $productinfo->brand_id) == $bid;
                @endphp
                <option value="{{ $bid }}" {{ $isSelected ? 'selected' : '' }}>
                    {{ $bname }}
                </option>
            @endforeach
        </select>
    </td>

    <td>
        <select class="form-select form-select-sm itemSellVariant" name="itemSellVariant[]" onchange="itemVariantChange(this)">
            <option value="custom" {{ ($selectedVariantId ?? null) === 'custom' ? 'selected' : '' }}>Custom</option>
            @foreach($productinfo->productVariants as $productVariant)
                <option 
                    value="{{ $productVariant->id }}" 
                    itemSellVariantPrice="{{ $productVariant->price }}"
                    {{ ($selectedVariantId ?? null) == $productVariant->id ? 'selected' : '' }}>
                    {{ $productVariant->variant->pack_size ?? $productVariant->variant_id }}                    
                </option>
            @endforeach
        </select>        
    </td>

    <td>
        <input class="form-control form-control-sm mb-1 itemSellPrice" name="itemSellPrice[]" oninput="countTotal()" type="number" step="any" value="{{ isset($calculatedPrice) && $calculatedPrice > 0 ? $calculatedPrice : 0 }}">
         <small class="itemPPPrice"></small>
    </td>

    <td>
        <div class="d-flex justify-content-center align-items-center">
            <button type="button" class="btn plussub" onclick="itemQTYChange(this,'p')">+</button>

            <input class="form-control form-control-sm w-25 mx-2 itemQTY text-center" name="itemQTY[]" oninput="itemQtyCheckOnInput(this)" type="text" value="{{ $initialQty ?? 1 }}">

            <button type="button" class="btn plussub" onclick="itemQTYChange(this,'s')">-</button>
        </div>
    </td>

    <td>
        <strong class="totalPieces"></strong>
    </td>

    <td>
        <strong class="itemTotalPrice"></strong>
    </td>

    <td>
        <span onclick="removeItem(this)" style="cursor: pointer;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" class="feather feather-x text-primary">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </span>
    </td>

</tr>
