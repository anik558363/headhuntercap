@extends('frontEnd.layouts.master')
@section('title', $subcategory->meta_title ?? "")
@push('css')
    <link rel="stylesheet" href="{{ asset('frontEnd/css/jquery-ui.css') }}" />
@endpush
@push('seo')
    <meta name="app-url" content="{{ route('subcategory', $subcategory->slug) }}" />
    <meta name="robots" content="index, follow" />
    <meta name="description" content="{{ $subcategory->meta_description }}" />
    <meta name="keywords" content="{{ $subcategory->slug }}" />

    <!-- Twitter Card data -->
    <meta name="twitter:card" content="product" />
    <meta name="twitter:site" content="{{ $subcategory->subcategoryName }}" />
    <meta name="twitter:title" content="{{ $subcategory->subcategoryName }}" />
    <meta name="twitter:description" content="{{ $subcategory->meta_description }}" />
    <meta name="twitter:creator" content="gomobd.com" />
    <meta property="og:url" content="{{ route('subcategory', $subcategory->slug) }}" />
    <meta name="twitter:image" content="{{ public_asset($subcategory->image) }}" />

    <!-- Open Graph data -->
    <meta property="og:title" content="{{ $subcategory->subcategoryName }}" />
    <meta property="og:type" content="product" />
    <meta property="og:url" content="{{ route('subcategory', $subcategory->slug) }}" />
    <meta property="og:image" content="{{ public_asset($subcategory->image) }}" />
    <meta property="og:description" content="{{ $subcategory->meta_description }}" />
    <meta property="og:site_name" content="{{ $subcategory->subcategoryName }}" />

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

    <section class="product-section">
        <div class="container">
            <div class="sorting-section">
                <div class="row">
                    <div class="sorting-section mb-0">
                        <div class="row d-none d-md-block mb-5">
                            <div class="col-sm-12">
                                <h3 class="text-center">{{ $subcategory->subcategoryName }}</h3>
                                <div class="category-breadcrumb d-flex align-items-center justify-content-center">
                                    <a style="font-size: 10px; font-weight: 600" href="{{ route('home') }}">হোম</a>
                                    <span style="font-size: 10px">/</span>
                                    <strong style="font-size: 10px">{{ $subcategory->subcategoryName }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="category-breadcrumb d-flex align-items-center">
                            <a style="font-weight: 600" href="{{ route('home') }}">হোম</a>
                            <span>/</span>
                            <span>{{ $subcategory->subcategoryName }}</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="showing-data">
                                    <span>দেখানো হচ্ছে
                                        {{ eng_to_bn($products->firstItem()) }}-{{ eng_to_bn($products->lastItem()) }} এর
                                        মধ্যে
                                        {{ eng_to_bn($products->total()) }} টি ফলাফল</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="filter_sort">
                                    <div class="filter_btn">
                                        ফিল্টার
                                        {{-- <i class="fa fa-list-ul"></i> --}}
                                    </div>
                                    <div class="page-sort">
                                        <form action="" class="sort-form">
                                            <select name="sort" class="form-control form-select sort">
                                                <option class="sort" value="1"
                                                    @if (request()->get('sort') == 1) selected @endif>
                                                    পণ্য: সাজান অনুযায়ী
                                                </option>
                                                <option class="sort" value="2"
                                                    @if (request()->get('sort') == 2) selected @endif>
                                                    পণ্য: পুরাতন
                                                </option>
                                                <option class="sort" value="3"
                                                    @if (request()->get('sort') == 3) selected @endif>
                                                    দাম: বেশি থেকে কম
                                                </option>
                                                <option class="sort" value="4"
                                                    @if (request()->get('sort') == 4) selected @endif>
                                                    দাম: কম থেকে বেশি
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

                <div class="col-sm-3 filter_sidebar">
                    <div class="filter_close"><i class="fa fa-long-arrow-left"></i> ফিল্টার</div>
                    <form action="" class="attribute-submit">
                        <div class="card" style="border: 1px solid #e0e0e0; box-shadow: 0 4px 8px white !important;">
                            <div class="card-body">
                                <div class="filter-title">ক্যাটেগরি</div>
                                <hr>
                                <div class="bg-white">
                                    <ul class="d-flex gap-3 px-2 flex-column">
                                        @foreach ($menucategories as $scategory)
                                            <li class="filter_cat_bar">
                                                <a style="background: white !important;"
                                                    href="{{ url('category/' . $scategory->slug) }}">
                                                    <span class="cat_head" style="color: black">
                                                        <img style="width: 12px"
                                                            src="{{ asset('frontEnd/images/dot.png') }}"
                                                            alt="img" />
                                                        <span class="custom-weight">{{ $scategory->name }}</span>
                                                    </span>
                                                    @if ($scategory->subcategories->count() > 0)
                                                        <div class="filter-card-down" style="color: black">
                                                            <i class="fa-solid fa-angle-down cat_down"></i>
                                                        </div>
                                                    @endif
                                                </a>

                                                @if ($scategory->subcategories->count() > 0)
                                                    <ul class="filter_Cat_menu mt-2">
                                                        @foreach ($scategory->subcategories as $subcat)
                                                            <li class="Cat_list cat_list_hover mb-2"
                                                                style="border: none !important">
                                                                <a href="{{ url('subcategory/' . $subcat->slug) }}">
                                                                    <span style="color: black">
                                                                        <img style="width: 12px"
                                                                            src="{{ asset('frontEnd/images/dot.png') }}"
                                                                            alt="img" />
                                                                        <span class="custom-weight" style="color: #000;">
                                                                            {{ Str::limit($subcat->subcategoryName, 25) }}
                                                                        </span>
                                                                    </span>
                                                                </a>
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
                        <div class="filter-card mt-3">
                            <div class="filter-title">ফিল্টার</div>
                            <hr>
                            <div class="filter-body">
                                <div class="slider-box">
                                    <div id="price-range" class="slider form-attribute"></div>
                                    <div class="filter-price-inputs mt-1">
                                        <p class="min-price"><span style="font-weight: 700">সর্বনিম্ন</span>: ৳
                                            <input class="border-0" type="text" name="min_price" id="min_price"
                                                readonly="" />
                                        </p>
                                        <p class="max-price"><span style="font-weight: 700">সর্বোচ্চ</span>: ৳
                                            <input class="border-0" type="text" name="max_price" id="max_price"
                                                readonly="" />
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>


                <div class="col-sm-12 col-md-9">
                    <div class="row g-3 justify-content-start">

                        @foreach ($products as $value)
                            <div class="col-6 col-md-4 col-lg-3">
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.2/jquery-ui.min.js"></script>
    <script>
        $("#price-range").click(function() {
            $(".price-submit").submit();
        })
        $(".form-attribute").on('change click', function() {
            $(".attribute-submit").submit();
        })
        $(".sort").change(function() {
            $(".sort-form").submit();
        })
        $(".form-checkbox").change(function() {
            $(".subcategory-submit").submit();
        })
    </script>
    <script>
        $(function() {

            function engToBnNumber(number) {
                const engToBnMap = {
                    '0': '০',
                    '1': '১',
                    '2': '২',
                    '3': '৩',
                    '4': '৪',
                    '5': '৫',
                    '6': '৬',
                    '7': '৭',
                    '8': '৮',
                    '9': '৯'
                };
                return number.toString().split('').map(char => engToBnMap[char] || char).join('');
            }


            $("#price-range").slider({
                step: 5,
                range: true,
                min: {
                    {
                        $min_price
                    }
                },
                max: {
                    {
                        $max_price
                    }
                },
                values: [{
                        {
                            request() - > get('min_price') ? request() - > get('min_price') : $min_price
                        }
                    },
                    {
                        {
                            request() - > get('max_price') ? request() - > get('max_price') : $max_price
                        }
                    }
                ],
                slide: function(event, ui) {
                    $("#min_price").val(ui.values[0]);
                    $("#max_price").val(ui.values[1]);
                }
            });
            $("#min_price").val({
                {
                    request() - > get('min_price') ? request() - > get('min_price') : $min_price
                }
            });
            $("#max_price").val({
                {
                    request() - > get('max_price') ? request() - > get('max_price') : $max_price
                }
            });
            $("#priceRange").val($("#price-range").slider("values", 0) + " - " + $("#price-range").slider("values",
                1));

            $("#mobile-price-range").slider({
                step: 5,
                range: true,
                min: {
                    {
                        $min_price
                    }
                },
                max: {
                    {
                        $max_price
                    }
                },
                values: [{
                        {
                            request() - > get('min_price') ? request() - > get('min_price') : $min_price
                        }
                    },
                    {
                        {
                            request() - > get('max_price') ? request() - > get('max_price') : $max_price
                        }
                    }
                ],
                slide: function(event, ui) {
                    $("#min_price").val(ui.values[0]);
                    $("#max_price").val(ui.values[1]);
                }
            });

            let minVal = {
                {
                    request() - > get('min_price') ? request() - > get('min_price') : $min_price
                }
            };
            let maxVal = {
                {
                    request() - > get('max_price') ? request() - > get('max_price') : $max_price
                }
            };

            // Set Bangla values to visible input
            $("#min_price").val(engToBnNumber(minVal));
            $("#max_price").val(engToBnNumber(maxVal));

            // Optional: if showing range text
            $("#priceRange").val(engToBnNumber($("#price-range").slider("values", 0)) + " - " + engToBnNumber($(
                "#price-range").slider("values", 1)));


        });
    </script>




    <script>
        $(document).ready(function() {
            // Toggle Category collapse
            $(".filter_cat_bar > a").click(function(e) {
                var $submenu = $(this).next(".filter_Cat_menu");
                if ($submenu.length > 0) {
                    e.preventDefault();
                    $submenu.slideToggle();
                    $(this).find(".cat_down").toggleClass("rotate");
                }
            });

            // Toggle Subcategory collapse
            $(".Cat_list > a").click(function(e) {
                var $childMenu = $(this).next(".filter_child_menu");
                if ($childMenu.length > 0) {
                    e.preventDefault();
                    $childMenu.slideToggle();
                    $(this).find(".cat_down").toggleClass("rotate");
                }
            });
        });
    </script>
@endpush
