@extends('frontEnd.layouts.master')
@section('title', 'Product Details')

@push('css')
    <link rel="stylesheet" href="{{ asset('frontEnd/css/products-details.css') }}">
    <style>
        .home-category-products__message {
            margin-top: 12px;
            text-align: center;
            color: #6c757d;
            font-weight: 600;
        }

        .whatsapp_btn {
            font-size: 18px !important;
        }
        
        .quantity span {
            position: relative;
            z-index: 2;
        }

        .quantity input {
            position: relative;
            z-index: 1;
        }

        .qty-cart .qty-control {
            display: flex;
            align-items: center;
            gap: 8px;
            max-width: 220px;
        }

        .qty-cart .qty-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid #ddd;
            background: #f8f9fa;
            font-weight: 700;
            font-size: 18px;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qty-cart .qty-input {
            width: 80px;
            height: 36px;
            border-radius: 6px;
            border: 1px solid #ddd;
            text-align: center;
            font-weight: 600;
        }

        .api-variant {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .api-variant__btn {
            border: 1px solid #ddd;
            padding: 6px 12px;
            border-radius: 999px;
            background: #fff;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
        }

        .api-variant__btn.is-active {
            border-color: #111;
            background: #111;
            color: #fff;
        }

        .api-variant__label {
            font-weight: 600;
            margin-bottom: 6px;
        }

        .stock-pill {
            display: inline-flex;
            align-items: center;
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

        .sku-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            background: #f1f3f5;
            color: #343a40;
            border: 1px solid #dee2e6;
        }

        .api-product-skeleton {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 24px;
            padding-top: 100px;
        }

        .api-skeleton-block {
            background: #e9ecef;
            border-radius: 6px;
            position: relative;
            overflow: hidden;
            min-height: 20px;
        }

        .api-skeleton-block::after {
            content: "";
            position: absolute;
            top: 0;
            left: -150px;
            height: 100%;
            width: 150px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.6), transparent);
            animation: api-skeleton-shimmer 1.2s infinite;
        }

        .api-skeleton-image {
            min-height: 320px;
            grid-column: span 4;
        }

        .api-skeleton-content {
            grid-column: span 8;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .details_slider {
            position: relative;
        }

        .details_slider .owl-nav {
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            transform: translateY(-50%);
            display: flex;
            justify-content: space-between;
            padding: 0 10px;
            pointer-events: none;
        }

        .details_slider .owl-nav button {
            pointer-events: all;
            width: 34px;
            height: 34px;
            border-radius: 50% !important;
            background: rgba(0, 0, 0, 0.55) !important;
            color: #fff !important;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none !important;
        }

        .details_slider .owl-nav button span,
        .details_slider .owl-nav button i {
            font-size: 14px;
        }

        .api-skeleton-line {
            height: 18px;
        }

        .api-skeleton-line.short {
            width: 60%;
        }

        @keyframes api-skeleton-shimmer {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(300%);
            }
        }

        .api-error-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            text-align: center;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            min-height: 300px;
        }
        .api-error-icon {
            font-size: 48px;
            color: #dc3545;
            margin-bottom: 16px;
        }
        .api-error-text {
            font-size: 18px;
            color: #343a40;
            font-weight: 600;
        }
    </style>
@endpush

@section('content')
    <div class="homeproduct main-details-page">
        <div class="container" id="api-product-details"
            data-slug="{{ $slug }}"
            data-endpoint="{{ route('product.external.data', $slug) }}"
            data-order-url="{{ route('product.external.order') }}"
            data-button-bg="{{ $generalsetting->button_bg_color }}"
            data-hotline="{{ $contact->hotline ?? '' }}"
            data-bekash="{{ $contact->bekash ?? '' }}"
            data-nogod="{{ $contact->nogod ?? '' }}"
            data-messenger="{{ $generalsetting->messenger ?? '' }}"
            data-shipping='@json($shippingcharge->pluck("name"))'>
            <div class="api-product-skeleton">
                <div class="api-skeleton-block api-skeleton-image"></div>
                <div class="api-skeleton-content">
                    <div class="api-skeleton-block api-skeleton-line"></div>
                    <div class="api-skeleton-block api-skeleton-line short"></div>
                    <div class="api-skeleton-block api-skeleton-line"></div>
                    <div class="api-skeleton-block api-skeleton-line"></div>
                    <div class="api-skeleton-block api-skeleton-line short"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
    (function() {
        var container = document.getElementById("api-product-details");
        if (!container) {
            return;
        }

        var slug = container.dataset.slug;
        var endpoint = container.dataset.endpoint;
        var orderUrl = container.dataset.orderUrl;
        var buttonBg = container.dataset.buttonBg || "#000";
        var hotline = container.dataset.hotline || "";
        var bekash = container.dataset.bekash || "";
        var nogod = container.dataset.nogod || "";
        var messenger = container.dataset.messenger || "";
        var shippingCharges = [];
        try {
            shippingCharges = JSON.parse(container.dataset.shipping || "[]");
        } catch (err) {
            shippingCharges = [];
        }

        var escapeHtml = function(value) {
            return String(value ?? "")
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/\"/g, "&quot;")
                .replace(/'/g, "&#39;");
        };

        var showMessage = function(text) {
            container.innerHTML = 
                '<div class="api-error-state">' +
                    '<div class="api-error-icon"><i class="fas fa-exclamation-circle"></i></div>' +
                    '<div class="api-error-text">' + text + '</div>' +
                '</div>';
        };

        var resolveImage = function(path) {
            if (!path) {
                return "";
            }
            if (/^https?:\/\//i.test(path)) {
                return path;
            }
            return "{{ rtrim(asset(''), '/') }}/" + String(path).replace(/^\/+/, "");
        };

        fetch(endpoint, {
            headers: {
                "X-Requested-With": "XMLHttpRequest"
            }
        })
            .then(function(response) {
                if (!response.ok) {
                    throw new Error("Request failed");
                }
                return response.json();
            })
            .then(function(payload) {
                if (!payload || !payload.success || !payload.data) {
                    showMessage(payload.message || "Products are unavailable right now.");
                    return;
                }

                var data = payload.data;
                var images = Array.isArray(data.images) ? data.images : [];
                var fallbackImage = resolveImage(data.image || (images[0] ? images[0].imagePath : ""));
                
                // Updated variable mapping based on new API response
                var price = data.price ?? "";
                var oldPrice = data.previousPrice ?? "";
                var sku = data.sku ?? data.productSku ?? data.product_code ?? "";
                var availableStock = Number(data.availableStock || 0);
                var outOfStock = availableStock <= 0;
                var csrfToken = document.querySelector("meta[name='csrf-token']")?.getAttribute("content") || "";

                var normalizedImages = images.length
                    ? images.map(function(img) { return resolveImage(img.imagePath); })
                    : (fallbackImage ? [fallbackImage] : []);

                var imageHtml = normalizedImages.map(function(src) {
                    return "<div class=\"dimage_item\"><img src=\"" + src + "\" class=\"block__pic main-image\" alt=\"" + escapeHtml(data.productName) + "\" /></div>";
                }).join("");

                var galleryHtml = normalizedImages.map(function(src, index) {
                    return "<div class=\"indicator-item\" data-id=\"" + index + "\"><img src=\"" + src + "\" alt=\"\" /></div>";
                }).join("");

                var sizes = Array.isArray(data.sizes) ? data.sizes : [];
                var colors = Array.isArray(data.colors) ? data.colors : [];

                var sizesHtml = sizes.length
                    ? "<div class=\"mb-3\">" +
                        "<div class=\"api-variant__label\">সাইজ নির্বাচন করুন:</div>" +
                        "<div class=\"api-variant\" data-variant-group=\"size\">" +
                            sizes.map(function(size) {
                                return "<button type=\"button\" class=\"api-variant__btn\" data-variant-type=\"size\" data-variant-id=\"" + escapeHtml(size.id) + "\" data-variant-name=\"" + escapeHtml(size.name) + "\">" + escapeHtml(size.name) + "</button>";
                            }).join("") +
                        "</div>" +
                    "</div>"
                    : "";

                var colorsHtml = colors.length
                    ? "<div class=\"mb-3\">" +
                        "<div class=\"api-variant__label\">কালার নির্বাচন করুন:</div>" +
                        "<div class=\"api-variant\" data-variant-group=\"color\">" +
                            colors.map(function(color) {
                                return "<button type=\"button\" class=\"api-variant__btn\" data-variant-type=\"color\" data-variant-id=\"" + escapeHtml(color.id) + "\" data-variant-name=\"" + escapeHtml(color.name) + "\">" + escapeHtml(color.name) + "</button>";
                            }).join("") +
                        "</div>" +
                    "</div>"
                    : "";

                var whatsappMessage = data && data.productName
                    ? "আমি এই পণ্যটি সম্পর্কে জানতে চাই: " + String(data.productName)
                    : "আমি এই পণ্যটি সম্পর্কে জানতে চাই";

                var normalizedHotline = String(hotline || "").replace(/[^\d]/g, "");
                var whatsappLink = normalizedHotline
                    ? "https://api.whatsapp.com/send?phone=" + normalizedHotline + "&text=" + encodeURIComponent(whatsappMessage)
                    : "";

                var whatsappHtml = whatsappLink
                    ? "<div>" +
                        "<a target=\"_blank\" class=\"btn btn-outline-success btn-sm mb-2 w-100 whatsapp_btn\" href=\"" + whatsappLink + "\" style=\"background: #62B206; color: white;\">" +
                            "<i style=\"font-size: 18px\" class=\"fab fa-whatsapp\"></i>" +
                            " WhatsApp " + escapeHtml(hotline) +
                        "</a>" +
                      "</div>"
                    : "";

                var messengerHtml = messenger
                    ? "<div>" +
                        "<a target=\"_blank\" class=\"btn btn-outline-success btn-sm mb-2 w-100 whatsapp_btn\" href=\"" + escapeHtml(messenger) + "\" style=\"background: #0D6EFD; color: white;\">" +
                            "<i style=\"font-size: 18px\" class=\"fa-brands fa-facebook-messenger\"></i>" +
                            " Facebook Messenger-এ চ‍্যাট করুন।" +
                        "</a>" +
                      "</div>"
                    : "";

                var contactRows = "";
                if (hotline) {
                    contactRows += "<p><a href=\"tel:" + escapeHtml(hotline) + "\"><i class=\"fas fa-phone\"></i> " + escapeHtml(hotline) + "</a></p>";
                }
                if (bekash) {
                    contactRows += "<p><a href=\"tel:" + escapeHtml(bekash) + "\"><i class=\"fas fa-phone\"></i> " + escapeHtml(bekash) + " <span class=\"badge bg-primary\">বিকাশ পার্সোনাল</span></a></p>";
                }
                if (nogod) {
                    contactRows += "<p><a href=\"tel:" + escapeHtml(nogod) + "\"><i class=\"fas fa-phone\"></i> " + escapeHtml(nogod) + " <span class=\"badge bg-warning\">নগদ পার্সোনাল</span></a></p>";
                }

                var contactHtml = contactRows
                    ? "<div class=\"contact-details py-2 col-12 col-md-12\">" +
                        "<p>পণ্যের সম্পর্কে জানতে কল করুন:</p>" +
                        contactRows +
                      "</div>"
                    : "";

                var shippingHtml = Array.isArray(shippingCharges) && shippingCharges.length
                    ? "<p>" +
                        shippingCharges.map(function(name) {
                            return "<span style=\"margin-bottom: 8px\"><i class=\"fas fa-truck\" style=\"margin-right: 5px\"></i>" + escapeHtml(name) + " <br /></span>";
                        }).join("") +
                      "</p>"
                    : "";

                var skuHtml = sku
                    ? "<div class=\"mb-2\"><span class=\"sku-badge\">SKU: " + escapeHtml(sku) + "</span></div>"
                    : "";

                container.innerHTML =
                    "<section class=\"product-section detail-section mt-5\">" +
                        "<div class=\"row\">" +
                            "<div class=\"col-12 col-lg-4 position-relative\">" +
                                "<div class=\"details_slider owl-carousel\">" + imageHtml + "</div>" +
                                (galleryHtml ? "<div class=\"indicator_thumb " + (images.length > 4 ? "thumb_slider owl-carousel" : "") + "\" style=\"height:115px\">" + galleryHtml + "</div>" : "") +
                            "</div>" +
                            "<div class=\"col-12 col-lg-8\">" +
                                "<div class=\"details_right\">" +
                                    "<div class=\"product\">" +
                                        "<div class=\"product-cart\">" +
                                            "<div class=\"row\">" +
                                                "<div class=\"col-12 col-lg-7\">" +
                                                    "<h4 class=\"my-2\">" + escapeHtml(data.productName) + "</h4>" +
                                                    skuHtml +
                                                    "<div class=\"mb-2\">" +
                                                        (oldPrice ? "<span class=\"old-price old_price\">&#2547;" + escapeHtml(oldPrice) + "</span>" : "") +
                                                        "<span class=\"price new_price\">&#2547;" + escapeHtml(price) + "</span>" +
                                                        "<div class=\"mt-2\">" +
                                                            "<span class=\"stock-pill " + (availableStock > 0 ? "stock-pill--ok" : "stock-pill--out") + "\">" +
                                                                (availableStock > 0 ? "বর্তমান স্টক: " + availableStock : "পণ্যের স্টক শেষ") +
                                                            "</span>" +
                                                        "</div>" +
                                                    "</div>" +
                                                    "<form action=\"" + orderUrl + "\" method=\"POST\" id=\"api-product-form\">" +
                                                        "<input type=\"hidden\" name=\"_token\" value=\"" + csrfToken + "\">" +
                                                        "<input type=\"hidden\" name=\"slug\" value=\"" + escapeHtml(data.slug) + "\">" +
                                                        "<input type=\"hidden\" name=\"qty\" value=\"1\">" +
                                                        "<input type=\"hidden\" name=\"product_size\" value=\"\">" +
                                                        "<input type=\"hidden\" name=\"product_color\" value=\"\">" +
                                                        "<input type=\"hidden\" name=\"product_size_name\" value=\"\">" +
                                                        "<input type=\"hidden\" name=\"product_color_name\" value=\"\">" +
                                                        sizesHtml +
                                                        colorsHtml +
                                                        "<div class=\"row\">" +
                                                            "<div class=\"qty-cart col-sm-12\">" +
                                                                "<div class=\"qty-control mb-2\" data-qty-control=\"true\">" +
                                                                    "<button type=\"button\" class=\"qty-btn\" data-qty-action=\"decrement\">-</button>" +
                                                                    "<input type=\"number\" min=\"1\" step=\"1\" name=\"qty_display\" class=\"qty-input\" value=\"1\" />" +
                                                                    "<button type=\"button\" class=\"qty-btn\" data-qty-action=\"increment\">+</button>" +
                                                                "</div>" +
                                                            "</div>" +
                                                            "<div>" +
                                                                "<div class=\"d-flex single_product col-sm-12 gap-3 my-2\">" +
                                                                    "<button type=\"submit\" name=\"order_now\" value=\"order_now\" class=\"btn mb-2 common_add_btn text-white\" style=\"font-size: 17px !important; font-weight: 500; background: " + buttonBg + " !important;\" " + (outOfStock ? "disabled" : "") + ">" +
                                                                        "<i class=\"fas fa-bolt mr-2\"></i>" +
                                                                        (outOfStock ? "স্টক নেই" : "এখনই অর্ডার করুন") +
                                                                    "</button>" +
                                                                    "<button type=\"submit\" name=\"add_cart\" value=\"add_cart\" class=\"btn btn-info mb-2 text-white common_add_btn\" style=\"font-size: 17px !important; font-weight: 500\" " + (outOfStock ? "disabled" : "") + ">" +
                                                                        "<i class=\"fas fa-cart-plus\"></i>" +
                                                                        (outOfStock ? "স্টক নেই" : "কার্টে যোগ করুন") +
                                                                    "</button>" +
                                                                "</div>" +
                                                                whatsappHtml +
                                                                messengerHtml +
                                                            "</div>" +
                                                        "</div>" +
                                                    "</form>" +
                                                "</div>" +
                                                "<div class=\"col-12 col-lg-5\">" +
                                                    "<div class=\"d-flex product-parent flex-column gap-2\">" +
                                                        "<div class=\"product-details py-2 col-12 col-md-12\">" +
                                                            "<p><i class=\"fas fa-check\"></i> আজই অর্ডার করুন এবং ২ - ৩ দিনের মধ্যে হাতে পান</p>" +
                                                            "<p><i class=\"fas fa-thumbs-up\"></i> মানসম্মত পণ্য</p>" +
                                                            "<p><i class=\"fas fa-money-bill-wave\"></i> ক্যাশ অন ডেলিভারি পাওয়া যাবে</p>" +
                                                            shippingHtml +
                                                        "</div>" +
                                                        contactHtml +
                                                    "</div>" +
                                                "</div>" +
                                            "</div>" +
                                        "</div>" +
                                    "</div>" +
                                "</div>" +
                            "</div>" +
                        "</div>" +
                        "<div class=\"row mt-4\">" +
                            "<div class=\"col-12\">" +
                                "<h5 class=\"mb-3\">বর্ণনা</h5>" +
                                "<div class=\"description\">" + (data.description || "") + "</div>" +
                            "</div>" +
                        "</div>" +
                    "</section>";

                var form = document.getElementById("api-product-form");
                if (form) {
                    var qtyInput = form.querySelector("input[name='qty']");
                    var qtyDisplay = form.querySelector("input[name='qty_display']");
                    var sizeInput = form.querySelector("input[name='product_size']");
                    var colorInput = form.querySelector("input[name='product_color']");
                    var sizeNameInput = form.querySelector("input[name='product_size_name']");
                    var colorNameInput = form.querySelector("input[name='product_color_name']");
                    var syncQty = function(nextValue) {
                        var safeValue = Math.max(1, Number(nextValue) || 1);
                        qtyInput.value = String(safeValue);
                        qtyDisplay.value = String(safeValue);
                    };

                    form.addEventListener("click", function(event) {
                        var btn = event.target.closest("[data-qty-action]");
                        if (!btn) {
                            return;
                        }
                        event.preventDefault();
                        var action = btn.getAttribute("data-qty-action");
                        var delta = action === "increment" ? 1 : -1;
                        syncQty(Number(qtyDisplay.value) + delta);
                    });

                    qtyDisplay && qtyDisplay.addEventListener("change", function() {
                        syncQty(qtyDisplay.value);
                    });

                    qtyDisplay && qtyDisplay.addEventListener("input", function() {
                        if (!/^\d*$/.test(qtyDisplay.value)) {
                            qtyDisplay.value = qtyDisplay.value.replace(/[^\d]/g, "");
                        }
                    });

                    form.addEventListener("click", function(event) {
                        var target = event.target.closest("[data-variant-type]");
                        if (!target) {
                            return;
                        }
                        event.preventDefault();
                        var type = target.getAttribute("data-variant-type");
                        var value = target.getAttribute("data-variant-id") || "";
                        var label = target.getAttribute("data-variant-name") || "";
                        var group = target.closest("[data-variant-group]");
                        if (group) {
                            group.querySelectorAll(".api-variant__btn").forEach(function(btn) {
                                btn.classList.remove("is-active");
                            });
                        }
                        target.classList.add("is-active");
                        if (type === "size" && sizeInput) {
                            sizeInput.value = value;
                            if (sizeNameInput) {
                                sizeNameInput.value = label;
                            }
                        }
                        if (type === "color" && colorInput) {
                            colorInput.value = value;
                            if (colorNameInput) {
                                colorNameInput.value = label;
                            }
                        }
                    });
                }

                var mainImageEl = document.querySelector(".details_slider img.main-image");

                if (window.jQuery && jQuery.fn && jQuery.fn.owlCarousel) {
                    var $detailsSlider = jQuery(".details_slider");
                    if ($detailsSlider.length && !$detailsSlider.hasClass("owl-loaded")) {
                        $detailsSlider.owlCarousel({
                            items: 1,
                            loop: false,
                            dots: false,
                            nav: true,
                            navText: [
                                "<i class='fa fa-chevron-left'></i>",
                                "<i class='fa fa-chevron-right'></i>"
                            ],
                        });
                    }

                    var $thumbSlider = jQuery(".thumb_slider");
                    if ($thumbSlider.length && !$thumbSlider.hasClass("owl-loaded")) {
                        $thumbSlider.owlCarousel({
                            items: 4,
                            loop: false,
                            dots: false,
                            nav: false,
                            margin: 6,
                            responsive: {
                                0: { items: 3 },
                                600: { items: 4 }
                            }
                        });
                    }

                    jQuery(document).off("click", ".indicator-item").on("click", ".indicator-item", function() {
                        var slideIndex = Number(jQuery(this).data("id") || 0);
                        var nextSrc = jQuery(this).find("img").attr("src");
                        if ($detailsSlider.length && $detailsSlider.hasClass("owl-loaded")) {
                            $detailsSlider.trigger("to.owl.carousel", [slideIndex, 200, true]);
                        }
                        if (mainImageEl && nextSrc) {
                            mainImageEl.src = nextSrc;
                        }
                    });
                } else {
                    document.querySelectorAll(".indicator-item").forEach(function(item) {
                        item.addEventListener("click", function() {
                            if (!mainImageEl) {
                                return;
                            }
                            var img = item.querySelector("img");
                            if (img && img.src) {
                                mainImageEl.src = img.src;
                            }
                        });
                    });
                }
            })
            .catch(function() {
                showMessage("Products are unavailable right now.");
            });
    })();
</script>
@endpush
