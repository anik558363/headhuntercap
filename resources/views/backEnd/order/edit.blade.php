@extends('backEnd.layouts.master')
@section('title', 'Order Edit')
@section('css')
    <style>
        .increment_btn,
        .remove_btn {
            margin-top: -17px;
            margin-bottom: 10px;
        }
    </style>
    <link href="{{ asset('public/backEnd') }}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('public/backEnd') }}/assets/libs/summernote/summernote-lite.min.css" rel="stylesheet"
        type="text/css" />

    @php
        $subtotal = Cart::instance('pos_shopping')->subtotal();
        $subtotal = str_replace(',', '', $subtotal);
        $subtotal = str_replace('.00', '', $subtotal);
        $shipping = Session::get('pos_shipping');
        $total_discount = Session::get('pos_discount') + Session::get('product_discount');
    @endphp
@endsection
@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <form method="post" action="{{ route('admin.order.cart_clear') }}" class="d-inline">
                            @csrf
                            <input type="hidden" name="oreder_id" value="{{ $order->id }}">
                            <button type="submit" class="btn btn-danger rounded-pill delete-confirm" title="Delete"><i
                                    class="fas fa-trash-alt"></i> Cart Clear</button>
                        </form>
                    </div>
                    <h4 class="page-title">Order Edit</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('admin.order.update') }}" method="POST" class="row pos_form"
                            data-parsley-validate="" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $order->id }}" name="order_id">
                            <div class="col-sm-12">
                                <div class="form-group mb-3">
                                    <label for="product_id" class="form-label">Products *</label>
                                    <select id="cart_add"
                                        class="form-control select2 @error('product_id') is-invalid @enderror"
                                        value="{{ old('product_id') }}">
                                        <option value="">Select..</option>
                                        @foreach ($products as $value)
                                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('product_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <!-- col end -->






                            <div class="col-sm-12">
                                <table class="table table-bordered table-responsive-sm">
                                    <thead>
                                        <tr>
                                        <tr>
                                            <th style="width:10%">Image</th>
                                            <!--<th style="width:15%">Custom Image</th>-->
                                            <th style="width:20%">Name</th>
                                            <th style="width:12%">Quantity</th>

                                            <th style="width:15%">Order Note</th>
                                            <th style="width:12%">Size, Color</th>
                                            <th style="width:15%">Action</th>
                                        </tr>
                                        </tr>
                                    </thead>
                                    <tbody id="cartTable">
                                        @php
                                            $product_discount = 0;
                                        @endphp
                                        @foreach ($cartinfo as $key => $value)
                                            <tr>
                                                <td><img height="60" src="{{ asset($value->options->image) }}"></td>



                                                <td>{{ $value->name }}</td>
                                                <td>
                                                    <div class="qty-cart vcart-qty">
                                                        <div class="quantity">
                                                            <button class="minus cart_decrement"
                                                                value="{{ $value->qty }}"
                                                                data-id="{{ $value->rowId }}">-</button>
                                                            <input type="text" value="{{ $value->qty }}" readonly />
                                                            <button class="plus cart_increment" value="{{ $value->qty }}"
                                                                data-id="{{ $value->rowId }}">+</button>
                                                        </div>
                                                    </div>
                                                </td>


                                                <td class="discount">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span>{{ $order->note }}</span>
                                                        <span class="copy-btn" data-text="{{ $order->note }}">

                                                        </span>
                                                    </div>

                                                </td>
                                                <td>
                                                    <span>Size : {{ $value->options->product_size }}</span>
                                                    <br>

                                                    @if ($value->options->product_color)
                                                        <span>Color : {{ $value->options->product_color }}</span>
                                                    @else
                                                    @endif
                                                </td>
                                                <td><button type="button" class="btn btn-danger btn-xs cart_remove"
                                                        data-id="{{ $value->rowId }}"><i class="fa fa-times"></i></button>
                                                </td>
                                            </tr>
                                            @php
                                                $product_discount += $value->options->product_discount * $value->qty;
                                                Session::put('product_discount', $product_discount);
                                            @endphp
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>



                            <!-- custome address -->

                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group mb-2">
                                            <input type="text" id="name"
                                                class="form-control @error('name') is-invalid @enderror"
                                                placeholder="Customer Name" name="name"
                                                value="{{ $shippinginfo->name }}" required>
                                            @error('name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-sm-12">
                                        <div class="form-group mb-2">
                                            <input type="number" id="phone"
                                                class="form-control @error('phone') is-invalid @enderror"
                                                placeholder="Customer Number" name="phone"
                                                value="{{ $shippinginfo->phone }}" required>
                                            @error('phone')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-sm-12">
                                        <div class="form-group mb-3">
                                            <input type="text" placeholder="Address" id="address"
                                                class="form-control @error('address') is-invalid @enderror" name="address"
                                                value="{{ $shippinginfo->address }}" required>
                                            @error('address')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-sm-12">
                                        <div class="form-group mb-3">
                                            <input type="number" placeholder="Add Discount" id="discount_input"
                                                class="form-control @error('discount') is-invalid @enderror"
                                                name="discount" value="{{ $order->discount }}">
                                            @error('discount')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-sm-12">
                                        <div class="form-group mb-3">

                                            <input type="number" placeholder="Add Shipping Charge" id="shipping_input"
                                                class="form-control @error('shipping_charge') is-invalid @enderror"
                                                name="shipping_charge" value="{{ $shipping }}">
                                            @error('shipping_charge')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>





                                  <div class="col-sm-12">
    <div class="form-group mb-3">
        <label class="form-label">Order Status</label>
        <select class="form-control select2 @error('status') is-invalid @enderror"
            name="status" required>

            <option value="">Select..</option>

            @foreach ($orderstatus as $value)
                <option value="{{ $value->id }}"
                    {{ old('status', $order->order_status) == $value->id ? 'selected' : '' }}>
                    {{ $value->name }}
                </option>
            @endforeach

        </select>

        @error('status')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

                                    {{-- MAIN ORDER NOTE FIELD --}}
                                    <div class="col-sm-12">
                                        <div class="form-group mb-3">
                                            <input type="text" placeholder="Order Note" id="order_note"
                                                class="form-control @error('order_note') is-invalid @enderror"
                                                name="order_note" value="{{ $order->note }}">
                                            @error('order_note')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>

                            {{-- Cart total side --}}
                            <div class="col-sm-6">
                                <table class="table table-bordered">
                                    <tbody id="cart_details">
                                        <tr>
                                            <td>Sub Total</td>
                                            <td id="subtotal_value">{{ $subtotal }}</td>
                                        </tr>
                                        <tr>
                                            <td>Discount</td>
                                            <td id="discount_value">{{ $order->discount }}</td>
                                        </tr>
                                        <tr>
                                            <td>Shipping Fee</td>
                                            <td id="shipping_value">{{ $shipping }}</td>
                                        </tr>
                                        <tr>
                                            <td>Total</td>
                                            <td id="total_value">{{ $subtotal + $shipping - $order->discount }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div>
                                <input type="submit" class="btn btn-success" value="Update Order" />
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

{{-- @section('script')
    <script src="{{ asset('public/backEnd/') }}/assets/libs/parsleyjs/parsley.min.js"></script>
    <script src="{{ asset('public/backEnd/') }}/assets/js/pages/form-validation.init.js"></script>
    <script src="{{ asset('public/backEnd/') }}/assets/libs/select2/js/select2.min.js"></script>
    <script src="{{ asset('public/backEnd/') }}/assets/js/pages/form-advanced.init.js"></script>
    <!-- Plugins js -->
    <script src="{{ asset('public/backEnd/') }}/assets/libs//summernote/summernote-lite.min.js"></script>
    <script>
        $(".summernote").summernote({
            placeholder: "Enter Your Text Here",
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>
    <script>
        function cart_content() {
            $.ajax({
                type: "GET",
                url: "{{ route('admin.order.cart_content') }}",
                dataType: "html",
                success: function(cartinfo) {
                    $('#cartTable').html(cartinfo)
                }
            });
        }

        function cart_details() {
            $.ajax({
                type: "GET",
                url: "{{ route('admin.order.cart_details') }}",
                dataType: "html",
                success: function(cartinfo) {
                    $('#cart_details').html(cartinfo)
                }
            });
        }

        $('#cart_add').on('change', function(e) {
            var id = $(this).val();
            if (id) {
                $.ajax({
                    cache: 'false',
                    type: "GET",
                    data: {
                        'id': id
                    },
                    url: "{{ route('admin.order.cart_add') }}",
                    dataType: "json",
                    success: function(cartinfo) {
                        return cart_content() + cart_details();
                    }
                });
            }
        });

        $(".cart_increment").click(function(e) {
            e.preventDefault();
            var id = $(this).data("id");
            var qty = $(this).val();
            if (id) {
                $.ajax({
                    cache: false,
                    data: {
                        'id': id,
                        'qty': qty
                    },
                    type: "GET",
                    url: "{{ route('admin.order.cart_increment') }}",
                    dataType: "json",
                    success: function(cartinfo) {
                        return cart_content() + cart_details();
                    }
                });
            }
        });

        $(".cart_decrement").click(function(e) {
            e.preventDefault();
            var id = $(this).data("id");
            var qty = $(this).val();
            if (id) {
                $.ajax({
                    cache: false,
                    type: "GET",
                    data: {
                        'id': id,
                        'qty': qty
                    },
                    url: "{{ route('admin.order.cart_decrement') }}",
                    dataType: "json",
                    success: function(cartinfo) {
                        return cart_content() + cart_details();
                    }
                });
            }
        });


        $(".cart_remove").click(function(e) {
            e.preventDefault();
            var id = $(this).data("id");
            if (id) {
                $.ajax({
                    cache: false,
                    type: "GET",
                    data: {
                        'id': id
                    },
                    url: "{{ route('admin.order.cart_remove') }}",
                    dataType: "json",
                    success: function(cartinfo) {
                        return cart_content() + cart_details();
                    }
                });
            }
        });


        $(".product_discount").change(function() {
            var id = $(this).data("id");
            var discount = $(this).val();
            $.ajax({
                cache: false,
                type: "GET",
                data: {
                    'id': id,
                    'discount': discount
                },
                url: "{{ route('admin.order.product_discount') }}",
                dataType: "json",
                success: function(cartinfo) {
                    return cart_content() + cart_details();
                }
            });
        });
        $(".cartclear").click(function(e) {
            $.ajax({
                cache: false,
                type: "GET",
                url: "{{ route('admin.order.cart_clear') }}",
                dataType: "json",
                success: function(cartinfo) {
                    return cart_content() + cart_details();
                }
            });
        }); // pshippingfee from total


        // $("#area").on("change", function() {
        //     var areaId = $(this).val();
        //     var orderId = $("#order_id").val();

        //     $.ajax({
        //         type: "GET",
        //         url: "{{ route('admin.order.cart_shipping') }}",
        //         data: {
        //             id: areaId,
        //             order_id: orderId
        //         },
        //         dataType: "json",
        //         success: function(response) {
        //             return cart_content() + cart_details();
        //         }
        //     });
        // });


        $("#area").on("change", function() {
            var id = $(this).val();
            $.ajax({
                type: "GET",
                data: {
                    id: id
                },
                url: "{{ route('admin.order.cart_shipping') }}",
                dataType: "html",
                success: function(cartinfo) {
                    return cart_content() + cart_details();
                },
            });
        });
    </script>



    <script>
        $(document).ready(function() {
            $('.download').on('click', function() {

                let images = $(this).closest('td').find('img');

                images.each(function(index) {
                    let imageUrl = $(this).attr('src');
                    let link = document.createElement('a');
                    link.href = imageUrl;
                    link.download = `image_${index + 1}.jpg`;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                });
            });
        });
    </script>


    <script>
        document.querySelectorAll('.copy-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const text = this.getAttribute('data-text');
                const textarea = document.createElement('textarea');
                textarea.value = text;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
                alert("Copied!");
            });
        });
    </script>


@endsection --}}



@section('script')
    <script src="{{ asset('public/backEnd/') }}/assets/libs/parsleyjs/parsley.min.js"></script>
    <script src="{{ asset('public/backEnd/') }}/assets/js/pages/form-validation.init.js"></script>
    <script src="{{ asset('public/backEnd/') }}/assets/libs/select2/js/select2.min.js"></script>
    <script src="{{ asset('public/backEnd/') }}/assets/js/pages/form-advanced.init.js"></script>
    <!-- Plugins js -->
    <script src="{{ asset('public/backEnd/') }}/assets/libs//summernote/summernote-lite.min.js"></script>
    <script>
        $(".summernote").summernote({
            placeholder: "Enter Your Text Here",
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>
    <script>
        function cart_content() {
            $.ajax({
                type: "GET",
                url: "{{ route('admin.order.cart_content') }}",
                dataType: "html",
                success: function(cartinfo) {
                    $('#cartTable').html(cartinfo)
                }
            });
        }

        function cart_details() {
            $.ajax({
                type: "GET",
                url: "{{ route('admin.order.cart_details') }}",
                dataType: "html",
                success: function(cartinfo) {
                    $('#cart_details').html(cartinfo)
                }
            });
        }

        $('#cart_add').on('change', function(e) {
            var id = $(this).val();
            if (id) {
                $.ajax({
                    cache: 'false',
                    type: "GET",
                    data: {
                        'id': id
                    },
                    url: "{{ route('admin.order.cart_add') }}",
                    dataType: "json",
                    success: function(cartinfo) {
                        return cart_content() + cart_details();
                    }
                });
            }
        });
        $(".cart_increment").click(function(e) {
            e.preventDefault();
            var id = $(this).data("id");
            var qty = $(this).val();
            if (id) {
                $.ajax({
                    cache: false,
                    data: {
                        'id': id,
                        'qty': qty
                    },
                    type: "GET",
                    url: "{{ route('admin.order.cart_increment') }}",
                    dataType: "json",
                    success: function(cartinfo) {
                        return cart_content() + cart_details();
                    }
                });
            }
        });
        $(".cart_decrement").click(function(e) {
            e.preventDefault();
            var id = $(this).data("id");
            var qty = $(this).val();
            if (id) {
                $.ajax({
                    cache: false,
                    type: "GET",
                    data: {
                        'id': id,
                        'qty': qty
                    },
                    url: "{{ route('admin.order.cart_decrement') }}",
                    dataType: "json",
                    success: function(cartinfo) {
                        return cart_content() + cart_details();
                    }
                });
            }
        });
        $(".cart_remove").click(function(e) {
            e.preventDefault();
            var id = $(this).data("id");
            if (id) {
                $.ajax({
                    cache: false,
                    type: "GET",
                    data: {
                        'id': id
                    },
                    url: "{{ route('admin.order.cart_remove') }}",
                    dataType: "json",
                    success: function(cartinfo) {
                        return cart_content() + cart_details();
                    }
                });
            }
        });
        $(".product_discount").change(function() {
            var id = $(this).data("id");
            var discount = $(this).val();
            $.ajax({
                cache: false,
                type: "GET",
                data: {
                    'id': id,
                    'discount': discount
                },
                url: "{{ route('admin.order.product_discount') }}",
                dataType: "json",
                success: function(cartinfo) {
                    return cart_content() + cart_details();
                }
            });
        });
        $(".cartclear").click(function(e) {
            $.ajax({
                cache: false,
                type: "GET",
                url: "{{ route('admin.order.cart_clear') }}",
                dataType: "json",
                success: function(cartinfo) {
                    return cart_content() + cart_details();
                }
            });
        }); // pshippingfee from total
        $("#area").on("change", function() {
            var id = $(this).val();
            $.ajax({
                type: "GET",
                data: {
                    id: id
                },
                url: "{{ route('admin.order.cart_shipping') }}",
                dataType: "html",
                success: function(cartinfo) {
                    return cart_content() + cart_details();
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            // Discount input change event
            $('#discount_input').on('input', function() {
                let discount = parseFloat($(this).val()) || 0;
                let subtotal = parseFloat($('#subtotal_value').text()) || 0;
                let shipping = parseFloat($('#shipping_value').text()) || 0;

                // New total calculation
                let total = subtotal + shipping - discount;

                // Update UI
                $('#discount_value').text(discount);
                $('#total_value').text(total);
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            function recalcTotal() {
                let subtotal = parseFloat($('#subtotal_value').text()) || 0;
                let discount = parseFloat($('#discount_input').val()) || 0;
                let shipping = parseFloat($('#shipping_input').val()) || 0;

                // Calculation
                let total = subtotal + shipping - discount;

                // Update table values
                $('#discount_value').text(discount);
                $('#shipping_value').text(shipping);
                $('#total_value').text(total);
            }

            // When discount input changes
            $('#discount_input').on('input', function() {
                recalcTotal();
            });

            // When shipping input changes
            $('#shipping_input').on('input', function() {
                recalcTotal();
            });
        });
    </script>
@endsection
