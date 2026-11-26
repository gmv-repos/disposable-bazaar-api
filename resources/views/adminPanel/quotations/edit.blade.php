@extends('adminPanel.layout.layout')

@section('css_plugins')
    <style>
        .attr-pill {
            cursor: pointer;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            padding: 8px 14px;
            background-color: #fff;
            transition: all 0.2s ease-in-out;
            user-select: none;
            display: inline-flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
            min-width: 90px;
        }
        .attr-pill:hover {
            border-color: #0d6efd;
            background-color: #f8f9fa;
        }
        .attr-pill.active {
            border-color: #0d6efd;
            background-color: #e7f1ff;
            color: #0d6efd;
            font-weight: 600;
            box-shadow: 0 0 0 1px #0d6efd;
        }
        .attr-pill img {
            width: 28px;
            height: 28px;
            object-fit: cover;
            border-radius: 4px;
        }
        .attr-pill.lid-pill, .attr-pill.size-pill, .attr-pill.color-pill, .attr-pill.option-pill {
            flex-direction: row;
            align-items: center;
            gap: 6px;
            min-width: auto;
        }
        .bg-teal-subtle {
            background-color: #e6f4f3 !important;
        }
        .text-teal {
            color: #1E7773 !important;
        }
    </style>
@endsection

@section('main_content')
    <div class="page-content">

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Quotation</h4>
            </div>
            <div class="card-body p-4">
                <div class="form-body mt-4">
                    <form action="{{ route('quotations.update', $quotation->id) }}" method="POST" id="quotationForm">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="quotation_date" class="form-label">Quotation Date</label>
                                <input type="date" name="quotation_date" id="quotation_date" class="form-control"
                                    value="{{ date('Y-m-d', strtotime($quotation->quotation_date)) }}" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="customer_name" class="form-label">Customer Name</label>
                                <input type="text" name="customer_name" id="customer_name" class="form-control"
                                    value="{{ $quotation->customer_name }}" required>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="company_name" class="form-label">Company Name</label>
                                <input type="text" name="company_name" id="company_name" class="form-control"
                                    value="{{ $quotation->company_name }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="valid_until" class="form-label">Valid Until</label>
                                <input type="date" name="valid_until" id="valid_until" class="form-control"
                                    value="{{ date('Y-m-d', strtotime($quotation->valid_until)) }}" required>
                            </div>

                            <div class="col-md-12 mb-3 mt-5 bg-secondary py-2 rounded">
                                <input type="text" class="form-control" name="search" id="search"
                                    placeholder="Search Product or Brand Name" onkeydown="searchProductByNameOrBrand(this)">
                                <div id="productsResults"></div>
                            </div>

                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table w-100" id="QuotationItemsTable">
                                        <thead>
                                            <tr class="bg-light text-dark rounded">
                                                <th>Img</th>
                                                <th>Product</th>
                                                <th>Brand</th>
                                                <th>Variants</th>
                                                <th>Price Per Piece</th>
                                                <th>QTY</th>
                                                <th>Total</th>
                                                <th>-</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($quotation->quotationItems as $qItem)
                                                @php
                                                    $configKey = $qItem->selected_attributes['config_key'] ?? ('prod_' . $qItem->product_id . '_v' . ($qItem->product_variant_id ?? 'custom'));
                                                    $itemAttrJson = !empty($qItem->selected_attributes) ? (is_string($qItem->selected_attributes) ? $qItem->selected_attributes : json_encode($qItem->selected_attributes)) : '';
                                                @endphp
                                                <tr class="bg-light text-dark rounded quotationItemRow" productID="{{ $qItem->product_id }}" data-config-key="{{ $configKey }}">
                                                    <input type="hidden" name="hiddenProductIDs[]"
                                                        value="{{ $qItem->product_id }}">
                                                    <input type="hidden" name="hiddenProductPrices[]"
                                                        value="{{ $qItem->price }}">
                                                    <input type="hidden" name="hiddenProductQTYs[]"
                                                        value="{{ $qItem->quantity }}">
                                                    <input type="hidden" name="hiddenProductDiscounts[]"
                                                        value="{{ $qItem->discount }}">
                                                    <input type="hidden" name="product_variant_ids[]"
                                                        value="{{ $qItem->product_variant_id }}">
                                                    <input type="hidden" name="brand_ids[]"
                                                        value="{{ $qItem->brand_id }}">
                                                    <input type="hidden" name="itemConfigKey[]" class="itemConfigKey"
                                                        value="{{ $configKey }}">
                                                    <input type="hidden" name="itemAttributesJson[]" class="itemAttributesJson"
                                                        value="{{ $itemAttrJson }}">
                                                    <td>
                                                        <img src="{{ asset($qItem->product->image_path ?: ($qItem->product->image ?: 'assets/adminPanel/images/dummy.png')) }}" alt="Product Image"
                                                            class="img-fluid" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                                    </td>
                                                    <td>
                                                        <div class="fw-bold">{{ $qItem->product->name }}</div>
                                                        @if (!empty($qItem->selected_attributes) && is_array($qItem->selected_attributes))
                                                            <div class="selected-attrs mt-1 d-flex flex-wrap gap-1">
                                                                @if(!empty($qItem->selected_attributes['pack_size']))
                                                                    <span class="badge" style="font-size: 11px; background-color: #f8f9fa; color: #212529; border: 1px solid #dee2e6;">
                                                                        <strong>Pack:</strong> {{ $qItem->selected_attributes['pack_size'] }}
                                                                    </span>
                                                                @endif
                                                                @if(!empty($qItem->selected_attributes['size']))
                                                                    <span class="badge" style="font-size: 11px; background-color: #f8f9fa; color: #212529; border: 1px solid #dee2e6;">
                                                                        <strong>Size:</strong> {{ $qItem->selected_attributes['size'] }}
                                                                    </span>
                                                                @endif
                                                                @if(!empty($qItem->selected_attributes['lid_name']))
                                                                    <span class="badge" style="font-size: 11px; color: #1E7773; background-color: #e6f4f3; border: 1px solid #a3d9d6 !important;">
                                                                        <strong>Lid:</strong> {{ $qItem->selected_attributes['lid_name'] }}
                                                                    </span>
                                                                @endif
                                                                @if(!empty($qItem->selected_attributes['color']))
                                                                    <span class="badge" style="font-size: 11px; background-color: #f8f9fa; color: #212529; border: 1px solid #dee2e6;">
                                                                        <strong>Color:</strong> {{ $qItem->selected_attributes['color'] }}
                                                                    </span>
                                                                @endif
                                                                @if(!empty($qItem->selected_attributes['option']))
                                                                    <span class="badge" style="font-size: 11px; background-color: #f8f9fa; color: #212529; border: 1px solid #dee2e6;">
                                                                        <strong>Option:</strong> {{ $qItem->selected_attributes['option'] }}
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <select class="form-select form-select-sm w-100"
                                                            name="brandSelect[]" onchange="updateBrandId(this)">
                                                            @foreach ($brands as $brand)
                                                                <option value="{{ $brand->id }}"
                                                                    {{ $qItem->brand_id == $brand->id ? 'selected' : '' }}>
                                                                    {{ $brand->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <select class="form-select form-select-sm w-100 variantSelect"
                                                            name="variantSelect[]" onchange="onVariantChange(this)">
                                                            <option value="" data-price="0">Custom</option>

                                                            @php
                                                                $variants = \App\Models\ProductVariant::with('variant')
                                                                    ->where('product_id', $qItem->product_id)
                                                                    ->get();
                                                            @endphp

                                                            @foreach ($variants as $pv)
                                                                <option value="{{ $pv->id }}"
                                                                    data-price="{{ $pv->price }}"
                                                                    {{ $qItem->product_variant_id == $pv->id ? 'selected' : '' }}>
                                                                    {{ $pv->variant?->pack_size ?? 'N/A' }}
                                                                </option>
                                                            @endforeach

                                                            <option value="0" data-price="0">No Variant</option>
                                                        </select>

                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control w-50 itemPrice"
                                                            name="itemPrice" value="{{ $qItem->price }}" step="any"
                                                            min="1" oninput="calculateTotal()">
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control w-50 itemQtyInput"
                                                            value="{{ $qItem->quantity }}" min="1"
                                                            oninput="calculateTotal()">
                                                    </td>

                                                    <td class="itemTotalPrice">{{ $qItem->total }}</td>
                                                    <td>
                                                        <i class="lni lni-trash" style="cursor: pointer;"
                                                            onclick="removeItem(this)"></i>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row justify-content-end">
                            <div class="col-md-4">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div>Grand Total</div>
                                    <div id="grandTotal">{{ $quotation->total }}</div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">

                                    <div class="">
                                        <select name="discountType" class="form-select form-select-sm" id="discountType"
                                            onchange="calculateTotal()">
                                            <option value="0">Fixed</option>
                                            <option value="1">Percentage (%)</option>
                                        </select>
                                    </div>

                                    <div class="">
                                        <input type="number" id="discountInput" name="discountInput"
                                            oninput="calculateTotal()" class="form-control" step="0.01"
                                            value="{{ $quotation->discount }}">
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <b>TAX</b>
                                    <input type="number" name="taxAmount" id="taxAmount"
                                        class="form-control form-control-sm w-50" value="{{ $quotation->tax }}"
                                        oninput="calculateTotal()" />
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div>Payable Amount</div>
                                    <div id="payableAmount"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 mt-3">
                            <hr />
                            <textarea name="note" id="note" class="form-control" rows="3" placeholder="Note"></textarea>
                        </div>

                        <div class="col-md-12 mt-3 text-center">
                            <button type="submit" class="btn btn-primary w-50">
                                Update Quotation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Product Attributes Selection Modal --}}
        <div class="modal fade" id="posAttributeModal" tabindex="-1" aria-labelledby="posAttributeModalLabel" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content shadow-lg border-0">
                    <div class="modal-header bg-light py-3">
                        <div class="d-flex align-items-center gap-3">
                            <img id="attrModalProductImg" src="" alt="Product" class="rounded border" style="width: 58px; height: 58px; object-fit: cover;">
                            <div>
                                <h5 class="modal-title mb-1 fw-bold text-dark" id="attrModalProductName">Select Product Attributes</h5>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="badge bg-primary-subtle text-primary border" id="attrModalProductBrand"></span>
                                    <span class="badge bg-success-subtle text-success border" id="attrModalStockStatus">In Stock</span>
                                    <span class="badge bg-light text-secondary border" id="attrModalProductCode" style="display: none;"></span>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                        <input type="hidden" id="attrModalProductId">

                        <!-- 1. Variants / Pack Size Group -->
                        <div class="attr-group mb-4" id="attrGroupVariants" style="display: none;">
                            <label class="form-label fw-bold text-uppercase text-secondary small mb-2 d-flex justify-content-between align-items-center">
                                <span><i class="lni lni-layers me-1 text-primary"></i> Pack Size <span class="text-danger">*</span></span>
                                <span class="text-muted fw-normal" id="selectedVariantInfo"></span>
                            </label>
                            <div class="d-flex flex-wrap gap-2" id="attrVariantsList"></div>
                        </div>

                        <!-- 2. Variant Size Group -->
                        <div class="attr-group mb-4" id="attrGroupSizes" style="display: none;">
                            <label class="form-label fw-bold text-uppercase text-secondary small mb-2">
                                <span><i class="lni lni-ruler me-1 text-primary"></i> Size</span>
                            </label>
                            <div class="d-flex flex-wrap gap-2" id="attrSizesList"></div>
                        </div>

                        <!-- 3. Lids Option Group -->
                        <div class="attr-group mb-4" id="attrGroupLids" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold text-uppercase text-secondary small mb-0">
                                    <span class="badge py-1 px-3 text-white" style="background-color: #1E7773; font-size: 13px; border-radius: 4px;">Lids</span>
                                </label>
                                <span class="badge border px-2 py-1" id="selectedLidInfo" style="color: #1E7773; background-color: #e6f4f3; border-color: #a3d9d6 !important; font-size: 12px;"></span>
                            </div>
                            <div class="d-flex flex-wrap gap-2" id="attrLidsList"></div>
                            <div id="lidPiecesNote" class="mt-2 text-muted small" style="display: none;">
                                <i class="lni lni-information me-1 text-info"></i> <span id="lidPiecesText" class="fw-bold text-dark"></span>
                            </div>
                        </div>

                        <!-- 4. Color Group -->
                        <div class="attr-group mb-4" id="attrGroupColor" style="display: none;">
                            <label class="form-label fw-bold text-uppercase text-secondary small mb-2">
                                <span><i class="lni lni-paint-roller me-1 text-primary"></i> Color</span>
                            </label>
                            <div class="d-flex flex-wrap gap-2" id="attrColorList"></div>
                        </div>

                        <!-- 5. Options Group -->
                        <div class="attr-group mb-4" id="attrGroupCustomOptions" style="display: none;">
                            <label class="form-label fw-bold text-uppercase text-secondary small mb-2">
                                <span><i class="lni lni-cog me-1 text-primary"></i> Options</span>
                            </label>
                            <div class="d-flex flex-wrap gap-2" id="attrCustomOptionsList"></div>
                        </div>

                        <!-- Quantity & Price Preview Section -->
                        <div class="row align-items-center bg-light p-3 rounded mt-3 border">
                            <div class="col-sm-5">
                                <label class="form-label fw-bold small text-secondary text-uppercase mb-1">Quantity</label>
                                <div class="d-flex align-items-center" style="max-width: 160px;">
                                    <button type="button" class="btn btn-outline-secondary px-3" onclick="attrModalQtyChange(-1)">-</button>
                                    <input type="number" id="attrModalQty" class="form-control text-center mx-1 fw-bold" value="1" min="1" oninput="calculateModalPrice()">
                                    <button type="button" class="btn btn-outline-secondary px-3" onclick="attrModalQtyChange(1)">+</button>
                                </div>
                            </div>
                            <div class="col-sm-7 text-end">
                                <div class="text-muted small">Per Piece: <span id="attrModalPerPiecePrice" class="fw-bold text-dark">Rs 0.00</span></div>
                                <div class="fs-4 fw-bold text-primary">Total: <span id="attrModalTotalPrice">Rs 0.00</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary px-4 fw-bold" id="attrModalConfirmBtn" onclick="confirmProductAttributes()">
                            <i class="lni lni-cart me-1"></i> Add to Quotation
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('js')
    <script>
        let currentAttrData = null;
        let selectedModalState = {
            variant: null,
            size: null,
            lid: null,
            color: null,
            option: null
        };

        function priceFormat(num) {
            return (parseFloat(num) || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function searchProductByNameOrBrand(input) {
            let value = $(input).val();
            $.ajax({
                url: "{{ route('admin.search.product.by.name.or.brand') }}",
                type: "GET",
                data: {
                    searchTerm: value
                },
                success: function(response) {
                    displaySearchResults(response.searchResult);
                }
            });
        }

        function displaySearchResults(searchResult) {
            if (searchResult && searchResult.length > 0) {
                let resultHTML = '';
                searchResult.forEach(function(product) {
                    resultHTML += `
                    <li class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" 
                        style="cursor: pointer;" 
                        onclick="addProductToQuotationList(${product.id})">
                        <span>${product.name}</span>
                        <span class="badge text-bg-primary">${product.brand ? product.brand.name : ''}</span>
                    </li>
                `;
                });
                $('#productsResults').html(`<ul class="list-group">${resultHTML}</ul>`);
            } else {
                $('#productsResults').html('<p class="text-danger mt-2">No products found</p>');
            }
        }

        function addProductToQuotationList(id) {
            $('#search').val('');
            $('#productsResults').html('');
            $.ajax({
                url: "{{ route('admin.pos.product.attributes') }}",
                type: "GET",
                data: { product_id: id },
                success: function(response) {
                    if (response && (response.status === 'success' || response.success) && response.has_attributes) {
                        openAttributeModal(response);
                    } else {
                        directAddToQuotation(id);
                    }
                },
                error: function() {
                    directAddToQuotation(id);
                }
            });
        }

        function directAddToQuotation(id) {
            $.ajax({
                url: "{{ route('quotations.addProductToQuotationList') }}",
                type: "GET",
                data: {
                    id: id
                },
                success: function(response) {
                    let newItem = response.productRow;
                    $('#QuotationItemsTable tbody').append(newItem);
                    calculateTotal();
                    $('#search').val('');
                    $('#productsResults').html('');
                }
            });
        }

        function openAttributeModal(data) {
            currentAttrData = data;
            selectedModalState = {
                variant: null,
                size: null,
                lid: null,
                color: null,
                option: null,
                qty: 1
            };

            $('#attrModalProductId').val(data.product.id);
            $('#attrModalProductName').text(data.product.name);
            $('#attrModalProductBrand').text('Brand: ' + (data.product.brand_name || 'Disposable Bazaar'));

            if (data.product.code) {
                $('#attrModalProductCode').text('Code: ' + data.product.code).show();
            } else {
                $('#attrModalProductCode').hide();
            }

            if (data.product.available_quantity > 0) {
                $('#attrModalStockStatus').text('In Stock (' + data.product.available_quantity + ')').removeClass('bg-danger-subtle text-danger').addClass('bg-success-subtle text-success');
            } else {
                $('#attrModalStockStatus').text('In Stock').removeClass('bg-danger-subtle text-danger').addClass('bg-success-subtle text-success');
            }

            $('#attrModalProductImg').attr('src', data.product.image);
            $('#attrModalQty').val(1);

            // 1. Pack Sizes / Variants
            if (data.variants && data.variants.length > 0) {
                $('#attrGroupVariants').show();
                let vHtml = '';
                data.variants.forEach(function (v, idx) {
                    let isFirst = idx === 0;
                    vHtml += `<div class="attr-pill variant-pill ${isFirst ? 'active' : ''}" 
                                   data-variant-id="${v.id}" 
                                   onclick="selectModalVariant(${v.id})">
                                <span class="fw-bold">${v.pack_size ? v.pack_size + ' Pcs' : v.name}</span>
                                <div class="d-flex align-items-center gap-1 mt-1">
                                    <span class="badge bg-secondary-subtle text-dark border">Rs ${priceFormat(v.price)}</span>
                                    <small class="text-muted" style="font-size: 11px;">(Rs ${priceFormat(v.price_per_piece)}/pc)</small>
                                </div>
                              </div>`;
                    if (isFirst) {
                        selectedModalState.variant = v;
                        $('#selectedVariantInfo').text((v.pack_size ? v.pack_size + ' Pcs' : v.name) + ' - Rs ' + priceFormat(v.price));
                    }
                });
                $('#attrVariantsList').html(vHtml);
            } else {
                $('#attrGroupVariants').hide();
                $('#attrVariantsList').html('');
                $('#selectedVariantInfo').text('');
            }

            // 2. Sizes (from selected variant or product)
            updateModalSizes();

            // 3. Lid Options
            if (data.lids && data.lids.length > 0) {
                $('#attrGroupLids').show();
                let lHtml = `<div class="attr-pill lid-pill active" data-lid-id="" onclick="selectModalLid(null, 'No Lid', 0)">
                                <span class="fw-bold">No Lid</span>
                                <span class="badge bg-light text-muted border ms-1">Rs 0.00</span>
                             </div>`;
                data.lids.forEach(function (lid) {
                    let imgTag = lid.image ? `<img src="${lid.image}" alt="${lid.name}" class="rounded me-1" style="width: 28px; height: 28px; object-fit: cover;">` : '';
                    let escapedName = lid.name.replace(/'/g, "\\'");
                    lHtml += `<div class="attr-pill lid-pill" 
                                   data-lid-id="${lid.id}" 
                                   onclick="selectModalLid(${lid.id}, '${escapedName}', ${lid.price})">
                                ${imgTag}
                                <span class="fw-bold">${lid.name}</span>
                                <span class="badge border ms-1" style="color: #1E7773; background-color: #e6f4f3; border-color: #a3d9d6 !important;">+Rs ${priceFormat(lid.price)}</span>
                              </div>`;
                });
                $('#attrLidsList').html(lHtml);
                selectedModalState.lid = { id: null, name: 'No Lid', price: 0 };
                $('#selectedLidInfo').text('No Lid');
                $('#lidPiecesNote').hide();
            } else {
                $('#attrGroupLids').hide();
                $('#attrLidsList').html('');
                $('#selectedLidInfo').text('');
                $('#lidPiecesNote').hide();
                selectedModalState.lid = null;
            }

            // 4. Color
            if (data.product.color) {
                $('#attrGroupColor').show();
                $('#attrColorList').html(`<div class="attr-pill color-pill active">
                                            <span>${data.product.color}</span>
                                          </div>`);
                selectedModalState.color = data.product.color;
            } else {
                $('#attrGroupColor').hide();
                $('#attrColorList').html('');
                selectedModalState.color = null;
            }

            // 5. Custom Options
            if (data.options && data.options.length > 0) {
                $('#attrGroupCustomOptions').show();
                let oHtml = '';
                data.options.forEach(function (opt, idx) {
                    let isFirst = idx === 0;
                    oHtml += `<div class="attr-pill option-pill ${isFirst ? 'active' : ''}" 
                                   data-option-id="${opt.id}" 
                                   onclick="selectModalOption(${opt.id}, '${(opt.option || opt.size || '').replace(/'/g, "\\'")}', ${opt.price})">
                                <span>${opt.size ? opt.size + ' - ' : ''}${opt.option || ''}</span>
                                ${opt.price > 0 ? `<span class="badge bg-light text-dark border ms-1">+Rs ${priceFormat(opt.price)}</span>` : ''}
                              </div>`;
                    if (isFirst) {
                        selectedModalState.option = opt;
                    }
                });
                $('#attrCustomOptionsList').html(oHtml);
            } else {
                $('#attrGroupCustomOptions').hide();
                $('#attrCustomOptionsList').html('');
                selectedModalState.option = null;
            }

            calculateModalPrice();
            try {
                $('#posAttributeModal').modal('show');
            } catch (e) {
                var modalEl = document.getElementById('posAttributeModal');
                if (window.bootstrap && bootstrap.Modal) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }
            }
        }

        function updateModalSizes() {
            let curVariant = selectedModalState.variant;
            let sizes = (curVariant && curVariant.sizes && curVariant.sizes.length > 0) ? curVariant.sizes : [];

            if (sizes.length > 0) {
                $('#attrGroupSizes').show();
                let sHtml = '';
                sizes.forEach(function (s, idx) {
                    let isFirst = idx === 0;
                    sHtml += `<div class="attr-pill size-pill ${isFirst ? 'active' : ''}" 
                                   data-size-id="${s.id}" 
                                   onclick="selectModalSize(${s.id}, '${(s.size || '').replace(/'/g, "\\'")}', '${(s.description || '').replace(/'/g, "\\'")}')">
                                <span>${s.size}</span>
                                ${s.description ? `<small class="text-muted">(${s.description})</small>` : ''}
                              </div>`;
                    if (isFirst) {
                        selectedModalState.size = s;
                    }
                });
                $('#attrSizesList').html(sHtml);
            } else if (currentAttrData && currentAttrData.product.size) {
                $('#attrGroupSizes').show();
                $('#attrSizesList').html(`<div class="attr-pill size-pill active">
                                            <span>${currentAttrData.product.size}</span>
                                          </div>`);
                selectedModalState.size = { id: null, size: currentAttrData.product.size };
            } else {
                $('#attrGroupSizes').hide();
                $('#attrSizesList').html('');
                selectedModalState.size = null;
            }
        }

        function selectModalVariant(variantId) {
            $('.variant-pill').removeClass('active');
            $(`.variant-pill[data-variant-id="${variantId}"]`).addClass('active');

            if (currentAttrData && currentAttrData.variants) {
                let v = currentAttrData.variants.find(i => i.id == variantId);
                if (v) {
                    selectedModalState.variant = v;
                    $('#selectedVariantInfo').text((v.pack_size ? v.pack_size + ' Pcs' : v.name) + ' - Rs ' + priceFormat(v.price));
                    updateModalSizes();
                    calculateModalPrice();
                }
            }
        }

        function selectModalSize(sizeId, sizeName, sizeDesc) {
            $('.size-pill').removeClass('active');
            $(`.size-pill[data-size-id="${sizeId}"]`).addClass('active');
            selectedModalState.size = { id: sizeId, size: sizeName, description: sizeDesc };
        }

        function selectModalLid(lidId, lidName, lidPrice) {
            $('.lid-pill').removeClass('active');
            if (lidId) {
                $(`.lid-pill[data-lid-id="${lidId}"]`).addClass('active');
                $('#selectedLidInfo').text(lidName + ' (+Rs ' + priceFormat(lidPrice) + '/pc)');
            } else {
                $('.lid-pill[data-lid-id=""]').addClass('active');
                $('#selectedLidInfo').text('No Lid');
            }
            selectedModalState.lid = { id: lidId, name: lidName, price: parseFloat(lidPrice) || 0 };
            calculateModalPrice();
        }

        function selectModalOption(optId, optName, optPrice) {
            $('.option-pill').removeClass('active');
            $(`.option-pill[data-option-id="${optId}"]`).addClass('active');
            selectedModalState.option = { id: optId, name: optName, price: parseFloat(optPrice) || 0 };
            calculateModalPrice();
        }

        function attrModalQtyChange(delta) {
            let current = parseInt($('#attrModalQty').val()) || 1;
            let next = current + delta;
            if (next < 1) next = 1;
            $('#attrModalQty').val(next);
            calculateModalPrice();
        }

        function calculateModalPrice() {
            let qty = parseInt($('#attrModalQty').val()) || 1;
            if (qty < 1) qty = 1;

            let baseVariantPrice = 0;
            let packSize = 1;
            let perPiecePrice = 0;

            if (selectedModalState.variant) {
                baseVariantPrice = parseFloat(selectedModalState.variant.price) || 0;
                packSize = parseFloat(selectedModalState.variant.pack_size) || 1;
                perPiecePrice = parseFloat(selectedModalState.variant.price_per_piece) || (packSize > 0 ? baseVariantPrice / packSize : baseVariantPrice);
            } else if (currentAttrData) {
                baseVariantPrice = parseFloat(currentAttrData.product.current_sale_price) || 0;
                perPiecePrice = baseVariantPrice;
            }

            let lidPricePerPiece = 0;
            if (selectedModalState.lid && selectedModalState.lid.price) {
                lidPricePerPiece = parseFloat(selectedModalState.lid.price) || 0;
            }

            // Sync Lid Pieces display
            if (selectedModalState.lid && selectedModalState.lid.id) {
                let totalLidPieces = packSize * qty;
                $('#lidPiecesText').text('Lids Pieces: ' + totalLidPieces);
                $('#lidPiecesNote').show();
            } else {
                $('#lidPiecesNote').hide();
            }

            let optionExtra = 0;
            if (selectedModalState.option && selectedModalState.option.price) {
                optionExtra = parseFloat(selectedModalState.option.price) || 0;
            }

            let totalPerPiece = perPiecePrice + lidPricePerPiece;
            let singleUnitTotal = (baseVariantPrice + (lidPricePerPiece * packSize)) + optionExtra;
            let grandTotal = singleUnitTotal * qty;

            $('#attrModalPerPiecePrice').text('Rs ' + priceFormat(totalPerPiece));
            $('#attrModalTotalPrice').text('Rs ' + priceFormat(grandTotal));
        }

        function confirmProductAttributes() {
            if (!currentAttrData) return;

            let productId = currentAttrData.product.id;
            let qty = parseInt($('#attrModalQty').val()) || 1;
            if (qty < 1) qty = 1;

            let variant = selectedModalState.variant;
            let variantId = variant ? variant.id : 'custom';
            let brandId = (variant && variant.brand_id) ? variant.brand_id : currentAttrData.product.brand_id;
            let packSize = variant ? (variant.pack_size || variant.name) : 1;

            let size = selectedModalState.size;
            let lid = selectedModalState.lid;
            let color = selectedModalState.color;
            let option = selectedModalState.option;

            // Build human-readable summary and config_key
            let summaryParts = [];
            let keyParts = ['P' + productId];

            if (variant) {
                let pText = variant.pack_size ? variant.pack_size + ' Pcs' : variant.name;
                summaryParts.push('Pack: ' + pText);
                keyParts.push('V' + variant.id);
            }

            if (size && size.size) {
                summaryParts.push('Size: ' + size.size);
                keyParts.push('S' + (size.id || size.size));
            }

            if (lid && lid.id) {
                summaryParts.push('Lid: ' + lid.name + (lid.price > 0 ? ' (+Rs ' + priceFormat(lid.price) + ')' : ''));
                keyParts.push('L' + lid.id);
            } else if (currentAttrData.lids && currentAttrData.lids.length > 0) {
                summaryParts.push('Lid: No Lid');
                keyParts.push('L0');
            }

            if (color) {
                summaryParts.push('Color: ' + color);
                keyParts.push('C' + color);
            }

            if (option) {
                summaryParts.push('Option: ' + (option.name || option.option));
                keyParts.push('O' + option.id);
            }

            let configKey = keyParts.join('_');

            // Price for the line item
            let baseVariantPrice = variant ? (parseFloat(variant.price) || 0) : (parseFloat(currentAttrData.product.current_sale_price) || 0);
            let lidExtra = (lid && lid.price) ? (parseFloat(lid.price) * (parseFloat(packSize) || 1)) : 0;
            let optionExtra = (option && option.price) ? parseFloat(option.price) : 0;
            let lineUnitPrice = baseVariantPrice + lidExtra + optionExtra;

            let attrData = {
                config_key: configKey,
                pack_size: variant ? (variant.pack_size ? variant.pack_size + ' Pcs' : variant.name) : null,
                variant_id: variant ? variant.id : null,
                size: size ? size.size : null,
                size_id: size ? size.id : null,
                lid_name: (lid && lid.id) ? lid.name : ((currentAttrData.lids && currentAttrData.lids.length > 0) ? 'No Lid' : null),
                lid_id: lid ? lid.id : null,
                lid_price: lid ? lid.price : 0,
                color: color || null,
                option: option ? (option.name || option.option) : null,
                option_id: option ? option.id : null,
                summary: summaryParts.join(' | ')
            };

            // Check if exact same configuration already exists in the quotation table
            var existingRow = null;
            $('#QuotationItemsTable tbody tr').each(function () {
                var rowKey = $(this).attr('data-config-key') || $(this).find('.itemConfigKey').val();
                if (rowKey === configKey) {
                    existingRow = this;
                    return false;
                }
            });

            if (existingRow) {
                let currentQty = parseFloat($(existingRow).find('.itemQtyInput').val()) || 1;
                $(existingRow).find('.itemQtyInput').val(currentQty + qty);
                try {
                    $('#posAttributeModal').modal('hide');
                } catch (e) {}
                try {
                    var modalEl = document.getElementById('posAttributeModal');
                    if (window.bootstrap && bootstrap.Modal) {
                        var mInst = bootstrap.Modal.getInstance(modalEl);
                        if (mInst) mInst.hide();
                    }
                } catch (e) {}
                calculateTotal();
                $('#search').val('');
                $('#productsResults').html('');
            } else {
                $.ajax({
                    url: "{{ route('quotations.addProductToQuotationList') }}",
                    type: "GET",
                    data: {
                        id: productId,
                        variant_id: variantId,
                        brand_id: brandId,
                        qty: qty,
                        price: lineUnitPrice,
                        config_key: configKey,
                        attributes_summary: summaryParts.join(' | '),
                        attributes_json: JSON.stringify(attrData),
                        attributes: attrData
                    },
                    success: function (response) {
                        try {
                    $('#posAttributeModal').modal('hide');
                } catch (e) {}
                try {
                    var modalEl = document.getElementById('posAttributeModal');
                    if (window.bootstrap && bootstrap.Modal) {
                        var mInst = bootstrap.Modal.getInstance(modalEl);
                        if (mInst) mInst.hide();
                    }
                } catch (e) {}
                        $('#QuotationItemsTable tbody').append(response.productRow);
                        calculateTotal();
                        $('#search').val('');
                        $('#productsResults').html('');
                    },
                    error: function (xhr) {
                        console.log(xhr);
                    }
                });
            }
        }

        function removeItem(item) {
            $(item).closest('tr').remove();
            calculateTotal();
        }

        function onVariantChange(selectElement) {
            let selectedOption = $(selectElement).find(':selected');
            let price = parseFloat(selectedOption.data('price')) || 0;
            let variantId = selectedOption.val();

            let row = $(selectElement).closest('tr');
            row.find('.itemPrice').val(price);
            row.find('.itemTotalPrice').text(parseFloat(price));
            row.find("input[name='product_variant_ids[]']").val(variantId);
            calculateTotal();
        }

        function updateBrandId(selectElement) {
            let brandId = $(selectElement).val();
            let row = $(selectElement).closest('tr');
            row.find("input[name='brand_ids[]']").val(brandId);
        }

        // Update brand selects to trigger hidden field update on load
        $(document).ready(function() {
            $('select[name="brandSelect[]"]').each(function() {
                updateBrandId(this);
            });
            calculateTotal();
        });

        function calculateTotal() {
            let grandTotal = 0;

            $('#QuotationItemsTable tbody tr').each(function() {
                let itemPrice = parseFloat($(this).find('.itemPrice').val()) || 0;
                let itemQuantity = parseFloat($(this).find('.itemQtyInput').val()) || 0;
                let itemDiscount = parseFloat($(this).find('.itemDiscountInput').val()) || 0;

                $(this).find("input[name='hiddenProductPrices[]']").val(itemPrice);
                $(this).find("input[name='hiddenProductQTYs[]']").val(itemQuantity);
                $(this).find("input[name='hiddenProductDiscounts[]']").val(itemDiscount);

                let itemTotal = (itemPrice * itemQuantity) - itemDiscount;
                $(this).find('.itemTotalPrice').text(itemTotal.toFixed(2));
                grandTotal += itemTotal;
            });

            $('#grandTotal').text(grandTotal.toFixed(2));

            let discountType = +$('#discountType').val();
            let discountInput = +$('#discountInput').val() || 0;
            let discountAmount = discountType === 1 ? (grandTotal * discountInput) / 100 : discountInput;

            let taxAmount = +$('#taxAmount').val() || 0;
            let payableAmount = grandTotal - discountAmount + taxAmount;

            $('#payableAmount').text(payableAmount.toFixed(2));
        }
    </script>
@endsection
