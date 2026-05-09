<?php

namespace App\Http\Controllers\Frontend;

use DB;
use Cart;
use Toastr;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Productprice;
use Illuminate\Http\Request;
use App\Models\ShippingCharge;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;


class ShoppingController extends Controller
{

    public function addTocartGet($id, Request $request)
    {
        $qty = 1;
        $productInfo = DB::table('products')->where('id', $id)->first();
        $productImage = DB::table('productimages')->where('product_id', $id)->first();
        $cartinfo = Cart::instance('shopping')->add([
            'id' => $productInfo->id,
            'name' => $productInfo->name,
            'qty' => $qty,
            'price' => $productInfo->new_price,
            'options' => [
                'image' => $productImage->image,
                'old_price' => $productInfo->old_price,
                'slug' => $productInfo->slug,
                'purchase_price' => $productInfo->purchase_price,
                'sku' => $productInfo->sku ?? null,
            ]
        ]);

        // return redirect()->back();
        return response()->json($cartinfo);
    }
    
    
    public function cart_store(Request $request)
{
   

    $product = Product::findOrFail($request->id);

    $sizeIdRaw = $request->input('product_size_id', $request->input('product_size'));
    $sizeId = is_numeric($sizeIdRaw) ? (int) $sizeIdRaw : null;

    $sizeRow = null;
    $sizeName = null;
    if ($sizeId) {
        $sizeRow = DB::table('productsizes')
            ->leftJoin('sizes', 'productsizes.size_id', '=', 'sizes.id')
            ->where('productsizes.id', $sizeId)
            ->select('productsizes.*', 'sizes.sizeName')
            ->first();
        $sizeName = $sizeRow->sizeName ?? null;
    } elseif ($request->filled('product_size') && !is_numeric($request->product_size)) {
        $sizeName = $request->product_size;
    }

    $colorIdRaw = $request->input('product_color_id', $request->input('product_color'));
    $colorId = is_numeric($colorIdRaw) ? (int) $colorIdRaw : null;

    $colorName = null;
    if ($colorId) {
        $colorRow = DB::table('productcolors')
            ->leftJoin('colors', 'productcolors.color_id', '=', 'colors.id')
            ->where('productcolors.id', $colorId)
            ->select('productcolors.*', 'colors.colorName')
            ->first();
        $colorName = $colorRow->colorName ?? null;
    } elseif ($request->filled('product_color') && !is_numeric($request->product_color)) {
        $colorName = $request->product_color;
    }

    $finalPrice = $sizeRow?->new_price ?? $product->new_price;

    $cartData = [
        'id'   => $product->id,
        'name' => $request->extra_name ? $request->extra_name : $product->name,
        'price' => $request->extra_price ? $request->extra_price : $finalPrice,
        'qty'   => $request->qty ?? 1,
        'options' => [
            'slug' => $product->slug,
            'image' => $product->image->image ?? null,

            'old_price' => $sizeRow->old_price ?? $product->old_price,

            'product_size_id' => $sizeId,
            'product_size' => $sizeName ?? ($request->product_size ?? 'N/A'),  // display name

            'product_color_id' => $colorId,
            'product_color' => $colorName ?? $request->product_color,
            'image_color' => $request->image_color,
            'frame_color' => $request->frame_color,

            'extra_name'  => $request->extra_name,
            'extra_price' => $request->extra_price,
            'sku' => $product->sku ?? null,
        ],
    ];

    Cart::instance('shopping')->add($cartData);
    
    


    if ($request->has('order_now')) {
        Toastr::success('Product successfully added', 'Success!');
        return redirect()->route('customer.checkout');
    }

    Toastr::success('Product successfully added to cart', 'Success!');
    return redirect()->back();
}

    public function externalCartStore(Request $request)
    {
        $slug = trim((string) $request->input('slug', ''));
        $qty = max(1, (int) $request->input('qty', 1));

        if ($slug === '') {
            Toastr::error('Product not found', 'Error!');
            return redirect()->back();
        }

        $baseUrl = rtrim((string) config('services.api.base_url'), '/');
        $appUrl = (string) config('app.url');
        $domain = $this->normalizeUserDomain($appUrl);

        if ($baseUrl === '' || $domain === '') {
            Log::warning('External product fetch missing base url or domain.', [
                'base_url' => $baseUrl,
                'app_url' => $appUrl,
            ]);
            Toastr::error('Product not found', 'Error!');
            return redirect()->back();
        }

        $endpoint = "{$baseUrl}/products/slug/{$domain}/{$slug}";

        try {
            $response = Http::timeout(10)->get($endpoint);

            if (!$response->successful()) {
                Log::warning('External product fetch failed.', [
                    'status' => $response->status(),
                    'endpoint' => $endpoint,
                    'body' => $response->body(),
                ]);

                Toastr::error('Product not found', 'Error!');
                return redirect()->back();
            }

            $payload = $response->json();
            $product = $payload['data'] ?? null;
            if (!$product) {
                Toastr::error('Product not found', 'Error!');
                return redirect()->back();
            }

            $availableStock = (int) ($product['availableStock'] ?? 0);
            if ($availableStock <= 0) {
                Toastr::error('Out of stock', 'Error!');
                return redirect()->back();
            }

            $price = $product['price'] ?? $product['resalePrice'] ?? $product['wholesalePrice'] ?? 0;
            $externalId = $product['id'] ?? null;
            $cartId = $externalId ?: ('api-' . $slug);

            $sizeIdRaw = $request->input('product_size_id', $request->input('product_size'));
            $colorIdRaw = $request->input('product_color_id', $request->input('product_color'));
            $sizeId = is_numeric($sizeIdRaw) ? (int) $sizeIdRaw : null;
            $colorId = is_numeric($colorIdRaw) ? (int) $colorIdRaw : null;
            $sizeName = $request->input('product_size_name');
            $colorName = $request->input('product_color_name');

            Cart::instance('shopping')->add([
                'id' => $cartId,
                'name' => $product['productName'] ?? 'Product',
                'qty' => $qty,
                'price' => $price,
                'options' => [
                    'slug' => $product['slug'] ?? $slug,
                    'image' => $product['image'] ?? null,
                    'old_price' => null,
                    'source' => 'external_api',
                    'sku' => $product['sku'] ?? null,
                    'external_product_id' => $externalId,
                    'product_size_id' => $sizeId,
                    'product_size' => $sizeName ?? $request->input('product_size'),
                    'product_color_id' => $colorId,
                    'product_color' => $colorName ?? $request->input('product_color'),
                ],
            ]);

            if ($request->has('order_now')) {
                Toastr::success('Product successfully added', 'Success!');
                return redirect()->route('customer.checkout');
            }

            Toastr::success('Product successfully added to cart', 'Success!');
            return redirect()->back();
        } catch (\Throwable $e) {
            Log::error('External product fetch error.', [
                'message' => $e->getMessage(),
                'endpoint' => $endpoint,
            ]);

            Toastr::error('Product not found', 'Error!');
            return redirect()->back();
        }
    }

    private function normalizeUserDomain(string $appUrl): string
    {
        $host = parse_url($appUrl, PHP_URL_HOST);
        if (!$host) {
            $host = preg_replace('#^https?://#i', '', $appUrl);
            $host = preg_replace('#/.*$#', '', $host);
        }

        $host = strtolower((string) $host);
        $host = preg_replace('#^www\.#i', '', $host);

        return 'www.' . $host;
    }



    public function cart_remove(Request $request)
    {


        $remove = Cart::instance('shopping')->update($request->id, 0);
        $data = Cart::instance('shopping')->content();
        $foc = DB::table('foc')->first();



        if (Cart::instance('shopping')->count() == 0) {

            Session::forget('discount');
        }

        return view('frontEnd.layouts.ajax.cart', compact('data', 'foc'));
    }
    public function cart_increment(Request $request)
    {

        $foc = DB::table('foc')->first();
        $item = Cart::instance('shopping')->get($request->id);
        $qty = $item->qty + 1;
        $increment = Cart::instance('shopping')->update($request->id, $qty);
        $data = Cart::instance('shopping')->content();
        return view('frontEnd.layouts.ajax.cart', compact('data', 'foc'));
    }
    public function cart_decrement(Request $request)
    {
        $foc = DB::table('foc')->first();
        $item = Cart::instance('shopping')->get($request->id);
        $qty = $item->qty - 1;
        $decrement = Cart::instance('shopping')->update($request->id, $qty);
        $data = Cart::instance('shopping')->content();
        return view('frontEnd.layouts.ajax.cart', compact('data', 'foc'));
    }
    public function cart_count(Request $request)
    {
        $data = Cart::instance('shopping')->count();
        return view('frontEnd.layouts.ajax.cart_count', compact('data'));
    }
    public function mobilecart_qty(Request $request)
    {
        $data = Cart::instance('shopping')->count();
        return view('frontEnd.layouts.ajax.mobilecart_qty', compact('data'));
    }


    public function applyCoupon(Request $request)
    {
        $code = $request->coupon_code;

        $coupon = Coupon::where('code', $code)
            ->where('status', true)
            ->where('expire_date', '>=', date('Y-m-d'))
            ->first();

        if ($coupon) {
            $customerId = Auth::guard('customer')->id();

            if (!$customerId) {
                return response()->json([
                    'error' => 'You need to log in to apply a coupon.',
                ], 403);
            }

            // Check if the coupon has already been applied in this session
            // if (session()->has('applied_coupon') && session('applied_coupon') === $code) {
            //     return response()->json([
            //         'error' => 'Coupon has already been applied.',
            //     ], 400);
            // }

            if ($coupon->available_limit > 0) {
                $userUsageCount = DB::table('coupon_users')
                    ->where('customer_id', $customerId)
                    ->where('coupon_id', $coupon->id)
                    ->count();

                if ($userUsageCount < $coupon->limit_per_user) {
                    $discountPercentage = $coupon->discount;
                    $subtotal = (float) str_replace(',', '', Cart::instance('shopping')->subtotal());

                    $discount = $coupon->discount_type == 'percent'
                        ? ($subtotal * $discountPercentage) / 100
                        : $discountPercentage;

                    // $shipping = Session::get('shipping') ? Session::get('shipping') : 0;

                    $newSubtotal =  $subtotal;

                    Session::put('discount', $discount);

                    // Save coupon usage
                    DB::table('coupon_users')->insert([
                        'customer_id' => $customerId,
                        'coupon_id' => $coupon->id,
                        'created_at' => now(),
                    ]);

                    $coupon->decrement('available_limit');

                    // Mark this coupon as applied in the session
                    session()->put('applied_coupon', $code);

                    return response()->json([
                        'success'     => true,
                        'message'     => 'Coupon applied successfully.',
                        'discount'    => $discount,
                        'newSubtotal' => $newSubtotal,
                    ]);
                } else {
                    return response()->json([
                        'error' => 'You have reached your coupon usage limit.',
                    ], 400);
                }
            } else {
                return response()->json([
                    'error' => 'Coupon usage limit has been reached.',
                ], 400);
            }
        }

        return response()->json([
            'error' => 'Invalid coupon code.',
        ], 404);
    }
}
