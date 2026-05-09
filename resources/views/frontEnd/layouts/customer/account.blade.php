@extends('frontEnd.layouts.master')
@section('title', 'Customer Account')
@section('content')
   <section class="customer-section customer-section-margin">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="customer-sidebar">
                    @include('frontEnd.layouts.customer.sidebar')
                </div>
            </div>
            <div class="col-sm-12 col-lg-9">
                <div class="customer-content">
                    <h5 class="account-title">আমার একাউন্ট</h5>
                    <table class="table">
                        @php
                            $customer = \App\Models\Customer::with('cust_area')->find(
                                Auth::guard('customer')->user()->id,
                            );
                        @endphp
                        <tbody>
                            <tr>
                                <td>নাম</td>
                                <td>{{ $customer->name }}</td>
                            </tr>
                            <tr>
                                <td>ফোন</td>
                                <td>{{ $customer->phone }}</td>
                            </tr>
                            <tr>
                                <td>ইমেইল</td>
                                <td>{{ $customer->email }}</td>
                            </tr>
                            <tr>
                                <td>ঠিকানা</td>
                                <td>{{ $customer->address }}</td>
                            </tr>
                            <tr>
                                <td>জেলা</td>
                                <td>{{ $customer->district }}</td>
                            </tr>
                            <tr>
                                <td>এলাকা</td>
                                <td>{{ $customer->cust_area ? $customer->cust_area->area_name : '' }}</td>
                            </tr>
                            <tr>
                                <td>ছবি</td>
                                <td><img src="{{ public_asset($customer->image) }}" alt="" class="backend_img"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
@push('script')
    <script src="{{ asset('frontEnd/') }}/js/parsley.min.js"></script>
    <script src="{{ asset('frontEnd/') }}/js/form-validation.init.js"></script>
@endpush
