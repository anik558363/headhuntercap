@extends('backEnd.layouts.master')
@section('title', 'Dashboard')
@section('css')
    <!-- Plugins css -->
    <link href="{{ asset('backEnd/') }}/assets/libs/flatpickr/flatpickr.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backEnd/') }}/assets/libs/selectize/css/selectize.bootstrap3.css" rel="stylesheet"
        type="text/css" />

@endsection
@section('content')


@php


    $today_total = \App\Models\Order::whereDate('created_at', \Carbon\Carbon::today())->get()->sum('amount');

    $all_total = \App\Models\Order::get()->sum('amount');
    


    
@endphp



    <!-- Start Content-->
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">

                    </div>
                    <h4 class="page-title">Dashboard</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

       <div class="row">
            <div class="col-md-6 col-xl-3">
                <div class="widget-rounded-circle card">
                    <div class="card-body" style="background: #62B206;
">
                        <div class="row">

                            <div class="col-6">
                                <div class="avatar-lg rounded-circle bg-soft-primary border-primary border"
                                    style="background: #fff !important;">
                                    <i class="fe-shopping-cart font-22 avatar-title text-primary"></i>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="text-end">
                                    <h3 class="text-dark mt-1"><span data-plugin="counterup"
                                            style="color: #fff !important">{{ $total_order }}</span></h3>
                                    <p class="text-muted mb-1 text-truncate "
                                        style="color: #fff !important;
    font-size: 16px;
    font-weight: 700;">Total
                                        Order
                                    </p>
                                    <small class="text-muted d-block"
                                        style="color: #fff !important;
    font-size: 14px;
    font-weight: 700;">
                                        Total: ৳ {{ number_format($all_total, 2) }}
                                    </small>
                                </div>
                            </div>


                        </div> <!-- end row-->
                    </div>
                </div> <!-- end widget-rounded-circle-->
            </div> <!-- end col-->

            <div class="col-md-6 col-xl-3">
                <div class="widget-rounded-circle card">
                    <div class="card-body" style="background: #2196F3 !important;">
                        <div class="row">
                            <div class="col-6">
                                <div class="avatar-lg rounded-circle bg-soft-success border-success border"
                                    style="background: #fff !important;">
                                    <i class="fe-shopping-bag font-22 avatar-title text-success"></i>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-end">
                                    <h3 class="text-dark mt-1"><span data-plugin="counterup"
                                            style="color: #fff !important;">{{ $today_order }}</span>
                                    </h3>

                                    <p class="text-muted mb-1 text-truncate"
                                        style="color: #fff !important;
    font-size: 16px;
    font-weight: 700;">Today's
                                        Order</p>
                                    <small class="text-muted d-block"
                                        style="color: #fff !important;
    font-size: 14px;
    font-weight: 700;">
                                        Total: ৳ {{ number_format($today_total, 2) }}
                                    </small>
                                </div>
                            </div>
                        </div> <!-- end row-->
                    </div>
                </div> <!-- end widget-rounded-circle-->
            </div> <!-- end col-->

            <div class="col-md-6 col-xl-3">
                <div class="widget-rounded-circle card">
                    <div class="card-body" style="background: #9828C7 !important;">
                        <div class="row">
                            <div class="col-6">
                                <div class="avatar-lg rounded-circle bg-soft-info border-info border"
                                    style="background: #fff !important;">
                                    <i class="fe-database font-22 avatar-title text-info"></i>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-end">
                                    <h3 class="text-dark mt-1"><span data-plugin="counterup"
                                            style="color: #fff !important">{{ $total_product }}</span>
                                    </h3>
                                    <p class="text-muted mb-1 text-truncate" style="color: #fff !important">Products</p>
                                </div>
                            </div>
                        </div> <!-- end row-->
                    </div>
                </div> <!-- end widget-rounded-circle-->
            </div> <!-- end col-->


            <div class="col-md-6 col-xl-3">
                <div class="widget-rounded-circle card">
                    <div class="card-body" style="background: #c500bc !important;">
                        <div class="row">
                            <div class="col-6">
                                <div class="avatar-lg rounded-circle bg-soft-warning border-warning border"
                                    style="background: #fff !important;">
                                    <i class="fe-user font-22 avatar-title text-warning"></i>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-end">
                                    <h3 class="text-dark mt-1"><span data-plugin="counterup"
                                            style="color: #fff !important;">{{ $total_customer }}</span>
                                    </h3>
                                    <p class="text-muted mb-1 text-truncate" style="color: #fff !important;">Customer</p>
                                </div>
                            </div>
                        </div> <!-- end row-->
                    </div>
                </div> <!-- end widget-rounded-circle-->
            </div> <!-- end col-->
        </div>
        <!-- end row-->


        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <div class="dropdown float-end">
                            <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="mdi mdi-dots-vertical"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item">Edit Report</a>
                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item">Export Report</a>
                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item">Action</a>
                            </div>
                        </div>

                        <h4 class="header-title mb-3">Latest 50 Orders</h4>

                        <div class="table-responsive">
    <table class="table table-borderless table-hover table-nowrap table-centered m-0">

        <thead style="    background: #000; color: #fff;">
            <tr>
                <th>Id</th>
                <th>Image</th>
                <th>Invoice</th>
                <th>Amount</th>
                <th>Customer</th>
                <th>Date &amp; Time</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($latest_order as $order)
            
             @php
                                                $detail = $order->orderdetails->first();
                                            @endphp
                                            
                                            
                <tr>
                    {{-- Id --}}
                    <td>{{ $loop->iteration }}</td>

                    {{-- Image --}}
                    <td >
                         @php
                                                    $detailImage = $detail && $detail->image ? public_asset($detail->image) : asset('frontEnd/images/default.jpg');
                                                @endphp
                                                <img src="{{ $detailImage }}" alt="Order image" style="width:50px;height:50px;object-fit:cover;border-radius:6px;">
                    </td>

                    {{-- Invoice --}}
                    <td>{{ $order->invoice_id }}</td>

                    {{-- Amount --}}
                    <td>৳ {{ number_format($order->amount, 2) }}</td>

                    {{-- Customer --}}
                    <td>{{ $order->customer->name ?? '' }}</td>

                    {{-- Date & Time --}}
                    <td>
                        @if ($order->updated_at)
                            {{ $order->updated_at->format('d-m-Y') }}<br>
                            {{ $order->updated_at->format('h:i:s a') }}<br>
                            <small class="text-muted">
                                {{ $order->updated_at->diffForHumans() }}
                            </small>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>
</div>

                    </div>
                </div>
            </div> <!-- end col -->

            
        </div>
        <!-- end row -->


      



    </div> <!-- container -->
@endsection
@section('script')
    <!-- Plugins js-->
    <script src="{{ asset('backEnd/') }}/assets/libs/flatpickr/flatpickr.min.js"></script>
    <script src="{{ asset('backEnd/') }}/assets/libs/apexcharts/apexcharts.min.js"></script>
    <script src="{{ asset('backEnd/') }}/assets/libs/selectize/js/standalone/selectize.min.js"></script>

    <script>
        var colors = ["#f1556c"],
            dataColors = $("#total-revenue").data("colors");
        dataColors && (colors = dataColors.split(","));
        var options = {

                chart: {
                    height: 242,
                    type: "radialBar"
                },
                plotOptions: {
                    radialBar: {
                        hollow: {
                            size: "65%"
                        }
                    }
                },
                colors: colors,
                labels: ["Delivery"]
            },
            chart = new ApexCharts(document.querySelector("#total-revenue"), options);
        chart.render();
        colors = ["#1abc9c", "#4a81d4"];
        (dataColors = $("#sales-analytics").data("colors")) && (colors = dataColors.split(","));
        options = {
            series: [{
                name: "Revenue",
                type: "column",
                data: [
                    @foreach ($monthly_sale as $sale)
                        {{ $sale->amount }},
                    @endforeach
                ]
            }, {
                name: "Sales",
                type: "line",
                data: [
                    @foreach ($monthly_sale as $sale)
                        {{ $sale->amount }},
                    @endforeach
                ]
            }],
            chart: {
                height: 378,
                type: "line",
            },
            stroke: {
                width: [2, 3]
            },
            plotOptions: {
                bar: {
                    columnWidth: "50%"
                }
            },
            colors: colors,
            dataLabels: {
                enabled: !0,
                enabledOnSeries: [1]
            },
            labels: [
                @foreach ($monthly_sale as $sale)
                    {{ date('d', strtotime($sale->date)) }} + '-' + {{ date('m', strtotime($sale->date)) }} +
                        '-' + {{ date('Y', strtotime($sale->date)) }},
                @endforeach
            ],
            legend: {
                offsetY: 7
            },
            grid: {
                padding: {
                    bottom: 20
                }
            },
            fill: {
                type: "gradient",
                gradient: {
                    shade: "light",
                    type: "horizontal",
                    shadeIntensity: .25,
                    gradientToColors: void 0,
                    inverseColors: !0,
                    opacityFrom: .75,
                    opacityTo: .75,
                    stops: [0, 0, 0]
                }
            },
            yaxis: [{
                title: {
                    text: "Net Revenue"
                }
            }]
        };
        (chart = new ApexCharts(document.querySelector("#sales-analytics"), options)).render(), $("#dash-daterange")
            .flatpickr({
                altInput: !0,
                mode: "range",
            });
    </script>
@endsection
