@extends('frontEnd.layouts.master')
@section('title', 'Order Track Result')
@section('content')
    <section class="auth-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-6">
                    @foreach ($order as $key => $value)
                    
                    
         
                    
              
                        <div class="form-content">
                            <p class="auth-title">অর্ডার ট্র্যাকের ফলাফল</p>
                            <div class="track_info">
                                <ul>
                                    <li><span>চালান নম্বর:</span> {{ $value->invoice_id }} </li>
                                    <li><span>তারিখ:</span> {{ $value->created_at }} </li>
                                    <li><span>অবস্থা:</span>
                                        {{ App\Models\Orderstatus::where('id', $value->order_status)->first()->name }} </li>
                                </ul>
                            </div>
                            <table class="table table-bordered tracktable">
                                <thead>
                                    <th>পণ্যের নাম</th>
                                    <th>পরিমাণ</th>
                                    <th>মূল্য</th>
                                </thead>
                                <tbody>
                                    @php
                                        $orderdetails = App\Models\OrderDetails::where([
                                            'order_id' => $value->order_id,
                                        ])->get();
                                    @endphp
                                    
                                  
                                    
                                    @foreach ($orderdetails as $key => $product)
                                    
                                
                                    
                                        <tr>
                                            <td>{{ $product->product_name }}</td>
                                            <td>{{ $product->qty }}</td>
                                            <td style="text-align:right;">{{ $product->sale_price * $product->qty }} টাকা
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="2"></td>
                                        <td class="tfoot_bg"><span>ডেলিভারি চার্জ:</span> {{ $value->shipping_charge }} টাকা
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"></td>
                                        <td class="tfoot_bg"><span>মোট:</span> {{ $value->amount }} টাকা</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </section>
@endsection
@push('script')
    <script src="{{ asset('frontEnd/') }}/js/parsley.min.js"></script>
    <script src="{{ asset('frontEnd/') }}/js/form-validation.init.js"></script>
@endpush
