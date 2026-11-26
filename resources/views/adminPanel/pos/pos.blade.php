@extends('adminPanel.layout.layout')
@section('main_content')
    <div class="page-content">
        <input type="hidden" id="pageNo" value="0">
        <input type="hidden" id="submittype" value="1">
        <div class="row">
            <div class="col-sm-12 mt-2" style="padding: 0px;">
                <form action="{{route('pos.payment.store')}}" method="post" id="paymentshow">
                    @csrf
                    <div class="row p-1">
                        <div class="col-md-4">
                            <select name="sales_order_id" id="sales_order_id" class="form-control select2"
                                onchange="getSalesOrderInfo(this.value)">
                                <option value="">
                                    Select Sales Order Number
                                </option>
                                @foreach($salesOrderList as $sol)
                                    <option value="{{$sol->id}}">
                                        {{$sol->sales_order_number}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="rightpos">
                        <div class="row d-flex justify-content-center align-items-center posTopbar">
                            <div class="col-sm-4">
                                <input type="hidden" name="bank_id" id="set_bank_id">
                                <select name="customer_id" id="customerlist" class="form-control w-100 select2"
                                    onchange="getCustomerInfoHTML(this.value)">
                                    @foreach($posCustomerList as $customer)
                                        <option value="{{$customer->id}}" deliveryCharges="{{ $customer->delivery_charges }}">
                                            {{$customer->name}}
                                        </option>
                                    @endforeach

                                </select>
                            </div>
                            <div class="col-md-4 text-center">
                                <h3 class="text-white">NEW ORDER</h3>
                            </div>
                            <div class="col-sm-4 d-flex justify-content-end">
                                {{-- <span class="addCustomer" onclick="customeradd()">
                                    <i style="font-size: 18px;" class="lni lni-circle-plus"></i>
                                    &nbsp; Customer
                                </span> --}}
                            </div>
                        </div>
                        <div id="customerInfoHTML">
                            {{-- AJAX Rendered Customer Info --}}
                        </div>

                        <table class="table w-100" id="posSaleTable">
                            <thead>
                                <tr class="bg-light text-dark py-3">
                                    <th>IMG</th>
                                    <th>Product Name</th>
                                    <th>Brand</th>
                                    <th>PackSize/Custom</th>
                                    <th>Price</th>
                                    <th>QTY</th>
                                    <th>Total Pieces</th>
                                    <th>Total</th>
                                    <th>-</th>
                                </tr>
                            </thead>
                            <tbody id="orderList">

                            </tbody>
                        </table>
                        <input type="hidden" name="total_payable" id="total_payable" class="duepayinput form-control">

                        <div>
                            <div class="row justify-content-end align-items-center mb-2">
                                <div class="col-2">
                                    <span>Subtotal Total</span>
                                </div>
                                <div class="col-2">
                                    <strong id="subTotal">00</strong>
                                    <input type="hidden" name="hiddenTotalCost" id="hiddenTotalCost">
                                </div>
                            </div>


                            <div class="row justify-content-end align-items-center">
                                <div class="col-2">
                                    <select name="discount_type" class="form-select form-select-sm" id="distypeset"
                                        onchange="countTotal()">
                                        <option value="1">Percentage (%)</option>
                                        <option value="0">Fixed</option>
                                    </select>
                                </div>

                                <div class="col-2">
                                    <input type="number" id="discountInput" oninput="countTotal()" class="form-control">

                                    <input type="hidden" name="hiddenDiscountAmount" id="hiddenDiscountAmount">

                                </div>
                            </div>

                            <div class="row justify-content-end align-items-center mt-2">
                                <div class="col-2">
                                    <select class="form-select form-select-sm" onchange="invoiceAreaChange(this)">
                                        <option value="0">Select Area</option>
                                        @foreach ($areaList as $area)
                                            <option value="{{ $area->shipping_rate }}">
                                                {{ $area->area_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-2">
                                    <input type="number" step="any" name="shippingCost" class="form-control form-control-sm"
                                        id="shippingCost" value="0" oninput="countTotal()">
                                </div>
                            </div>

                            {{-- <div class="row justify-content-end align-items-center mt-2">
                                <div class="col-2">
                                    <label for="additionalCharges" class="fw-bold">Additional Charges</label>
                                </div>
                                <div class="col-2">
                                    <input type="number" name="additionalCharges" min="0" value="0" id="additionalCharges"
                                        oninput="countTotal()" class="form-control form-control-sm"
                                        placeholder="Additional Charges">
                                </div>
                            </div> --}}

                            <div class="row justify-content-end align-items-center mt-2">
                                <div class="col-2">
                                    <b>Payable Amount</b>
                                </div>
                                <div class="col-2">
                                    <strong id="totaPayable" class="total_discount_txt">00</strong>
                                    <input type="hidden" name="hiddenTotalPayable" id="hiddenTotalPayable">
                                </div>
                            </div>

                            <div class="row justify-content-end align-items-center mt-3">
                                <div class="col-md-2">
                                    <select class="form-select form-select-sm" id="rider_id" name="rider_id">
                                        <option value="" selected>Choose a Rider</option>
                                        @foreach ($riders as $rider)
                                            <option value="{{ $rider->id }}">{{ $rider->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select class="form-select form-select-sm" id="paymentType" name="paymentType">
                                        <option value="0">Cash On Delivery</option>
                                        <option value="1">Online</option>
                                    </select>
                                </div>

                            </div>

                            <div class="row justify-content-end align-items-center mt-3">
                                <div class="col-2">
                                    <b>Payment Term</b>
                                </div>
                                <div class="col-2">
                                    <input type="date" class="form-control form-control-sm" name="paymentDate"
                                        id="paymentDate" value="{{ date('Y-m-d') }}">
                                </div>
                            </div>

                            <div class="row d-flex justify-content-center mt-4">
                                <div class="col-sm-3 d-flex justify-content-center">
                                    <button type="submit" onclick="submittype(2)" class="addCustomer">Submit </button>
                                </div>

                            </div>

                        </div>

                    </div>
                </form>
            </div>

            <div class="col-md-12 mb-3 mt-2 bg-secondary py-2 rounded">
                <h3 class="text-white ps-3">Add Product</h3>
                <div class="leftpos">
                    <input type="text" class="form-control" name="search" id="search"
                        placeholder="Search Product or Brand Name" oninput="searchProductByNameOrBrand(this)">
                    <div id="productsResults"></div>
                </div>
            </div>

        </div>


        {{-- customer create--}}

        <div class="modal fade" id="customeradd" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <form action="" id="customeaddSubmit">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Create Customer</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-sm-12" style="border-right:1px solid #dfdada">
                                    <div class="mb-2 row">
                                        <div class="col-sm-6">
                                            <label for="inputname" class="col-sm-12  pr-0 col-form-label">Name
                                                <stong class="text-danger">*</stong>
                                            </label>
                                            <div class="col-sm-12">
                                                <input type="text" id="inputname" class="form-control" name="name"
                                                    placeholder="Name" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="inputname" class="col-sm-12  pr-0 col-form-label">Phone
                                                <stong class="text-danger">*</stong>
                                            </label>
                                            <div class="col-sm-12">
                                                <input type="text" id="inputphone" class="form-control" name="phone"
                                                    placeholder="Phone" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="inputname" class="col-sm-12  pr-0 col-form-label">Email
                                            </label>
                                            <div class="col-sm-12">
                                                <input type="text" id="inputemail" class="form-control" name="email"
                                                    placeholder="email">
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <label for="customer_area_id" class="col-sm-12  pr-0 col-form-label">
                                                Area
                                            </label>
                                            <div class="col-sm-12">
                                                <select name="customer_area_id" id="customer_area_id" class="form-select">
                                                    @foreach ($areaList as $area)
                                                        <option value="{{ $area->id }}">
                                                            {{ $area->area_name }} - {{ $area->shipping_rate }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-sm-12">
                                            <label for="supplier_address" class="col-sm-12  pr-0 col-form-label">
                                                Address
                                            </label>
                                            <div class="col-sm-12">
                                                <textarea name="supplier_address" class="form-control" id="supplier_address"
                                                    cols="10" rows="3" placeholder="Address"></textarea>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end p-3">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </div>

                </div>
            </form>
        </div>

        {{-- customer create--}}

        {{-- payment--}}
        <div class="modal fade" id="paymentadd" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <form action="" id="store_pos_payment">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content modalpay">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Payment</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-sm-12" style="border-right:1px solid #dfdada">
                                    <div class="mb-2 row">
                                        <div class="col-6"><span>Bank Account</span></div>
                                        <div class="col-6 payitem">
                                            <select id="bank_id" class="form-select">
                                                @foreach($bankList as $bank)
                                                    <option value="{{$bank->id}}">{{$bank->bank_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-2 row">
                                        <div class="col-6"><span>Total Payable Amount</span></div>
                                        <div class="col-6 payitem"><span id="payableamoutdata">00</span></div>
                                    </div>
                                    <div class="mb-2 row">
                                        <div class="col-6"><span>Paid Amount</span></div>
                                        <div class="col-6 payitem">
                                            <input type="text" name="" id="totalmaymentamount" oninput="calculatedue(this)"
                                                class="duepayinput form-control">
                                            {{-- <input type="hidden" name="total_payable" id="total_payable"
                                                oninput="calculatedue(this)" class="duepayinput form-control">--}}
                                        </div>
                                    </div>
                                    <div class="mb-2 row duerow">
                                        <div class="col-6"><span>Due Amount</span></div>
                                        <div class="col-6 payitem"><span id="totaldueamount">00</span></div>
                                    </div>
                                </div>
                                <div id="productItemList" style="display: none">

                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end p-3">
                            <button type="submit" onclick="submittype(2)" class="btn btn-primary">Pay Now</button>
                        </div>
                    </div>

                </div>
            </form>
        </div>
        {{-- payment--}}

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
                            <i class="lni lni-cart me-1"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
@section('css_plugins')
    {{-- select2--}}
    <link rel="stylesheet"
        href="{{asset('assets/adminPanel/plugins')}}/cdn.jsdelivr.net/npm/select2%404.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="{{asset('assets/adminPanel/plugins')}}/cdn.jsdelivr.net/npm/select2-bootstrap-5-theme%401.3.0/dist/select2-bootstrap-5-theme.min.css" />
    {{-- select2--}}
    <link href="{{asset('assets/adminPanel')}}/plugins/datatable/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
    <style>
        .attr-pill {
            cursor: pointer;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            padding: 8px 14px;
            background-color: #fff;
            transition: all 0.2s ease-in-out;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            user-select: none;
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
            box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.2);
        }
        .attr-pill img {
            width: 24px;
            height: 24px;
            object-fit: cover;
            border-radius: 4px;
        }
        .selected-attrs .badge {
            font-weight: 500;
        }
    </style>
@endsection
@section('js_plugins')
    <script
        src="{{asset('assets/adminPanel/plugins')}}/cdn.jsdelivr.net/npm/select2%404.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{asset('assets/adminPanel')}}/plugins/select2/js/select2-custom.js"></script>
    {{--select 2--}}
    <script src="{{asset('assets/adminPanel')}}/plugins/datatable/js/jquery.dataTables.min.js"></script>
    <script src="{{asset('assets/adminPanel')}}/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
@endsection
@section('js')
    <script>
        $('#productList').on('scroll', function () {
            if ($('#productList').scrollTop() + $('#productList').innerHeight() >= $('#productList')[0].scrollHeight) {
                productList();
            }
        });

        productList();

        function productList() {
            var pageNo = +$('#pageNo').val();
            var currentPg = pageNo + 1;
            $('#pageNo').val(currentPg);
            $.ajax({
                url: "{{route('admin.pos.product.get')}}",
                type: "get",
                data: {
                    page: currentPg,
                },
                success: function (response) {
                    $('#productList').append(response)
                },
                error: function (xhr) { }
            });
        }


        var currentAttrData = null;
        var selectedModalState = {
            variant: null,
            size: null,
            lid: null,
            color: null,
            option: null,
            qty: 1
        };

        function productInfo(product_id) {
            // Check whether the product has attributes via API
            $.ajax({
                url: "{{ route('admin.pos.product.attributes') }}",
                type: "GET",
                data: { product_id: product_id },
                success: function (res) {
                    if (res && res.status === 'success') {
                        if (res.has_attributes) {
                            openAttributeModal(res);
                        } else {
                            addDirectItem(product_id);
                        }
                    } else {
                        addDirectItem(product_id);
                    }
                },
                error: function () {
                    addDirectItem(product_id);
                }
            });

            $('#search').val('');
            $('#productsResults').html('');
        }

        function addDirectItem(product_id) {
            var configKey = 'prod_' + product_id;
            var isstay = 0;
            var selectItem = null;

            $('.productItem').each(function () {
                var rowKey = $(this).find('.itemConfigKey').val();
                var rowId = $(this).find('.itemID').val();
                if (rowKey === configKey || (!rowKey && rowId == product_id)) {
                    isstay = 1;
                    selectItem = this;
                    return false;
                }
            });

            if (isstay && selectItem) {
                let currentQty = +$(selectItem).find('.itemQTY').val() || 1;
                $(selectItem).find('.itemQTY').val(currentQty + 1);
                countTotal();
            } else {
                $.ajax({
                    url: "{{ route('admin.pos.sell.item.get') }}",
                    type: "GET",
                    data: {
                        product_id: product_id,
                        config_key: configKey
                    },
                    success: function (response) {
                        if (response.error) {
                            Toastify({
                                text: response.error,
                                duration: 3000,
                                newWindow: true,
                                close: true,
                                gravity: "top",
                                position: "right",
                                backgroundColor: "linear-gradient(to right, #FF5F6D, #FFC371)",
                            }).showToast();
                        } else {
                            $('#orderList').append(response);
                            countTotal();
                        }
                    },
                    error: function (xhr) {
                        console.log(xhr);
                    }
                });
            }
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
            $('#posAttributeModal').modal('show');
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

            // Check if exact same configuration already exists in the cart
            var existingRow = null;
            $('.productItem').each(function () {
                var rowKey = $(this).find('.itemConfigKey').val();
                if (rowKey === configKey) {
                    existingRow = this;
                    return false;
                }
            });

            if (existingRow) {
                // Increment quantity of existing row
                let currentQty = +$(existingRow).find('.itemQTY').val() || 1;
                $(existingRow).find('.itemQTY').val(currentQty + qty);
                $('#posAttributeModal').modal('hide');
                countTotal();
            } else {
                // Add new row with configured attributes
                $.ajax({
                    url: "{{ route('admin.pos.sell.item.get') }}",
                    type: "GET",
                    data: {
                        product_id: productId,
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
                        $('#posAttributeModal').modal('hide');
                        $('#orderList').append(response);
                        countTotal();
                    },
                    error: function (xhr) {
                        console.log(xhr);
                        $('#posAttributeModal').modal('hide');
                    }
                });
            }
        }

        function removeItem(data) {
            $(data).closest('tr').remove();
            countTotal();
        }

        function discountcal() {
            let type = +$('#distypeset').val();
            let discountAmount = 0;
            let discountInput = parseFloat($('#discountInput').val());
            let subTotal = parseFloat($('#subTotal').html());
            if (discountInput) {
                if (type == 1) {
                    discountAmount = parseFloat(subTotal * discountInput) / 100;
                }
                if (type == 0) {
                    discountAmount = discountInput;
                }
            }
            $('#hiddenDiscountAmount').val(parseFloat(discountAmount));

            return discountAmount;
        }


        function plssub(data, type) {
            let sallqty = parseFloat($(data).parent().find('.sellqty').val());
            if (type == 'p') {
                var availableQty = $(data).closest('.product_item').find('.availableQuantity').val();
                // if (availableQty < sallqty + 1) {
                //     Toastify({
                //         text: 'Out of Stock',
                //         duration: 3000,
                //         newWindow: true,
                //         close: true,
                //         gravity: "top",
                //         position: "right",
                //         backgroundColor: "linear-gradient(to right, #FF5F6D, #FFC371)",
                //     }).showToast();
                //     return false;
                // }
                $(data).parent().find('.sellqty').val(sallqty + 1);
            }
            if (type == 's') {
                $(data).parent().find('.sellqty').val(sallqty - 1);
            }
            countTotal()
        }

        $('.select2').select2();


        function searchProduct(data) {
            let product_info = $(data).val();

            $.ajax({
                url: "{{route('admin.pos.product.src')}}",
                type: "get",
                data: {
                    product_info: product_info,
                },
                success: function (response) {
                    console.log(response)
                    $('#productList').html(response[1])

                    if (response[0] == 1) {
                        productInfo(response[2])
                    }
                    // countTotal();
                },
                error: function (xhr) { }
            });

        }

        function customeradd() {
            $('#customeradd').modal('show')

        }

        $('#customeaddSubmit').on('submit', function (event) {
            event.preventDefault();
            var name = $('#inputname').val();
            var phone = $('#inputphone').val();
            var email = $('#inputemail').val();
            var customer_area_id = $('#customer_area_id').val();
            var address = $('#supplier_address').val();

            $.ajax({
                url: "{{route('admin.pos.customer.add.in-pos')}}",
                type: "get",
                data: {
                    name: name,
                    phone: phone,
                    email: email,
                    customer_area_id: customer_area_id,
                    address: address,
                },
                success: function (response) {
                    $('#customeradd').modal('hide');
                    $('#customerlist').html(response)
                    alert('success')

                },
                error: function (xhr) { }
            });
        })


        $('#paymentshow').on('submit', function (event) {

            $type = $('#submittype').val();
            if ($type == 1) {
                event.preventDefault();
                $('#paymentadd').modal('show')
            }
            if ($type == 2) {
                var customer_id = $('#customerlist').val();
                if (customer_id == 1) {
                    let due = parseFloat($('#totaldueamount').html());
                    // if(due>0){
                    //     event.preventDefault();
                    //     alert('Due payment is not allow for walk-in customer')
                    // }
                }
            }
        })


        function calculatedue(data) {
            $payamount = parseFloat($(data).val());
            if (!$payamount) {
                $payamount = 0;
            }
            $payable = parseFloat($('#payableamoutdata').html());
            $totaldue = $payable - $payamount;
            $('#totaldueamount').html($totaldue);
            // $('#totalpayment').val($payamount);

        }

        $('#store_pos_payment').on('submit', function (event) {
            event.preventDefault();
            let bank_id = $('#bank_id').val();
            $('#set_bank_id').val(bank_id);
            $("#paymentshow").submit();
        })

        function submittype(data) {
            $('#submittype').val(data);
        }



        function searchProductByNameOrBrand(input) {
            let value = $(input).val();
            $.ajax({
                url: "{{ route('admin.search.product.by.name.or.brand') }}",
                type: "GET",
                data: {
                    searchTerm: value
                },
                success: function (response) {
                    displaySearchResults(response.searchResult);
                }
            });
        }

        function displaySearchResults(searchResult) {
            if (searchResult && searchResult.length > 0) {
                let resultHTML = '';
                searchResult.forEach(function (product) {
                    resultHTML += `<li class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" 
                                         style="cursor: pointer;" 
                                         onclick="productInfo(${product.id})">
                                         <span>${product.name}</span>
                                    </li>`;
                });

                $('#productsResults').html(`<ul class="list-group">${resultHTML}</ul>`);
            } else {
                $('#productsResults').html('<p class="text-danger mt-2">No products found</p>');
            }
        }

        ///New
        function itemQTYChange(data, type) {
            let currentItemQTY = +$(data).parent().find('.itemQTY').val();
            if (type == 'p') {
                var availableQty = $(data).closest('.productItem').find('.availableQuantity').val();
                var itemSellVariant = $(data).closest('.productItem').find('.itemSellVariant').val();
                if (itemSellVariant != 'custom') {
                    var itemSellVariantPackSize = +$(data).closest('.productItem').find('.itemSellVariant option:selected').text();
                    availableQty = Math.floor(availableQty / itemSellVariantPackSize);
                    console.log(currentItemQTY, "X", availableQty);
                }
                // if (currentItemQTY >= availableQty) {
                //     Toastify({
                //         text: 'Out of Stock',
                //         duration: 3000,
                //         newWindow: true,
                //         close: true,
                //         gravity: "top",
                //         position: "right",
                //         backgroundColor: "linear-gradient(to right, #FF5F6D, #FFC371)",
                //     }).showToast();
                //     return false;
                // }
                $(data).parent().find('.itemQTY').val(currentItemQTY + 1);
            }
            if (type == 's') {
                if (currentItemQTY > 1) {
                    $(data).parent().find('.itemQTY').val(currentItemQTY - 1);
                }
            }
            countTotal();
        }



        function itemQtyCheckOnInput(data) {
            var availableQty = +$(data).closest('.productItem').find('.availableQuantity').val();

            var itemSellVariant = $(data).closest('.productItem').find('.itemSellVariant').val();
            if (itemSellVariant != 'custom') {
                var itemSellVariantPackSize = +$(data).closest('.productItem').find('.itemSellVariant option:selected').text();
                availableQty = Math.floor(availableQty / itemSellVariantPackSize);
            }
            // if (availableQty <= data.value) {
            //     data.value = parseInt(availableQty);

            //     Toastify({
            //         text: 'Out of stock only ' + parseInt(availableQty) + ' items are left',
            //         duration: 3000,
            //         newWindow: true,
            //         close: true,
            //         gravity: "top",
            //         position: "right",
            //         backgroundColor: "linear-gradient(to right, #FF5F6D, #FFC371)",
            //     }).showToast();
            //     return false;
            // }

            countTotal();

        }

        function itemVariantChange(data) {
            let itemSellVariantPrice = +$(data).find('option:selected').attr('itemSellVariantPrice');
            $(data).closest('tr').find('.itemSellPrice').val(itemSellVariantPrice);
            $(data).closest('tr').find('.itemQTY').val(1);
            countTotal();
        }


        function invoiceAreaChange(data) {
            let shippingCost = +$(data).val() || 0;
            $('#shippingCost').val(shippingCost);
            countTotal();
        }

        function countTotal() {
            var subTotal = 0;

            $('.productItem').each(function (index) {

                let itemSellPrice = +$(this).find('.itemSellPrice').val();
                let itemQTY = +$(this).find('.itemQTY').val();

                let itemTotalPrice = parseFloat(itemSellPrice) * parseFloat(itemQTY);

                let itemSellVariant = $(this).find('.itemSellVariant option:selected').val();
                let totalPieces = itemQTY;

                let itemPPPrice = itemSellPrice;

                if (itemSellVariant != 'custom') {

                    // let itemSellVariantPrice = +$(this).find('.itemSellVariant :selected').attr('itemSellVariantPrice');
                    // $(this).find('.itemSellPrice').val(itemSellVariantPrice);

                    // itemSellPrice = itemSellVariantPrice;

                    let itemSellVariantPackSize = +$(this).find('.itemSellVariant option:selected').text();
                    itemPPPrice = itemSellPrice / itemSellVariantPackSize;
                    totalPieces = itemQTY * itemSellVariantPackSize;
                }

                $(this).find('.itemTotalPrice').html(priceFormat(itemTotalPrice));
                $(this).find('.itemPPPrice').html(priceFormat(itemPPPrice));
                $(this).find('.totalPieces').text(totalPieces);
                subTotal += itemTotalPrice;

            })

            $('#subTotal').html(subTotal);

            $('#hiddenTotalCost').val(subTotal);

            let discountAmount = parseFloat(discountcal());
            let totaPayable = parseFloat(subTotal) - parseFloat(discountAmount);
            let shippingCost = +$('#shippingCost').val() || 0;
            totaPayable += shippingCost;

            // let additionalCharges = $('#additionalCharges').val() || 0;
            // totaPayable = parseFloat(totaPayable) + parseFloat(additionalCharges);

            $('#totaPayable').html(totaPayable);
            $('#hiddenTotalPayable').val(totaPayable);
        }

        function priceFormat(val) {
            return parseFloat(val).toFixed(2);
        }

        function getSalesOrderInfo(sales_order_id) {
            if (!sales_order_id) {
                $('#posSaleTable thead').html(renderNormalSaleTableHead());
                $('#orderList').html('');
            } else {

                $.ajax({
                    url: "{{ route('admin.pos.getSalesOrderInfo') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        sales_order_id: sales_order_id
                    },
                    success: function (response) {
                        $('#posSaleTable thead').html(renderSaleOrderTableHead());
                        $('#orderList').html(response);
                        countTotal();
                    }
                });
            }
        }


        function getCustomerInfoHTML(customer_id) {
            $.ajax({
                url: "{{ route('admin.pos.getCustomerInfoHTML') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    customer_id: customer_id
                },
                success: function (response) {
                    $('#customerInfoHTML').html(response);
                    countTotal();
                }
            });
        }

        function renderSaleOrderTableHead() {
            let tr = '<tr class="bg-light text-dark py-3">';
            tr += '<th>IMG</th>';
            tr += '<th>Product Name</th>';
            tr += '<th>Brand</th>';
            tr += '<th>PackSize/Custom</th>';
            tr += '<th>Price</th>';
            tr += '<th>QTY</th>';
            tr += '<th>Order QTY</th>';
            tr += '<th>Delivered QTY</th>';
            tr += '<th>Total</th>';
            tr += '<th>-</th>';
            tr += '</tr>';
            return tr;
        }

        function renderNormalSaleTableHead() {
            let tr = '<tr class="bg-light text-dark py-3">';
            tr += '<th>IMG</th>';
            tr += '<th>Product Name</th>';
            tr += '<th>Brand</th>';
            tr += '<th>PackSize/Custom</th>';
            tr += '<th>Price</th>';
            tr += '<th>QTY</th>';
            tr += '<th>Total</th>';
            tr += '<th>-</th>';
            tr += '</tr>';
            return tr;
        }

    </script>

@endsection