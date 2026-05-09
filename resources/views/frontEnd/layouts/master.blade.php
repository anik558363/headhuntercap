<!DOCTYPE html>
<html lang="bn">

<head>


    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>@yield('title') - {{ $generalsetting->name }}</title>
    <!-- App favicon -->

    <link rel="shortcut icon" href="{{ public_asset($generalsetting->white_logo) }}" alt="Super Ecommerce Favicon" />
    <meta name="author" content="Super Ecommerce" />
    <link rel="canonical" href="" />
    @stack('seo')
    @stack('css')
    <link rel="stylesheet" href="{{ cpanel_asset('frontEnd/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ cpanel_asset('frontEnd/css/animate.css') }}" />
    <link rel="stylesheet" href="{{ cpanel_asset('frontEnd/css/all.min.css') }}" />
    <link rel="stylesheet" href="{{ cpanel_asset('frontEnd/css/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ cpanel_asset('frontEnd/css/owl.theme.default.min.css') }}" />
    <link rel="stylesheet" href="{{ cpanel_asset('frontEnd/css/mobile-menu.css') }}" />
    <link rel="stylesheet" href="{{ cpanel_asset('frontEnd/css/select2.min.css') }}" />
    <!-- toastr css -->
    <link rel="stylesheet" href="{{ cpanel_asset('backEnd/assets/css/toastr.min.css') }}" />

    <link rel="stylesheet" href="{{ cpanel_asset('frontEnd/css/wsit-menu.css') }}" />
    <link rel="stylesheet" href="{{ cpanel_asset('frontEnd/css/style.css') }}" />
    <link rel="stylesheet" href="{{ cpanel_asset('frontEnd/css/responsive.css') }}" />
    <link rel="stylesheet" href="{{ cpanel_asset('frontEnd/css/main.css') }}" />
    {{-- custom css --}}
    <link rel="stylesheet" href="{{ cpanel_asset('frontEnd/css/custom.css') }}" />


    <!-- Font: optional -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <!-- Font Awesome (brand icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <meta name="facebook-domain-verification" content="38f1w8335btoklo88dyfl63ba3st2e" />

    {!! App\Models\Injector::first()->code !!}


    <style>
        .fb-page {
            max-width: 100% !important;
        }


        #whatsapp-chat-icon {
            position: fixed;
            bottom: 60px;
            right: 20px;
        }

        #whatsapp-chat-box {
            position: fixed;
            bottom: 110px;
            right: 0px;
            max-height: 500px;
        }

        .panel-header {

            position: absolute;
            top: 40%;
            width: 100%;

        }

        .panel-pagination {

            display: flex;
            align-items: center;
            justify-content: space-between;
        }

.fb-category_n_p{

        z-index: 200000;
    background: black;
    color: #fff;
}



.fb-category_n_p:hover{
    z-index: 200000;
    background: #f85506 !important;
    color: #fff !important;
    border-color: #f85506 !important;
}



        @media (max-width: 576px) {
            #whatsapp-chat-box {
                /*right: 10px;*/
                /*left: 10px;*/
                max-width: calc(100% - 20px);
            }
        }


        html,
        body {
            max-width: 100%;
            overflow-x: hidden;
        }


        #content {
            max-width: 100%;
            overflow-x: hidden;

        }

        .main-search,
        .mobile-search {
            position: relative !important;
        }

        .shop-category-panel {
            position: absolute;
            top: 100%;
            left: 0;
            width: 400px;
            background: #fff;
            z-index: 99999;
            border: 1px solid #ddd;
            border-radius: 0 0 8px 8px;
            transition: all 0.3s ease;
        }

        .category-grid-item {
            transition: all 0.3s ease;
            border: 1px solid transparent;
            border-radius: 8px;
        }

        .category-grid-item:hover {
            background: #f8f9fa;
            border-color: #eee;
            transform: translateY(-3px);
        }

        .category-grid-item img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .category-grid-item span {
            font-size: 14px;
            font-weight: 500;
            color: #333;
        }

        @media (max-width: 992px) {
            .shop-category-panel {
                width: 100vw;
                left: -15px;
            }
        }
    </style>

</head>



<body class="gotop">
    @php $subtotal = Cart::instance('shopping')->subtotal(); @endphp

    @php
        function en2bn($number)
        {
            $bnDigits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
            return str_replace(range(0, 9), $bnDigits, $number);
        }
    @endphp




    <div class="mobile-menu d-block d-md-none" style="font-family: Arial, Helvetica, sans-serif !important;">
        <div class="mobile-menu-logo">
            <div class="logo-image">
                <img src="{{ public_asset($generalsetting->white_logo) }}" alt="" />
            </div>
            <div class="mobile-menu-close">
                <i class="fa fa-times"></i>
            </div>
        </div>
        <ul class="first-nav">
           @foreach ($menucategories as $scategory)
                <li class="parent-category">
                    <a href="{{ url('category/' . $scategory->slug) }}" class="menu-category-name">
                        <img src="{{ public_asset($scategory->image) }}" alt="" class="side_cat_img" />
                        {{ $scategory->name }}
                    </a>
                    @if ($scategory->subcategories->count() > 0)
                        <span class="menu-category-toggle">
                            <i class="fa fa-chevron-down"></i>
                        </span>
                    @endif
                    <ul class="second-nav" style="display: none;">
                        @foreach ($scategory->subcategories as $subcategory)
                            <li class="parent-subcategory">
                                <a href="{{ url('subcategory/' . $subcategory->slug) }}"
                                    class="menu-subcategory-name">{{ $subcategory->subcategoryName }}</a>
                                @if ($subcategory->childcategories->count() > 0)
                                    <span class="menu-subcategory-toggle"><i class="fa fa-chevron-down"></i></span>
                                @endif
                                <ul class="third-nav" style="display: none;">
                                    @foreach ($subcategory->childcategories as $childcat)
                                        <li class="childcategory"><a href="{{ url('products/' . $childcat->slug) }}"
                                                class="menu-childcategory-name">{{ $childcat->childcategoryName }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                        @endforeach
                    </ul>
                </li>
            @endforeach
        </ul>
    </div>
    <header id="navbar_top" style=" font-family: Arial, Helvetica, sans-serif !important;">

        <div class="py-1 py-md-0" style="background: #fff">
            <marquee class="d-block d-md-none mx-2 pt-1 text-black" style="padding: 5px 0px; " behavior="scroll"
                direction="left" scrollamount="5" class="fw-bold text-black">
                {!! $generalsetting->description !!}
            </marquee>
        </div>

        <div class="mobile-header sticky">
            <div class="mobile-logo">
                <div class="menu-bar">
                    <a class="toggle">
                        <i class="fa-solid fa-bars"></i>
                    </a>
                </div>
                <div class="menu-logo">
                    <a href="{{ route('home') }}"><img src="{{ public_asset($generalsetting->white_logo) }}"
                            alt="" /></a>
                </div>
                <div class="menu-bag">
                    <p class="margin-shopping">
                        <a href="{{ route('customer.order_track') }}"> <i class="fa fa-truck"></i></a>
                    </p>
                </div>
            </div>
        </div>

        <div class="mobile-search">
            <form action="{{ route('search') }}">
                <input type="text" placeholder="পণ্য খুঁজুন ..." value=""
                    class="msearch_keyword msearch_click" name="keyword" />
                <button><i data-feather="search"></i></button>
            </form>
            <div class="search_result"></div>
        </div>
        <div class="main-header">



            <div class="menu-area"
                style="background: {{ $generalsetting->header_bg_color }} !important; border: 0px solid black !important">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="catagory_menu">
                                <nav class="navbar navbar-expand-lg navbar-light  welcome-header">
                                    <div class="container-fluid welcome-header" style="padding: 0px !important">
                                        <div class="container-fluid  d-none d-lg-block">
                                            <div class="row align-items-center">



                                                <!-- Marquee Section -->
                                                <div class="col-12 col-md-11 mb-2 mb-md-0 mx-auto">
                                                    <marquee behavior="scroll" direction="left" scrollamount="5"
                                                        class="fw-bold text-black fs-6">
                                                        {!! $generalsetting->description !!}
                                                    </marquee>
                                                </div>

                                                <!-- Welcome Text -->


                                            </div>
                                        </div>

                                    </div>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- header to end -->
            <div class="logo-area " style="background: {{ $generalsetting->header_bg_color }} !important ">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="logo-header">
                                <div class="main-logo">
                                    <a href="{{ route('home') }}"><img
                                            src="{{ public_asset($generalsetting->white_logo) }}"
                                            alt="" /></a>
                                </div>
                                <div class="main-search">
                                    <form action="{{ route('search') }}">


                                        <input type="text" placeholder="পণ্য খুঁজুন... "
                                            class="search_keyword search_click" name="keyword"
                                            onfocus="this.placeholder=''"
                                            onblur="this.placeholder='পণ্য খুঁজুন...'" />



                                        <script>
                                            function navigateToCategory(select) {
                                                var selectedValue = select.value;
                                                if (selectedValue !== '') {
                                                    window.location.href = selectedValue;
                                                }
                                            }
                                        </script>

                                        <button>
                                            <i data-feather="search"></i>
                                        </button>
                                    </form>
                                    <div class="search_result"></div>
                                </div>
                                <div class="header-list-items">
                                    <ul class="call">

                                        <li class="cart-dialog" id="cart-qty">
                                            <a href="{{ route('customer.checkout') }}">
                                                <p class="margin-shopping">
                                                    <i class="fa-solid fa-cart-shopping"></i>
                                                    My Cart
                                                    <span>{{ Cart::instance('shopping')->count() }}</span>

                                                </p>
                                            </a>
                                            <div class="cshort-summary">
                                                <ul>
                                                    @foreach (Cart::instance('shopping')->content() as $key => $value)
                                                        <li>
                                                            <a href=""><img
                                                                    src="{{ public_asset($value->options->image) }}"
                                                                    alt="" /></a>
                                                        </li>
                                                        <li><a href=""
                                                                style="color: #000">{{ Str::limit($value->name, 25) }}</a>
                                                        </li>
                                                        <li>Qty: {{ $value->qty }}</li>
                                                        <li>
                                                            <p>৳{{ $value->price }}</p>
                                                            <button class="remove-cart cart_remove"
                                                                data-id="{{ $value->rowId }}"><i
                                                                    data-feather="x"></i></button>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                                <p><strong>Total: ৳{{ $subtotal }}</strong></p>
                                                <a href="{{ route('customer.checkout') }}" class="go_cart"> Order
                                                    Now</a>
                                            </div>
                                        </li>
                                        <li class="cart-dialog" id="cart-qty">
                                            @if (Auth::guard('customer')->user())
                                        <li class="for_order">
                                            <a href="{{ route('customer.account') }}">
                                                <p class="margin-shopping">
                                                    <i class="fa-regular fa-user"></i>
                                                    Account
                                                </p>
                                            </a>
                                        </li>
                                    @else
                                        <li class="for_order">
                                            <a href="{{ route('customer.account') }}">
                                                <p class="margin-shopping">
                                                    <i class="fa-regular fa-user"></i>

                                                    Account
                                                </p>
                                            </a>
                                        </li>
                                        @endif
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!--<div class="menu-area" style="background: white !important">-->
            <!--    <div class="container">-->
            <!--        <div class="row">-->
            <!--            <div class="col-sm-12">-->
            <!--                <div class="catagory_menu d-flex align-items-center">-->
            <!--                    <ul class="d-flex gap-4 align-items-center mb-0 list-unstyled">-->
            <!--                        <li class="shop-category-wrapper position-relative">-->
                                       

            <!--                            <div class="shop-category-panel d-none shadow-lg">-->
            <!--                                <div class="panel-header  p-3 pt-0 ">-->

            <!--                                    <div class="panel-pagination ">-->
            <!--                                        <button class="btn btn-sm btn-outline-dark panel-prev fb-category_n_p"  disabled><i-->
            <!--                                                class="fa fa-chevron-left"></i></button>-->
            <!--                                        <button class="btn btn-sm btn-outline-dark panel-next fb-category_n_p" ><i-->
            <!--                                                class="fa fa-chevron-right"></i></button>-->
            <!--                                    </div>-->
            <!--                                </div>-->
            <!--                                <div class="panel-body p-3">-->
            <!--                                    <div class="category-grid row g-3">-->
            <!--                                        <div class="col-12 text-center py-5 category-loader">-->
            <!--                                            <div class="spinner-border text-primary" role="status"></div>-->
            <!--                                        </div>-->
            <!--                                    </div>-->
            <!--                                </div>-->
            <!--                            </div>-->
            <!--                        </li>-->
            <!--                        @foreach ($menucategories as $scategory)-->
            <!--                            <li class="cat_bar">-->
            <!--                                <a href="{{ url('category/' . $scategory->slug) }}"-->
            <!--                                    class="text-decoration-none">-->
            <!--                                    <span class="cat_head text-dark">-->
            <!--                                        {{ \Illuminate\Support\Str::limit($scategory->name, 20, '..') }}-->
            <!--                                    </span>-->
            <!--                                    @if ($scategory->subcategories->count() > 0)-->
            <!--                                        <i class="fa-solid fa-angle-down cat_down text-muted"></i>-->
            <!--                                    @endif-->
            <!--                                </a>-->
            <!--                                @if ($scategory->subcategories->count() > 0)-->
            <!--                                    <ul class="Cat_menu">-->
            <!--                                        @foreach ($scategory->subcategories as $subcat)-->
            <!--                                            <li class="Cat_list cat_list_hover">-->
            <!--                                                <a href="{{ url('subcategory/' . $subcat->slug) }}">-->
            <!--                                                    <span>{{ Str::limit($subcat->subcategoryName, 25) }}</span>-->
            <!--                                                    @if ($subcat->childcategories->count() > 0)-->
            <!--                                                        <i class="fa-solid fa-chevron-right cat_down"></i>-->
            <!--                                                    @endif-->
            <!--                                                </a>-->
            <!--                                                @if ($subcat->childcategories->count() > 0)-->
            <!--                                                    <ul class="child_menu">-->
            <!--                                                        @foreach ($subcat->childcategories as $childcat)-->
            <!--                                                            <li class="child_main">-->
            <!--                                                                <a-->
            <!--                                                                    href="{{ url('products/' . $childcat->slug) }}">{{ $childcat->childcategoryName }}</a>-->
            <!--                                                            </li>-->
            <!--                                                        @endforeach-->
            <!--                                                    </ul>-->
            <!--                                                @endif-->
            <!--                                            </li>-->
            <!--                                        @endforeach-->
            <!--                                    </ul>-->
            <!--                                @endif-->
            <!--                            </li>-->
            <!--                        @endforeach-->
            <!--                    </ul>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</div>-->

            <div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1"
                id="offcanvasWithBothOptions" aria-labelledby="offcanvasWithBothOptionsLabel"
                style="width: 350px; margin-top: 100px">
                <div class="offcanvas-header d-flex justify-content-end">
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="first-nav d-flex flex-column">
                        @foreach ($menucategories as $scategory)
                            <li class="laptop-parent-category">
                                <div class="d-flex justify-content-between align-items-center my-3">
                                    <a style="color: #000000"
                                        href="{{ url('category/external/' . $scategory->slug) }}"
                                        class="laptop-menu-category-name">
                                        <img src="{{ public_asset($scategory->image) }}" alt=""
                                            class="side_cat_img w-25" />
                                        {{ $scategory->name }}
                                    </a>
                                    @if ($scategory->subcategories->count() > 0)
                                        <span class="laptop-menu-category-toggle"><i
                                                class="fa fa-chevron-down"></i></span>
                                    @endif
                                </div>
                                @if ($scategory->subcategories->count() > 0)
                                    <ul class="laptop-second-nav flex-column" style="display: none;">
                                        @foreach ($scategory->subcategories as $subcategory)
                                            <li class="laptop-parent-subcategory">
                                                <div class="d-flex justify-content-between align-items-center my-3">
                                                    <a style="color: #000000"
                                                        href="{{ url('subcategory/' . $subcategory->slug) }}"
                                                        class="laptop-menu-subcategory-name">{{ $subcategory->subcategoryName }}</a>
                                                    @if ($subcategory->childcategories->count() > 0)
                                                        <span class="laptop-menu-subcategory-toggle"
                                                            style="margin-bottom: 20px"><i
                                                                class="fa fa-chevron-down"></i></span>
                                                    @endif
                                                </div>
                                                @if ($subcategory->childcategories->count() > 0)
                                                    <ul class="laptop-third-nav" style="display: none;">
                                                        @foreach ($subcategory->childcategories as $childcat)
                                                            <div
                                                                class="d-flex justify-content-between align-items-center my-3">
                                                                <li class="laptop-childcategory">
                                                                    <a style="color: #000000"
                                                                        href="{{ url('products/' . $childcat->slug) }}"
                                                                        class="laptop-menu-childcategory-name">{{ $childcat->childcategoryName }}</a>
                                                                </li>
                                                            </div>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <!-- main-header end -->
    </header>
    <div id="content" style="font-family: Arial, Helvetica, sans-serif !important;">
        @yield('content')
    </div>
    <!-- content end -->



    <!-- content end -->
    <footer
        style=" font-family: Arial, Helvetica, sans-serif !important; border-top: 1px solid rgb(85, 81, 81); margin-top: 10px">
        <div class="footer-top">
            <div class="container">
                <div class="row">
                    <div class="col-sm-4 mb-3 mb-sm-0">
                        <div class="footer-about">
                            <a href="{{ route('home') }}">
                                <img src="{{ public_asset($generalsetting->white_logo) }}" alt="" />
                            </a>
                            <p>{{ $contact->address }}</p>
                            <a href="tel:{{ $contact->hotline }}" class="footer-hotlint">{{ $contact->hotline }}</a>
                            <!--<div class="d-sm-block d-lg-none">-->
                            <!--    <img src="{{ asset('frontEnd/images/footerImage.png') }}"-->
                            <!--        style="width: 100%; border-radius:6px;">-->

                            <!--</div>-->

                            <h5 class="mt-3 fw-bold">FOLLOW US ON:</h4>

                                <div class="social-wrap" aria-label="Follow us">
                                    <ul class="social-list">
                                        <li>
                                            <a class="btn-icon fb" href="https://www.facebook.com/" target="_blank"
                                                rel="noopener" aria-label="Facebook" title="Facebook">
                                                <i class="fa-brands fa-facebook-f"></i>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="btn-icon yt" href="https://www.youtube.com/" target="_blank"
                                                rel="noopener" aria-label="YouTube" title="YouTube">
                                                <i class="fa-brands fa-youtube"></i>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="btn-icon ig" href="https://www.instagram.com/" target="_blank"
                                                rel="noopener" aria-label="Instagram" title="Instagram">
                                                <i class="fa-brands fa-instagram"></i>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="btn-icon maps" href="https://www.google.com/maps"
                                                target="_blank" rel="noopener" aria-label="Google Maps"
                                                title="Google Maps">
                                                <img src="https://paikeri.com/public/google-maps.png"
                                                    style="width:40px;">
                                            </a>
                                        </li>
                                        <li>
                                            <a class="btn-icon tiktok" href="https://www.tiktok.com/" target="_blank"
                                                rel="noopener" aria-label="TikTok" title="TikTok">
                                                <i class="fa-brands fa-tiktok"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>


                        </div>
                    </div>
                    <!-- col end -->
                    <div class="col-sm-3 mb-3 mb-sm-0 col-6">
                        <div class="footer-menu">
                            <ul>
                                <li class="title"><a>প্রয়োজনীয় লিঙ্ক</a></li>
                                <li>
                                    <a href="{{ route('contact') }}"> Contact Us</a></a>
                                </li>
                                @foreach ($pages as $page)
                                    <li><a
                                            href="{{ route('page', ['slug' => $page->slug]) }}">{{ $page->name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <!-- col end -->
                    <div class="col-sm-2 mb-3 mb-sm-0 col-6">
                        <div class="footer-menu">
                            <ul>
                                <li class="title"><a>রেফারেন্স</a></li>
                                @foreach ($pagesright as $key => $value)
                                    <li>
                                        <a
                                            href="{{ route('page', ['slug' => $value->slug]) }}">{{ $value->name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>






                    <div class="col-12 col-md-3 mx-auto" id="left"
                        style="    display: flex;
    align-items: center;
    justify-content: center;">
                        <div id="fb-root"></div>
                        <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v20.0">
                        </script>

                        <div class="fb-page" data-href="{{ $generalsetting->fb_link }}" data-tabs="timeline"
                            data-width="300" data-height="300" data-small-header="false"
                            data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
                        </div>
                    </div>


                    <!-- col end -->
                </div>
                <div class="row pt-3 d-none d-md-block">
                    <div class="col-12">
                        <img class="" src="{{ cpanel_asset('frontEnd/images/SSL03.webp') }}"
                            style="width: 100%; border-radius:6px; border:1px solid #222;">
                    </div>
                </div>

                <div class="d-sm-block d-md-none">
                    <img src="{{ cpanel_asset('frontEnd/images/footerImage.png') }}"
                        style="width: 100%; border-radius:6px;">

                </div>
            </div>
        </div>
        <div class="footer-bottom">

            <div class="row">
                <div class="col-sm-12">
                    <div class="copyright"
                        style="    display: flex;
    align-items: center;
    justify-content: center;
">






                        <div class="container">

                            <p class="fw-bold m-0">
                                <span>{{ now()->year }}</span> | Powered by
                                <a href="https://smartitconsultancy.com/" target="_blank"
                                    rel="noopener noreferrer">
                                    <img src="{{ public_asset($generalsetting->white_logo) }}"
                                        alt="Freelancer Bangladesh" width="50" height="40" class="ms-2"
                                        loading="lazy" decoding="async">
                                </a>
                            </p>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </footer>

    <div class="footer_nav">
        <ul>
            <li>
                <a class="toggle">
                    <span>
                        <i class="fa-solid fa-bars"></i>
                    </span>
                    <span>বিভাগ</span>
                </a>
            </li>

            <li>
                <a href="https://wa.me/8801740015800">
                    <span>
                        <i class="fa-solid fa-message"></i>
                    </span>
                    <span>বার্তা</span>
                </a>
            </li>

            <li class="mobile_home">
                <a href="{{ route('home') }}">
                    <span><i class="fa-solid fa-home"></i></span>
                    <span>হোম</span>
                </a>
            </li>

            <li>
                <a href="{{ route('customer.checkout') }}">
                    <span>
                        <i class="fa-solid fa-cart-shopping"></i>
                    </span>
                    <span>কার্ট (<b
                            class="mobilecart-qty">{{ en2bn(Cart::instance('shopping')->count()) }}</b>)</span>
                </a>
            </li>

            @if (Auth::guard('customer')->user())
                <li>
                    <a href="{{ route('customer.account') }}">
                        <span>
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <span>একাউন্ট</span>
                    </a>
                </li>
            @else
                <li>
                    <a href="{{ route('customer.login') }}">
                        <span>
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <span>লগইন</span>
                    </a>
                </li>
            @endif
        </ul>
    </div>



    <!-- Modal -->
    <div class="modal fade" id="productModal_new" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <form action="{{ route('cart.store') }}" method="POST" name="formName">
                        @csrf
                        <input type="hidden" name="id" id="productId">
                        <input type="hidden" name="size" id="selectedSizeId">
                        <input type="hidden" name="qty" id="qty" value="1">

                        <!-- Hidden inputs for static & dynamic rows -->
                        <input type="hidden" name="extra_name" id="extraName" value="">
                        <input type="hidden" name="extra_price" id="extraPrice" value="">

                        <div class="porduct-modal-body">
                            <div class="modal-contean mt-1 mt-md-3 w-100">
                                <div class="frUsrList1">
                                    <div>
                                        <table class="table user-list">
                                            <thead>
                                                <tr>
                                                    <th>Product</th>
                                                    <th>Price</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <!-- Static row -->
                                                <tr>
                                                    <td class="w-32"><span id="productName"></span></td>
                                                    <td class="text-right w-25">৳ <span id="productNewPrice"></span>
                                                    </td>
                                                    <td
                                                        class="text-right gap-2 w-32 d-flex align-items-center justify-content-center">
                                                        <button name="order_now" value="order_now" type="submit"
                                                            style="font-size: 10px" class="btn btn-success btn-sm">
                                                            অর্ডার করুন
                                                        </button>
                                                        <button type="button" style="font-size: 10px"
                                                            class="btn btn-danger btn-sm" data-bs-dismiss="modal">
                                                            বাতিল করুন
                                                        </button>
                                                    </td>
                                                </tr>

                                                <!-- Dynamic rows generated via JS -->
                                            <tbody id="sizeTableBody"></tbody>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div> <!-- /.modal-body -->
            </div> <!-- /.modal-content -->
        </div> <!-- /.modal-dialog -->
    </div> <!-- /.modal -->



    {{-- fix icons --}}

    <style>
        .bottom-nav {
            position: fixed;
            bottom: 0;
            width: 100%;
            background-color: #f8f9fa;
            border-top: 1px solid #dee2e6;
            height: 40px;
            display: flex;
            justify-content: space-around;
            align-items: center;
        }

        .bottom-nav .nav-item {
            color: #6c757d !important;
            font-family: Arial, sans-serif;
            font-size: 14px;
            text-align: center;
            user-select: none;
        }

        .bottom-nav .nav-item i {
            font-size: 22px;
            display: block;
            margin-bottom: 2px;
        }

        /* Styling for the WhatsApp chat icon */
        #whatsapp-chat-icon {
            position: fixed;
            bottom: 60px;
            right: 20px;
            z-index: 1000;
            cursor: pointer;
            animation: bounce 2s infinite;
        }

        #whatsapp-chat-icon img {
            width: 55px;
            height: 55px;
            /* border-radius: 50%; */
            box-shadow: 0px 0px 0px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        #whatsapp-chat-icon img:hover {
            transform: scale(1.1);
            /* box-shadow: 0px 0px 20px rgba(37, 211, 102, 0.6); */
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* Styling for the chat box */
        #whatsapp-chat-box {
            position: fixed;
            bottom: 110px;
            right: 0px;

            max-height: 500px;

            border-radius: 20px;

            padding: 20px;
            display: none;
            z-index: 1001;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-y: auto;
            transition: opacity 0.3s ease;
        }

        #whatsapp-chat-box header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            justify-content: center
        }

        #whatsapp-chat-box header img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
            border: 2px solid blue;
        }

        #whatsapp-chat-box header .info {
            flex-grow: 1;
        }

        #whatsapp-chat-box header .info h4 {
            margin: 0;
            font-size: 16px;
            color: #333;
        }

        #whatsapp-chat-box header .info p {
            margin: 0;
            font-size: 12px;
            color: #666;
            position: relative;
            padding-left: 20px;
        }

        #whatsapp-chat-box header .info p:before {
            content: '';
            width: 10px;
            height: 10px;
            background-color: blue;
            border-radius: 50%;
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
        }

        #whatsapp-chat-box .message {
            display: flex;
            align-items: flex-end;
            margin-bottom: 10px;
            opacity: 0;
            transform: translateX(10px);
            animation: appear 0.5s forwards;
        }

        #whatsapp-chat-box .message.me {
            justify-content: flex-end;
        }

        #whatsapp-chat-box .message p {
            background-color: #e1ffc7;
            color: #333;
            border-radius: 15px;
            padding: 10px;
            max-width: 70%;
            word-break: break-word;
            margin: 0;
            animation: slideIn 0.5s ease;
        }

        #whatsapp-chat-box .message.me p {
            background-color: #25D366;
            color: #fff;
        }

        /* Animation for message appearance */
        @keyframes appear {
            from {
                opacity: 0;
                transform: translateX(10px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideIn {
            from {
                transform: translateY(10px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        #whatsapp-chat-box .loading {
            display: none;
            color: #999;
            font-size: 14px;
            text-align: center;
        }

        #whatsapp-chat-box .loading:before {
            content: "•";
            animation: typing 1s infinite;
            font-size: 20px;
        }

        @keyframes typing {
            0% {
                content: "•";
            }

            33% {
                content: "••";
            }

            66% {
                content: "•••";
            }

            100% {
                content: "•";
            }
        }

        #whatsapp-chat-box textarea {
            width: calc(100% - 80px);
            height: 60px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 15px;
            margin-right: 10px;
            font-size: 14px;
            resize: none;
        }

        #whatsapp-chat-box button {
            width: 55px;
            height: 55px;
            padding: 10px;
            border: none;
            border-radius: 100%;
            background-color: #25D366;
            color: #fff;
            cursor: pointer;
            text-align: center;
            display: flex;
            justify-content: center;
        }

        #whatsapp-chat-box button:hover {
            background-color: #1ebd74;
        }

        #close-icon {
            display: none;
            color: rgb(240, 231, 231);
            font-size: 25px;
            position: absolute;
            top: 50%;
            transform: translate(-50%, -50%);
            left: -47px;
            background: #DF3130 !important;
            padding: 10px 20px;
            border-radius: 100%;
            margin: -25px 18px;
        }
    </style>



    <div class="whatsapp_main_chat" id="whatsapp-chat-icon">
        <img id="whatsapp-icon-img" src="{{ cpanel_asset('frontEnd/images/test.png') }}" alt="WhatsApp Chat">
        <span id="close-icon">
            <i class="fa fa-times"></i>
        </span>

    </div>



    <div id="whatsapp-chat-box">
        <header class="" style="box-shadow: none;">
        </header>
        <div class="d-flex single_product justify-content-center col-sm-12 gap-2">
            <button type="button" class="btn btn-success mb-3 border-0 details-btn d-flex align-items-center gap-2"
                style="background: #0866FF; padding: 10px; color: white;"
                onclick="window.open('{{ $generalsetting->messenger }}', '_blank')"
                aria-label="Send us a message on Messenger">
                <span style="font-size: 30px"><i style="30px" class="fa-brands fa-facebook-messenger"></i></span>
            </button>

            <a href="https://wa.me/{{ $contact->hotline }}" target="_blank">
                <button type="button"
                    class="btn btn-success mb-3 border-0 details-btn d-flex align-items-center gap-2"
                    style="background: #000; padding: 10px; Background: #25D366">
                    <span style="font-size: 30px">
                        <i style="30px" class="fa-brands fa-whatsapp"></i>
                    </span>
                </button>
            </a>
            <a href="tel:{{ $contact->hotline }}">
                <button type="button"
                    class="btn btn-success mb-3 border-0 details-btn d-flex align-items-center gap-2"
                    style="background: green; padding: 10px; color: #fff">
                    <span style="font-size: 25px">
                        <i style="24px" class="fa-solid fa-phone"></i>
                    </span>
                </button>
            </a>
        </div>
    </div>

    <script>
        function createWhatsAppChat() {
            var chatButton = document.getElementById('whatsapp-chat-icon');
            var chatBox = document.getElementById('whatsapp-chat-box');
            var iconImg = document.getElementById('whatsapp-icon-img');
            var closeIcon = document.getElementById('close-icon');

            chatButton.onclick = function() {
                if (chatBox.style.display === 'none' || chatBox.style.display === '') {
                    chatBox.style.display = 'block';
                    chatBox.style.opacity = 1;

                    iconImg.style.display = 'none';
                    closeIcon.style.display = 'block';
                } else {
                    chatBox.style.opacity = 0;
                    setTimeout(function() {
                        chatBox.style.display = 'none';

                        iconImg.style.display = 'block';
                        closeIcon.style.display = 'none';
                    }, 100);
                }
            };
        }

        window.onload = function() {
            createWhatsAppChat();
        };
    </script>



    <!-- /. fixed sidebar -->

    <div id="custom-modal"></div>
    <div id="page-overlay"></div>
    {{-- <div id="loading">
        <div class="custom-loader"></div>
    </div> --}}

    <script src="{{ cpanel_asset('frontEnd/js/jquery-3.6.3.min.js') }}"></script>
    <script src="{{ cpanel_asset('frontEnd/js/bootstrap.min.js') }}"></script>
    <script src="{{ cpanel_asset('frontEnd/js/owl.carousel.min.js') }}"></script>
    <script src="{{ cpanel_asset('frontEnd/js/mobile-menu.js') }}"></script>
    <script src="{{ cpanel_asset('frontEnd/js/wsit-menu.js') }}"></script>
    <script src="{{ cpanel_asset('frontEnd/js/mobile-menu-init.js') }}"></script>
    <script src="{{ cpanel_asset('frontEnd/js/wow.min.js') }}"></script>
    <script>
        new WOW().init();
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <!-- feather icon -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.0/feather.min.js"></script>
    <script>
        feather.replace();
    </script>
    <script src="{{ cpanel_asset('backEnd/assets/js/toastr.min.js') }}"></script>
    {!! Toastr::message() !!} @stack('script')
    <script>
        $(".quick_view").on("click", function() {
            var id = $(this).data("id");
            $("#loading").show();
            if (id) {
                $.ajax({
                    type: "GET",
                    data: {
                        id: id
                    },
                    url: "{{ route('quickview') }}",
                    success: function(data) {
                        if (data) {
                            $("#custom-modal").html(data);
                            $("#custom-modal").show();
                            $("#loading").hide();
                            $("#page-overlay").show();
                        }
                    },
                });
            }
        });
    </script>
    <!-- quick view end -->
    <!-- cart js start -->
    <script>
        $(".addcartbutton").on("click", function() {
            var id = $(this).data("id");
            var qty = 1;
            if (id) {
                $.ajax({
                    cache: "false",
                    type: "GET",
                    url: "{{ url('add-to-cart') }}/" + id + "/" + qty,
                    dataType: "json",
                    success: function(data) {
                        if (data) {
                            toastr.success('Success', 'Product add to cart successfully');
                            return cart_count() + mobile_cart();
                        }
                    },
                });
            }
        });
        $(".cart_store").on("click", function() {
            var id = $(this).data("id");
            var qty = $(this).parent().find("input").val();
            if (id) {
                $.ajax({
                    type: "GET",
                    data: {
                        id: id,
                        qty: qty ? qty : 1
                    },
                    url: "{{ route('cart.store') }}",
                    success: function(data) {
                        if (data) {
                            toastr.success('Success', 'Product add to cart succfully');
                            return cart_count() + mobile_cart();
                        }
                    },
                });
            }
        });

        $(".cart_remove").on("click", function() {
            var id = $(this).data("id");
            if (id) {
                $.ajax({
                    type: "GET",
                    data: {
                        id: id
                    },
                    url: "{{ route('cart.remove') }}",
                    success: function(data) {
                        if (data) {
                            $(".cartlist").html(data);
                            return cart_count() + mobile_cart() + cart_summary();
                        }
                    },
                });
            }
        });

        $(".cart_increment").on("click", function() {
            var id = $(this).data("id");
            if (id) {
                $.ajax({
                    type: "GET",
                    data: {
                        id: id
                    },
                    url: "{{ route('cart.increment') }}",
                    success: function(data) {
                        if (data) {
                            $(".cartlist").html(data);
                            return cart_count() + mobile_cart();
                        }
                    },
                });
            }
        });

        $(".cart_decrement").on("click", function() {
            var id = $(this).data("id");
            if (id) {
                $.ajax({
                    type: "GET",
                    data: {
                        id: id
                    },
                    url: "{{ route('cart.decrement') }}",
                    success: function(data) {
                        if (data) {
                            $(".cartlist").html(data);
                            return cart_count() + mobile_cart();
                        }
                    },
                });
            }
        });

        function cart_count() {
            $.ajax({
                type: "GET",
                url: "{{ route('cart.count') }}",
                success: function(data) {
                    if (data) {
                        $("#cart-qty").html(data);
                    } else {
                        $("#cart-qty").empty();
                    }
                },
            });
        }

        function mobile_cart() {
            $.ajax({
                type: "GET",
                url: "{{ route('mobile.cart.count') }}",
                success: function(data) {
                    if (data) {
                        $(".mobilecart-qty").html(data);
                    } else {
                        $(".mobilecart-qty").empty();
                    }
                },
            });
        }

        function cart_summary() {
            $.ajax({
                type: "GET",
                url: "{{ route('shipping.charge') }}",
                dataType: "html",
                success: function(response) {
                    $(".cart-summary").html(response);
                },
            });
        }
    </script>
    <!-- cart js end -->
    <script>
        $(document).ready(function() {
            var btn = $(".shop-category-btn");
            var panel = $(".shop-category-panel");
            var grid = panel.find(".category-grid");
            var nextPageBtn = panel.find(".panel-next");
            var prevPageBtn = panel.find(".panel-prev");

            var currentPage = 1;
            var limit = 8;
            var totalPages = 1;
            var isLoaded = false;

            var fetchCategories = function(page) {
                grid.find(".category-loader").removeClass("d-none");
                if (page !== 1) grid.css("opacity", "0.5");

                $.ajax({
                    url: "{{ url('index.php/menu-categories/data') }}",
                    data: {
                        page: page,
                        limit: limit
                    },
                    success: function(res) {
                        grid.css("opacity", "1");
                        if (res.success && res.data) {
                            renderCategories(res.data);
                            currentPage = res.meta.page;
                            totalPages = res.meta.last_page;
                            updatePaginationState();
                            isLoaded = true;
                        } else {
                            grid.html(
                                '<div class="col-12 text-center py-4">No categories found</div>'
                            );
                        }
                    },
                    error: function() {
                        grid.css("opacity", "1");
                        grid.html(
                            '<div class="col-12 text-center py-4 text-danger">Failed to load categories</div>'
                        );
                    }
                });
            };

            var renderCategories = function(categories) {
                var html = categories.map(function(cat) {
                    var url = "{{ url('category/external') }}/" + cat.category_slug;
                    return `
                        <div class="col-md-6">
                            <a href="${url}" class="category-grid-item d-flex align-items-center gap-2 p-2 text-decoration-none">
                                <img src="${cat.image}" alt="${cat.category_slug}" />
                                <span class="text-truncate">${cat.category_slug.replace(/-/g, ' ').toUpperCase()}</span>
                            </a>
                        </div>
                    `;
                }).join('');
                grid.html(html);
            };

            var updatePaginationState = function() {
                prevPageBtn.prop("disabled", currentPage === 1);
                nextPageBtn.prop("disabled", currentPage === totalPages);
            };

            btn.on("click mouseenter", function() {
                panel.removeClass("d-none");
                if (!isLoaded) fetchCategories(1);
            });

            // Close on click outside
            $(document).on("click", function(e) {
                if (!$(e.target).closest(".shop-category-wrapper").length) {
                    panel.addClass("d-none");
                }
            });

            panel.on("mouseenter", function() {
                panel.removeClass("d-none");
            });

            $(".shop-category-wrapper").on("mouseleave", function() {
                panel.addClass("d-none");
            });

            nextPageBtn.on("click", function() {
                if (currentPage < totalPages) fetchCategories(currentPage + 1);
            });

            prevPageBtn.on("click", function() {
                if (currentPage > 1) fetchCategories(currentPage - 1);
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            try {
                var searchResult = $(".search_result");

                var performSearch = function(keyword, targetResult) {
                    if (!keyword || keyword.length < 2) {
                        targetResult.empty();
                        return;
                    }

                    $.ajax({
                        type: "GET",
                        data: {
                            keyword: keyword
                        },
                        url: "{{ route('livesearch') }}",
                        success: function(products) {
                            if (products) {
                                $("#loading").hide();
                                targetResult.html(products);
                            } else {
                                targetResult.empty();
                            }
                        },
                        error: function() {
                            targetResult.empty();
                        }
                    });
                };

                $(".search_click, .msearch_click").on("keyup change focus", function() {
                    var keyword = $(this).val();
                    var currentResultContainer = $(this).closest('.main-search, .mobile-search').find(
                        '.search_result');
                    performSearch(keyword, currentResultContainer);
                });

                $(document).on("click", function(e) {
                    if (!$(e.target).closest(".main-search, .mobile-search").length) {
                        $(".search_result").empty();
                    }
                });
            } catch (e) {
                console.error("Search initialization error:", e);
            }
        });
    </script>
    <!-- search js start -->
    <script></script>
    <script></script>
    <script>
        $(".district").on("change", function() {
            var id = $(this).val();
            $.ajax({
                type: "GET",
                data: {
                    id: id
                },
                url: "{{ route('districts') }}",
                success: function(res) {
                    if (res) {
                        $(".area").empty();
                        $(".area").append('<option value="">Select..</option>');
                        $.each(res, function(key, value) {
                            $(".area").append('<option value="' + key + '" >' + value +
                                "</option>");
                        });
                    } else {
                        $(".area").empty();
                    }
                },
            });
        });
    </script>
    <script>
        $(".toggle").on("click", function() {
            $("#page-overlay").show();
            $(".mobile-menu").addClass("active");
        });

        $("#page-overlay").on("click", function() {
            $("#page-overlay").hide();
            $(".mobile-menu").removeClass("active");
            $(".feature-products").removeClass("active");
        });

        $(".mobile-menu-close").on("click", function() {
            $("#page-overlay").hide();
            $(".mobile-menu").removeClass("active");
        });

        $(".mobile-filter-toggle").on("click", function() {
            $("#page-overlay").show();
            $(".feature-products").addClass("active");
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".parent-category").each(function() {
                const menuCatToggle = $(this).find(".menu-category-toggle");
                const secondNav = $(this).find(".second-nav");

                menuCatToggle.on("click", function() {
                    menuCatToggle.toggleClass("active");
                    secondNav.slideToggle("fast");
                    // secondNav.toggleClass("d-flex");
                    $(this).closest(".parent-category").toggleClass("active");
                });
            });
            $(".parent-subcategory").each(function() {
                const menuSubcatToggle = $(this).find(".menu-subcategory-toggle");
                const thirdNav = $(this).find(".third-nav");

                menuSubcatToggle.on("click", function() {
                    menuSubcatToggle.toggleClass("active");
                    thirdNav.slideToggle("fast");
                    $(this).closest(".parent-subcategory").toggleClass("active");
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $(".laptop-parent-category").each(function() {
                const menuCatToggle = $(this).find(".laptop-menu-category-toggle");
                const secondNav = $(this).find(".laptop-second-nav");

                menuCatToggle.on("click", function() {
                    menuCatToggle.toggleClass("active");
                    secondNav.slideToggle("fast");
                    secondNav.toggleClass("d-flex");
                    $(this).closest(".laptop-parent-category").toggleClass("active");
                });
            });
            $(".laptop-parent-subcategory").each(function() {
                const menuSubcatToggle = $(this).find(".laptop-menu-subcategory-toggle");
                const thirdNav = $(this).find(".laptop-third-nav");

                menuSubcatToggle.on("click", function() {



                    menuSubcatToggle.toggleClass("active");
                    thirdNav.slideToggle("fast");
                    thirdNav.toggleClass("d-flex");
                    thirdNav.toggleClass("flex-column");
                    $(this).closest(".laptop-parent-subcategory").toggleClass("active");
                });
            });
        });
    </script>

    <script>
        var menu = new MmenuLight(document.querySelector("#menu"), "all");

        var navigator = menu.navigation({
            selectedClass: "Selected",
            slidingSubmenus: true,
            // theme: 'dark',
            title: "ক্যাটাগরি",
        });

        var drawer = menu.offcanvas({
            // position: 'left'
        });

        //  Open the menu.
        document.querySelector('a[href="#menu"]').addEventListener("click", (evnt) => {
            evnt.preventDefault();
            drawer.open();
        });
    </script>

    <script>
        $(window).scroll(function() {
            if ($(this).scrollTop() > 50) {
                $(".scrolltop:hidden").stop(true, true).fadeIn();
            } else {
                $(".scrolltop").stop(true, true).fadeOut();
            }
        });
        $(function() {
            $(".scroll").click(function() {
                $("html,body").animate({
                    scrollTop: $(".gotop").offset().top
                }, "1000");
                return false;
            });
        });
    </script>
    <script>
        $(".filter_btn").click(function() {
            $(".filter_sidebar").addClass('active');
            $("body").css("overflow-y", "hidden");
        })
        $(".filter_close").click(function() {
            $(".filter_sidebar").removeClass('active');
            $("body").css("overflow-y", "auto");
        })
    </script>

    <!-- End Google Tag Manager (noscript) -->


    <script>
        window.addEventListener("scroll", function() {
            const menuArea = document.querySelector(".menu-area.nav-list");
            if (window.scrollY > 100) {
                menuArea.classList.add("d-none");
            } else {
                menuArea.classList.remove("d-none");
            }
        });
    </script>



    <script>
        $(document).ready(function() {

            $('.addToCartBtn').click(function() {
                let productId = $(this).data('id');

                $.ajax({
                    url: "{{ route('product.details', ':id') }}".replace(':id', productId),
                    type: 'GET',
                    success: function(res) {
                        if (res.status === 'success') {
                            let product = res.product;
                            let variants = res.variants;

                            // Static row default values
                            $('#productName').text(product.name);
                            $('#productNewPrice').text(product.new_price);
                            $('#extraName').val(product.name);
                            $('#extraPrice').val(product.new_price);
                            $('#productId').val(product.id);

                            // Clear old dynamic rows
                            $('#sizeTableBody').html('');

                            // Generate dynamic rows
                            variants.forEach(v => {
                                let row = `
                        <tr>
                            <td class="w-32">${v.pro_name}</td>
                            <td class="text-right w-25">৳ ${v.new_price}</td>
                            <td class="text-right w-32 gap-2 d-flex align-items-center justify-content-center">
                                <button type="submit" name="order_now" value="order_now" style="font-size:10px" class="btn btn-success btn-sm orderNowBtn"
                                    data-name="${v.pro_name}"
                                    data-size="${v.size}"
                                    data-price="${v.new_price}"
                                    data-id="${product.id}">
                                    অর্ডার করুন
                                </button>
                                <button type="button"  style="font-size:10px" class="btn btn-danger btn-sm" data-bs-dismiss="modal">
                                    বাতিল করুন
                                </button>
                            </td>
                        </tr>
                        `;
                                $('#sizeTableBody').append(row);
                            });

                            // Show modal
                            let modal = new bootstrap.Modal(document.getElementById(
                                'productModal_new'));
                            modal.show();
                        } else {
                            alert(res.message);
                        }
                    },
                    error: function() {
                        alert('Failed to fetch product details.');
                    }
                });
            });

            // Handle dynamic row order button click
            $(document).on('click', '.orderNowBtn', function() {
                let productId = $(this).data('id');
                let size = $(this).data('size');
                let price = $(this).data('price');
                let name = $(this).data('name');

                // Set hidden inputs for dynamic variant
                $('#productId').val(productId);
                $('#selectedSizeId').val(size);
                $('#extraName').val(name);
                $('#extraPrice').val(price);

                // Submit form
                document.forms['formName'].submit();
            });

        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Check for mobile screen
            if (window.innerWidth < 768) {
                document.querySelectorAll('.product-card').forEach(function(card) {
                    card.addEventListener('click', function(e) {
                        // Avoid triggering when clicking on button or form
                        if (e.target.tagName === 'BUTTON' || e.target.closest('form')) return;

                        const url = card.getAttribute('data-url');
                        if (url) {
                            window.open(url, '_blank');
                        }
                    });
                });
            }
        });
    </script>




</body>

</html>
