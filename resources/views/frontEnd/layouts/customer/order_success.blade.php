@extends('frontEnd.layouts.master')
@section('title', 'Order Success')
@section('content')
    <section class="customer-section mt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-8">
                    <div class="success-img">
                        <img src="{{ asset('frontEnd/images/order-success.png') }}" alt="">
                    </div>
                    <div class="success-title">
                        <h2 class="text-center">
                            
                            {!! $generalsetting->order_success_text !!}
                            
                        </h2>
                    </div>


                </div>
                <!-- success table -->
                <div>
                    <a href="{{ route('home') }}" class=" my-5 btn btn-primary mx-auto">হোমে যান</a>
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
