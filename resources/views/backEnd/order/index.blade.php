@extends('backEnd.layouts.master')
@section('title', $order_status->name . ' Order')
@section('content')
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <a href="{{ route('admin.order.create') }}" class="btn btn-danger rounded-pill"><i
                                class="fe-shopping-cart"></i> Add New</a>
                    </div>
                    <h4 class="page-title">{{ $order_status->name }} Order ({{ $order_status->orders_count }})</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->
        <div class="row order_page">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <ul class="action2-btn">
                                    <li><a data-bs-toggle="modal" data-bs-target="#asignUser"
                                            class="btn rounded-pill btn-success"><i class="fe-plus"></i> Assign User</a>
                                    </li>
                                    <li><a data-bs-toggle="modal" data-bs-target="#changeStatus"
                                            class="btn rounded-pill btn-primary"><i class="fe-plus"></i> Change Status</a>
                                    </li>
                                    {{-- <li><a href="{{ route('admin.order.bulk_destroy') }}"
                                            class="btn rounded-pill btn-danger order_delete"><i class="delete"></i> Delete
                                            All</a></li> --}}
                                    <li>
                                        <a href="{{ route('admin.order.bulk_destroy') }}"
                                            class="btn rounded-pill btn-danger order_delete">
                                            <i class="fas fa-trash-alt"></i> Delete All
                                        </a>
                                    </li>

                                     <li>
                                            <a href="{{ route('admin.order.order_print') }}"
                                                class="btn rounded-pill btn-info multi_order_print">
                                                <i class="fe-printer"></i>
                                                Print
                                            </a>
                                        </li>

                                    @if (($slug ?? '') === 'completed')



                                        @if ($steadfast)
                                            <li>
                                                <a href="javascript:void(0)"
                                                    data-url="{{ route('admin.bulk_courier', 'steadfast') }}"
                                                    class="btn rounded-pill btn-warning multi_order_courier">
                                                    <i class="fe-truck"></i> Steadfast
                                                </a>
                                            </li>
                                        @endif

                                        <li>
                                            <a data-bs-toggle="modal" data-bs-target="#pathao"
                                                class="btn rounded-pill btn-info open-pathao-modal">
                                                <i class="fe-truck"></i>
                                                Pathao
                                            </a>
                                        </li>

                                    @endif


                                </ul>
                            </div>
                            <div class="col-sm-6 mb-2">

                                {{-- উপরে কোথাও (বা সরাসরি action-এ) --}}
                                @php
                                    $currentSlug = request()->route('slug') ?? 'all';
                                @endphp


                                <form action="{{ route('admin.orders', ['slug' => $currentSlug]) }}" method="GET"
                                    class="no-print">
                                    <div class="row">
                                        <div class="col-sm-4 mb-2">
                                            <label class="form-label">Keyword</label>
                                            <input type="text" name="keyword" class="form-control"
                                                value="{{ request('keyword') }}">
                                        </div>
                                        <div class="col-sm-4 mb-2">
                                            <label class="form-label">Start Date</label>
                                            <input type="date" name="start_date" class="form-control"
                                                value="{{ request('start_date') }}">
                                        </div>
                                        <div class="col-sm-4 mb-2">
                                            <label class="form-label">End Date</label>
                                            <input type="date" name="end_date" class="form-control"
                                                value="{{ request('end_date') }}">
                                        </div>
                                        <div class="col-sm-12">
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                            <a href="{{ route('admin.orders', ['slug' => 'all']) }}"
                                                class="btn btn-danger">Reset</a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="datatable-buttons" class="table table-striped w-100">
                                <thead>
                                    <tr style="    background: #000; color: #fff;">
                                        <th style="width:2%">
                                            <div class="form-check">
                                                <label class="form-check-label">
                                                    <input type="checkbox" class="form-check-input checkall" value="">
                                                </label>
                                            </div>
                                        </th>
                                        <th style="width:2%">SL</th>
                                        <th style="width:6%">Image</th>
                                        <th style="width:2%">Quantity</th>
                                        <th style="width:8%">Invoice</th>
                                        <th style="width:8%">FC Ratio</th>
                                        <th style="width: 8%"> Data </th>
                                        <th style="width:15%">Last Updated</th>
                                        <th style="width:20%">Customer Description</th>
                                        <!--<th style="width:10%">Address</th>-->
                                        <!--<th style="width:10%">Phone</th>-->
                                        <!--<th style="width:10%">Email</th>-->
                                        <th style="width:10%">Assign</th>
                                        <!--<th style="width:5%">COD Cost</th>-->
                                        <!--<th style="width:5%">COD Amount</th>-->
                                        <!--<th style="width:5%">Additional Type</th>-->
                                        <!--<th style="width:5%">Additional Cost</th>-->
                                        <!--<th style="width:5%">Courier Cost</th>-->
                                        <th style="width:10%">Amount</th>

                                        <th style="width:5%"> Note </th>

                                        <th style="width:5%">Status</th>
                                        <th style="width:13%">Action</th>
                                    </tr>
                                </thead>

                                <tbody>


                                    @foreach ($show_data as $key => $value)
                                        <tr>
                                            @php
                                                $detail = $value->orderdetails->first();
                                            @endphp
                                            <td><input type="checkbox" class="checkbox" value="{{ $value->id }}">
                                            </td>
                                            <td>{{ $loop->iteration }}</td>

                                            <td>
                                                @php
                                                    $detail = $value->orderdetails->first();
                                                    $detailImage =
                                                        $detail && $detail->image
                                                            ? public_asset($detail->image)
                                                            : asset('frontEnd/images/default.jpg');

                                                    $productName =
                                                        $detail->product_name ??
                                                        ($detail->product->name ??
                                                            ($detail->product->product_name ?? 'No Product'));
                                                @endphp

                                                <img src="{{ $detailImage }}" alt="Order image"
                                                    style="width:50px;height:50px;object-fit:cover;border-radius:6px;">

                                                <br>

                                                <span style="font-size:12px;font-weight:600;">
                                                    {{ $productName }}
                                                </span>
                                            </td>

                                            <td>
                                                {{ $detail->qty ?? ($detail->quantity ?? 0) }}
                                            </td>

                                            <td>{{ $value->invoice_id }}</td>
                                            <td>
                                                <form method="post" action="{{ route('admin.order.ratio') }}"
                                                    class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{ $value->id }}">
                                                    <input type="hidden" name="phone"
                                                        value="{{ $value->shipping->phone ?? '' }}">
                                                    <button type="submit"
                                                        style="border:0;background:none;color:#007bff;">
                                                        Check
                                                    </button>
                                                </form>

                                                @if ($value->success_ratio !== null)
                                                    <div style="font-size:12px;margin-top:6px;line-height:1.5;">
                                                        <div><b>Success:</b> {{ $value->success_ratio }}%</div>
                                                        <div><b>Total:</b> {{ $value->total_parcel ?? 0 }}</div>
                                                        <div><b>Delivered:</b> {{ $value->delivered ?? 0 }}</div>
                                                        <div><b>Cancelled:</b> {{ $value->cancelled ?? 0 }}</div>
                                                        <div><b>Pending:</b> {{ $value->pending ?? 0 }}</div>
                                                        <div><b>Return:</b> {{ $value->return_ratio ?? 0 }}%</div>
                                                    </div>
                                                @endif

                                            </td>

                                            <td>
                                                {{ date('d-m-Y', strtotime($value->created_at)) }},<br>
                                                {{ date('h:i:s a', strtotime($value->created_at)) }},<vr>
                                                    {{ \Carbon\Carbon::parse($value->created_at)->diffForHumans() }}

                                            </td>

                                            <td>
                                                {{ date('d-m-Y', strtotime($value->updated_at)) }},<br>
                                                {{ date('h:i:s a', strtotime($value->updated_at)) }},<vr>
                                                    {{ \Carbon\Carbon::parse($value->updated_at)->diffForHumans() }}

                                            </td>
                                            <td>{{ $value->shipping->name ?? '' }}, {{ $value->shipping->address ?? '' }},
                                                {{ $value->shipping->phone ?? '' }}</td>
                                            <!--<td>-->
                                            <!--    <p>{{ $value->shipping->address ?? '' }}</p>-->
                                            <!--</td>-->
                                            <!--<td>{{ $value->shipping->phone ?? '' }}</td>-->
                                            <!--<td>{{ $value->shipping->email ?? 'No Email' }}</td>-->
                                            <td>{{ $value->user->name ?? 'Not Assign' }}</td>

                                            {{-- Assuming only one orderdetails entry to match columns --}}
                                            <!--<td>{{ $detail && $detail->cod ? $detail->cod . ' %' : '00' }}</td>-->
                                            <!--<td>{{ $detail && $detail->cod_value ? $detail->cod_value . ' %' : '00' }}</td>-->
                                            <!--<td>-->
                                            <!--    @if ($detail && $detail->addi_percentage)
    -->
                                            <!--        {{ $detail->addi_percentage }}%-->
                                        <!--    @else-->
                                            <!--        Fixed-->
                                            <!--
    @endif-->
                                            <!--</td>-->
                                            <!--<td>{{ $detail && $detail->additional_cost ? $detail->additional_cost : '00' }}-->
                                            <!--</td>-->
                                            <!--<td>{{ $detail && $detail->courier_cost ? $detail->courier_cost : '00' }}</td>-->

                                            <td>৳{{ $value->amount }}</td>
                                            <td>{{ $value->note ?? '' }}</td>
                                            <td>{{ $value->status->name ?? '' }}</td>
                                            <td>
                                                <div class="button-list custom-btn-list"
                                                    style="display: flex;
    align-items: center;
    justify-content: center;">
                                                    <a href="{{ route('admin.order.invoice', ['invoice_id' => $value->invoice_id]) }}"
                                                        title="Invoice"><i class="fe-eye"></i></a>
                                                    <a href="{{ route('admin.order.process', ['invoice_id' => $value->invoice_id]) }}"
                                                        title="Process"><i class="fe-settings"></i></a>
                                                    <a href="{{ route('admin.order.edit', ['invoice_id' => $value->invoice_id]) }}"
                                                        title="Edit"><i class="fe-edit"></i></a>

                                                    <form method="post" action="{{ route('admin.order.destroy') }}"
                                                        class="d-inline">
                                                        @csrf
                                                        <input type="hidden" value="{{ $value->id }}"
                                                            name="id">
                                                        <button type="submit" title="Delete" class="delete-confirm"><i
                                                                class="fe-trash-2"></i></button>
                                                    </form>
                                                    @php $isCompleteOrder = (int) ($value->is_complete_order ?? 0) === 1; @endphp
                                                    <!--<button type="button" -->
                                                    <!--    title="Send to Dropshipping"-->
                                                    <!--    class="btn btn-send-dropshipping"-->
                                                    <!--    data-order-id="{{ $value->id }}"-->
                                                    <!--    data-url="{{ route('admin.order.send_dropshipping') }}"-->
                                                    <!--    @if ($isCompleteOrder)
    disabled
    @endif-->
                                                    <!--    style="-->
                                                    <!--        white-space: nowrap !important;-->
                                                    <!--        padding: 8px 16px !important;-->
                                                    <!--        border-radius: 9999px !important;-->
                                                    <!--        background-color: {{ $isCompleteOrder ? '#10b981' : '#4f46e5' }} !important;-->
                                                    <!--        color: #ffffff !important;-->
                                                    <!--        border: none !important;-->
                                                    <!--        font-size: 14px !important;-->
                                                    <!--        font-weight: 500 !important;-->
                                                    <!--        display: inline-flex !important;-->
                                                    <!--        align-items: center !important;-->
                                                    <!--        gap: 6px !important;-->
                                                    <!--        cursor: {{ $isCompleteOrder ? 'not-allowed' : 'pointer' }} !important;-->
                                                    <!--        opacity: {{ $isCompleteOrder ? '0.7' : '1' }} !important;-->
                                                    <!--    ">-->
                                                    <!--    <span class="btn-text">{{ $isCompleteOrder ? 'Sent ✓' : 'Send FB' }}</span>-->
                                                    <!--    <span class="btn-loader" style="display: none;">-->
                                                    <!--        <i class="fa fa-spinner fa-spin"></i>-->
                                                    <!--    </span>-->
                                                    <!--    <i class="fe-upload btn-icon"></i>-->
                                                    <!--</button>-->
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="custom-paginate">
                            {{ $show_data->links('pagination::bootstrap-4') }}
                        </div>
                    </div> <!-- end card body-->

                </div> <!-- end card -->
            </div><!-- end col-->
        </div>
    </div>

    <!-- Assign User Start -->
    <div class="modal fade" id="asignUser" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Assign User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.order.assign') }}" id="order_assign">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <select name="user_id" id="user_id" class="form-control">
                                <option value="">Select..</option>
                                @foreach ($users as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Assign User End-->

    <!-- Change Status Start -->
    <div class="modal fade" id="changeStatus" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Assign User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.order.status') }}" id="order_status_form">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <select name="order_status" id="order_status" class="form-control">
                                <option value="">Select..</option>
                                @foreach ($orderstatus as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Change Status End-->

    <!-- Pathao courier start -->
    <div class="modal fade" id="pathao" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Pathao Courier</h5>
                    <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('admin.order.pathao') }}" id="order_sendto_pathao" method="GET">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="pathaostore" class="form-label">Store</label>
                            <select name="pathaostore" id="pathaostore" class="pathaostore form-control">
                                <option value="">Select Store...</option>
                                @if (isset($pathaostore['data']['data']))
                                    @foreach ($pathaostore['data']['data'] as $key => $store)
                                        <option value="{{ $store['store_id'] }}">{{ $store['store_name'] }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @error('pathaostore')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group mt-3">
                            <label for="pathaocity" class="form-label">City</label>
                            <select name="pathaocity" id="pathaocity" class="chosen-select pathaocity form-control"
                                style="width:100%">
                                <option value="">Select City...</option>
                                @if (isset($pathaocities['data']['data']))
                                    @foreach ($pathaocities['data']['data'] as $key => $city)
                                        <option value="{{ $city['city_id'] }}">{{ $city['city_name'] }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @error('pathaocity')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group mt-3">
                            <label class="form-label">Zone</label>
                            <select name="pathaozone" id="pathaozone" class="pathaozone chosen-select form-control"
                                style="width:100%"></select>
                            @error('pathaozone')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group mt-3">
                            <label class="form-label">Area</label>
                            <select name="pathaoarea" id="pathaoarea" class="pathaoarea chosen-select form-control"
                                style="width:100%"></select>
                            @error('pathaoarea')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        {{-- এখানে hidden inputs ইনজেক্ট হবে --}}
                        <div id="pathao_selected_ids"></div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        {{-- IMPORTANT: এখানে multi_order_courier ক্লাস নেই --}}
                        <button type="submit" class="btn btn-success">Send TO Pathao</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <!-- Pathao courier end -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    {{-- Bootstrap 5 modal events প্রয়োজন হলে --}}
    <script>
        $(document).ready(function() {

            // ✅ Check All
            $(".checkall").on('change', function() {
                $(".checkbox").prop('checked', $(this).is(":checked"));
            });

            // ✅ Helper: get selected order ids
            function getSelectedOrderIds() {
                var order_ids = [];
                $("input.checkbox:checked").each(function() {
                    order_ids.push($(this).val());
                });
                return order_ids;
            }

            // ✅ Assign User
            $(document).on('submit', 'form#order_assign', function(e) {
                e.preventDefault();
                var url = $(this).attr('action');
                var user_id = $('#user_id').val();
                var order_ids = getSelectedOrderIds();

                if (order_ids.length === 0) {
                    toastr.error('Please select at least one order!');
                    return;
                }

                $.ajax({
                    type: 'GET',
                    url: url,
                    data: {
                        _token: '{{ csrf_token() }}',
                        user_id: user_id,
                        order_ids: order_ids
                    },
                    success: function(res) {
                        if (res.status === 'success') {
                            toastr.success(res.message);
                            window.location.reload();
                        } else {
                            toastr.error('Something went wrong!');
                        }
                    }
                });
            });

            // ✅ Change Order Status
            $(document).on('submit', 'form#order_status_form', function(e) {
                e.preventDefault();
                var url = $(this).attr('action');
                var order_status = $('#order_status').val();
                var order_ids = getSelectedOrderIds();

                if (order_ids.length === 0) {
                    toastr.error('Please select at least one order!');
                    return;
                }

                $.ajax({
                    type: 'Get',
                    url: url,
                    data: {
                        _token: '{{ csrf_token() }}',
                        order_status: order_status,
                        order_ids: order_ids
                    },
                    success: function(res) {
                        if (res.status === 'success') {
                            toastr.success(res.message);
                            window.location.reload();
                        } else {
                            toastr.error('Something went wrong!');
                        }
                    }
                });
            });

            // ✅ Bulk Delete
            $(document).on('click', '.order_delete', function(e) {
                e.preventDefault();
                var url = $(this).attr('href');
                var order_ids = getSelectedOrderIds();

                if (order_ids.length === 0) {
                    toastr.error('Please select at least one order!');
                    return;
                }

                $.ajax({
                    type: 'GET',
                    url: url,
                    data: {
                        _token: '{{ csrf_token() }}',
                        order_ids: order_ids
                    },
                    success: function(res) {
                        if (res.status === 'success') {
                            toastr.success(res.message);
                            window.location.reload();
                        } else {
                            toastr.error('Something went wrong!');
                        }
                    }
                });
            });

            // ✅ Multi Print
            $(document).on('click', '.multi_order_print', function(e) {
                e.preventDefault();
                var url = $(this).attr('href');
                var order_ids = getSelectedOrderIds();

                if (order_ids.length === 0) {
                    toastr.error('Please select at least one order!');
                    return;
                }

                $.ajax({
                    type: 'GET',
                    url: url,
                    data: {
                        _token: '{{ csrf_token() }}',
                        order_ids: order_ids
                    },
                    success: function(res) {
                        if (res.status === 'success') {
                            var myWindow = window.open("", "_blank");
                            myWindow.document.write(res.view);
                        } else {
                            toastr.error('Something went wrong!');
                        }
                    }
                });
            });

            // ✅ Steadfast (existing flow, works with link + AJAX)
            // $(document).on('click', '.multi_order_courier', function(e) {
            //     // Note: এই হ্যান্ডলারটা কেবল Steadfast-এর লিংকের জন্য।
            //     // Pathao submit বাটনে এই ক্লাস নেই, তাই কনফ্লিক্ট হবে না।
            //     e.preventDefault();
            //     var url = $(this).attr('href');
            //     var order_ids = getSelectedOrderIds();

            //     if (order_ids.length === 0) {
            //         toastr.error('Please select at least one order!');
            //         return;
            //     }

            //     $.ajax({
            //         type: 'GET',
            //         url: url,
            //         data: {
            //             _token: '{{ csrf_token() }}',
            //             order_ids: order_ids
            //         },
            //         success: function(res) {
            //             if (res.status === 'success') {
            //                 toastr.success(res.message);
            //                 window.location.reload();
            //             } else {
            //                 toastr.error(res.message || 'Something went wrong!');
            //             }
            //         }
            //     });
            // });

            $(document).on('click', '.multi_order_courier', function(e) {
                e.preventDefault();

                var url = $(this).data('url');
                var order_ids = getSelectedOrderIds();

                if (order_ids.length === 0) {
                    toastr.error('Please select at least one order!');
                    return;
                }

                $.ajax({
                    type: 'GET',
                    url: url,
                    data: {
                        _token: '{{ csrf_token() }}',
                        order_ids: order_ids
                    },
                    success: function(res) {
                        if (res.status === 'success') {
                            toastr.success(res.message);
                            window.location.reload();
                        } else {
                            toastr.error(res.message || 'Something went wrong!');
                        }
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || 'Request failed!');
                    }
                });
            });


            // ✅ Pathao modal open: inject selected order ids as hidden inputs
            // modal খুলবার ট্রিগারে ক্লিক করলে আগে চেক করা হবে
            $(document).on('click', '.open-pathao-modal', function(e) {
                var order_ids = getSelectedOrderIds();
                if (order_ids.length === 0) {
                    e.preventDefault(); // modal ওপেন বন্ধ
                    toastr.error('Please select at least one order!');
                    return false;
                }
            });

            // Bootstrap 5 modal show event: hidden inputs ইনজেক্ট করা
            var pathaoModal = document.getElementById('pathao');
            if (pathaoModal) {
                pathaoModal.addEventListener('show.bs.modal', function(event) {
                    var order_ids = getSelectedOrderIds();
                    var $holder = $('#pathao_selected_ids');
                    $holder.empty(); // reset

                    if (order_ids.length === 0) {
                        // সেফগার্ড: যদি সরাসরি JS দিয়ে খোলার চেষ্টা হয়
                        toastr.error('Please select at least one order!');
                        event.preventDefault();
                        return false;
                    }

                    // Laravel-friendly array inputs: order_ids[]
                    order_ids.forEach(function(id) {
                        $holder.append('<input type="hidden" name="order_ids[]" value="' + id +
                            '">');
                    });
                });
            }

            // ✅ Pathao form submit (pure form POST via AJAX)
            $(document).on('submit', '#order_sendto_pathao', function(e) {
                e.preventDefault();
                var url = $(this).attr('action');
                var form = $(this);

                // sanity check: hidden ids আছে তো?
                if ($('#pathao_selected_ids input[name="order_ids[]"]').length === 0) {
                    toastr.error('Please select at least one order!');
                    return;
                }

                $.ajax({
                    type: 'GET',
                    url: url,
                    data: form.serialize(), // @csrf + pathao fields + order_ids[]
                    success: function(res) {
                        if (res.status === 'success') {
                            toastr.success(res.message || 'Orders sent to Pathao successfully');
                            // চাইলে modal close
                            var modalEl = document.getElementById('pathao');
                            var modal = bootstrap.Modal.getInstance(modalEl);
                            if (modal) modal.hide();
                            window.location.reload();
                        } else {
                            toastr.error(res.message || 'Something went wrong!');
                        }
                    },
                    error: function(xhr) {
                        let msg = 'Request failed!';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        toastr.error(msg);
                    }
                });
            });

            // ✅ Send to Dropshipping AJAX with loader and error handling
            $(document).on('click', '.btn-send-dropshipping', function(e) {
                e.preventDefault();

                var $btn = $(this);
                var orderId = $btn.data('order-id');
                var url = $btn.data('url');

                // Prevent double click
                if ($btn.hasClass('loading')) {
                    return;
                }

                var proceed = function() {
                    // Show loader
                    $btn.addClass('loading');
                    $btn.find('.btn-text').hide();
                    $btn.find('.btn-icon').hide();
                    $btn.find('.btn-loader').show();
                    $btn.prop('disabled', true);
                    $btn.css('opacity', '0.7');

                    $.ajax({
                        type: 'POST',
                        url: url,
                        data: {
                            _token: '{{ csrf_token() }}',
                            order_id: orderId
                        },
                        success: function(res) {
                            // Hide loader
                            $btn.removeClass('loading');
                            $btn.find('.btn-text').show();
                            $btn.find('.btn-icon').show();
                            $btn.find('.btn-loader').hide();
                            $btn.prop('disabled', false);
                            $btn.css('opacity', '1');

                            if (res.status === 'success') {
                                toastr.success(res.message ||
                                    'Order sent to dropshipping successfully!');
                                // Change button to indicate success
                                $btn.css('background-color', '#10b981');
                                $btn.find('.btn-text').text('Sent ✓');
                                $btn.prop('disabled', true);
                            } else {
                                toastr.error(res.message ||
                                    'Failed to send order to dropshipping!');
                            }
                        },
                        error: function(xhr) {
                            // Hide loader
                            $btn.removeClass('loading');
                            $btn.find('.btn-text').show();
                            $btn.find('.btn-icon').show();
                            $btn.find('.btn-loader').hide();
                            $btn.prop('disabled', false);
                            $btn.css('opacity', '1');

                            let msg = 'Request failed! Please try again.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                msg = xhr.responseJSON.message;
                            } else if (xhr.status === 422) {
                                msg = 'Validation error. Please check your data.';
                            } else if (xhr.status === 500) {
                                msg = 'Server error. Please try again later.';
                            } else if (xhr.status === 0) {
                                msg = 'Network error. Please check your connection.';
                            }
                            toastr.error(msg);
                        }
                    });
                };

                if (typeof Swal !== 'undefined' && Swal && typeof Swal.fire === 'function') {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: 'You want to send this order to EFB.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, send',
                        cancelButtonText: 'Cancel',
                        reverseButtons: true,
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            proceed();
                        }
                    });
                } else {
                    if (window.confirm('Are you sure you want to send this order to EFB?')) {
                        proceed();
                    }
                }
            });

        });
    </script>

@endsection
