@extends('backEnd.layouts.master')

@section('title', 'Order Create')

@section('css')
    <style>
        .increment_btn,
        .remove_btn {
            margin-top: -17px;
            margin-bottom: 10px;
        }
    </style>
    <link href="{{ asset('backEnd') }}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backEnd') }}/assets/libs/summernote/summernote-lite.min.css" rel="stylesheet"
        type="text/css" />
@endsection

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        {{-- Incomplete order থেকে আসলে এখানে Cart Clear নাই রাখলাম --}}
                    </div>
                    <h4 class="page-title">Order Create (From Incomplete Order)</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row justify-content-center">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('admin.order.store') }}" method="POST" class="row pos_form"
                            data-parsley-validate="" enctype="multipart/form-data">
                            @csrf

                            {{-- AJAX এর জন্য Incomplete Order ID --}}
                            <!--<input type="hidden" id="incomplete_order_id" value="{{ $incompleteOrder->id }}">-->
                            
                            <input type="hidden" id="incomplete_order_id" name="incomplete_order_id" value="{{ $incompleteOrder->id }}">


                            {{-- ================= CART TABLE ================= --}}
                            <div class="col-sm-12">
                                <table class="table table-bordered table-responsive-sm">
                                    <thead>
                                        <tr></tr>
                                        <tr>
                                            <th style="width:10%">Image</th>
                                            <th style="width:20%">Name</th>
                                            <th style="width:12%">Quantity</th>
                                            <th style="width:12%">Size, Color</th>
                                        </tr>
                                    </thead>

                                    <tbody id="cartTable">
                                        @forelse ($cartinfo as $key => $value)
                                            <tr data-rowid="{{ $value->rowId }}">
                                                {{-- Image --}}
                                                <td>
                                                    @if (!empty($value->image))
                                                        <img height="60" src="{{ public_asset($value->image) }}"
                                                            alt="{{ $value->name ?? 'Product' }}">
                                                    @else
                                                        <span class="text-muted">No Image</span>
                                                    @endif
                                                </td>

                                                {{-- Name --}}
                                                <td>{{ $value->name }}</td>

                                                {{-- Qty with + / - --}}
                                                <td>
                                                    <div class="qty-cart vcart-qty">
                                                        <div class="quantity d-flex align-items-center">
                                                            <button type="button" class="btn btn-sm btn-light qty-minus">
                                                                -
                                                            </button>

                                                            <input type="text"
                                                                class="form-control text-center mx-1 qty-input"
                                                                style="width: 60px;" value="{{ $value->qty }}"
                                                                min="1" />

                                                            <button type="button" class="btn btn-sm btn-light qty-plus">
                                                                +
                                                            </button>
                                                        </div>
                                                    </div>
                                                </td>

                                                {{-- Size & Color --}}
                                                <td>
                                                    <span>Size : {{ $value->product_size ?? 'N/A' }}</span><br>

                                                    @if (!empty($value->product_color))
                                                        <span>Color : {{ $value->product_color }}</span>
                                                    @elseif (!empty($value->image_color))
                                                        <span>
                                                            Frame Color :
                                                            <img class="object-fit-cover"
                                                                src="{{ public_asset($value->image_color) }}"
                                                                style="width: 35px; height: 35px; margin: 5px;">
                                                        </span>
                                                    @else
                                                        <span>No Color</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">
                                                    No products found for this incomplete order.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- ================= LEFT SIDE: CUSTOMER INFO ================= --}}
                            <div class="col-sm-6">
                                <div class="row">
                                    {{-- Name --}}
                                    <div class="col-sm-12">
                                        <div class="form-group mb-2">
                                            <input type="text" id="name"
                                                class="form-control @error('name') is-invalid @enderror"
                                                placeholder="Customer Name" name="name"
                                                value="{{ old('name', $incompleteOrder->name ?? '') }}" required />
                                            @error('name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Phone --}}
                                    <div class="col-sm-12">
                                        <div class="form-group mb-2">
                                            <input type="number" id="phone"
                                                class="form-control @error('phone') is-invalid @enderror"
                                                placeholder="Customer Number" name="phone"
                                                value="{{ old('phone', $incompleteOrder->phone ?? '') }}" required />
                                            @error('phone')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Address --}}
                                    <div class="col-sm-12">
                                        <div class="form-group mb-3">
                                            <input type="text" placeholder="Address" id="address"
                                                class="form-control @error('address') is-invalid @enderror" name="address"
                                                value="{{ old('address', $incompleteOrder->address ?? '') }}" required />
                                            @error('address')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- District --}}
                                    <div class="col-sm-12">
                                        <div class="form-group mb-3">
                                            <select id="district"
                                                class="form-control @error('district') is-invalid @enderror"
                                                name="district">
                                                @foreach ($district as $key => $d)
                                                    <option value="{{ $d->id }}"
                                                        @if (old('district', $incompleteOrder->district_id ?? null) == $d->id) selected @endif>
                                                        {{ $d->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('district')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Delivery Area / Shipping Charge --}}
                                    <div class="col-sm-12">
                                        <div class="form-group mb-3">
                                            <label for="area">Select Delivery Area *</label>
                                            <select id="area" style="font-weight: 500; color: #595C5F; font-size: 14px"
                                                class="form-control @error('area') is-invalid @enderror" name="area"
                                                required>
                                                @foreach ($shippingcharge as $key => $s)
                                                    <option style="font-weight: 500; color: #595C5F; font-size: 14px"
                                                        value="{{ $s->id }}"
                                                        @if (old('area', $incompleteOrder->shipping_charge_id ?? null) == $s->id) selected @endif>
                                                        {{ $s->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('area')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>

                            {{-- ================= RIGHT SIDE: TOTALS ================= --}}
                            <div class="col-sm-6">
                                <table class="table table-bordered">
                                    <tbody id="cart_details">
                                        @php
                                            $subtotal = $subtotal ?? 0;
                                            $shipping = $shipping ?? 0; // ShippingCharge::amount
                                            $total_discount = $total_discount ?? 0;
                                            $grandTotal = $subtotal + $shipping - $total_discount;
                                        @endphp
                                        <tr>
                                            <td>Sub Total</td>
                                            <td>{{ $subtotal }}</td>
                                        </tr>
                                        <tr>
                                            <td>Shipping Fee</td>
                                            <td>{{ $shipping }}</td>
                                        </tr>
                                        <tr>
                                            <td>Discount</td>
                                            <td>{{ $total_discount }}</td>
                                        </tr>
                                        <tr>
                                            <td>Total</td>
                                            <td>{{ $grandTotal }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- Submit --}}
                            <div class="col-sm-12 mt-2">
                                <input type="submit" class="btn btn-success" value="Order Submit" />
                            </div>

                        </form>
                    </div>
                    <!-- end card-body-->
                </div>
                <!-- end card-->
            </div>
            <!-- end col-->
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('backEnd/') }}/assets/libs/parsleyjs/parsley.min.js"></script>
    <script src="{{ asset('backEnd/') }}/assets/js/pages/form-validation.init.js"></script>
    <script src="{{ asset('backEnd/') }}/assets/libs/select2/js/select2.min.js"></script>
    <script src="{{ asset('backEnd/') }}/assets/js/pages/form-advanced.init.js"></script>
    <script src="{{ asset('backEnd/') }}/assets/libs/summernote/summernote-lite.min.js"></script>

    <script>
        $(".summernote").summernote({
            placeholder: "Enter Your Text Here",
        });

        $(document).ready(function() {
            $(".select2").select2();
        });

        // CSRF header for AJAX (layout এ meta থাকুক আর নাই থাকুক – safe)
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        // Qty + btn
        $(document).on('click', '.qty-plus', function() {
            let $row = $(this).closest('tr');
            let rowId = $row.data('rowid');
            let $input = $row.find('.qty-input');
            let current = parseInt($input.val() || 0);

            if (isNaN(current)) current = 0;
            let newQty = current + 1;

            updateQtyAjax($row, rowId, newQty);
        });

        // Qty - btn
        $(document).on('click', '.qty-minus', function() {
            let $row = $(this).closest('tr');
            let rowId = $row.data('rowid');
            let $input = $row.find('.qty-input');
            let current = parseInt($input.val() || 0);

            if (isNaN(current)) current = 1;
            if (current <= 1) return;

            let newQty = current - 1;

            updateQtyAjax($row, rowId, newQty);
        });

        function updateQtyAjax($row, rowId, newQty) {
            let orderId = $('#incomplete_order_id').val();

            if (!orderId) {
                console.error('Order ID missing');
                return;
            }

            $.ajax({
                url: "{{ route('incompleteorders.ajax_update_qty') }}",
                type: "POST",
                dataType: "json",
                data: {
                    order_id: orderId,
                    row_id: rowId,
                    qty: newQty
                },
                success: function(res) {
                    if (res.status === 'success') {
                        $row.find('.qty-input').val(newQty);

                        $('#cart_details').html(`
                        <tr>
                            <td>Sub Total</td>
                            <td>${res.subtotal}</td>
                        </tr>
                        <tr>
                            <td>Shipping Fee</td>
                            <td>${res.shipping}</td>
                        </tr>
                        <tr>
                            <td>Discount</td>
                            <td>${res.discount}</td>
                        </tr>
                        <tr>
                            <td>Total</td>
                            <td>${res.grand_total}</td>
                        </tr>
                    `);
                    } else {
                        console.error(res);
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });
        }

        // Shipping area change
        $('#area').on('change', function() {
            let shippingChargeId = $(this).val();
            let orderId = $('#incomplete_order_id').val();

            if (!orderId) {
                console.error('Order ID missing');
                return;
            }

            $.ajax({
                url: "{{ route('incompleteorders.ajax_update_shipping') }}",
                type: "POST",
                dataType: "json",
                data: {
                    order_id: orderId,
                    shipping_charge_id: shippingChargeId
                },
                success: function(res) {
                    if (res.status === 'success') {
                        $('#cart_details').html(`
                        <tr>
                            <td>Sub Total</td>
                            <td>${res.subtotal}</td>
                        </tr>
                        <tr>
                            <td>Shipping Fee</td>
                            <td>${res.shipping}</td>
                        </tr>
                        <tr>
                            <td>Discount</td>
                            <td>${res.discount}</td>
                        </tr>
                        <tr>
                            <td>Total</td>
                            <td>${res.grand_total}</td>
                        </tr>
                    `);
                    } else {
                        console.error(res);
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });
        });
    </script>
@endsection
