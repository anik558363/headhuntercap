<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Order Invoice</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: #F1F2F5;
            font-family: 'Hind Siliguri', sans-serif;
        }

        .container{
            max-width: 1400px;
        }

        .invoice_btn {
            margin: 20px 0;
        }

        /* Invoice Box */
        .customer-invoice {
            border: 1px solid #ddd;
            border-radius: 6px;
            height: 33%;
            /* padding: 15px; */
            margin-bottom: 10px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        /* Company Header */
        .company-header {
            background: #f7f7f7;
            padding: 10px 0;
            border-bottom: 1px solid #d9534f;
        }

        .company-logo {
            max-width: 40px;
        }

        .company-address {
            font-weight: 600;
            font-size: 10px;
        }

        .bangla-text {
            font-weight: 700;
            font-size: 10px;
        }

        /* Top Info */
        .invoice-top-left,
        .invoice-top-right {
            font-size: 10px;
            font-weight: 600;
        }

        /* Table Styling */
        .table thead th {
            background: #f2f2f2;
            font-weight: bold;
            text-align: center;
            font-size: 14px;
        }

        .table tbody td {
            font-size: 10px;
            vertical-align: middle;
        }

        .table tfoot td {
            font-weight: bold;
            background: #fafafa;
        }

        /* Note text */
        .note-text {
            font-size: 10px;
        }

        /* Print styles */
        @page {
            margin: 10mm;
        }

        @media print {
            body {
                background: #fff !important;
                -webkit-print-color-adjust: exact;
            }

            .invoice_btn,
            .no-print {
                display: none !important;
            }

            .customer-invoice {
                page-break-inside: avoid;
                margin-bottom: 15px;
            }
        }

        .extra-size {
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="container text-center">
        <button onclick="window.print()" class="no-print btn btn-success btn-sm invoice_btn">
            <i class="fa fa-print"></i> Print
        </button>
    </div>

    @foreach ($orders as $order)
        <div class="container customer-invoice">


            <!-- Company & Customer Info -->
            <div class="row align-items-center company-header my-2">
                <div class="col-4">
                    <div class="extra-size">{{ $order->shipping ? $order->shipping->name : '' }}</div>
                    <div class="extra-size">{{ $order->shipping ? $order->shipping->phone : '' }}</div>
                    <div class="extra-size">{{ $order->shipping ? $order->shipping->address : '' }}</div>
                    <div class="extra-size">{{ $order->shipping ? $order->shipping->area : '' }}</div>

                </div>
                <div class="col-4 text-center">
                    <img src="{{ public_asset($generalsetting->white_logo) }}" class="company-logo mb-1" alt="Logo">
                    <div class="company-address">
                        {{ $contact->address }}
                    </div>
                    <div class="bangla-text mt-1">
                        {{ $contact->hotline }}
                    </div>
                </div>
                <div class="col-4 text-end">
                    <div><strong>Invoice #{{ $order->invoice_id }}</strong></div>
                    <div class="extra-size">Order Date: {{ $order->created_at->format('d-m-y') }}</div>
                    <div class="extra-size">Payment: {{ $order->payment ? $order->payment->payment_method : '' }}</div>
                </div>
            </div>

            <!-- Table -->
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th style="width:55%">Product</th>
                        <th style="width:15%">Quantity</th>
                        <th style="width:35%">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @php

                        $subTotal = 0;

                    @endphp
                    @foreach ($order->orderdetails as $key => $value)
                        <tr>
                            <td>
                                @if ($value->image)
                                    <img src="{{ $value->image ? public_asset($value->image) : asset('frontEnd/images/default.jpg') }}"
                                        alt="Invoice image" class="img-thumbnail"
                                        style="width: 20px; height: 20px; object-fit: cover; border-radius: 2px;">
                                @endif{{ $value->product_name }}
                            </td>
                            <td class="text-center">{{ $value->qty }}</td>
                            <td class="text-end">{{ $value->sale_price * $value->qty }} Tk</td>
                        </tr>
                        @php

                            $subTotal += $value->sale_price * $value->qty;

                        @endphp
                    @endforeach
                    <tr>
                        <td></td>
                        <td class="text-center">Delivery:</td>
                        <td class="text-end">{{ $order->shipping_charge }} Tk</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td class="text-center">Discount(-):</td>
                        <td class="text-end">{{ $order->discount }} Tk</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td class="text-center"><strong>Total:</strong></td>
                        <td class="text-end"><strong>{{ $subTotal + $order->shipping_charge - $order->discount }}
                                Tk</strong></td>
                    </tr>
                </tbody>
            </table>

            <!-- Footer -->
            {{-- <div class="row mt-2">
                <div class="col-8 note-text">
                    NB: This invoice will be used as a Warranty Card from purchase date (2025-08-12).
                </div>
                <div class="col-4 text-end note-text">
                    Order Received By: admin
                </div>
            </div> --}}
        </div>
    @endforeach

</body>

</html>
