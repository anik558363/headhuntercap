@extends('frontEnd.layouts.master')
@section('title', 'Hot Deals')
@push('css')
    <link rel="stylesheet" href="{{ asset('frontEnd/css/jquery-ui.css') }}" />
@endpush

@php

    if (!function_exists('eng_to_bn')) {
        function eng_to_bn($number)
        {
            $bnDigits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
            return str_replace(range(0, 9), $bnDigits, $number);
        }
    }

@endphp

@section('content')
    <section class="product-section">
        <div class="container">
            <div class="sorting-section">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="category-breadcrumb d-flex align-items-center">
                            <a href="{{ route('home') }}">হোম</a>
                            <span>/</span>
                            <strong>হট ডিলস</strong>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="row">
                            <div class="col-md-7">
                                <div class="showing-data">
                                    <span>প্রদর্শন করা হচ্ছে
                                        {{ eng_to_bn($products->firstItem()) }}-{{ eng_to_bn($products->lastItem()) }} এর
                                        মধ্যে মোট {{ eng_to_bn($products->total()) }} টি ফলাফল</span>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="filter_sort">
                                    <div class="filter_btn">
                                        ফিল্টার
                                    </div>
                                    <div class="page-sort">
                                        <form action="" class="sort-form">
                                            <select name="sort" class="form-control form-select sort">
                                                <option class="sort" value="1"
                                                    @if (request()->get('sort') == 1) selected @endif>
                                                    পণ্য: ক্রম অনুযায়ী সাজান
                                                </option>
                                                <option class="sort" value="2"
                                                    @if (request()->get('sort') == 2) selected @endif>
                                                    পণ্য: পুরাতন আগে
                                                </option>
                                                <option class="sort" value="3"
                                                    @if (request()->get('sort') == 3) selected @endif>
                                                    দাম: উচ্চ থেকে নিম্ন
                                                </option>
                                                <option class="sort" value="4"
                                                    @if (request()->get('sort') == 4) selected @endif>
                                                    দাম: নিম্ন থেকে উচ্চ
                                                </option>
                                                <option class="sort" value="5"
                                                    @if (request()->get('sort') == 5) selected @endif>
                                                    নাম: অ থেকে ক
                                                </option>
                                                <option class="sort" value="6"
                                                    @if (request()->get('sort') == 6) selected @endif>
                                                    নাম: ক থেকে অ
                                                </option>
                                            </select>
                                            <input type="hidden" name="min_price"
                                                value="{{ request()->get('min_price') }}" />
                                            <input type="hidden" name="max_price"
                                                value="{{ request()->get('max_price') }}" />
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12">
                    <div class="offer_timer" id="simple_timer"></div>
                </div>
                <div class="col-sm-12">
                    <div class="category-product main_product_inner">
                        @foreach ($products as $key => $value)
                        
                        <div class="product_item wist_item">
                                <div class="product_item_inner">
                                    <div class="pro_img">
                                        <a href="{{ route('product', $value->slug) }}">
                                            @php
                                                $imgPath = $value->image?->image ?? '';
                                                $imgSrc =
                                                    $value->product_type === 'dropshipping_product'
                                                        ? $imgPath
                                                        : ($imgPath
                                                            ? public_asset($imgPath)
                                                            : '');
                                            @endphp

                                            <img src="{{ $imgSrc }}" alt="{{ $value->name }}" />
                                        </a>
                                    </div>

                                    <div class="pro_des">
                                        <div class="pro_name">
                                            <a href="{{ route('product', $value->slug) }}">
                                                {{ \Illuminate\Support\Str::limit($value->name, 25) }}
                                            </a>
                                        </div>

                                        <div class="pro_price">
                                            <p>
                                                ৳<span class="fw-medium" style="font-size: 1.3rem; margin-right: 9px;">
                                                    {{ $value->new_price }}
                                                </span>

                                                @if ($value->old_price)
                                                    <del>৳{{ $value->old_price }}</del>
                                                @endif
                                            </p>
                                        </div>

                                        {{-- Stock pill শুধু dropshipping_product হলে দেখাবে --}}
                                        @if ($value->product_type === 'dropshipping_product')
                                            <span style="display:block;border-radius:40px;width:80%;margin:0 auto;"
                                                class="p-1 stock-pill {{ $value->stock > 0 ? 'bg-success text-white' : 'bg-danger text-white' }}">
                                                {{ $value->stock > 0 ? 'বর্তমান স্টক: ' . $value->stock : 'পণ্যের স্টক শেষ।' }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                               {{-- Button Section --}}
                                @if ($value->is_size_price == 1)
                                    <div class="w-100">
                                        <button type="button" data-id="{{ $value->id }}"
                                         style="background: {{ $generalsetting->button_bg_color }} !important; border: 1px solid {{ $generalsetting->button_bg_color }};"    class="extra-btn addToCartBtn"
                                            {{ $value->product_type === 'dropshipping_product' && $value->stock <= 0 ? 'disabled' : '' }}>
                                            <i class="fas fa-shopping-cart text-primary"
                                                style="font-size:12px;color:#fff !important;padding-right:6px;"></i>

                                            {{ $value->product_type === 'dropshipping_product' && $value->stock <= 0 ? 'Out of Stock' : 'Order Now' }}
                                        </button>
                                    </div>
                                @else
                                    <div class="pro_btn">
                                        <form action="{{ route('cart.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $value->id }}">
                                            <input type="hidden" name="qty" value="1">
                                            <input type="hidden" name="order_now" value="order_now">

                                            <button style="background: {{ $generalsetting->button_bg_color }} !important; border: 1px solid {{ $generalsetting->button_bg_color }};" type="submit" class="addcartbutton"
                                                {{ $value->product_type === 'dropshipping_product' && $value->stock <= 0 ? 'disabled' : '' }}>
                                                <i class="fas fa-shopping-cart text-primary"
                                                    style="font-size:12px;color:#fff !important;padding-right:6px;"></i>

                                                {{ $value->product_type === 'dropshipping_product' && $value->stock <= 0 ? 'Out of Stock' : 'Order Now' }}
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>     
                                
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="custom_paginate">
                        {{ $products->links('pagination::bootstrap-4') }}

                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection
@push('script')
    <script>
        $(".sort").change(function() {
            $('#loading').show();
            $(".sort-form").submit();
        })
    </script>
    <script>
        $("#simple_timer").syotimer({
            date: new Date(2015, 0, 1),
            layout: "hms",
            doubleNumbers: false,
            effectType: "opacity",

            periodUnit: "d",
            periodic: true,
            periodInterval: 1,
        });
    </script>
@endpush
