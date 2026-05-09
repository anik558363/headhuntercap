@extends('backEnd.layouts.master')
@section('title', 'Invoice-' . $order->invoice_id)
@section('content')
    <style>
        .customer-invoice {
            margin: 97px 0px 50px 0px;
        }

        .invoice_btn {
            margin-bottom: 15px;
        }

        p {
            margin: 0;
        }

        td {
            font-size: 16px;
        }

        @page {
            margin: 0px;
        }

        @media print {
            .invoice-innter {
                margin-left: -120px !important;
            }

            .invoice_btn {
                margin-bottom: 0 !important;
            }

            td {
                font-size: 18px;
            }

            p {
                margin: 0;
            }

            header,
            footer,
            .no-print,
            .left-side-menu,
            .navbar-custom {
                display: none !important;
            }
        }
    </style>

    @php
        $subtotal = 0;
        foreach ($order->orderdetails as $item) {
            $subtotal += (float) $item->sale_price * (int) $item->qty;
        }
    @endphp


    <section class="customer-invoice ">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <a href="{{ route('admin.orders', ['slug' => 'all']) }}" class="no-print"><strong><i
                                class="fe-arrow-left"></i> Back To Order</strong></a>
                </div>
                <div class="col-sm-6">
                    <button onclick="printFunction()"class="no-print btn btn-xs btn-success waves-effect waves-light"><i
                            class="fa fa-print"></i></button>
                </div>
                <div class="col-sm-12 mt-3">
                    <div class="invoice-innter"
                        style="width:760px;margin: 0 auto;background: #fff;overflow: hidden;padding: 30px;padding-top: 0;">
                        <table style="width:100%">
                            <tr>
                                <td style="width: 40%; float: left; padding-top: 15px;">
                                    <img src="{{ public_asset($generalsetting->white_logo) }}" width="90px"
                                        style="margin-top:25px !important" alt="">
                                    <p style="font-size: 14px; color: #222; margin: 20px 0;"><strong>Payment
                                            Method:</strong> <span
                                            style="text-transform: uppercase;">{{ $order->payment ? $order->payment->payment_method : '' }}</span>
                                    </p>
                                    <div class="invoice_form">
                                        <p style="font-size:16px;line-height:1.8;color:#222"><strong>Invoice From:</strong>
                                        </p>
                                        <p style="font-size:16px;line-height:1.8;color:#222">{{ $generalsetting->name }}</p>
                                        <p style="font-size:16px;line-height:1.8;color:#222">{{ $contact->hotline }}</p>
                                        <p style="font-size:16px;line-height:1.8;color:#222">{{ $contact->email }}</p>
                                        <p style="font-size:16px;line-height:1.8;color:#222">{{ $contact->address }}</p>
                                    </div>
                                </td>
                                <td style="width:60%;float: left;">
                                    <div class="invoice-bar"
                                        style=" background: #c4c1c1; transform: skew(38deg); width: 100%; margin-left: 65px; padding: 20px 60px; ">
                                        <p
                                            style="font-size: 30px; color: #fff; transform: skew(-38deg); text-transform: uppercase; text-align: right; font-weight: bold;">
                                            Invoice</p>
                                    </div>
                                    <div class="invoice-bar"
                                        style="background: #fff; transform: skew(36deg); width: 72%; margin-left: 182px; padding: 12px 32px; margin-top: 6px;">
                                        <p
                                            style="font-size: 15px; color: #222;font-weight:bold; transform: skew(-36deg); text-align: right; padding-right: 18px">
                                            Invoice ID : <strong>#{{ $order->invoice_id }}</strong></p>
                                        <p
                                            style="font-size: 15px; color: #222;font-weight:bold; transform: skew(-36deg); text-align: right; padding-right: 32px">
                                            Invoice Date: <strong>{{ $order->created_at->format('d-m-y') }}</strong></span>
                                        </p>
                                    </div>
                                    <div class="invoice_to" style="padding-top: 20px;">
                                        <p style="font-size:16px;line-height:1.8;color:#222;text-align: right;">
                                            <strong>Invoice To:</strong>
                                        </p>
                                        <p style="font-size:16px;line-height:1.8;color:#222;text-align: right;">
                                            {{ $order->shipping ? $order->shipping->name : '' }}</p>
                                        <p style="font-size:16px;line-height:1.8;color:#222;text-align: right;">
                                            {{ $order->shipping ? $order->shipping->phone : '' }}</p>
                                        <!--<p style="font-size:16px;line-height:1.8;color:#222;text-align: right;">-->
                                        <!--    {{ $order->shipping ? $order->shipping->address : '' }}</p>-->
                                        <p style="font-size:16px;line-height:1.8;color:#222;text-align: right;">
                                            {{ $order->shipping ? $order->shipping->area : '' }}</p>
                                    </div>
                                </td>
                            </tr>
                        </table>
                        <table class="table" style="margin-top: 30px;margin-bottom: 0;">
                            <thead style="background: #c4c1c1; color: #fff;">
                                <tr>
                                    <th>SL</th>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($order->orderdetails as $key => $value)
                                    {{-- {{ $value }} --}}




                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($value->image)
                                                    <img src="{{ $value->image ? public_asset($value->image) : asset('frontEnd/images/default.jpg') }}"
                                                        alt="Invoice image" class="img-thumbnail"
                                                        style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px;">
                                                @endif
                                                <div class="ms-2">
                                                    <strong>{{ $value->product_name }}</strong> <br>
                                                    @if ($value->product_size)
                                                        <span>Size: {{ $value->product_size }}</span>
                                                    @endif
                                                    @if ($value->product_color)
                                                        <span>, Color: {{ $value->product_color }}</span>
                                                    @endif
                                                    @if ($value->image_color)
                                                        <span>, Color: <img height="30"
                                                                src="{{ public_asset($value->image_color) }}" /></span>
                                                    @endif
                                                </div>
                                            </div>

                                        </td>
                                        <td>৳{{ $value->sale_price }}</td>
                                        <td>{{ $value->qty }}</td>
                                        <td>৳{{ $value->sale_price * $value->qty }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="invoice-bottom">

                            <table class="table" style="width: 300px; float: right;    margin-bottom: 30px;">
                                <tbody style="background:#f1f9f8">
                                    <tr>
                                        <td><strong>SubTotal</strong></td>
                                        {{-- <td><strong>৳{{ $order->orderdetails->sum('sale_price') }}</strong></td> --}}
                                        <td><strong>৳{{ $subtotal }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Shipping(+)</strong></td>
                                        <td><strong>৳{{ $order->shipping_charge }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Discount(-)</strong></td>
                                        <td><strong>৳{{ $order->discount }}</strong></td>
                                    </tr>
                                    <tr style="background:#c4c1c1;color:#fff">
                                        <td><strong>Final Total</strong></td>
                                        <td><strong>৳{{ $subtotal + $order->shipping_charge - $order->discount }}</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="terms-condition"
                                style="overflow: hidden; width: 100%; text-align: center; padding: 20px 0; border-top: 1px solid #ddd;">
                                <h5 style="font-style: italic;"><a
                                        href="{{ route('page', ['slug' => 'terms-condition']) }}">Terms & Conditions</a>
                                </h5>
                                <h5>Customer Agree to the website <span style="color: #DF3130">Terms and Conditions, Return
                                        Policy</span> </h5>
                                <p style="text-align: center; font-style: italic; font-size: 15px; margin-top: 10px;">* This
                                    is a computer generated invoice, does not require any signature.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        function printFunction() {
            window.print();
        }
    </script>
@endsection
