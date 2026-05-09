@extends('frontEnd.layouts.master')
@section('title', 'Category Products')

@push('css')
<style>
    .category-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
        margin-bottom: 18px;
    }

    .category-page-header h4 {
        margin: 0;
        font-weight: 700;
    }

    .category-subtitle {
        color: #6c757d;
        font-size: 14px;
        margin-top: 4px;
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

    .category-loader {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px 0;
        color: #6c757d;
        font-weight: 600;
    }

    .category-loader .spinner-border {
        width: 20px;
        height: 20px;
        border-width: 2px;
    }

    .category-message {
        padding: 16px;
        border-radius: 8px;
        background: #f8f9fa;
        color: #6c757d;
        font-weight: 600;
        text-align: center;
    }

    .category-message.is-error {
        background: #fff1f1;
        color: #b42318;
    }

    .home-skeleton-card {
        background: #fff;
        border-radius: 10px;
        padding: 10px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    }

    .home-skeleton {
        background: linear-gradient(90deg, #f2f2f2 25%, #e9e9e9 37%, #f2f2f2 63%);
        background-size: 400% 100%;
        animation: shimmer 1.4s ease infinite;
        border-radius: 6px;
    }

    .home-skeleton--image {
        height: 150px;
        margin-bottom: 12px;
    }

    .home-skeleton--text {
        height: 12px;
        margin-bottom: 8px;
    }

    .home-skeleton--text.short {
        width: 60%;
    }

    @keyframes shimmer {
        0% { background-position: 100% 0; }
        100% { background-position: -100% 0; }
    }

    .order-now-btn.is-disabled {
        opacity: 0.6;
        pointer-events: none;
    }
</style>
@endpush

@section('content')
<section class="homeproduct">
    <div class="container py-4">
        <div class="category-page-header" style="margin-top: 20px;">
            <div>
                <h4 id="category-title">Category</h4>
                <div class="category-subtitle">প্রিমিয়াম কোয়ালিটি প্রোডাক্টস</div>
            </div>
        </div>

        <div id="external-category-products"
            data-endpoint="{{ route('category.external.data', $slug) }}"
            data-slug="{{ $slug }}"
            data-detail-url="{{ url('product/external') }}"
            data-asset-base="{{ rtrim(asset(''), '/') }}/"
            data-button-bg="{{ $generalsetting->button_bg_color ?? '#000' }}">
            <div class="category-loader d-none">
                <div class="spinner-border" role="status" aria-hidden="true"></div>
                <span>লোড হচ্ছে, অনুগ্রহ করে অপেক্ষা করুন...</span>
            </div>

            <div class="row category-skeleton">
                @for ($i = 0; $i < 12; $i++)
                    <div class="col-md-3 col-lg-2 col-6 mb-3">
                        <div class="home-skeleton-card">
                            <div class="home-skeleton home-skeleton--image"></div>
                            <div class="home-skeleton home-skeleton--text"></div>
                            <div class="home-skeleton home-skeleton--text short"></div>
                        </div>
                    </div>
                @endfor
            </div>

            <div class="row category-grid d-none"></div>
            <div class="category-message d-none mt-3"></div>
            <div class="category-pagination d-flex justify-content-center mt-4"></div>
        </div>
    </div>
</section>
@endsection

@push('script')
<script>
    (function() {
        var container = document.getElementById("external-category-products");
        if (!container) return;

        var endpoint = container.dataset.endpoint;
        var slug = container.dataset.slug || "";
        var detailBaseUrl = container.dataset.detailUrl || "";
        var assetBaseUrl = container.dataset.assetBase || "";
        var buttonBg = container.dataset.buttonBg || "#000";
        var skeleton = container.querySelector(".category-skeleton");
        var grid = container.querySelector(".category-grid");
        var message = container.querySelector(".category-message");
        var loader = container.querySelector(".category-loader");
        var pagination = container.querySelector(".category-pagination");
        var titleEl = document.getElementById("category-title");

        var currentPage = 1;
        var limit = 20;

        var toTitle = function(value) {
            return String(value || "").replace(/-/g, " ").replace(/\b\w/g, function(m) { return m.toUpperCase(); });
        };

        var escapeHtml = function(value) {
            return String(value ?? "")
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/\"/g, "&quot;")
                .replace(/'/g, "&#39;");
        };

        var resolveImage = function(path) {
            if (!path) return "";
            if (/^https?:\/\//i.test(path)) return path;
            return assetBaseUrl + String(path).replace(/^\/+/, "");
        };

        var setMessage = function(text, isError) {
            if (!message) return;
            message.textContent = text;
            message.classList.toggle("is-error", !!isError);
            message.classList.remove("d-none");
        };

        var showLoader = function() {
            loader && loader.classList.remove("d-none");
        };

        var hideLoader = function() {
            loader && loader.classList.add("d-none");
        };

        var showSkeleton = function() {
            skeleton && skeleton.classList.remove("d-none");
        };

        var hideSkeleton = function() {
            skeleton && skeleton.classList.add("d-none");
        };

        var renderProducts = function(products) {
            var html = products.map(function(item) {
                var info = item.product_info || {};
                var productName = escapeHtml(info.name || "");
                var productSlug = encodeURIComponent(info.slug || "");
                var imageUrl = resolveImage(info.thumbnail || "");
                var price = item.price !== undefined && item.price !== null ? escapeHtml(item.price) : "";
                var previousPrice = item.previous_price ? escapeHtml(item.previous_price) : "";
                var stockRaw = info.available_stock;
                var hasStock = stockRaw !== undefined && stockRaw !== null && stockRaw !== "";
                var stockValue = hasStock ? Number(stockRaw) : null;
                var isOutOfStock = hasStock && !Number.isNaN(stockValue) && stockValue <= 0;
                var stockText = hasStock && !Number.isNaN(stockValue)
                    ? (stockValue > 0 ? "বর্তমান স্টক: " + stockValue : "পণ্যের স্টক শেষ")
                    : "";

                return (
                    "<div class=\"col-md-3 col-lg-2 col-6 mb-3\">" +
                        "<div class=\"product_item wist_item\">" +
                            "<div class=\"product_item_inner\">" +
                                "<div class=\"pro_img\">" +
                                    "<a href=\"" + detailBaseUrl + "/" + productSlug + "\">" +
                                        (imageUrl ? "<img src=\"" + imageUrl + "\" alt=\"" + productName + "\" />" : "") +
                                    "</a>" +
                                "</div>" +
                                "<div class=\"pro_des\">" +
                                    "<div class=\"pro_name\">" +
                                        "<a href=\"" + detailBaseUrl + "/" + productSlug + "\">" + productName + "</a>" +
                                    "</div>" +
                                    "<div class=\"pro_price\">" +
                                        "<p>&#2547;<span class=\"fw-medium\" style=\"font-size: 1.3rem; margin-right: 9px;\">" + price + "</span>" +
                                        (previousPrice ? "<del>&#2547;" + previousPrice + "</del>" : "") +
                                        "</p>" +
                                    "</div>" +
                                    (stockText ? "<span style=\"display:block;width:80%;margin:0 auto;\" class=\"stock-pill " + (stockValue > 0 ? "stock-pill--ok" : "stock-pill--out") + "\">" + stockText + "</span>" : "") +
                                "</div>" +
                            "</div>" +
                            "<div class=\"pro_btn\">" +
                                "<a href=\"" + (isOutOfStock ? "#" : detailBaseUrl + "/" + productSlug) + "\" class=\"addcartbutton order-now-btn " + (isOutOfStock ? "is-disabled" : "") + "\" " +
                                    "style=\"background: " + buttonBg + " !important; border: 1px solid " + buttonBg + ";\">" +
                                    "<i class=\"fas fa-shopping-cart text-primary\" style=\"font-size:12px;color:#fff !important;padding-right:6px;\"></i>" +
                                    (isOutOfStock ? "Out of Stock" : "Order Now") +
                                "</a>" +
                            "</div>" +
                        "</div>" +
                    "</div>"
                );
            }).join("");
            grid.innerHTML = html;
        };

        var renderPagination = function(meta) {
            if (!pagination) return;
            if (!meta || meta.total <= meta.limit) {
                pagination.innerHTML = "";
                return;
            }

            var current = meta.page;
            var last = meta.last_page;
            var html = '<nav aria-label="Page navigation"><ul class="pagination">';
            var prevDisabled = current === 1 ? ' disabled' : '';
            html += '<li class="page-item' + prevDisabled + '"><button class="page-link" data-page="' + (current - 1) + '">Prev</button></li>';

            for (var i = 1; i <= last; i++) {
                var active = i === current ? ' active' : '';
                html += '<li class="page-item' + active + '"><button class="page-link" data-page="' + i + '">' + i + '</button></li>';
            }

            var nextDisabled = current === last ? ' disabled' : '';
            html += '<li class="page-item' + nextDisabled + '"><button class="page-link" data-page="' + (current + 1) + '">Next</button></li>';
            html += '</ul></nav>';
            pagination.innerHTML = html;
        };

        var fetchProducts = function(page) {
            showLoader();
            showSkeleton();
            message && message.classList.add("d-none");
            grid && grid.classList.add("d-none");

            fetch(endpoint + "?page=" + page + "&limit=" + limit)
                .then(function(res) { return res.json(); })
                .then(function(payload) {
                    hideLoader();
                    hideSkeleton();

                    if (payload && payload.success && Array.isArray(payload.data) && payload.data.length) {
                        renderProducts(payload.data);
                        renderPagination(payload.meta || {});
                        grid.classList.remove("d-none");
                    } else {
                        setMessage(payload && payload.message ? payload.message : "কোনো প্রোডাক্ট পাওয়া যায়নি।");
                        pagination.innerHTML = "";
                    }
                })
                .catch(function() {
                    hideLoader();
                    hideSkeleton();
                    setMessage("ডাটা লোড করতে সমস্যা হয়েছে। পরে আবার চেষ্টা করুন।", true);
                    pagination.innerHTML = "";
                });
        };

        if (titleEl) {
            titleEl.textContent = toTitle(slug || "Category");
        }

        pagination.addEventListener("click", function(e) {
            if (e.target.tagName === 'BUTTON' && e.target.classList.contains('page-link')) {
                var page = parseInt(e.target.dataset.page, 10);
                if (!Number.isNaN(page) && page !== currentPage && page > 0) {
                    currentPage = page;
                    fetchProducts(currentPage);
                }
            }
        });

        fetchProducts(currentPage);
    })();
</script>
@endpush
