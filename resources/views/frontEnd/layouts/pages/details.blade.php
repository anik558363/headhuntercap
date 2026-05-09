@extends('frontEnd.layouts.master')
@section('title', $details->name)
@push('seo')
    <meta name="app-url" content="{{ route('product', $details->slug) }}" />
    <meta name="robots" content="index, follow" />
    <meta name="description" content="{{ $details->meta_description }}" />
    <meta name="keywords" content="{{ $details->slug }}" />

    <!-- Twitter Card data -->
    <meta name="twitter:card" content="product" />
    <meta name="twitter:site" content="{{ $details->name }}" />
    <meta name="twitter:title" content="{{ $details->name }}" />
    <meta name="twitter:description" content="{{ $details->meta_description }}" />
    <meta name="twitter:creator" content="gomobd.com" />
    <meta property="og:url" content="{{ route('product', $details->slug) }}" />
    <meta name="twitter:image" content="{{ public_asset($details->image->image) }}" />

    <!-- Open Graph data -->
    <meta property="og:title" content="{{ $details->name }}" />
    <meta property="og:type" content="product" />
    <meta property="og:url" content="{{ route('product', $details->slug) }}" />
    <meta property="og:image" content="{{ public_asset($details->image->image) }}" />
    <meta property="og:description" content="{{ $details->meta_description }}" />
    <meta property="og:site_name" content="{{ $details->name }}" />
@endpush

@push('css')
    <link rel="stylesheet" href="{{ asset('frontEnd/css/zoomsl.css') }}">
    <link rel="stylesheet" href="{{ asset('frontEnd/css/products-details.css') }}">

    <style>
        .product-cart {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        .price {
            font-weight: 700;
            font-size: 1.25rem;
        }

        .stock-pill {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .old-price {
            text-decoration: line-through;
            color: #999;
            margin-right: 0.5rem;
        }

        .size-btn {
            border: 1px solid #ccc;
            padding: 0.375rem 0.75rem;
            font-size: 0.9rem;
            cursor: pointer;
            background: #fff;
            color: #000;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .size-btn:focus,
        .size-btn:hover {
            border-color: #000;
            outline: none;
        }

        .quantity-control {
            border: 1px solid #ccc;
            display: flex;
            align-items: center;
            width: 130px;
            justify-content: space-between;
            font-weight: 700;
            font-size: 1.25rem;
            padding: 0 0.75rem;
            user-select: none;
        }

        .quantity-control button {
            background: none;
            border: none;
            font-weight: 700;
            font-size: 1.25rem;
            cursor: pointer;
            color: #000;
            width: 30px;
            height: 30px;
            line-height: 1;
        }

        .quantity-control span {
            font-weight: 400;
            font-size: 1.25rem;
            width: 30px;
            text-align: center;
        }

        .btn-add-cart {
            background-color: #333;
            color: #fff;
            font-weight: 600;
            font-size: 1rem;
            padding: 0.375rem 1rem;
            border: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-add-cart:hover,
        .btn-add-cart:focus {
            background-color: #222;
            color: #fff;
        }

        .btn-add-cart i {
            font-weight: 900;
        }

        hr {
            margin-top: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .spec-list {
            padding-left: 1.25rem;
        }

        @media (max-width: 767.98px) {
            .quantity-control {
                width: 100%;
                justify-content: center;
                gap: 1rem;
            }

            .size-btn {
                margin-right: 0.5rem;
                margin-bottom: 0.5rem;
            }

            .common_add_btn {
                width: 100% !important;
            }
        }

        .common_add_btn {
            font-size: 16px !important;
            font-size: 12px;
            font-weight: 500;
        }

        .whatsapp_btn {
            font-size: 18px !important;
        }

        /* ✅ Quantity box responsive (used class: .quantity) */
        .quantity {
            border: 1px solid #ccc;
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            width: 130px;
            padding: 0 0.75rem;
            user-select: none;
        }

        .quantity span {
            cursor: pointer;
            font-weight: 700;
            font-size: 1.25rem;
            width: 30px;
            text-align: center;
        }

        .quantity input {
            border: none;
            width: 40px;
            text-align: center;
            font-size: 1rem;
        }

        @media (max-width: 767.98px) {
            .quantity {
                width: 100%;
                justify-content: center;
                gap: 1rem;
            }
        }

        /* ✅ Mobile: order buttons stack vertically */
        @media (max-width: 767.98px) {
            .single_product {
                flex-direction: column !important;
                width: 100%;
            }

            .single_product .common_add_btn {
                width: 100% !important;
            }
        }

        /* ✅ Video iframe responsive */
        .pro_vide iframe {
            width: 100%;
            max-width: 100%;
            height: auto;
            aspect-ratio: 16 / 9;
        }


        .quantity .minus {
    position: absolute;
    left: 0;
    bottom: 0;
    z-index: 1;
    height: 40px;
    line-height: 40px;
    width: 40px;
    border-right: 1px solid #222;
    text-align: center;
    font-size: 40px;
    cursor: pointer;
}

.quantity .plus {
    position: absolute;
    right: 0;
    bottom: 0;
    z-index: 1;
    height: 40px;
    line-height: 40px;
    width: 40px;
    border-left: 1px solid #222;
    text-align: center;
    font-size: 26px;
    cursor: pointer;
}


/* ✅ Product main image + thumbnail overlap fix */
.details_slider {
    margin-bottom: 15px !important;
}

.details_slider .owl-stage-outer {
    border-radius: 12px;
    overflow: hidden;
}

.details_slider .dimage_item {
    height: 450px !important;
    overflow: hidden;
}

.details_slider .dimage_item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.indicator_thumb {
    position: relative !important;
    margin-top: 15px !important;
    height: 90px !important;
    overflow: hidden !important;
    z-index: 1;
}

.indicator_thumb .owl-stage-outer {
    height: 90px !important;
    overflow: hidden !important;
}

.indicator-item {
    height: 90px !important;
    overflow: hidden !important;
    border-radius: 8px;
    border: 1px solid #ddd;
    background: #fff;
}

.indicator-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

@media (max-width: 575px) {
    .details_slider .dimage_item {
        height: 330px !important;
    }

    .indicator_thumb,
    .indicator_thumb .owl-stage-outer,
    .indicator-item {
        height: 70px !important;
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
    <div class="homeproduct main-details-page">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <section class="product-section detail-section mt-5">

                        <div class="row">
                            {{-- ✅ Image column: mobile full width --}}
                            <!--<div class="col-12 col-lg-4 position-relative">-->
                            <!--    @if ($details->old_price)-->
                            <!--        <div class="product-details-discount-badge">-->
                            <!--            <div class="sale-badge">-->
                            <!--                <div class="sale-badge-inner">-->
                            <!--                    <div class="sale-badge-box">-->

                            <!--                    </div>-->
                            <!--                </div>-->
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--    @endif-->
                            <!--    <div class="details_slider owl-carousel">-->
                            <!--        @foreach ($details->images as $value)-->
                            <!--            <div class="dimage_item">-->
                            <!--                <img src="{{ public_asset($value->image) }}" class="block__pic main-image" />-->
                            <!--            </div>-->
                            <!--        @endforeach-->
                            <!--    </div>-->
                            <!--    <div-->
                            <!--        class="indicator_thumb @if ($details->images->count() > 4) thumb_slider owl-carousel @endif"-->
                            <!--        style="height:115px">-->
                            <!--        @foreach ($details->images as $key => $image)-->
                            <!--            <div class="indicator-item" data-id="{{ $key }}">-->
                            <!--                <img src="{{ public_asset($image->image) }}" />-->
                            <!--            </div>-->
                            <!--        @endforeach-->
                            <!--    </div>-->
                            <!--</div>-->


                            <div class="col-12 col-lg-4 position-relative">
    @if ($details->old_price)
        <div class="product-details-discount-badge">
            <div class="sale-badge">
                <div class="sale-badge-inner">
                    <div class="sale-badge-box"></div>
                </div>
            </div>
        </div>
    @endif

    <div class="details_slider owl-carousel">
        @foreach ($details->images as $value)
            @php
                $imgPath = $value->image ?? '';

                $imgSrc = $imgPath
                    ? (\Illuminate\Support\Str::startsWith($imgPath, ['http://', 'https://'])
                        ? $imgPath
                        : public_asset($imgPath))
                    : asset('frontend/assets/image/no-image.png');
            @endphp

            <div class="dimage_item">
                <img src="{{ $imgSrc }}" class="block__pic main-image" alt="{{ $details->name ?? 'Product' }}" />
            </div>
        @endforeach
    </div>

    <div class="indicator_thumb @if ($details->images->count() > 4) thumb_slider owl-carousel @endif" style="height:115px">
        @foreach ($details->images as $key => $image)
            @php
                $thumbPath = $image->image ?? '';

                $thumbSrc = $thumbPath
                    ? (\Illuminate\Support\Str::startsWith($thumbPath, ['http://', 'https://'])
                        ? $thumbPath
                        : public_asset($thumbPath))
                    : asset('frontend/assets/image/no-image.png');
            @endphp

            <div class="indicator-item" data-id="{{ $key }}">
                <img src="{{ $thumbSrc }}" alt="Thumbnail {{ $key + 1 }}" />
            </div>
        @endforeach
    </div>
</div>


                            <!-- ✅ পণ্যের ডিটেইলস: mobile full width, lg তে পাশে -->
                            <div class="col-12 col-lg-8">
                                <div class="details_right">
                                    <div class="product">
                                        <div class="product-cart">

                                            <div class="row">
                                                <!-- ✅ বাম পাশে প্রোডাক্ট তথ্য -->
                                                <div class="col-12 col-lg-7">
                                                    <h4 class="my-2">{{ $details->name }}</h4>

                                                    <!-- দাম -->
                                                    <div class="mb-2">
                                                        @if ($details->old_price)
                                                            <span class="old-price old_price">৳{{ $details->old_price }}</span>
                                                        @endif
                                                        <span class="price new_price">৳{{ $details->new_price }}</span>

                                                         @if($details->product_type == "dropshipping_product")

                                                        <div class="mt-2">
                                                            @php $availableStock = (int) ($details->stock ?? 0); @endphp
                                                            <span
                                                                class="stock-pill {{ $availableStock > 0 ? 'bg-success text-white' : 'bg-danger text-white' }}">
                                                                {{ $availableStock > 0
                                                                    ? 'বর্তমান স্টক: ' . eng_to_bn($availableStock)
                                                                    : 'দুঃখিত! এই মুহূর্তে পণ্যের স্টক সম্পূর্ণভাবে শেষ।'
                                                                }}
                                                            </span>
                                                        </div>

 @endif
                                                    </div>


                                                    @php
    $isDrop = ($details->product_type == 'dropshipping_product');
    $stock  = (int) ($details->stock ?? 0);
    $outOfStock = $isDrop && ($stock <= 0);
@endphp


                                                    <!-- অর্ডার ফর্ম -->
                                                    <form action="{{ route('cart.store') }}" method="POST" name="formName"
                                                        id="product-form">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{ $details->id }}" />



                                                         <!-- রঙ নির্বাচন -->
                                                            @if ($productcolors->count() > 0)
                                                                <div class="pro-color" style="width: 100%;">
                                                                    <div class="color_inner flex-column">
                                                                        <label class="form-label fw-semibold mb-2 "
                                                                            style="font-size: 12px">রঙ
                                                                            নির্বাচন করুন:</label>
                                                                        <div class="size-container">
                                                                            <div class="selector">
                                                                                @foreach ($productcolors as $procolor)
                                                                                    <div class="selector-item">
                                                                                        <input type="radio"
                                                                                            id="fc-option{{ $procolor->id }}"
                                                                                            value="{{ $procolor->id }}"
                                                                                            name="product_color"
                                                                                            class="selector-item_radio emptyalert" />
                                                                                        <label
                                                                                            for="fc-option{{ $procolor->id }}"
                                                                                            style="background-color: {{ $procolor->color ? $procolor->color->color : '' }}"
                                                                                            class="selector-item_label">
                                                                                            <span>
                                                                                                <img src="{{ asset('frontEnd/images') }}/check-icon.svg"
                                                                                                    alt="Checked Icon" />
                                                                                            </span>
                                                                                        </label>
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif

                                                            <!-- সাইজ নির্বাচন -->
                                                            @if ($productsizes->count() > 0)
                                                                <label class="form-label fw-semibold mb-2 "
                                                                    style="font-size: 12px">সাইজ নির্বাচন
                                                                    করুন:</label>
                                                                <div class="size-container">
                                                                    <div class="selector">
                                                                        @foreach ($productsizes as $prosize)
                                                                            <div class="selector-item">
                                                                                <input type="radio"
                                                                                    id="f-option{{ $prosize->id }}"
                                                                                    value="{{ $prosize->id }}"
                                                                                    name="product_size"
                                                                                    class="selector-item_radio emptyalert"
                                                                                    data-new_price="{{ $prosize->new_price }}"
                                                                                    data-old_price="{{ $prosize->old_price }}"
                                                                                     />
                                                                                <label style="font-size: 11px !important"
                                                                                    for="f-option{{ $prosize->id }}"
                                                                                    class="selector-item_label">
                                                                                    {{ $prosize->size ? $prosize->size->sizeName : '' }}
                                                                                </label>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            @endif


                                                        <!-- পরিমাণ -->
                                                        <div class="row">
                                                            <div class="qty-cart col-sm-12">
                                                                <div class="quantity mb-2">
                                                                    <span class="minus">-</span>
                                                                    <input type="text" name="qty" value="1" />
                                                                    <span class="plus">+</span>
                                                                </div>
                                                            </div>

                                                            <!-- অর্ডার এবং কার্ট বোতাম -->
                                                            <div>
                                                                <div
                                                                    class="d-flex single_product col-sm-12 gap-3 my-2">

                                                                   @if ($details->is_size_price)

    <button type="button"
        data-id="{{ $details->id }}"
        class="btn mb-2 addToCartBtn common_add_btn text-white"
        name="order_now" value="order_now"
        style="font-size: 17px !important; font-weight: 500; background: #030407 !important;"
        {{ $outOfStock ? 'disabled' : '' }}>
        <i class="fa-solid fa-check"></i>
        {{ $outOfStock ? 'স্টক নেই' : 'এখনই অর্ডার করুন' }}
    </button>

    <button type="button"
        class="btn btn-info mb-2 text-white addToCartBtn common_add_btn"
        data-id="{{ $details->id }}"
        name="add_cart" value="add_cart"
        style="font-size: 17px !important; font-weight: 500"
        {{ $outOfStock ? 'disabled' : '' }}>
        <i class="fas fa-cart-plus"></i>
        {{ $outOfStock ? 'স্টক নেই' : 'কার্টে যোগ করুন' }}
    </button>

@else

    <button type="submit"
        data-id="{{ $details->id }}"
        class="btn mb-2 addToCartBtn common_add_btn text-white"
        name="order_now" value="order_now"
        style="font-size: 17px !important; font-weight: 500; background: #030407 !important;"
        {{ $outOfStock ? 'disabled' : '' }}>
        <i class="fas fa-bolt mr-2"></i>
        {{ $outOfStock ? 'স্টক নেই' : 'এখনই অর্ডার করুন' }}
    </button>

    <button type="submit"
        class="btn btn-info mb-2 text-white addToCartBtn common_add_btn"
        data-id="{{ $details->id }}"
        name="add_cart" value="add_cart"
        style="font-size: 17px !important; font-weight: 500"
        {{ $outOfStock ? 'disabled' : '' }}>
        <i class="fas fa-cart-plus"></i>
        {{ $outOfStock ? 'স্টক নেই' : 'কার্টে যোগ করুন' }}
    </button>

@endif


                                                                </div>

                                                                <!-- WhatsApp লিংক -->
                                                                <div>
                                                                    <a target="_blank"
                                                                        class="btn btn-outline-success btn-sm mb-2 w-100 whatsapp_btn"
                                                                        href="https://wa.me/{{ $contact->hotline }}"
                                                                        style="background: #62B206; color: white;">
                                                                        <i style="font-size: 18px"
                                                                            class="fab fa-whatsapp"></i>
                                                                        WhatsApp {{ $contact->hotline }}
                                                                    </a>
                                                                </div>
                                                                <!-- Messenger লিংক -->
                                                                <div>
                                                                    <a target="_blank"
                                                                        class="btn btn-outline-success btn-sm mb-2 w-100 whatsapp_btn"
                                                                        href="{{ $generalsetting->messenger }}"
                                                                        style="background: #0D6EFD; color: white;">
                                                                        <i style="font-size: 18px"
                                                                            class="fa-brands fa-facebook-messenger"></i>
                                                                        Facebook Messenger-এ চ‍্যাট করুন।
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>

                                                <!-- ✅ ডান পাশে প্রোডাক্ট ইনফো এবং যোগাযোগ -->
                                                <div class="col-12 col-lg-5">
                                                    <div class="d-flex product-parent flex-column gap-2">

                                                        <!-- ডেলিভারি তথ্য -->
                                                        <div class="product-details py-2 col-12 col-md-12">
                                                            <p><i class="fas fa-check"></i> আজই অর্ডার করুন এবং ০২ - ০৩ দিনের
                                                                মধ্যে হাতে পান</p>
                                                            <p><i class="fas fa-thumbs-up"></i> মানসম্মত পণ্য</p>
                                                            <p><i class="fas fa-money-bill-wave"></i> ক্যাশ অন ডেলিভারি পাওয়া
                                                                যাবে</p>
                                                            <p>
                                                                @foreach ($shippingcharge as $key => $value)
                                                                    <span style="margin-bottom: 8px">
                                                                        <i class="fas fa-truck"
                                                                            style="margin-right: 5px"></i>
                                                                        {{ $value->name }} <br />
                                                                    </span>
                                                                @endforeach
                                                            </p>
                                                        </div>

                                                        <!-- যোগাযোগ -->
                                                        <div class="contact-details py-2 col-12 col-md-12">
                                                            <p>পণ্যের সম্পর্কে জানতে কল করুন:</p>
                                                            <p>
                                                                <a href="tel:{{ $contact->hotline }}">
                                                                    <i class="fas fa-phone"></i>
                                                                    {{ $contact->hotline }}
                                                                </a>
                                                            </p>
                                                            <p>
                                                                <a href="tel:{{ $contact->bekash }}">
                                                                    <i class="fas fa-phone"></i>
                                                                    {{ $contact->bekash }}
                                                                    <span class="badge bg-primary">বিকাশ পার্সোনাল</span>
                                                                </a>
                                                            </p>
                                                            <p>
                                                                <a href="tel:{{ $contact->nogod }}">
                                                                    <i class="fas fa-phone"></i>
                                                                    {{ $contact->nogod }}
                                                                    <span class="badge bg-warning">নগদ পার্সোনাল</span>
                                                                </a>
                                                            </p>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </section>
                </div>
            </div>
        </div>
    </div>

    <div class="description-nav-wrapper">
        <div class="container">
            <div class="row maring-left">

                @php
                    if (!function_exists('eng_to_bn_local')) {
                        function eng_to_bn_local($number)
                        {
                            $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
                            $bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
                            return str_replace($en, $bn, $number);
                        }
                    }
                @endphp

                <div class="col-sm-12">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="home-tab" data-bs-toggle="tab"
                                data-bs-target="#home-tab-pane" type="button" role="tab"
                                aria-controls="home-tab-pane" aria-selected="true">বর্ণনা</button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                                data-bs-target="#profile-tab-pane" type="button" role="tab"
                                aria-controls="profile-tab-pane" aria-selected="false">
                                রিভিউ ({{ eng_to_bn_local($reviews->count()) }})
                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="contact-tab" data-bs-toggle="tab"
                                data-bs-target="#contact-tab-pane" type="button" role="tab"
                                aria-controls="contact-tab-pane" aria-selected="false">
                                রিটার্ন নীতিমালা
                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="disabled-tab" data-bs-toggle="tab"
                                data-bs-target="#disabled-tab-pane" type="button" role="tab"
                                aria-controls="disabled-tab-pane" aria-selected="false">
                                ডেলিভারি নিয়মাবলী
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="row justify-content-between">
                    <!-- ✅ Description / Reviews / Policy -->
                    <div class="tab-content col-12 col-lg-7" id="myTabContent">
                        <!-- বিস্তারিত ট্যাব -->
                        <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel"
                            aria-labelledby="home-tab" tabindex="0">
                            <div class="description tab-content details-action-box" id="description">
                                <h2>বিস্তারিত</h2>
                                <p>{!! $details->description !!}</p>
                            </div>
                        </div>

                        <!-- রিভিউ ট্যাব -->
                        <div class="tab-pane fade" id="profile-tab-pane" role="tabpanel"
                            aria-labelledby="profile-tab" tabindex="0">
                            <div class="tab-content details-action-box" id="writeReview">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="section-head">
                                                <div class="title">
                                                    <h2>রিভিউ ({{ eng_to_bn_local($reviews->count()) }})</h2>
                                                    <p>এই পণ্যের সম্পর্কে বিস্তারিত জানুন যারা এটি ব্যবহার করেছেন।</p>
                                                </div>
                                                <div class="action">
                                                    <div>
                                                        <button type="button"
                                                            class="details-action-btn question-btn btn-overlay"
                                                            data-bs-toggle="modal" data-bs-target="#exampleModal">
                                                            রিভিউ লিখুন
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            @if ($reviews->count() > 0)
                                                <div class="customer-review">
                                                    <div class="row">
                                                        @foreach ($reviews as $key => $review)
                                                            <div class="col-sm-12 col-12">
                                                                <div class="review-card">
                                                                    <p class="reviewer_name">
                                                                        <i data-feather="message-square"></i>
                                                                        {{ $review->name }}
                                                                    </p>
                                                                    <p class="review_data">
                                                                        {{ eng_to_bn_local($review->created_at->format('d-m-Y')) }}
                                                                    </p>
                                                                    <p class="review_star">
                                                                        {!! str_repeat('<i class="fa-solid fa-star"></i>', $review->ratting) !!}
                                                                    </p>
                                                                    <p class="review_content">{{ $review->review }}</p>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @else
                                                <div class="empty-content">
                                                    <i class="fa fa-clipboard-list"></i>
                                                    <p class="empty-text">
                                                        এই পণ্যের এখনো কোন রিভিউ নেই। আপনিই হতে পারেন প্রথম রিভিউকারী।
                                                    </p>
                                                </div>
                                            @endif

                                            <!-- রিভিউ ফর্ম -->
                                            <div class="modal fade" id="exampleModal" tabindex="-1"
                                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h1 class="modal-title fs-5" id="exampleModalLabel">
                                                                আপনার রিভিউ
                                                            </h1>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"
                                                                aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="insert-review">
                                                                @if (Auth::guard('customer')->user())
                                                                    <form action="{{ route('customer.review') }}"
                                                                        id="review-form" method="POST">
                                                                        @csrf
                                                                        <input type="hidden" name="product_id"
                                                                            value="{{ $details->id }}">
                                                                        <div class="fz-12 mb-2">
                                                                            <div class="rating">
                                                                                <label title="চমৎকার">
                                                                                    ☆
                                                                                    <input required type="radio"
                                                                                        name="ratting" value="5" />
                                                                                </label>
                                                                                <label title="ভালো">
                                                                                    ☆
                                                                                    <input required type="radio"
                                                                                        name="ratting" value="4" />
                                                                                </label>
                                                                                <label title="মোটামুটি">
                                                                                    ☆
                                                                                    <input required type="radio"
                                                                                        name="ratting" value="3" />
                                                                                </label>
                                                                                <label title="গড়পড়তা">
                                                                                    ☆
                                                                                    <input required type="radio"
                                                                                        name="ratting" value="2" />
                                                                                </label>
                                                                                <label title="খারাপ">
                                                                                    ☆
                                                                                    <input required type="radio"
                                                                                        name="ratting" value="1" />
                                                                                </label>
                                                                            </div>
                                                                        </div>

                                                                        <div class="form-group">
                                                                            <label for="message-text"
                                                                                class="col-form-label">মেসেজ:</label>
                                                                            <textarea required class="form-control radius-lg" name="review" id="message-text"></textarea>
                                                                            <span id="validation-message"
                                                                                style="color: red;"></span>
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <button class="details-review-button"
                                                                                type="submit">
                                                                                রিভিউ সাবমিট করুন
                                                                            </button>
                                                                        </div>
                                                                    </form>
                                                                @else
                                                                    <a class="customer-login-redirect"
                                                                        href="{{ route('customer.login') }}">
                                                                        রিভিউ পোস্ট করতে লগইন করুন
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> <!-- modal end -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- রিটার্ন নীতিমালা -->
                        <div class="tab-pane fade" id="contact-tab-pane" role="tabpanel"
                            aria-labelledby="contact-tab" tabindex="0">
                            <div class="description tab-content details-action-box" id="description">
                                <div class="page-title mb-2">
                                    <h5>{{ $return_policy->title }}</h5>
                                </div>
                                <div class="page-description">
                                    {!! $return_policy->description !!}
                                </div>
                            </div>
                        </div>

                        <!-- ডেলিভারি নিয়মাবলী -->
                        <div class="tab-pane fade" id="disabled-tab-pane" role="tabpanel"
                            aria-labelledby="disabled-tab" tabindex="0">
                            <div class="description tab-content details-action-box" id="description">
                                <div class="page-title mb-2">
                                    <h5>{{ $delivery_rules->title }}</h5>
                                </div>
                                <div class="page-description">
                                    {!! $delivery_rules->description !!}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ✅ ভিডিও সেকশন: col-12 mobile, col-lg-4 large -->
                    <div class="col-12 col-lg-4">
                        <div class="pro_vide">
                            <h2>ভিডিও</h2>
                            <iframe
                                src="https://www.youtube.com/embed/{{ $details->pro_video }}"
                                title="YouTube video player" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen></iframe>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <section class="related-product-section">
        <div class="container">
            <div class="row">
                <div class="related-title">
                    <h5>Related Products</h5>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="product-inner owl-carousel related_slider mb-2">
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
        </div>
    </section>

    @foreach ($homeproducts as $homecat)
        <section class="homeproduct">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="sec_title">
                            <h3 class="section-title-header">
                                <span class="section-title-name">{{ $homecat->name }}</span>
                            </h3>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="product_slider owl-carousel">
                            @foreach ($homecat->products as $key => $value)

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
                    <div class="col-sm-12">
                        <div class="show_more_btn mt-3 mb-2">
                            <a href="{{ route('category', $homecat->slug) }}" class="view_more_btn">আরও দেখুন</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endforeach
@endsection

@push('script')
    <script src="{{ asset('frontEnd/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('frontEnd/js/zoomsl.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $(".details_slider").owlCarousel({
                margin: 15,
                items: 1,
                loop: true,
                dots: false,
                autoplay: false,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
            });
            $(".indicator-item").on("click", function() {
                var slideIndex = $(this).data("id");
                $(".details_slider").trigger("to.owl.carousel", slideIndex);
            });
        });
    </script>

    <!--Data Layer Start-->
    <script type="text/javascript">
        window.dataLayer = window.dataLayer || [];
        dataLayer.push({
            ecommerce: null
        });
        dataLayer.push({
            event: "view_item",
            ecommerce: {
                items: [{
                    item_name: "{{ $details->name }}",
                    item_id: "{{ $details->id }}",
                    price: "{{ $details->new_price }}",
                    item_brand: "{{ $details->brand ? $details->brand->name : '' }}",
                    item_category: "{{ $details->category->name }}",
                    item_variant: "{{ $details->pro_unit }}",
                    currency: "BDT",
                    quantity: {{ $details->stock ?? 0 }}
                }],
                impression: [
                    @foreach ($products as $value)
                        {
                            item_name: "{{ $value->name }}",
                            item_id: "{{ $value->id }}",
                            price: "{{ $value->new_price }}",
                            item_brand: "{{ $details->brand ? $details->brand->name : '' }}",
                            item_category: "{{ $value->category ? $value->category->name : '' }}",
                            item_variant: "{{ $value->pro_unit }}",
                            currency: "BDT",
                            quantity: {{ $value->stock ?? 0 }}
                        },
                    @endforeach
                ]
            }
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#add_to_cart').click(function() {
                gtag("event", "add_to_cart", {
                    currency: "BDT",
                    value: "1.5",
                    items: [
                        @foreach (Cart::instance('shopping')->content() as $cartInfo)
                            {
                                item_id: "{{ $details->id }}",
                                item_name: "{{ $details->name }}",
                                price: "{{ $details->new_price }}",
                                currency: "BDT",
                                quantity: {{ $cartInfo->qty ?? 0 }}
                            },
                        @endforeach
                    ]
                });
            });
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#order_now').click(function() {
                gtag("event", "add_to_cart", {
                    currency: "BDT",
                    value: "1.5",
                    items: [
                        @foreach (Cart::instance('shopping')->content() as $cartInfo)
                            {
                                item_id: "{{ $details->id }}",
                                item_name: "{{ $details->name }}",
                                price: "{{ $details->new_price }}",
                                currency: "BDT",
                                quantity: {{ $cartInfo->qty ?? 0 }}
                            },
                        @endforeach
                    ]
                });
            });
        });
    </script>
    <!-- Data Layer End-->

    <script>
        $(document).ready(function() {
            $(".related_slider").owlCarousel({
                margin: 10,
                items: 6,
                loop: true,
                dots: true,
                nav: true,
                autoplay: false,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 2,
                        nav: true,
                    },
                    600: {
                        items: 3,
                        nav: false,
                    },
                    1000: {
                        items: 6,
                        nav: true,
                        loop: true,
                    },
                },
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $(".minus").click(function() {
                var $input = $(this).parent().find("input");
                var count = parseInt($input.val()) - 1;
                count = count < 1 ? 1 : count;
                $input.val(count);
                $input.change();
                return false;
            });
            $(".plus").click(function() {
                var $input = $(this).parent().find("input");
                $input.val(parseInt($input.val()) + 1);
                $input.change();
                return false;
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $(".rating label").click(function() {
                $(".rating label").removeClass("active");
                $(this).addClass("active");
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $(".thumb_slider").owlCarousel({
                margin: 15,
                items: 4,
                loop: true,
                dots: false,
                nav: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
            });
        });
    </script>

    <script type="text/javascript">
        $(".block__pic").imagezoomsl({
            zoomrange: [3, 3]
        });
    </script>



    <script>
        $(document).ready(function() {
            $(".category-slider").owlCarousel({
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

            $(".product_slider").owlCarousel({
                margin: 15,
                items: 6,
                loop: true,
                dots: false,
                autoplay: false,
                nav: false,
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
                        items: 6,
                        nav: false,
                    },
                },
            });
        });
    </script>


    <script>
$(document).ready(function () {

  if (typeof Swal === "undefined") {
    console.error("SweetAlert2 not loaded! Add: https://cdn.jsdelivr.net/npm/sweetalert2@11");
    return;
  }

  const Toast = Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 2500,
    timerProgressBar: true,
  });

  function validateVariantToast() {

    // ✅ color আগে, তারপর size (তোমার UI অনুযায়ী)
    if ($('input[name="product_color"]').length && $('input[name="product_color"]:checked').length === 0) {
      Toast.fire({ icon: "error", title: "অনুগ্রহ করে রঙ নির্বাচন করুন" });
      return false;
    }

    if ($('input[name="product_size"]').length && $('input[name="product_size"]:checked').length === 0) {
      Toast.fire({ icon: "error", title: "অনুগ্রহ করে সাইজ নির্বাচন করুন" });
      return false;
    }

    return true;
  }

  // ✅ submit buttons
  $('#product-form').on('submit', function (e) {
    if (!validateVariantToast()) {
      e.preventDefault();
      return false;
    }
  });

  // ✅ type=button buttons
  $(document).on('click', '#product-form .addToCartBtn', function (e) {

    // ✅ IMPORTANT: inline onclick conflict remove
    // (sendSuccess() থাকলে অনেক সময় false return করে)
    e.preventDefault();

    if (!validateVariantToast()) return false;

    // button name/value carry
    const btnName = $(this).attr('name');
    const btnVal  = $(this).val();

    if (btnName) {
      $('#product-form input[name="'+btnName+'"]').remove();
      $('#product-form').append('<input type="hidden" name="'+btnName+'" value="'+btnVal+'">');
    }

    $('#product-form')[0].submit(); // direct submit
  });

});
</script>

@endpush
