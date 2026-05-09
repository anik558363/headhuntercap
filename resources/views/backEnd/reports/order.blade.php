@extends('backEnd.layouts.master')
@section('title', 'Order Report')
@section('content')
@section('css')
    <link href="{{ asset('backEnd') }}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backEnd/') }}/assets/libs/flatpickr/flatpickr.min.css" rel="stylesheet" type="text/css" />
    <style>
        p {
            margin: 0;
        }

        @page {
            margin: 50px 0px 0px 0px;
        }

        @media print {
            td {
                font-size: 18px;
            }

            p {
                margin: 0;
            }

            title {
                font-size: 25px;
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
@endsection
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Order Report</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form class="no-print">
                        <div class="row">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="keyword" class="form-label">Keyword</label>
                                    <input type="text" value="{{ request()->get('keyword') }}" class="form-control"
                                        name="keyword">
                                </div>
                            </div>
                            <!--col-sm-3-->
                            <div class="col-sm-3">
                                <div class="form-group mb-3">
                                    <label for="user_id" class="form-label">Assign User </label>
                                    <select class="form-control select2 @error('user_id') is-invalid @enderror"
                                        name="user_id" value="{{ old('user_id') }}">
                                        <option value="">Select..</option>
                                        @foreach ($users as $key => $value)
                                            <option value="{{ $value->id }}"
                                                @if (request()->get('user_id') == $value->id) selected @endif>{{ $value->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <!-- col end -->
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="start_date" class="form-label">Start Date</label>
                                    <input type="date" value="{{ request()->get('start_date') }}"
                                        class="form-control flatdate" name="start_date">
                                </div>
                            </div>
                            <!--col-sm-3-->
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="end_date" class="form-label">End Date</label>
                                    <input type="date" value="{{ request()->get('end_date') }}"
                                        class="form-control flatdate" name="end_date">
                                </div>
                            </div>
                            <!--col-sm-3-->
                            <div class="col-sm-12">
                                <div class="form-group mb-3">
                                    <button class="btn btn-primary">Submit</button>
                                    <a href="{{ route('admin.order_report') }}" class="btn btn-danger">Reset</a>
                                </div>
                            </div>
                            <!-- col end -->
                        </div>
                    </form>
                    <div class="row mb-3">
                        <div class="col-sm-6 no-print">
                            {{ $orders->links('pagination::bootstrap-4') }}
                        </div>
                        <div class="col-sm-6">
                            <div class="export-print text-end">
                                <!-- Trigger Button for Modal -->
                                <button class="no-print btn btn-success" id="open-modal-button">Update Costs</button>
                                <button onclick="printFunction()"class="no-print btn btn-success"><i
                                        class="fa fa-print"></i> Print</button>
                                <button id="export-excel-button" class="no-print btn btn-info"><i
                                        class="fas fa-file-export"></i> Export</button>
                            </div>
                        </div>
                    </div>
                    <div id="content-to-export">
                        <div class="table-responsive">
                            <table class="table nowrap w-100">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="select-all"> Select All</th>
                                        <!-- Select All checkbox -->
                                        <th style="width:5%">Invoice</th>
                                        <th style="width:20%">Customer</th>
                                        <th style="width:20%">Phone</th>
                                        <th style="width:30%">Product</th>
                                        <th style="width:10%">Purchase</th>
                                        <th style="width:10%">Sale</th>
                                        <th style="width:10%">COD Cost</th>
                                        <th style="width:10%">COD Amount</th>
                                        <th style="width:10%">Additional Type</th>
                                        <th style="width:10%">Additional Cost</th>
                                        <th style="width:10%">Courier Cost</th>
                                        <th style="width:10%">Qty</th>
                                        <th style="width:10%">Total</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php
                                        $total_purchase = 0;
                                        $total_qty = 0;
                                        $total_sale = 0;
                                        $additional_cost = 0;
                                        $total_courier_cost = 0;
                                        $total_cod = 0;
                                    @endphp

{{-- {{ dd($orders) }} --}}

                                    @foreach ($orders as $key => $value)
                                        <tr>
                                            <td><input type="checkbox" class="order-checkbox"
                                                    data-id="{{ $value->id }}"></td> <!-- Row checkbox -->
                                            <td>{{ $value->order ? $value->order->invoice_id : '' }}</td>
                                            <td>{{ $value->shipping ? $value->shipping->name : '' }}</td>
                                            <td>{{ $value->shipping ? $value->shipping->phone : '' }}</td>
                                            <td>{{ $value->product_name }}</td>
                                            <td>{{ $value->purchase_price }}</td>
                                            <td>{{ $value->sale_price }}</td>
                                            <td>{{ $value->cod }}%</td>
                                            <td>{{ $value->cod_value ?? '00' }}</td>
                                            <td>
                                                @if ($value->addi_percentage)
                                                    {{ $value->addi_percentage }}%
                                                @else
                                                    Fixed
                                                @endif
                                            </td>

                                            <td>{{ $value->additional_cost ?? '00' }}</td>
                                            <td>{{ $value->courier_cost ?? '00' }}</td>
                                            <td>{{ $value->qty }}</td>
                                            <td>{{ $value->qty * $value->sale_price }}</td>
                                        </tr>
                                        @php
                                            $total_purchase += $value->qty * $value->purchase_price;

                                            $total_courier_cost += $value->courier_cost;
                                            $total_cod = $value->cod_value;
                                            $total_qty += $value->qty;
                                            $total_sale += $value->qty * $value->sale_price;
                                            $additional_cost += $value->qty * $value->additional_cost;
                                        @endphp
                                    @endforeach
                                </tbody>
                            </table>

                            <div class="container my-5">
                                <!--Overview Section-->
                                <div class="row justify-content-center">
                                    <div class="col-md-6">
                                        <div class="card shadow-lg">
                                            <div class="card-header bg-primary text-white text-center"
                                                style="padding:10px;">
                                                <h3 class="text-white">Financial Overview</h3>
                                            </div>
                                            <div class="card-body">
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <p class="font-weight-bold">Total Purchase:</p>
                                                        <p class="text-muted">৳{{ $total_purchase }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="font-weight-bold">Total Sales:</p>
                                                        <p class="text-muted">৳{{ $total_sale }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="font-weight-bold">Total COD Cost:</p>
                                                        <p class="text-muted">৳{{ $total_cod }}</p>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <p class="font-weight-bold">Additional Cost:</p>
                                                        <p class="text-warning">৳{{ $additional_cost }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="font-weight-bold">Total Courier Cost:</p>
                                                        <p class="text-success">৳{{ $total_courier_cost }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="font-weight-bold">Total Profit:</p>
                                                        <p class="text-success">
                                                            ৳{{ number_format($total_sales - ($total_purchase + $additional_cost + $total_courier_cost), 2) }}
                                                        </p>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--End Overview Section-->
                            </div>

                        </div>

                    </div>
                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->

        <!-- Modal -->
        <div class="modal fade" id="updateCostsModal" tabindex="-1" role="dialog"
            aria-labelledby="updateCostsModalLabel" aria-hidden="true">

            <div class="modal-dialog" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="updateCostsModalLabel">Update Costs</h5>

                    </div>
                    <div class="modal-body">
                        <!-- Form inside Modal -->
                        <div class="row no-print mt-4">
                            <div class="col-md-12">
                                <label for="additional-cost">Additional Cost
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is-percentage">
                                        <label class="form-check-label" for="is-percentage">
                                            Is Percentage
                                        </label>
                                    </div>
                                </label>
                                <input type="number" class="form-control" id="additional-cost"
                                    placeholder="Enter new additional cost" min="0">
                            </div>
                            <div class="col-md-12">
                                <label for="courier-cost">Courier Cost</label>
                                <input type="number" class="form-control" id="courier-cost"
                                    placeholder="Enter new courier cost" min="0">
                            </div>
                            <div class="col-md-12">
                                <label for="cod">COD Cost</label>
                                <input type="number" class="form-control" id="cod"
                                    placeholder="Enter new COD cost" min="0">
                            </div>
                            <div class="col-md-12 mt-3">
                                <button class="btn btn-success" id="update-selected">Update Selected</button>
                                <button type="button" id="test" class="no-print btn btn-success">
                                    Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
@section('script')
<script src="{{ asset('backEnd/') }}/assets/libs/select2/js/select2.min.js"></script>
<script src="{{ asset('backEnd/') }}/assets/js/pages/form-advanced.init.js"></script>
<script src="{{ asset('backEnd/') }}/assets/libs/flatpickr/flatpickr.min.js"></script>
<script src="https://cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>

<script type="text/javascript">
    $(document).ready(function() {
        // Open the Modal when the "Update Costs" button is clicked
        $('#open-modal-button').click(function() {
            $('#updateCostsModal').modal('show'); // Show the modal
        });

        $('#test').click(function() {
            $('#updateCostsModal').modal('hide');
        });



        // Update the selected rows with new values (same functionality as before)
        $('#update-selected').click(function() {
            var additionalCost = $('#additional-cost').val();
            var courierCost = $('#courier-cost').val();
            var cod = $('#cod').val();
            // Check if the IsPercentage checkbox is checked
            var isPercentage = $('#is-percentage').prop('checked');

            if (!additionalCost && !courierCost && !cod) {
                alert('Please enter at least one value to update.');
                return;
            }

            var selectedIds = [];
            $('.order-checkbox:checked').each(function() {
                selectedIds.push($(this).data('id'));
            });

            if (selectedIds.length === 0) {
                alert('Please select at least one order.');
                return;
            }

            $.ajax({
                url: '{{ route('admin.update_order_costs') }}', // You need to define this route in your Laravel controller
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    ids: selectedIds,
                    additional_cost: additionalCost,
                    courier_cost: courierCost,
                    cod: cod,
                    is_percentage: isPercentage
                },
                success: function(response) {
                    if (response.success) {
                        alert('Selected orders have been updated successfully!');
                        location.reload(); // Reload the page to reflect the changes
                    } else {
                        alert('An error occurred while updating the orders.');
                    }
                },
                error: function(xhr, status, error) {
                    alert('An error occurred. Please try again.');
                }
            });
        });
    });


    // $(document).ready(function () {
    //     $('.select2').select2();
    //     flatpickr(".flatdate", {});
    // });
</script>
<script>
    function printFunction() {
        window.print();
    }
</script>
<script>
    $(document).ready(function() {
        $('#export-excel-button').on('click', function() {
            var contentToExport = $('#content-to-export').html();
            var tempElement = $('<div>');
            tempElement.html(contentToExport);
            tempElement.find('.table').table2excel({
                exclude: ".no-export",
                name: "Order Report"
            });
        });
    });
</script>

@endsection
