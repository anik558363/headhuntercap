@extends('frontEnd.layouts.master')
@section('title', 'Customer Checkout')

@push('css')
    <link rel="stylesheet" href="{{ asset('frontEnd/css/select2.min.css') }}" />
    <style>
        .checkout-card {
            border: 0 !important;
            border-radius: 6px !important;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .06) !important;
            overflow: hidden;
            background: #fff
        }

        .checkout-card .card-header {
            background: #fff !important;
            border-bottom: 1px solid #f0f0f0 !important
        }

        .checkout-card .card-header h5,
        .checkout-card .card-header h6 {
            margin: 0;
            line-height: 1.6
        }

        .cart_table thead th {
            text-align: start;
            font-weight: 700;
            font-size: 14px;
            background: #fff !important;
            padding: 14px 12px !important;
            border-bottom: 1px solid #f0f0f0 !important
        }

        .cart_table td {
            background: #fff !important;
            padding: 18px 12px !important;
            vertical-align: middle !important;
            border-bottom: 1px solid #f6f6f6 !important
        }

        .cart_table td img {
            width: 44px;
            height: 44px;
            border-radius: 6px;
            border: 1px solid #eee;
            object-fit: cover;
            margin-right: 10px
        }

        .quantity {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .quantity button {
            width: 34px;
            height: 34px;
            border: 0 !important;
            border-radius: 4px;
            background: #0d6efd;
            color: #fff;
            font-weight: 700;
            line-height: 1;
            cursor: pointer
        }

        .quantity input {
            width: 38px !important;
            height: 34px !important;
            text-align: center;
            border: 1px solid #e5e7eb !important;
            border-radius: 4px !important;
            font-weight: 700;
            background: #fff
        }

        .trash-btn {
            border: 0;
            background: transparent;
            font-size: 18px;
            opacity: .75;
            cursor: pointer
        }

        .trash-btn:hover {
            opacity: 1
        }

        .order_place {
            width: 100%;
            height: 52px;
            border: 0;
            background: #dc3545;
            color: #fff;
            font-weight: 700;
            border-radius: 4px
        }

        .table-striped>tbody>tr:nth-of-type(odd)>* {
            --bs-table-accent-bg: #fff !important
        }

        .table-bordered>:not(caption)>*>* {
            border-width: 0 !important
        }

        .form-control,
        .form-control:focus,
        input,
        input:focus {
            outline: 0;
            box-shadow: 0 0 !important;
            border-radius: 2px;
            font-weight: 500
        }



        /* Card look similar */
        .checkout-card {
            border: 0;
            border-radius: 6px;
        }

        .cart-table thead th {
            font-weight: 700;
            font-size: 14px;
            padding-top: 14px;
            padding-bottom: 14px;
            background: #fff;
        }

        .cart-table td {
            padding-top: 18px;
            padding-bottom: 18px;
            background: #fff;
        }

        .product-img {
            width: 44px;
            height: 44px;
            border-radius: 6px;
            object-fit: cover;
            border: 1px solid #eee;
        }

        /* Quantity control like screenshot */
        .qty {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .qty-btn {
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 4px;
            background: #0d6efd;
            color: #fff;
            font-weight: 700;
            line-height: 1;
        }

        .qty-input {
            width: 38px;
            height: 34px;
            text-align: center;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            font-weight: 700;
        }

        .trash-btn {
            border: 0;
            background: transparent;
            font-size: 18px;
            opacity: .7;
        }

        .trash-btn:hover {
            opacity: 1;
        }

        /* Delivery options (green selected, grey unselected) */
        .delivery-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 4px;
            background: #d9dee3;
            margin-bottom: 10px;
        }

        .delivery-option.active {
            background: #0a7a00;
            color: #fff;
        }

        .delivery-option input {
            transform: translateY(-1px);
        }

        .checkout-input {
            height: 40px;
            background-color: transparent;
            border: 1px solid #bab6b6 !important;
            color: #17181c;
            font-size: 14px;
            padding: 0 15px;
            width: 100%;
            outline: none;
            border-radius: 3px;
        }

        .checkout-btn {

            background: #28A745 !important;
            border-color: #28A745 !important;
            color: white !important;

        }


        .money .num {
            font-weight: 800;
            font-size: 15px
        }

        .money .cur {
            font-size: 12px;
            color: #6c757d;
            margin-top: 4px
        }

        .line-total {
            font-weight: 800
        }

        .cart_table thead th {
            white-space: nowrap
        }

        .cart_table td {
            white-space: nowrap
        }

        .cart_table td:first-child {
            white-space: normal
        }

        /* mobile responsive table */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }


        .product-image {

            display: flex;
            align-items: center;
            text-align: center;

        }

        /* remove hard nowrap on small screens */
        @media (max-width: 576px) {


            .product-image {

                display: flex;
                align-items: center;
                text-align: center;
                justify-content: center;
            }

            .cart_table thead th,
            .cart_table td {
                white-space: normal !important;
                /* nowrap off */
            }

            /* product cell layout clean */
            .cart_table td:first-child a {
                align-items: flex-start !important;
                gap: 10px;
            }

            .cart_table td img {
                width: 38px;
                height: 38px;
                margin-right: 0;
            }

            /* qty box smaller on mobile */
            .quantity button {
                width: 30px;
                height: 30px;
            }

            .quantity input {
                width: 34px !important;
                height: 30px !important;
            }
        }

        .delivery-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 4px;
            background: #d9dee3;
            margin-bottom: 10px !important;
            cursor: pointer;
            padding-left: 30px !important;

        }

        .delivery-option.active {
            background: #0a7a00;
            color: #fff;
        }


        .fancy-btn {
            background: linear-gradient(135deg, #ff416c, #ff4b2b);
            border: none;
            color: #fff;
            border-radius: 8px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }

        /* hover effect */
        .fancy-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        /* click effect */
        .fancy-btn:active {
            transform: scale(0.97);
        }

        /* shine animation */
        .fancy-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: 0.5s;
        }

        .fancy-btn:hover::before {
            left: 100%;
        }

        /* loading state */
        .fancy-btn.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .fancy-btn {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 75, 43, 0.6);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(255, 75, 43, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(255, 75, 43, 0);
            }
        }
    </style>
@endpush

@section('content')
    <div class="checkout-topbar"></div>

    <section class="chheckout-section" style="margin-top:0!important;">
        @php
            $subtotal = Cart::instance('shopping')->subtotal();
            $subtotal = str_replace(',', '', $subtotal);
            $subtotal = str_replace('.00', '', $subtotal);
            $shipping = Session::get('shipping') ? Session::get('shipping') : 0;
        @endphp

        <div class="container mt-0 mt-md-5">
            <div class="row g-4">

                {{-- LEFT: FORM --}}

                <div class="col-lg-6">
                    <div class=" shadow-lg checkout-card checkout-card-premium">
                        <div class="card-body  ">


                            <p class="text-center mb-4 mt-2 checkout-lead fs-5 px-0 px-md-4 ">
                                অর্ডারটি কনফার্ম করতে আপনার নাম, ঠিকানা, মোবাইল নাম্বার, লিখে
                                <span class="text-danger fw-semibold">অর্ডার কনফার্ম করুন</span> বাটনে ক্লিক করুন !
                            </p>

                            <form action="{{ route('customer.ordersave') }}" method="POST" id="checkoutForm"
                                class="checkout-form">


                                <input class="form-check-input" type="hidden" name="payment_method" id="inlineRadio1"
                                    value="Cash On Delivery" checked />

                                <input class="form-check-input" type="hidden" name="district" id="district" value="64"
                                    checked />

                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">আপনার নাম <span
                                            class="text-danger">*</span></label>
                                    <input id="name"
                                        class="form-control checkout-input @error('name') is-invalid @enderror"
                                        name="name" value="{{ old('name') }}" placeholder="আপনার নাম"
                                        onfocus="this.placeholder=''" onblur="this.placeholder='আপনার নাম'" />
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">আপনার মোবাইল নম্বর <span
                                            class="text-danger">*</span></label>
                                    <input id="phone" minlength="11" maxlength="11" pattern="0[0-9]+"
                                        title="শুধুমাত্র নম্বর লিখুন, এবং ০ দিয়ে শুরু হতে হবে"
                                        class="form-control checkout-input @error('phone') is-invalid @enderror"
                                        name="phone" value="{{ old('phone') }}" placeholder="আপনার মোবাইল নম্বর"
                                        onfocus="this.placeholder=''" onblur="this.placeholder='আপনার মোবাইল নম্বর'" />

                                    @error('phone')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">আপনার সম্পূর্ণ ঠিকানা <span
                                            class="text-danger">*</span></label>
                                    <input id="address"
                                        class="form-control checkout-input @error('address') is-invalid @enderror"
                                        placeholder="আপনার সম্পূর্ণ ঠিকানা" onfocus="this.placeholder=''"
                                        onblur="this.placeholder='আপনার সম্পূর্ণ ঠিকানা'" name="address"
                                        value="{{ old('address') }}"></input>

                                    @error('address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold mb-2">কুরিয়ার চার্জ</label>

                                    <!--@foreach ($shippingcharge as $key => $value)
    -->
                                    <!--    <div class="form-check delivery-option {{ $key == 0 ? 'active' : '' }}">-->
                                    <!--        <input class="form-check-input" type="radio" name="area"-->
                                    <!--            id="shipping_{{ $value->id }}" value="{{ $value->id }}"-->
                                    <!--            data-fee="{{ $value->amount }}" {{-- ✅ fee না হলে amount --}}-->
                                    <!--            {{ $key == 0 ? 'checked' : '' }}>-->
                                    <!--        <label class="form-check-label" for="shipping_{{ $value->id }}">-->
                                    <!--            {{ $value->name }}-->
                                    <!--        </label>-->
                                    <!--    </div>-->
                                    <!--
    @endforeach-->


                                    @foreach ($shippingcharge as $key => $value)
                                        <div class="form-check delivery-option {{ $key == 0 ? 'active' : '' }}">
                                            <input class="form-check-input" type="radio" name="area"
                                                id="shipping_{{ $value->id }}" value="{{ $value->id }}"
                                                data-fee="{{ $value->amount }}" {{ $key == 0 ? 'checked' : '' }}>
                                            <label class="form-check-label" for="shipping_{{ $value->id }}">
                                                {{ $value->name }}
                                            </label>
                                        </div>
                                    @endforeach


                                </div>

                                {{-- <button type="submit" class="btn  w-100 py-2 fw-semibold checkout-btn">
                                অর্ডার কনফার্ম করুন
                            </button> --}}

                                <button type="submit" class="btn w-100 py-3 fw-semibold checkout-btn fancy-btn">
                                    <span class="btn-text">অর্ডার কনফার্ম করুন</span>
                                    <span class="btn-loader d-none">
                                        <span class="spinner-border spinner-border-sm"></span>
                                        প্রসেসিং...
                                    </span>
                                </button>

                            </form>

                        </div>
                    </div>

                </div>


                {{-- RIGHT: CART --}}
                <div class="col-lg-6">
                    <div class="card checkout-card">

                        <div class="card-body cartlist p-0">
                            <table class="table cart_table table-bordered table-striped text-center mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:50%;">Product</th>
                                        <th style="width:15%;">Price</th>
                                        <th style="width:15%;">Quantity</th>
                                        <th style="width:10%;">Total</th>
                                        <th style="width:5%;"></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach (Cart::instance('shopping')->content() as $value)
                                        @php $lineTotal = (int)$value->price * (int)$value->qty; @endphp
                                        <tr class="cart-row" data-rowid="{{ $value->rowId }}"
                                            data-price="{{ (int) $value->price }}">
                                            <td class="text-start">
                                                <a href="{{ route('product', $value->options->slug) }}"
                                                    class="d-flex align-items-center text-decoration-none product-image">

                                                    <img src="{{ public_asset($value->options->image) }}" alt="">

                                                    <span class="fw-semibold text-dark">
                                                        {{ Str::limit($value->name, 40) }}
                                                        ({{ $value->options->product_size }},
                                                        {{ $value->options->product_color }})
                                                    </span>

                                                </a>
                                            </td>


                                            <td>
                                                <div class="money">
                                                    <div class="num">{{ (int) $value->price }}</div>

                                                </div>
                                            </td>

                                            <td>
                                                <div class="quantity">
                                                    <button type="button" class="minus cart_decrement"
                                                        data-id="{{ $value->rowId }}">-</button>
                                                    <input type="text" value="{{ $value->qty }}" readonly />
                                                    <button type="button" class="plus cart_increment"
                                                        data-id="{{ $value->rowId }}">+</button>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="money line-total">{{ $lineTotal }} </div>
                                            </td>

                                            <td>
                                                <button type="button" class="trash-btn cart_remove"
                                                    data-id="{{ $value->rowId }}">
                                                    <i class="fas fa-trash text-danger"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-end px-4">Sub-Total</th>
                                        <td colspan="2" class="px-4 text-end">
                                            <span id="net_total">{{ $subtotal }} </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="text-end px-4">Delivery Charges</th>
                                        <td colspan="2" class="px-4 text-end">
                                            <span id="cart_shipping_cost">{{ $shipping }} </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="text-end px-4 text-danger">Total Amount</th>
                                        <td colspan="2" class="px-4 text-end">
                                            <span id="grand_total"
                                                class="text-danger fw-bold">{{ (int) $subtotal + (int) $shipping }}
                                            </span>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                    </div>
                </div>




            </div>
        </div>
    </section>
@endsection

@push('script')
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function toInt(v) {
            const n = parseInt(String(v).replace(/[^\d]/g, ""), 10);
            return Number.isFinite(n) ? n : 0;
        }

        function recalc() {
            // subtotal calc from cart rows
            const rows = document.querySelectorAll(".cart-row");
            let sub = 0;

            rows.forEach(row => {
                const price = toInt(row.dataset.price || 0);
                const qty = toInt(row.querySelector("input")?.value || 1);
                const line = price * qty;
                sub += line;

                const lineEl = row.querySelector(".line-total");
                if (lineEl) lineEl.textContent = line;
            });

            // ✅ shipping from selected area
            const selected = document.querySelector('input[name="area"]:checked');
            const ship = selected ? toInt(selected.dataset.fee || 0) : 0;

            // update UI
            const net = document.getElementById("net_total");
            const shipEl = document.getElementById("cart_shipping_cost");
            const grand = document.getElementById("grand_total");

            if (net) net.textContent = sub;
            if (shipEl) shipEl.textContent = ship;
            if (grand) grand.textContent = sub + ship;
        }

        // ✅ radio change → active class + recalc
        document.addEventListener("change", (e) => {
            if (e.target && e.target.matches('input[name="area"]')) {
                document.querySelectorAll(".delivery-option").forEach(el => el.classList.remove("active"));
                e.target.closest(".delivery-option")?.classList.add("active");
                recalc();
            }
        });

        // ✅ initial
        document.addEventListener("DOMContentLoaded", () => {
            // initial active fix (if checked but class missing)
            const checked = document.querySelector('input[name="area"]:checked');
            if (checked) {
                document.querySelectorAll(".delivery-option").forEach(el => el.classList.remove("active"));
                checked.closest(".delivery-option")?.classList.add("active");
            }
            recalc();
        });
    </script>

    <script>
        $(document).on("change", 'input[name="area"]', function() {
            var id = $(this).val();

            $.ajax({
                type: "GET",
                url: "{{ route('shipping.charge') }}",
                data: {
                    id: id
                },
                dataType: "html",
                success: function(response) {
                    $(".cartlist").html(response);
                }
            });
        });
    </script>

    <script>
        $('#name, #phone, #address').on('blur', function() {
            let name = $('#name').val()?.trim();
            let phone = $('#phone').val()?.trim();
            let address = $('#address').val()?.trim();

            if (phone && /^0\d{10}$/.test(phone)) {
                $.ajax({
                    type: "POST",
                    url: "{{ route('order.draft') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        name,
                        phone,
                        address
                    },
                    dataType: "json",
                    success: function(response) {
                        console.log(response.message);
                    },
                    error: function(xhr) {
                        console.log("Draft error:", xhr.responseText);
                    }
                });
            }
        });
    </script>

    <script>
        document.getElementById('checkoutForm').addEventListener('submit', function() {
            const btn = this.querySelector('.fancy-btn');
            const text = btn.querySelector('.btn-text');
            const loader = btn.querySelector('.btn-loader');

            btn.classList.add('loading');
            text.classList.add('d-none');
            loader.classList.remove('d-none');
        });
    </script>


    <!-- AJAX Checkout Form Submission -->
    <!--<script>
        -- >
        <
        !--$(document).ready(function() {
            -- >
            <
            !--$('#checkoutForm').on('submit', function(e) {
                -- >
                e.preventDefault(); // Prevent default form submission

                <
                !--
                const submitButton = $(this).find('button[type="submit"]');
                -- >
                <
                !--
                const originalText = submitButton.html();
                -- >

                // Disable button and show loading state
                <
                !--submitButton.prop('disabled', true);
                -- >
                <
                !--submitButton.html(
                    '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>প্রসেসিং...'
                );
                -- >

                // Get form data
                <
                !--
                const formData = $(this).serialize();
                -- >

                // Submit via AJAX
                <
                !--$.ajax({
                    -- >
                    <
                    !--type: 'POST',
                    -- >
                    <
                    !--url: '{{ route('customer.ordersave') }}',
                    -- >
                    <
                    !--data: formData,
                    -- >
                    <
                    !--headers: {
                        -- >
                        <
                        !--'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        -- >
                        <
                        !--'X-Requested-With': 'XMLHttpRequest'-- >
                            <
                            !--
                    },
                    -- >
                    <
                    !--dataType: 'json',
                    -- >
                    <
                    !--success: function(response) {
                        -- >
                        // Keep button disabled until after showing SweetAlert
                        // Button will be re-enabled when user navigates away

                        <
                        !--
                        if (response.success) {
                            -- >
                            // Show SweetAlert success message
                            <
                            !--Swal.fire({
                                -- >
                                <
                                !--title: 'সফল!',
                                -- >
                                <
                                !--text: response.message ||
                                    'আপনার অর্ডারটি সফলভাবে সম্পন্ন হয়েছে।',
                                -- >
                                <
                                !--icon: 'success',
                                -- >
                                <
                                !--confirmButtonText: 'ঠিক আছে',
                                -- >
                                <
                                !--confirmButtonColor: '#28a745',
                                -- >
                                <
                                !--allowOutsideClick: false-- >
                                    <
                                    !--
                            }).then((result) => {
                                -- >
                                // Redirect to home page when user clicks OK
                                <
                                !--
                                if (result.isConfirmed) {
                                    -- >
                                    <
                                    !--window.location.href = '{{ route('home') }}';
                                    -- >
                                    <
                                    !--
                                }-- >
                                <
                                !--
                            });
                            -- >
                            <
                            !--
                        } else {
                            -- >
                            // Re-enable button only on error
                            <
                            !--submitButton.prop('disabled', false);
                            -- >
                            <
                            !--submitButton.html(originalText);
                            -- >

                            // Show error message
                            <
                            !--Swal.fire({
                                -- >
                                <
                                !--title: 'ত্রুটি!',
                                -- >
                                <
                                !--text: response.message ||
                                    'অর্ডার প্রসেস করতে সমস্যা হয়েছে।',
                                -- >
                                <
                                !--icon: 'error',
                                -- >
                                <
                                !--confirmButtonText: 'ঠিক আছে',
                                -- >
                                <
                                !--confirmButtonColor: '#dc3545'-- >
                                    <
                                    !--
                            });
                            -- >
                            <
                            !--
                        }-- >
                        <
                        !--
                    },
                    -- >
                    <
                    !--error: function(xhr) {
                            -- >
                            // Re-enable button
                            <
                            !--submitButton.prop('disabled', false);
                            -- >
                            <
                            !--submitButton.html(originalText);
                            -- >

                            <
                            !--
                            let errorMessage =
                                'অর্ডার প্রসেস করতে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।';
                            -- >

                            // Handle validation errors
                            <
                            !--
                            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                                -- >
                                <
                                !--
                                const errors = xhr.responseJSON.errors;
                                -- >
                                <
                                !--
                                const errorList = Object.values(errors).flat();
                                -- >
                                <
                                !--errorMessage = errorList.join('<br>');
                                -- >
                                <
                                !--
                            } else if (xhr.responseJSON && xhr.responseJSON.message) {
                                -- >
                                <
                                !--errorMessage = xhr.responseJSON.message;
                                -- >
                                <
                                !--
                            }-- >

                            <
                            !--Swal.fire({
                                -- >
                                <
                                !--title: 'ত্রুটি!',
                                -- >
                                <
                                !--html: errorMessage,
                                -- >
                                <
                                !--icon: 'error',
                                -- >
                                <
                                !--confirmButtonText: 'ঠিক আছে',
                                -- >
                                <
                                !--confirmButtonColor: '#dc3545'-- >
                                    <
                                    !--
                            });
                            -- >
                            <
                            !--
                        }-- >
                        <
                        !--
                });
                -- >
                <
                !--
            });
            -- >
            <
            !--
        });
        -- >
        <
        !--
    </script>-->
@endpush
