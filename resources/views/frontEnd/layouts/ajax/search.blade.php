@if($products && count($products) > 0)
<div class="search_product_container">
    <ul class="search_product_list">
        @foreach($products as $item)
            @php
                $product = $item['product_info'];
                $detailUrl = url('product/external/' . ($product['slug'] ?? ''));
                $thumbnail = $product['thumbnail'] ?? '';
                $name = $product['name'] ?? 'Unknown Product';
                $price = $item['price'] ?? 0;
                $prevPrice = $item['previous_price'] ?? null;
            @endphp
            <li>
                <a href="{{ $detailUrl }}" class="search_item_link">
                    <div class="search_item_img">
                        <img src="{{ $thumbnail }}" alt="{{ $name }}">
                    </div>
                    <div class="search_item_info">
                        <p class="search_item_name">{{ \Illuminate\Support\Str::limit($name, 40) }}</p>
                        <div class="search_item_price_row">
                            <span class="search_item_price">৳{{ $price }}</span>
                            @if($prevPrice && $prevPrice > $price)
                                <del class="search_item_prev_price">৳{{ $prevPrice }}</del>
                            @endif
                        </div>
                    </div>
                </a>
            </li>
        @endforeach
    </ul>
</div>

<style>
    .search_product_container {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 99999;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 15px 45px rgba(0,0,0,0.2);
        overflow: hidden;
        border: 1px solid #ddd;
        max-height: 450px;
        overflow-y: auto;
    }
    .search_product_list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .search_product_list li {
        border-bottom: 1px solid #f5f5f5;
        transition: background 0.2s;
    }
    .search_product_list li:last-child {
        border-bottom: none;
    }
    .search_product_list li:hover {
        background: #fcfcfc;
    }
    .search_item_link {
        display: flex;
        align-items: center;
        padding: 12px 15px;
        text-decoration: none !important;
        color: inherit;
    }
    .search_item_img {
        width: 50px;
        height: 50px;
        flex-shrink: 0;
        margin-right: 15px;
        border-radius: 4px;
        overflow: hidden;
        border: 1px solid #f0f0f0;
    }
    .search_item_img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .search_item_info {
        flex-grow: 1;
    }
    .search_item_name {
        margin: 0 0 4px 0;
        font-size: 14px;
        font-weight: 600;
        color: #333;
        line-height: 1.3;
    }
    .search_item_price_row {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .search_item_price {
        font-size: 15px;
        font-weight: 700;
        color: #f44336;
    }
    .search_item_prev_price {
        font-size: 12px;
        color: #999;
    }
    
    /* Custom Scrollbar */
    .search_product_container::-webkit-scrollbar {
        width: 6px;
    }
    .search_product_container::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    .search_product_container::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 10px;
    }
    .search_product_container::-webkit-scrollbar-thumb:hover {
        background: #bbb;
    }
</style>
@else
<div class="no_results_found p-3 text-center text-muted">
    <p class="m-0">No products found matching your search.</p>
</div>
@endif
