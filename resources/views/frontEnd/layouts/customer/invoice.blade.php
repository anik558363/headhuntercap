@extends('frontEnd.layouts.master')
@section('title','Customer Invoice')

@section('content')

<style>
/* =========================
   SCREEN STYLE
========================= */
.customer-invoice {
    margin: 25px 0;
}
.invoice_btn{
    margin-bottom: 15px;
}
td, th{
    font-size: 16px;
}

/* =========================
   PRINT SETTINGS
========================= */
@page {
    size: A4;
    margin: 10mm;
}

@media print {

    *{
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    header, footer, .menu-area, .whatsapp_main_chat, .mobile-menu, .no-print {
        display: none !important;
    }

    body{
        background: #fff !important;
    }

    .invoice-innter{
        width: 100% !important;
        margin: 0 !important;
        padding: 15mm !important;
        background: #fff !important;
        overflow: visible !important;
    }

    td, th{
        font-size: 14px !important;
        float: none !important;
        width: auto !important;
    }

    .invoice-bar,
    .invoice-bar p{
        transform: none !important;
        margin-left: 0 !important;
        width: 100% !important;
        text-align: right;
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

        <div class="row no-print " style="    margin-top: 67px;">
            <div class="col-sm-6">
                <a href="{{route('customer.orders')}}">
                    <strong><i class="fa-solid fa-arrow-left"></i> Back To Order</strong>
                </a>
            </div>
            <div class="col-sm-6 text-right">
                <button onclick="printInvoice()" class="invoice_btn">
                    <i class="fa fa-print"></i> Print
                </button>
            </div>
        </div>

        <div class="invoice-innter">

            <!-- HEADER -->
            <table width="100%">
                <tr style="display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-between;">
                    <td width="50%">
                        <img src="{{public_asset($generalsetting->white_logo)}}" style="width: 80px">
                        <p><strong>Payment Method:</strong>
                            {{ strtoupper($order->payment?$order->payment->payment_method:'') }}
                        </p>

                        <p><strong>Invoice From:</strong></p>
                        <p>{{ $generalsetting->name }}</p>
                        <p>{{ $contact->hotline }}</p>
                        <p>{{ $contact->email }}</p>
                        <p>{{ $contact->address }}</p>
                    </td>

                    <td width="50%" >
                        <h3 style="color:#00aef0">INVOICE</h3>
                        <p>Invoice Date:
                            <strong>{{ $order->created_at->format('d-m-Y') }}</strong>
                        </p>
                        <p>Invoice No:
                            <strong>{{ $order->invoice_id }}</strong>
                        </p>

                        <br>
                        <p><strong>Invoice To:</strong></p>
                        <p>{{ $order->shipping?$order->shipping->name:'' }}</p>
                        <p>{{ $order->shipping?$order->shipping->phone:'' }}</p>
                       
                        <p>{{ $order->shipping?$order->shipping->area:'' }}</p>
                    </td>
                </tr>
            </table>

            <!-- PRODUCT TABLE -->
            <table class="table" width="100%" style="margin-top:20px">
                <thead style="background:#00aef0;color:#fff">
                    <tr>
                        <th>SL</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderdetails as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->product_name }}</td>
                        <td>৳{{ $item->sale_price }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>৳{{ $item->sale_price * $item->qty }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- TOTAL -->
            <table class="table" width="300" align="right">
                <tbody style="background:#00aef0;color:#fff">
                    <tr>
                        <td>SubTotal</td>
                        <td>৳{{ $subtotal }}</td>
                    </tr>
                    <tr>
                        <td>Shipping(+)</td>
                        <td>৳{{ $order->shipping_charge }}</td>
                    </tr>
                    <tr>
                        <td>Discount(-)</td>
                        <td>৳{{ $order->discount }}</td>
                    </tr>
                    <tr>
                        <td><strong>Final Total</strong></td>
                        <td>
                            <strong>
                                ৳{{ $subtotal + $order->shipping_charge - $order->discount }}
                            </strong>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div style="clear:both"></div>

            <!-- FOOTER -->
            <div style="text-align:center;border-top:1px solid #ddd;margin-top:20px;padding-top:10px">
                <h5>
                    <a href="{{route('page',['slug'=>'terms-condition'])}}">
                        Terms & Conditions
                    </a>
                </h5>
                <p style="font-style: italic;
    text-align: center;
    margin-top: 10px;">
                    * This is a computer generated invoice, no signature required.
                </p>
            </div>

        </div>
    </div>
</section>

<script>
function printInvoice(){
    window.print();
}
</script>

@endsection
