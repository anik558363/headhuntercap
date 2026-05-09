@extends('frontEnd.layouts.master')
@section('title', 'Order Track')
@section('content')
    <section class="auth-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-5">
                    <div class="form-content">
                        <p class="auth-title">Track Order</p>
                        <form action="{{ route('customer.order_track_result') }}" data-parsley-validate="">
                            <div class="form-group mb-3">
                                <label for="phone">Mobile Number</label>
                                <input type="number" id="phone"
                                    class="form-control @error('phone') is-invalid @enderror" name="phone"
                                    value="{{ old('phone') }}" placeholder="মোবাইল নাম্বার" onfocus="this.placeholder=''"
                                    onblur="this.placeholder='মোবাইল নাম্বার'" required>
                                @error('phone')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <!-- col-end -->
                            <div class="form-group mb-3">
                                <label for="invoice_id">Invoice Number</label>
                                <input type="number" id="invoice_id"
                                    class="form-control @error('invoice_id') is-invalid @enderror" name="invoice_id"
                                    value="{{ old('invoice_id') }}" placeholder="আপনার ইনভয়েস নম্বর লিখুন"
                                    onfocus="this.placeholder=''" onblur="this.placeholder='আপনার ইনভয়েস নম্বর লিখুন'">
                                @error('invoice_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <!-- col-end -->
                            <div class="form-group mb-3">
                                <button class="submit-btn">Submit</button>
                            </div>
                            <!-- col-end -->
                        </form>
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
