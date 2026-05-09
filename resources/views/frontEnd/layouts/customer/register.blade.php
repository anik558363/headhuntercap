@extends('frontEnd.layouts.master')
@section('title', 'Customer Register')
@section('content')
    <section class="auth-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-5">
                    <div class="form-content">
                        <p class="auth-title"> Customer Registration </p>
                        <form action="{{ route('customer.store') }}" method="POST" data-parsley-validate="">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="name">নাম</label>
                                <input type="text" id="name"
                                    class="form-control @error('name') is-invalid @enderror" name="name"
                                    value="{{ old('name') }}" placeholder="আপনার নাম" onfocus="this.placeholder=''"
                                    onblur="this.placeholder='আপনার নাম'" required>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- col-end -->
                            <div class="form-group mb-3">
                                <label for="phone">মোবাইল নাম্বার</label>
                                <input type="number" id="phone"
                                    class="form-control @error('phone') is-invalid @enderror" name="phone"
                                    value="{{ old('phone') }}" placeholder="মোবাইল নাম্বার" placeholder="মোবাইল নাম্বার"
                                    onfocus="this.placeholder=''" onblur="this.placeholder='মোবাইল নাম্বার'" required>
                                @error('phone')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="password">পাসওয়ার্ড</label>
                                <input type="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror" placeholder="পাসওয়ার্ড" placeholder="পাসওয়ার্ড"
                                    onfocus="this.placeholder=''" onblur="this.placeholder='পাসওয়ার্ড'"
                                    name="password" value="{{ old('password') }}" required>
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <!-- col-end -->
                            <button class="submit-btn">রেজিস্টার করুন</button>
                            <div class="register-now no-account">
                                <p><i class="fa-solid fa-user"></i> ইতিমধ্যেই রেজিস্টার করেছেন?</p>
                                <a href="{{ route('customer.login') }}"><i data-feather="edit-3"></i> এখানে লগইন করুন</a>
                            </div>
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
