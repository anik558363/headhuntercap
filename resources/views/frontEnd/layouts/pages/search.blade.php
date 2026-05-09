@extends('frontEnd.layouts.master')
@section('title', $keyword)
@push('css')
    <link rel="stylesheet" href="{{ asset('frontEnd/css/jquery-ui.css') }}" />


    <style>



    .filter_Cat_menu,
    .filter_child_menu {
        display: none;
        padding-left: 20px;

    }

    .filter_cat_bar a {
        display: flex;
        justify-content: space-between;
        align-items: center;
        text-decoration: none;
    }

    .filter-card-down .cat_down {
        cursor: pointer;
        transition: transform 0.3s ease;
        position: static !important;
        font-size: 14px !important;

    }

    .rotate {
        transform: rotate(180deg);
    }

    .grid-style {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        /* 3 items per row */
        gap: 10px;
    }

    .grid-style a {
        background-color: #f8f9fa;
        padding: 8px;
        border-radius: 4px;
        text-align: center;
        display: block;
        color: #000;
        transition: 0.3s;
        font-size: 10px
    }

    .grid-style a:hover {
        background-color: #dee2e6;
    }

    .page-item .page-link {
        width: 38px;
        height: 38px;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 0;
        font-weight: 500;
        font-size: 14px;
        border-radius: 4px;
        border: 1px solid #dee2e6;
        color: #212529;
        background-color: #fff;
        cursor: pointer;
    }

    .page-item .page-link:focus {
        box-shadow: none;
    }

    .page-item.active .page-link {
        background-color: #f44336;
        border-color: #f44336;
        color: #fff;
    }

    .page-item.disabled .page-link {
        color: #6c757d;
        pointer-events: none;
        background-color: #fff;
        border-color: #dee2e6;
    }

    .custom_paginate .pagination {
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .category-card {
        border: 1px solid #e6e6e6;
        border-radius: 0.375rem;
        text-align: center;
        padding: 1rem 0.5rem 0.75rem 0.5rem;
        background: #fff;
        transition: box-shadow 0.3s ease;
        height: 100%;
    }

    .category-card:hover {
        box-shadow: 0 0 10px rgb(0 0 0 / 0.1);
    }

    .stock-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.2px;
    }

    .stock-pill--ok {
        background: #e7f6ec;
        color: #13723b;
        border: 1px solid #bfe7cd;
    }

    .stock-pill--out {
        background: #fdeaea;
        color: #b42318;
        border: 1px solid #f2b8b5;
    }

    .order-now-btn,
    .addcartbutton,
    .extra-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 10px 14px;
        /* border-radius: 10px; */
        font-weight: 700;
        letter-spacing: 0.2px;
        text-transform: uppercase;
        font-size: 12px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
        transition: transform 0.15s ease, box-shadow 0.2s ease, opacity 0.2s ease;
        color: #fff !important;
    }

    .order-now-btn:hover,
    .addcartbutton:hover,
    .extra-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.16);
    }

    .order-now-btn:active,
    .addcartbutton:active,
    .extra-btn:active {
        transform: translateY(0);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }

    .product_item.wist_item {
        border: 1px solid #f0f0f0;
        /* border-radius: 14px; */
        background: #fff;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
        transition: transform 0.15s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        padding: 4px;
        overflow: hidden;
    }

    .product_item.wist_item:hover {
        border-color: #d0d7de;
        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }

    .category-img {
        width: 60px;
        height: 60px;
        object-fit: contain;
        margin-bottom: 0.5rem;
    }

    .category-text {
        font-family: Arial, sans-serif;
        font-size: 14px;
        color: #58595b;
        line-height: 1.2;
        font-weight: 600;
        margin-bottom: 2px;
    }



    .category-header {
        background-color: #e6e9ee;
        font-weight: 700;
        padding: 0.75rem 1rem;
        border-radius: 0.375rem 0.375rem 0 0;
    }

    .category-list {
        list-style: none;
        margin: 0;
        padding: 0 0rem 0rem 0;
        display: flex;
        flex-direction: column;
    }

    .category-list li {
        padding: 0px 0px 0px 0px;
        cursor: pointer;
    }

    .category-list li:hover {
        background: #f1f1f1;
    }

    .swiper {
        width: 100%;
        height: 500px;
    }

    .swiper-slide img {
        width: 100%;
        height: 100%;
        /*object-fit: cover;*/
        /*border-radius: 0.75rem;*/
    }

    .swiper-pagination-bullet-active {
        background: blue;
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
        .swiper {
            height: 400px;
        }
    }

    @media (max-width: 768px) {
        .swiper {
            height: 300px;
        }
    }

    @media (max-width: 576px) {
        .swiper {
            height: 220px;
        }

        body {
            padding: 0.5rem;
        }

        .swiper-slide img {
            border-radius: 0.5rem;
        }
    }


    /* category-card */

    .category-card {

        border-radius: 0.375rem;
        text-align: center;
        padding: 0px;
        background: #fff;
        transition: box-shadow 0.3s ease;
        height: 100%;

    }

    .category-card:hover {
        box-shadow: 0 0 10px rgb(0 0 0 / 0.1);
    }

    .category-img {
        width: 100%;
        height: 100%;

        margin-bottom: 0.5rem;
    }

    .category-text {
        font-family: Arial, sans-serif;
        font-size: 12px;
        color: #58595b;
        line-height: 1.2;
        font-weight: 600;
    }



    .category-header {
        background-color: #e6e9ee;
        font-weight: 700;
        padding: 0.75rem 1rem;
        border-radius: 0.375rem 0.375rem 0 0;
    }

    .category-list {
        list-style: none;
        margin: 0;
        padding: 0 0rem 0rem 0;
        display: flex;
        flex-direction: column;
    }

    .category-list li {
        padding: 0px 0px 0px 0px;
        cursor: pointer;
    }

    .category-list li:hover {
        background: #f1f1f1;
    }

    .category-card {
        border: 2px solid #F85506 !important;
    }

    .category-show {
        box-shadow: 0 4px 8px 0 #fff, 0 6px 20px 0 #fff !important;
    }





    /* Always show nav even on mobile */
    .owl-carousel .owl-nav.disabled {
        display: block !important;
    }

    /* carousel wrapper */
    .category-slider {
        position: relative;
    }

    /* nav wrapper */
    .category-slider .owl-nav {
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        width: 100%;
        transform: translateY(-50%);
        z-index: 999;
    }

    /* buttons */
    .category-slider .owl-nav .owl-prev,
    .category-slider .owl-nav .owl-next {
        position: absolute;
        width: 38px;
        height: 38px;
        border-radius: 50% !important;
        background-color: #000 !important;
        /* ✅ BLACK */
        display: flex;
        align-items: center;
        justify-content: center;
        border: none !important;
        top: -16px;

    }

    /* left / right */
    .category-slider .owl-nav .owl-prev {
        left: -15px;
    }

    .category-slider .owl-nav .owl-next {
        right: -15px;
    }

    /* icon color */
    .category-slider .owl-nav i {
        font-size: 14px;
        color: #fff !important;
        /* ✅ WHITE */
    }

    /* focus fix */
    .category-slider .owl-nav button:focus {
        outline: none !important;
    }


    @media (max-width: 576px) {

        .category-slider .owl-nav .owl-prev,
        .category-slider .owl-nav .owl-next {
            width: 32px;
            height: 32px;
        }

        .category-slider .owl-nav .owl-prev {
            left: 5px;
        }

        .category-slider .owl-nav .owl-next {
            right: 5px;
        }
    }


    .swiper-button-next,
    .swiper-button-prev {
        color: #fff;
        background: rgba(0, 0, 0, 0.5);
        width: 40px;
        height: 40px;
        border-radius: 50%;
    }

    .swiper-button-next::after,
    .swiper-button-prev::after {
        font-size: 16px;
    }

    .category-slider{
  position: relative;
}

.category-slider .swiper-button-next,
.category-slider .swiper-button-prev{
  z-index: 9999;
  width: 36px;
  height: 36px;
}

/* arrow icon size */
.category-slider .swiper-button-next:after,
.category-slider .swiper-button-prev:after{
  font-size: 14px;
}

/* ✅ Mobile fix */
@media (max-width: 768px){
  .category-slider .swiper-button-next,
  .category-slider .swiper-button-prev{
    display: flex !important;
    top: 50%;
    transform: translateY(-50%);
    z-index: 5555;
  }
}

    .home-category-products__skeleton {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .home-category-products__skeleton-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 12px;
    }

    .home-category-products__skeleton-section {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .home-category-products__message {
        margin-top: 12px;
        text-align: center;
        color: #6c757d;
        font-weight: 600;
    }

    .home-skeleton {
        position: relative;
        overflow: hidden;
        background: #f0f0f0;
        border-radius: 6px;
        min-height: 10px;
    }

    .home-skeleton::after {
        content: "";
        position: absolute;
        top: 0;
        left: -150px;
        height: 100%;
        width: 150px;
        background: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.6) 50%, rgba(255,255,255,0) 100%);
        animation: home-skeleton-shimmer 1.5s infinite linear;
    }

    .home-skeleton--title {
        width: 200px;
        height: 25px;
        margin-bottom: 15px;
    }

    .home-skeleton-card {
        display: flex;
        flex-direction: column;
        gap: 10px;
        background: #fff;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #eee;
    }

    .home-skeleton--image {
        width: 100%;
        height: 180px;
        border-radius: 4px;
    }

    .home-skeleton--text {
        width: 100%;
        height: 14px;
        border-radius: 2px;
    }

    .home-skeleton--text.short {
        width: 60%;
    }

    @keyframes home-skeleton-shimmer {
        0% {
            transform: translateX(-100%);
        }
        100% {
            transform: translateX(250%);
        }
    }

    @media (max-width: 992px) {
        .home-category-products__skeleton-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .home-category-products__skeleton-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }



    /* Card */
.pcard{
  border: 1px solid #e8e8e8;
  border-radius: 12px;
  background: #fff;
  overflow: hidden;
  box-shadow: 0 6px 18px rgba(0,0,0,.08);
  transition: .2s ease;
  height: 100%;
  display: flex;
  flex-direction: column;
}
.pcard:hover{ transform: translateY(-2px); }

/* Image */
.pcard-img{
  display:block;
  background:#fff;
  padding:10px;
}
.pcard-img img{
  width:100%;
  height: 170px;
  object-fit: cover;
  border-radius: 10px;
}

/* Body */
.pcard-body{
  padding: 8px 12px 10px;
  flex: 1;
}
.pcard-title{
  display:block;
  color:#111;
  font-weight: 600;
  font-size: 14px;
  line-height: 1.25;
  min-height: 36px;
  text-decoration:none;
  margin-bottom: 6px;
}
.pcard-title:hover{ text-decoration: underline; }

/* Price line */
.pcard-price{
  display:flex;
  align-items: baseline;
  gap:10px;
  margin-bottom: 8px;
}
.pcard-price .new{
  font-size: 20px;
  font-weight: 800;
}
.pcard-price .old{
  font-size: 13px;
  color:#d11;
}

/* Stock pill (green rounded) */
.pcard-stock{
  width: 85%;
  margin: 0 auto;
  text-align:center;
  padding: 6px 10px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 700;
}
.pcard-stock.in{
  background:#dff3e3;
  color:#166534;
}
.pcard-stock.out{
  background:#ffe3e3;
  color:#991b1b;
}

/* Footer button */
.pcard-footer{
  padding: 10px 12px 12px;
}
.pcard-btn{
  width:100%;
  border: none;
  background:#000;
  color:#fff;
  border-radius: 10px;
  padding: 12px 10px;
  font-weight: 800;
  letter-spacing: .5px;
  display:flex;
  align-items:center;
  justify-content:center;
  gap:8px;
  cursor:pointer;
}
.pcard-btn:disabled{
  opacity: .55;
  cursor: not-allowed;
}
.pcard-btn i{ font-size: 14px; }


    </style>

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
    <section class="product-section py-4">
        <div class="container">
            <div class="sorting-section mb-4">
                <div class="row align-items-center">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="category-breadcrumb d-flex align-items-center">
                            <a href="{{ route('home') }}" class="text-decoration-none text-muted">হোম</a>
                            <span class="mx-2 text-muted">/</span>
                            <strong class="text-dark">{{ $keyword }}</strong>
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <div class="showing-data text-muted">
                            <span>প্রদর্শন করা হচ্ছে
                                {{ eng_to_bn($products->firstItem() ?? 0) }}-{{ eng_to_bn($products->lastItem() ?? 0) }} এর
                                মধ্যে মোট {{ eng_to_bn($products->total()) }} টি ফলাফল</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                @forelse ($products as $item)
                    @php
                        $product = $item['product_info'] ?? [];
                        $detailUrl = url('product/external/' . ($product['slug'] ?? ''));
                        $thumbnail = $product['thumbnail'] ?? '';
                        $name = $product['name'] ?? 'Unknown Product';
                        $price = $item['price'] ?? 0;
                        $prevPrice = $item['previous_price'] ?? null;
                        $stock = $product['available_stock'] ?? 0;
                        $isOutOfStock = $stock <= 0;
                    @endphp
                    <div class="col-md-3 col-lg-2 col-6">
                        <div class="product_item wist_item shadow-sm border-0 rounded-3 overflow-hidden h-100 d-flex flex-column">
                            <div class="product_item_inner flex-grow-1">
                                <div class="pro_img position-relative">
                                    <a href="{{ $detailUrl }}">
                                        <img src="{{ $thumbnail }}" alt="{{ $name }}" class="img-fluid" />
                                    </a>
                                    @if($isOutOfStock)
                                        <div class="out-of-stock-overlay">স্টক শেষ</div>
                                    @endif
                                </div>

                                <div class="pro_des p-3">
                                    <div class="pro_name mb-2">
                                        <a href="{{ $detailUrl }}" class="text-decoration-none text-dark fw-semibold" title="{{ $name }}">
                                            {{ \Illuminate\Support\Str::limit($name, 35) }}
                                        </a>
                                    </div>

                                    <div class="pro_price mb-2">
                                        <p class="mb-0">
                                            <span class="fw-bold text-danger fs-5">৳{{ $price }}</span>
                                            @if($prevPrice && $prevPrice > $price)
                                                <del class="text-muted ms-2 small">৳{{ $prevPrice }}</del>
                                            @endif
                                        </p>
                                    </div>

                                    @if(!$isOutOfStock)
                                        <div class="stock-info small text-success">
                                            <i class="fas fa-check-circle me-1"></i> ইন স্টক: {{ $stock }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="pro_btn p-2 mt-auto">
                                <form action="{{ route('product.external.order') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="slug" value="{{ $product['slug'] ?? '' }}">
                                    <input type="hidden" name="qty" value="1">
                                    <input type="hidden" name="order_now" value="order_now">

                                    <button style="background: {{ $generalsetting->button_bg_color }} !important;"
                                            type="submit"
                                            class="btn text-white w-100 d-flex align-items-center justify-content-center gap-2 py-2"
                                            {{ $isOutOfStock ? 'disabled' : '' }}>
                                        <i class="fas fa-shopping-cart" style="font-size:12px;"></i>
                                        {{ $isOutOfStock ? 'স্টক নেই' : 'অর্ডার করুন' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 py-5 text-center">
                        <div class="no-results shadow-sm p-5 bg-white rounded-3">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">কোনো ফলাফল পাওয়া যায়নি</h4>
                            <p class="text-muted">অন্য কোনো কিওয়ার্ড দিয়ে চেষ্টা করুন</p>
                            <a href="{{ route('home') }}" class="btn btn-primary mt-3">হোমে ফিরে যান</a>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="row mt-5">
                <div class="col-sm-12 d-flex justify-content-center">
                    <div class="custom_paginate">
                        {{ $products->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </section>

<style>
    .product_item {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: #fff;
    }
    .product_item:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .pro_img img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    .out-of-stock-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.4);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        z-index: 1;
    }
    .no-results {
        border: 1px solid #eee;
    }
    .category-breadcrumb a:hover {
        color: #f44336 !important;
    }
</style>
@endsection
@push('script')
    <script>
        $(".sort").change(function() {
            $('#loading').show();
            $(".sort-form").submit();
        })
    </script>
@endpush
