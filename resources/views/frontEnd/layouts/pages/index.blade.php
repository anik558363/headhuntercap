@extends('frontEnd.layouts.master') @section('title', 'Home') @push('seo')
<meta name="app-url" content="" />
<meta name="robots" content="index, follow" />
<meta name="description" content="" />
<meta name="keywords" content="" />

<!-- Open Graph data -->
<meta property="og:title" content="" />
<meta property="og:type" content="website" />
<meta property="og:url" content="" />
<meta property="og:image" content="{{ asset($generalsetting->white_logo) }}" />
<meta property="og:description" content="" />
@endpush @push('css')
<link rel="stylesheet" href="{{ asset('public/frontEnd/css/owl.carousel.min.css') }}" />
<link rel="stylesheet" href="{{ asset('public/frontEnd/css/owl.theme.default.min.css') }}" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.css" rel="stylesheet" />

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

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

    .category-slider {
        position: relative;
    }

    .category-slider .swiper-button-next,
    .category-slider .swiper-button-prev {
        z-index: 9999;
        width: 36px;
        height: 36px;
    }

    /* arrow icon size */
    .category-slider .swiper-button-next:after,
    .category-slider .swiper-button-prev:after {
        font-size: 14px;
    }

    /* ✅ Mobile fix */
    @media (max-width: 768px) {

        .category-slider .swiper-button-next,
        .category-slider .swiper-button-prev {
            display: flex !important;
            top: 50%;
            transform: translateY(-50%);
            z-index: 5555;
        }
    }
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




<div class="">
    <div class="row justify-content-between">
        <!-- Swiper Carousel -->
        <div class="col-12 col-lg-12">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    @foreach ($sliders as $value)
                        <div class="swiper-slide">
                            <img src="{{ public_asset($value->image) }}" alt="{{ $value->title }}" />
                        </div>
                    @endforeach
                </div>

                <!-- Pagination (optional) -->
                <div class="swiper-pagination"></div>

                <!-- Navigation buttons -->
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>




    </div>
</div>


<section style="background: #EDEDEF" class="my-5">
    <div class="container py-3 ">
        <h4 class="section-title-name text-center fw-bold"> Shop by Category </h4>
        <div class="col-sm-12">
            <div class="category-slider owl-carousel">
                @foreach ($menucategories as $scategory)
                    <a href="{{ url('category/' . $scategory->slug) }}"
                        class="text-decoration-none text-dark category-show shadow-sm">
                        <div class="category-card d-flex flex-column align-items-center px-0">
                            <img alt="{{ $scategory->name }}" class="category-img" height="60"
                                src="{{ asset($scategory->image) }}" width="60" />
                            <div class="category-text  pb-1">
                                {{-- <img style="width: 12px" src="{{ asset('public/frontEnd/images/dot.png') }}" alt="img" /> --}}
                                {{ $scategory->name }}
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>



@foreach ($homeproducts as $homecat)
    <section class="homeproduct">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="sec_title"
                        style="display: flex; align-items: center; justify-content: space-between;">

                        <h4 style="padding-top: 0px;"><span class="fw-bold"
                                style="border-bottom: none !important;">{{ $homecat->name }}</span></h4>
                        <a href="{{ route('category', $homecat->slug) }}" class="view_more_btn" name="order_now"
                            value="order_now">SEE MORE</a>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="row">
                        @foreach ($homecat->products->take(12) as $key => $value)
                            <div class="col-md-3 col-lg-2 col-6">

                                <div class="product_item wist_item">
                                    <div class="product_item_inner">
                                        <div class="pro_img">
                                            <a href="{{ route('product', $value->slug) }}">
                                                <img src="{{ asset($value->image ? $value->image->image : '') }}"
                                                    alt="{{ $value->name }}" />
                                            </a>
                                        </div>

                                        <div class="pro_des">
                                            <div class="pro_name">
                                                <a href="{{ route('product', $value->slug) }}">
                                                    {{ Str::limit($value->name, 25) }}
                                                </a>
                                            </div>

                                            <div class="pro_price">
                                                <p>
                                                    ৳<span class="fw-medium"
                                                        style="font-size: 1.3rem;margin-right: 9px;">
                                                        {{ $value->new_price }}
                                                    </span>

                                                    @if ($value->old_price)
                                                        <del>৳{{ $value->old_price }}</del>
                                                    @endif
                                                </p>
                                            </div>

                                            {{-- Stock pill শুধু dropshipping_product হলে দেখাবে --}}
                                            @if ($value->product_type == 'dropshipping_product')
                                                <span
                                                    style="    display: block;
    border-radius: 40px;
    width: 80%;
    margin: 0px auto;"
                                                    class="p-1 stock-pill {{ $value->stock > 0 ? 'bg-success text-white' : 'bg-danger text-white' }}">
                                                    {{ $value->stock > 0 ? 'বর্তমান স্টক: ' . $value->stock : ' পণ্যের স্টক শেষ।' }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Button Section --}}
                                    @if ($value->is_size_price == 1)
                                        <div class="w-100">
                                            <button type="button" data-id="{{ $value->id }}"
                                                class="extra-btn addToCartBtn"
                                                {{ $value->product_type == 'dropshipping_product' && $value->stock <= 0 ? 'disabled' : '' }}>

                                                <i class="fas fa-shopping-cart text-primary"
                                                    style="font-size:12px;color:#fff !important;padding-right:6px;"></i>

                                                {{ $value->product_type == 'dropshipping_product' && $value->stock <= 0 ? 'Out of Stock' : 'Order Now' }}
                                            </button>
                                        </div>
                                    @else
                                        <div class="pro_btn">
                                            <form action="{{ route('cart.store') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $value->id }}">
                                                <input type="hidden" name="qty" value="1">
                                                <input type="hidden" name="order_now" value="order_now">

                                                <button type="submit" class="addcartbutton"
                                                    {{ $value->product_type == 'dropshipping_product' && $value->stock <= 0 ? 'disabled' : '' }}>

                                                    <i class="fas fa-shopping-cart text-primary"
                                                        style="font-size:12px;color:#fff !important;padding-right:6px;"></i>

                                                    {{ $value->product_type == 'dropshipping_product' && $value->stock <= 0 ? 'Out of Stock' : 'Order Now' }}
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>


                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endforeach




@endsection @push('script')
<script src="{{ asset('public/frontEnd/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('public/frontEnd/js/jquery.syotimer.min.js') }}"></script>

<script>
    $(document).ready(function() {
        $(".main_slider").owlCarousel({
            items: 1,
            loop: true,
            dots: false,
            autoplay: true,
            nav: true,
            autoplayHoverPause: false,
            margin: 0,
            mouseDrag: true,
            smartSpeed: 8000,
            autoplayTimeout: 3000,
            animateOut: "fadeOutLeft",
            animateIn: "fadeInRight",
            navText: [
                "<i class='fa-solid fa-angle-left'></i>",
                "<i class='fa-solid fa-angle-right'></i>"
            ]
        });
    });
</script>
<script>
    $(document).ready(function() {
        $(".hotdeals-slider").owlCarousel({
            margin: 15,
            items: 5,
            loop: true,
            dots: false,
            autoplay: false,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 2,
                    nav: false,
                },
                600: {
                    items: 2,
                    nav: false,
                },
                1000: {
                    items: 5,
                    nav: false,
                },
            },
        });
    });
</script>


<script>
    $(document).ready(function() {

        $(".category-slider").owlCarousel({
            margin: 25,
            items: 7,
            loop: true,
            dots: false,
            nav: true, // ✅ Enable next/prev
            navText: [
                "<i class='fa fa-chevron-left'></i>",
                "<i class='fa fa-chevron-right'></i>"
            ],
            autoplay: true,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 2,
                    nav: true
                },
                600: {
                    items: 2,
                    nav: true
                },
                1000: {
                    items: 7,
                    nav: true
                },
            },
        });

        $(".product_slider").owlCarousel({
            margin: 15,
            items: 5,
            loop: true,
            dots: false,
            nav: true, // ✅ Enable next/prev
            navText: [
                "<i class='fa fa-chevron-left'></i>",
                "<i class='fa fa-chevron-right'></i>"
            ],
            autoplay: false,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 2,
                    nav: true
                },
                600: {
                    items: 2,
                    nav: true
                },
                1000: {
                    items: 5,
                    nav: true
                },
            },
        });

    });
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

<script>
    $(document).ready(function() {
        $('.cat-toggle').on('click', function(e) {
            var $submenu = $(this).next('.filter_Cat_menu');

            // যদি arrow (filter-card-down) ক্লিক হয় → সাবমেনু টগল করো
            if ($(e.target).closest('.filter-card-down').length > 0) {
                $submenu.slideToggle(); // with animation
            } else {
                // না হলে → ক্যাটাগরি রাউটে পাঠাও
                var url = $(this).data('url');
                if (url) {
                    window.location.href = url;
                }
            }
        });
    });
</script>

<!-- Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
</script>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Initialize Swiper -->
<script>
    var swiper = new Swiper(".mySwiper", {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        speed: 1500,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
</script>
@endpush
