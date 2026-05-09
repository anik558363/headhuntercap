@extends('frontEnd.layouts.master')
@section('title', 'Latests')
@push('css')
    <link rel="stylesheet" href="{{ asset('frontEnd/css/jquery-ui.css') }}" />

    <style>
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
@section('content')
    <section class="product-section">
        <div class="container">
            <div class="sorting-section">
                <div class="row">
                    <div class="sorting-section mb-0">
                        <div class="row d-none d-md-block mb-5">
                            <div class="col-sm-12">
                                <h3 class="text-center">Latests Products</h3>
                                <div class="category-breadcrumb d-flex align-items-center justify-content-center">
                                    <a style="font-size: 10px; font-weight: 600" href="{{ route('home') }}">Home</a>
                                    <span style="font-size: 10px">/</span>
                                    <strong style="font-size: 10px">Latests Products</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="category-breadcrumb d-flex align-items-center">
                            <a style="font-weight: 600" href="{{ route('home') }}">Home</a>
                            <span>/</span>
                            <span>Latests Products</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="showing-data">
                                    <span>Showing {{ $products->firstItem() }}-{{ $products->lastItem() }} of
                                        {{ $products->total() }} Results</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="filter_sort">
                                    <div class="filter_btn">
                                        Filter
                                    </div>
                                    <div class="page-sort">
                                        <form action="" class="sort-form">
                                            <select name="sort" class="form-control form-select sort">
                                                <option class="sort" value="1"
                                                    @if (request()->get('sort') == 1) selected @endif>
                                                    Product: Short By</option>
                                                <option class="sort" value="2"
                                                    @if (request()->get('sort') == 2) selected @endif>
                                                    Product: Oldest</option>
                                                <option class="sort" value="3"
                                                    @if (request()->get('sort') == 3) selected @endif>
                                                    Price: High To Low</option>
                                                <option class="sort" value="4"
                                                    @if (request()->get('sort') == 4) selected @endif>
                                                    Price: Low To High</option>
                                                <option class="sort" value="5"
                                                    @if (request()->get('sort') == 5) selected @endif>
                                                    Name: A-Z</option>
                                                <option class="sort" value="6"
                                                    @if (request()->get('sort') == 6) selected @endif>
                                                    Name: Z-A</option>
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
                    <div class="filter_close"><i class="fa fa-long-arrow-left"></i> Filter</div>
                    <form action="" class="attribute-submit">
                        <div class="card" style="border: 1px solid #e0e0e0; box-shadow: 0 4px 8px white !important;">
                            <div class="card-body">
                                <div class="filter-title">Category</div>
                                <hr>
                                <div class="bg-white ">
                                    <ul class="d-flex gap-3 px-2 flex-column">
                                        @foreach ($menucategories as $scategory)
                                            @php
                                                $currentSubSlug = Request::segment(2);
                                                $subSlugBelongsToCategory = $scategory->subcategories->contains(
                                                    fn($sub) => $sub->slug === $currentSubSlug,
                                                );
                                                $isActiveCategory =
                                                    Request::is('category/' . $scategory->slug) ||
                                                    $subSlugBelongsToCategory;
                                            @endphp

                                            <li class="filter_cat_bar">
                                                <div class="cat-toggle d-flex justify-content-between align-items-center"
                                                    data-url="{{ url('category/' . $scategory->slug) }}"
                                                    style="cursor: pointer; background: white !important; color: black;">

                                                    <span class="cat_head d-flex align-items-center">
                                                        <img style="width: 12px"
                                                            src="{{ asset('frontEnd/images/dot.png') }}"
                                                            alt="img" />
                                                        <span class="custom-weight ms-2">{{ $scategory->name }}</span>
                                                    </span>

                                                    @if ($scategory->subcategories->count() > 0)
                                                        <div class="filter-card-down">
                                                            <i class="fa-solid fa-angle-down cat_down"></i>
                                                        </div>
                                                    @endif
                                                </div>

                                                @if ($scategory->subcategories->count() > 0)
                                                    <ul class="filter_Cat_menu mt-2"
                                                        style="{{ $isActiveCategory ? 'display: block;' : 'display: none;' }}">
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
                <div class="custom_paginate">
                    {{ $products->links('pagination::bootstrap-4') }}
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
@endpush
