@extends('backEnd.layouts.master')
@section('title', 'In Complete Order')
@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                    </div>
                    <h4 class="page-title">In Complete Order</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->
        {{-- <a href="{{ route('products.create') }}" class="btn btn-danger rounded-pill"><i class="fe-shopping-cart"></i> Add
            Product</a> --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-8">
                                <!--<ul class="action2-btn">-->
                                <!--    <li><a href="{{ route('products.update_deals', ['status' => 1]) }}"-->
                                <!--            class="btn rounded-pill btn-success hotdeal_update"><i class="fe-thumbs-up"></i>-->
                                <!--            Deal</a></li>-->
                                <!--    <li><a href="{{ route('products.update_deals', ['status' => 0]) }}"-->
                                <!--            class="btn  rounded-pill btn-danger hotdeal_update"><i-->
                                <!--                class="fe-thumbs-down"></i> Deal</a></li>-->

                                <!--    <li><a href="{{ route('products.update_status', ['status' => 1]) }}"-->
                                <!--            class="btn rounded-pill btn-primary update_status"><i class="fe-thumbs-up"></i>-->
                                <!--            Active</a></li>-->
                                <!--    <li><a href="{{ route('products.update_status', ['status' => 0]) }}"-->
                                <!--            class="btn  rounded-pill btn-warning update_status"><i-->
                                <!--                class="fe-thumbs-down"></i> Inactive</a></li>-->
                                <!--</ul>-->
                            </div>
                            <div class="col-sm-4">
                                <form class="custom_form mb-2">
                                    <div class="form-group">
                                        <input type="text" name="keyword" placeholder="Search">
                                        <button class="btn  rounded-pill btn-info">Search</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table nowrap w-100">
                                <thead>
                                    <tr>
                                        <th style="width:5%">Sl</th>
                                        <th style="width: 15%">Name</th>
                                        <th style="width:30%">Products</th>
                                        <th style="width:20%">address</th>
                                        <th style="width:10%">Phone</th>
                                        <th style="width:10%">Time</th>
                                        <th style="width:10%">Status</th>
                                        <th style="width:10%">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($data as $key => $value)
                                        @php
                                            $cartProducts = json_decode($value->cart_data, true);
                                        @endphp

                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $value->name }}</td> <!-- Fixed this line -->
                                            <td>
                                                @if (!empty($cartProducts))
                                                    <ul class="list-unstyled mb-0">
                                                        @foreach ($cartProducts as $product)
                                                            <li class="d-flex align-items-center mb-1">
                                                                @if (!empty($product['image']))
                                                                    <img src="{{ public_asset($product['image']) }}"
                                                                        alt="{{ $product['name'] }}" width="40"
                                                                        height="40" class="me-2 rounded border">
                                                                @endif
                                                                <span>
                                                                    {{ $product['name'] ?? 'Unnamed Product' }}
                                                                    (Qty: {{ $product['qty'] ?? 1 }})
                                                                </span>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <span class="text-muted">No Products</span>
                                                @endif
                                            </td>
                                            <td>{{ $value->address }}</td>
                                            <td>{{ $value->phone }}</td>
                                            <td>
                                                {{ date('d-m-Y', strtotime($value->created_at)) }}<br>
                                                {{ date('h:i:s a', strtotime($value->created_at)) }}
                                            </td>
                                            <td>{{ $value->status ?? '' }}</td>
                                            <td>
                                                <div class="button-list custom-btn-list">
                                                    <form method="post" action="{{ route('incompleteorders.destroy') }}"
                                                        class="d-inline">
                                                        @csrf
                                                        <input type="hidden" value="{{ $value->id }}" name="hidden_id">
                                                        <button type="submit" class="delete-confirm" title="Delete">
                                                            <i class="fe-trash-2"></i>
                                                        </button>
                                                    </form>
<a href="{{ route('incompleteorders.order_create', ['id' => $value->id]) }}"
   title="Edit">
    <i class="fe-edit"></i>
</a>


                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                        <div class="custom-paginate">
                            {{ $data->links('pagination::bootstrap-4') }}
                        </div>
                    </div> <!-- end card body-->
                </div> <!-- end card -->
            </div><!-- end col-->
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $(".checkall").on('change', function() {
                $(".checkbox").prop('checked', $(this).is(":checked"));
            });

            $(document).on('click', '.hotdeal_update', function(e) {
                e.preventDefault();
                var url = $(this).attr('href');
                console.log('url', url);
                var product = $('input.checkbox:checked').map(function() {
                    return $(this).val();
                });
                var product_ids = product.get();
                if (product_ids.length == 0) {
                    toastr.error('Please Select A Product First !');
                    return;
                }
                $.ajax({
                    type: 'GET',
                    url: url,
                    data: {
                        product_ids
                    },
                    success: function(res) {
                        if (res.status == 'success') {
                            toastr.success(res.message);
                            window.location.reload();
                        } else {
                            toastr.error('Failed something wrong');
                        }
                    }
                });
            });
            $(document).on('click', '.update_status', function(e) {
                e.preventDefault();
                var url = $(this).attr('href');
                var product = $('input.checkbox:checked').map(function() {
                    return $(this).val();
                });
                var product_ids = product.get();
                if (product_ids.length == 0) {
                    toastr.error('Please Select A Product First !');
                    return;
                }
                $.ajax({
                    type: 'GET',
                    url: url,
                    data: {
                        product_ids
                    },
                    success: function(res) {
                        if (res.status == 'success') {
                            toastr.success(res.message);
                            window.location.reload();
                        } else {
                            toastr.error('Failed something wrong');
                        }
                    }
                });
            });
            $(document).on('click', '.update_status', function(e) {
                e.preventDefault();
                var url = $(this).attr('href');
                var product = $('input.checkbox:checked').map(function() {
                    return $(this).val();
                });
                var product_ids = product.get();
                if (product_ids.length == 0) {
                    toastr.error('Please Select A Product First !');
                    return;
                }
                $.ajax({
                    type: 'GET',
                    url: url,
                    data: {
                        product_ids
                    },
                    success: function(res) {
                        if (res.status == 'success') {
                            toastr.success(res.message);
                            window.location.reload();
                        } else {
                            toastr.error('Failed something wrong');
                        }
                    }
                });
            });


        })
    </script>
@endsection
