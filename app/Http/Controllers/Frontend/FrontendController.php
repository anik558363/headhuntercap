<?php

namespace App\Http\Controllers\Frontend;

use DB;
use Auth;
use Cart;
use Session;
use App\Models\Brand;
use App\Models\Email;
use App\Models\Order;
use App\Models\Banner;
use App\Models\Review;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\Customer;
use App\Models\District;
use App\Models\CreatePage;
use App\Models\FrameColor;
use App\Models\Productsize;
use App\Models\Subcategory;
use App\Models\OrderDetails;
use App\Models\Productcolor;
use App\Models\Productimage;
use Illuminate\Http\Request;
use App\Models\Childcategory;
use App\Models\ShippingCharge;
use App\Models\IncompleteOrder;
use App\Services\InventoryService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Pagination\Paginator;
use shurjopayv2\ShurjopayLaravelPackage8\Http\Controllers\ShurjopayController;


class FrontendController extends Controller
{
    public function __construct(private InventoryService $inventoryService)
    {
    }

    private function availabilityMapFor(...$sources): array
    {
        $products = collect($sources)->flatMap(function ($source) {
            if ($source instanceof LengthAwarePaginator || $source instanceof Paginator) {
                return $source->getCollection();
            }

            return collect($source ?? []);
        });

        return $this->inventoryService->fetchAvailabilityMap(
            $products->pluck('sku')->filter()->unique()->values()->all()
        );
    }

    public function index()
    {
        // return "Welcome to Kenakatar.com";
        $frontcategory = Category::where(['status' => 1])
            ->select('id', 'name', 'image', 'slug', 'status')
            ->get();

        $sliders = Banner::where(['status' => 1, 'category_id' => 1])
            ->select('id', 'image', 'image_two', 'btn_one', 'title', 'sub_title', 'description', 'link')
            ->get();

        $sliderbottomads = Banner::where(['status' => 1, 'category_id' => 5])
            ->select('id', 'image', 'link')
            ->limit(3)
            ->get();

        $footertopads = Banner::where(['status' => 1, 'category_id' => 6])
            ->select('id', 'image', 'link')
            ->limit(2)
            ->get();

        // $hotdeal_top = Product::where(['status' => 1, 'topsale' => 1])
        //     ->orderBy('id', 'DESC')
        //     ->select('id', 'name', 'slug', 'new_price', 'old_price', 'is_size_price', 'category_id', 'sku', 'product_type')
        //     ->with('prosizes', 'procolors', 'image')

        //     ->paginate(8);

        // $all_products = Product::where(['status' => 1])
        //     ->orderBy('id', 'DESC')
        //     ->select('id', 'name', 'slug', 'new_price', 'old_price', 'is_size_price', 'category_id', 'sku', 'product_type')
        //     ->with('prosizes', 'procolors', 'image') // Assuming 'image' is a relation
        //     ->paginate(8); // Enable pagination


        // return $hotdeal_top;

        // $hotdeal_bottom = Product::where(['status' => 1, 'topsale' => 1])
        //     ->select('id', 'name', 'slug', 'new_price', 'old_price', 'is_size_price', 'category_id', 'sku', 'product_type')
        //     ->skip(12)
        //     ->limit(12)
        //     ->get();

        $homeproducts = Category::where(['front_view' => 1, 'status' => 1])
            ->orderBy('id', 'ASC')
            ->with([
                'products' => function ($query) {
                    $query->where('status', 1)
                        ->orderBy('id', 'DESC') // latest first
                        ->select('id', 'name', 'slug', 'new_price', 'old_price', 'is_size_price', 'category_id', 'sku', 'product_type');
                },
                'products.image',
                'products.prosize',
                'products.procolor'
            ])
            ->get();

        // $latests = Product::where(['status' => 1])
        //     ->orderBy('id', 'DESC')
        //     ->select('id', 'name', 'slug', 'new_price', 'old_price', 'is_size_price', 'sku')
        //     ->with('prosizes', 'procolors')
        //     ->limit(8)
        //     ->get();

        $availabilityMap = $this->availabilityMapFor(
            $homeproducts->pluck('products')->flatten()
        );

        // Always attach fresh availability; when paginator, setCollection keeps pagination metadata intact
        // $hotdeal_top = $this->inventoryService->attachAvailability($hotdeal_top, $availabilityMap);
        // $all_products = $this->inventoryService->attachAvailability($all_products, $availabilityMap);
        // $hotdeal_bottom = $this->inventoryService->attachAvailability($hotdeal_bottom, $availabilityMap);
        // $latests = $this->inventoryService->attachAvailability($latests, $availabilityMap);

        $homeproducts = $homeproducts->map(function ($category) use ($availabilityMap) {
            $category->setRelation('products', $this->inventoryService->attachAvailability($category->products, $availabilityMap));
            return $category;
        });




        return view('frontEnd.layouts.pages.index', compact('sliders', 'frontcategory', 'homeproducts', 'sliderbottomads', 'footertopads'));
    }

    public function homeCategoryProducts(Request $request)
    {
        $catPage = max(1, (int) $request->query('cat_page', 1));
        $catLimit = max(1, (int) $request->query('cat_limit', 12));
        $prodPage = max(1, (int) $request->query('prod_page', 1));
        $prodLimit = max(1, (int) $request->query('prod_limit', 12));

        $userDomain = $this->normalizeUserDomain(config('app.url', ''));
        $cacheKey = "home_category_products:{$userDomain}:{$catPage}:{$catLimit}:{$prodPage}:{$prodLimit}";

        if (Cache::has($cacheKey)) {
            return response()->json(Cache::get($cacheKey));
        }

        $endpoint = config('services.api.base_url') . "/category-products/{$userDomain}";
        // dd($endpoint);
        $params = [
            'cat_page' => $catPage,
            'cat_limit' => $catLimit,
            'prod_page' => $prodPage,
            'prod_limit' => $prodLimit,
        ];

        try {
            $response = Http::timeout(10)->get($endpoint, $params);
            

            if ($response->successful()) {
                $payload = $response->json();
                Cache::put($cacheKey, $payload, now()->addMinutes(3));
                return response()->json($payload);
            }

            Log::warning('Home category products API request failed.', [
                'status' => $response->status(),
                'endpoint' => $endpoint,
                'params' => $params,
                'body' => $response->body(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Home category products API request error.', [
                'message' => $e->getMessage(),
                'endpoint' => $endpoint,
                'params' => $params,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Products are unavailable right now.',
            'data' => [],
        ]);
    }

    private function normalizeUserDomain(string $appUrl): string
    {
        $host = parse_url($appUrl, PHP_URL_HOST);
        if (!$host) {
            $host = preg_replace('#^https?://#i', '', $appUrl);
            $host = preg_replace('#/.*$#', '', $host);
        }

        $host = strtolower($host);
        $host = preg_replace('#^www\.#i', '', $host);

        return 'www.' . $host;
    }

    public function hotdeals()
    {

        $products = Product::where(['status' => 1, 'topsale' => 1])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'is_size_price', 'category_id', 'sale_title', 'free_delivery', 'sku', 'product_type')
            ->paginate(12);

        $availabilityMap = $this->availabilityMapFor($products);
        $products = $this->inventoryService->attachAvailability($products, $availabilityMap);
        return view('frontEnd.layouts.pages.hotdeals', compact('products'));
    }


    public function latests()
    {

        $products = Product::where(['status' => 1])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'is_size_price', 'category_id', 'sale_title', 'free_delivery', 'sku', 'product_type')
            ->paginate(12);
            
          $availabilityMap = $this->availabilityMapFor(
           $products
        );
        
         $products = $this->inventoryService->attachAvailability( $products, $availabilityMap);
        
        
        return view('frontEnd.layouts.pages.latests', compact('products'));
    }

    public function category($slug, Request $request)
    {
        $category = Category::where(['slug' => $slug, 'status' => 1])->first();
        $products = Product::where(['status' => 1, 'category_id' => $category->id])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'is_size_price', 'category_id', 'sale_title', 'free_delivery', 'sku', 'product_type');
           
        $subcategories = Subcategory::where('category_id', $category->id)->get();

        // return $request->sort;
        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }

        $min_price = $products->min('new_price');
        $max_price = $products->max('new_price');
        if ($request->min_price && $request->max_price) {
            $products = $products->where('new_price', '>=', $request->min_price);
            $products = $products->where('new_price', '<=', $request->max_price);
        }

        $selectedSubcategories = $request->input('subcategory', []);
        $products = $products->when($selectedSubcategories, function ($query) use ($selectedSubcategories) {
            return $query->whereHas('subcategory', function ($subQuery) use ($selectedSubcategories) {
                $subQuery->whereIn('id', $selectedSubcategories);
            });
        });

        $products = $products->paginate(12);
        $availabilityMap = $this->availabilityMapFor($products);
        $products = $this->inventoryService->attachAvailability($products, $availabilityMap);
        
        
        return view('frontEnd.layouts.pages.category', compact('category', 'products', 'subcategories', 'min_price', 'max_price'));
    }

    public function latest($slug, Request $request)
    {
        $category = Category::where(['slug' => $slug, 'status' => 1])->first();
        $products = Product::where(['status' => 1, 'category_id' => $category->id])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'is_size_price', 'category_id', 'sale_title', 'free_delivery', 'sku', 'product_type');
        $subcategories = Subcategory::where('category_id', $category->id)->get();

        // return $request->sort;
        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }

        $min_price = $products->min('new_price');
        $max_price = $products->max('new_price');
        if ($request->min_price && $request->max_price) {
            $products = $products->where('new_price', '>=', $request->min_price);
            $products = $products->where('new_price', '<=', $request->max_price);
        }

        $selectedSubcategories = $request->input('subcategory', []);
        $products = $products->when($selectedSubcategories, function ($query) use ($selectedSubcategories) {
            return $query->whereHas('subcategory', function ($subQuery) use ($selectedSubcategories) {
                $subQuery->whereIn('id', $selectedSubcategories);
            });
        });

        $products = $products->paginate(12);
        $products = $this->inventoryService->attachAvailability($products);
        return view('frontEnd.layouts.pages.category', compact('category', 'products', 'subcategories', 'min_price', 'max_price'));
    }

    public function subcategory($slug, Request $request)
    {
        $subcategory = Subcategory::where(['slug' => $slug, 'status' => 1])->first();
        $products = Product::where(['status' => 1, 'subcategory_id' => $subcategory->id])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'is_size_price', 'category_id', 'subcategory_id', 'sale_title', 'free_delivery', 'sku', 'product_type');
        $childcategories = Childcategory::where('subcategory_id', $subcategory->id)->get();

        // return $request->sort;
        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }

        $min_price = $products->min('new_price');
        $max_price = $products->max('new_price');
        if ($request->min_price && $request->max_price) {
            $products = $products->where('new_price', '>=', $request->min_price);
            $products = $products->where('new_price', '<=', $request->max_price);
        }

        $selectedChildcategories = $request->input('childcategory', []);
        $products = $products->when($selectedChildcategories, function ($query) use ($selectedChildcategories) {
            return $query->whereHas('childcategory', function ($subQuery) use ($selectedChildcategories) {
                $subQuery->whereIn('id', $selectedChildcategories);
            });
        });

        $products = $products->paginate(12);
        $impproducts = Product::where(['status' => 1, 'topsale' => 1])
            ->with('image')
            ->limit(6)
            ->select('id', 'name', 'slug', 'sku')
            ->get();

        $availabilityMap = $this->availabilityMapFor($products, $impproducts);
        $products = $this->inventoryService->attachAvailability($products, $availabilityMap);
        $impproducts = $this->inventoryService->attachAvailability($impproducts, $availabilityMap);

        return view('frontEnd.layouts.pages.subcategory', compact('subcategory', 'products', 'impproducts', 'childcategories', 'max_price', 'min_price'));
    }

    public function products($slug, Request $request)
    {
        

        $childcategory = Childcategory::where(['slug' => $slug, 'status' => 1])->first();
        
  if ($childcategory === null) {
      

    $products = Product::where('status', 1)
        ->select('id', 'name', 'slug', 'new_price', 'old_price', 'is_size_price', 'category_id', 'sale_title', 'free_delivery', 'sku', 'product_type')
        ->paginate(30);

    $availabilityMap = $this->availabilityMapFor($products);
    $products = $this->inventoryService->attachAvailability($products, $availabilityMap);

    return view('frontEnd.layouts.pages.latests', compact('products'));
}

       
        
        $childcategories = Childcategory::where('subcategory_id', $childcategory->subcategory_id)->get();
        $products = Product::where(['status' => 1, 'childcategory_id' => $childcategory->id])->with('category')
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'is_size_price', 'category_id', 'subcategory_id', 'childcategory_id', 'sale_title', 'free_delivery', 'sku', 'product_type');


        // return $request->sort;
        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }

        $min_price = $products->min('new_price');
        $max_price = $products->max('new_price');
        if ($request->min_price && $request->max_price) {
            $products = $products->where('new_price', '>=', $request->min_price);
            $products = $products->where('new_price', '<=', $request->max_price);
        }

        $products = $products->paginate(12);
        $impproducts = Product::where(['status' => 1, 'topsale' => 1])
            ->with('image')
            ->limit(6)
            ->select('id', 'name', 'slug', 'sku')
            ->get();

        $availabilityMap = $this->availabilityMapFor($products, $impproducts);
        $products = $this->inventoryService->attachAvailability($products, $availabilityMap);
        $impproducts = $this->inventoryService->attachAvailability($impproducts, $availabilityMap);

        return view('frontEnd.layouts.pages.childcategory', compact('childcategory', 'products', 'impproducts', 'min_price', 'max_price', 'childcategories'));
    }


    public function details($slug)
    {
        $details = Product::where(['slug' => $slug, 'status' => 1])
            ->with('image', 'images', 'category', 'subcategory', 'childcategory')
            ->firstOrFail();
        $details = $this->inventoryService->attachFullInventory($details);

        $products = Product::where(['category_id' => $details->category_id, 'status' => 1])
            ->with('image')
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'is_size_price', 'category_id', 'sale_title', 'free_delivery', 'sku', 'product_type')
            ->get();
        $shippingcharge = ShippingCharge::where('status', 1)->get();




        // $reviews = Review::where('product_id', $details->id)->get();
        $reviews = Review::where([
            'status' => 'active',
            'product_id' => $details->id
        ])
            ->latest()
            ->take(3)
            ->get();


        $category_name = Category::findOrFail($details->category_id);




        $productcolors = Productcolor::where('product_id', $details->id)
            ->with('color')
            ->get();





        $productsizes = Productsize::where('product_id', $details->id)
            ->with('size')
            ->get();


        // Return Policy
        $return_policy = CreatePage::where(['slug' => 'how-to-order'])->first();


        // delivery Policy
        $delivery_rules = CreatePage::where(['slug' => 'delivery-rules'])->first();

        // Frame Color Policy

        // $ids = json_decode($details->proframe);

        // $frames = FrameColor::whereIn('id', $ids)->get();

        $ids = json_decode($details->proframe, true); // decode as associative array

        if (is_array($ids) && !empty($ids)) {
            $frames = FrameColor::whereIn('id', $ids)->get();
        } else {
            $frames = collect(); // return empty collection or handle accordingly

        }

        $image_colors = Productimage::where('product_id', $details->id)->get();

        $brand = Brand::where('id', $details->brand_id)->first();

        $homeproducts = Category::where(['front_view' => 1, 'status' => 1])
            ->orderBy('id', 'DESC')
            ->with([
                'products' => function ($query) {
                    $query->where('status', 1)
                        ->select('id', 'name', 'slug', 'new_price', 'old_price', 'is_size_price', 'sale_title', 'free_delivery', 'category_id', 'subcategory_id', 'childcategory_id', 'sku', 'product_type');
                },
                'products.image',
                'products.prosize',
                'products.procolor',
                'products.reviews'
            ])
            ->get()
            ->take(-3)               // ✅ Last 3 categories (Laravel collection method)
            ->shuffle()              // ✅ Randomize those 3
            ->map(function ($query) {
                $query->setRelation('products', $query->products->take(12)); // max 12 products
                return $query;
            });
        $availabilityMap = $this->availabilityMapFor($products, $homeproducts->pluck('products')->flatten());
        $products = $this->inventoryService->attachAvailability($products, $availabilityMap);
        $homeproducts = $homeproducts->map(function ($category) use ($availabilityMap) {
            $category->setRelation('products', $this->inventoryService->attachAvailability($category->products, $availabilityMap));
            return $category;
        });
        $details = $this->inventoryService->attachFullInventory($details);

        return view('frontEnd.layouts.pages.details', compact('homeproducts', 'details', 'frames', 'image_colors', 'products', 'shippingcharge', 'productcolors', 'productsizes', 'reviews', 'return_policy', 'delivery_rules', 'category_name', 'brand'));
    }

    public function externalProductDetails(string $slug)
    {
        $shippingcharge = ShippingCharge::where('status', 1)->get();

        return view('frontEnd.layouts.pages.external-details', [
            'slug' => $slug,
            'shippingcharge' => $shippingcharge,
        ]);
    }

    public function externalCategoryProductsPage(string $slug)
    {
        return view('frontEnd.layouts.pages.external-product-by-category', [
            'slug' => $slug,
        ]);
    }

    public function externalProductData(string $slug)
    {
        $userDomain = $this->normalizeUserDomain(config('app.url', ''));
        $cacheKey = "external_product:{$userDomain}:{$slug}";

        if (Cache::has($cacheKey)) {
            return response()->json(Cache::get($cacheKey));
        }

        $endpoint = config('services.api.base_url') . "/products/slug/{$userDomain}/{$slug}";

        try {
            $response = Http::timeout(10)->get($endpoint);
            if ($response->successful()) {
                $data = $response->json();
                // Cache for 60 minutes
                Cache::put($cacheKey, $data, now()->addMinutes(60));
                return response()->json($data);
            }

            Log::warning('External product data fetch failed.', [
                'status' => $response->status(),
                'endpoint' => $endpoint,
                'body' => $response->body(),
            ]);
        } catch (\Throwable $e) {
            Log::error('External product data fetch error.', [
                'message' => $e->getMessage(),
                'endpoint' => $endpoint,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Products are unavailable right now.',
            'data' => null,
        ]);
    }

    public function externalCategoryProductsData(Request $request, string $slug)
    {
        $limit = $request->input('limit', 20);
        $page = $request->input('page', 1);
        $domain = $this->normalizeUserDomain(config('app.url', ''));

        $cacheKey = "external_category_products:{$domain}:{$slug}:page_{$page}:limit_{$limit}";

        return Cache::remember($cacheKey, 60, function () use ($limit, $page, $domain, $slug) {
            $endpoint = config('services.api.base_url') . "/products/category/{$domain}/{$slug}";
            $params = [
                'page' => $page,
                'limit' => $limit,
            ];

            try {
                $response = Http::timeout(10)->get($endpoint, $params);
                if ($response->successful()) {
                    return $response->json();
                }

                Log::warning('External category products API request failed.', [
                    'status' => $response->status(),
                    'endpoint' => $endpoint,
                    'params' => $params,
                ]);
            } catch (\Throwable $e) {
                Log::error('External category products API request error.', [
                    'message' => $e->getMessage(),
                    'endpoint' => $endpoint,
                ]);
            }

            return [
                'success' => false,
                'message' => 'Products are unavailable.',
                'data' => [],
                'meta' => [
                    'total' => 0,
                    'page' => (int) $page,
                    'limit' => (int) $limit,
                    'last_page' => 1,
                ],
            ];
        });
    }

    public function hotDealsData(Request $request)
    {
        $limit = $request->input('limit', 12);
        $page = $request->input('page', 1);
        $domain = $this->normalizeUserDomain(config('app.url', ''));

        $cacheKey = "hot_deal_{$domain}_page_{$page}_limit_{$limit}";

        return Cache::remember($cacheKey, 60, function () use ($limit, $page, $domain) {
            
            $endpoint = config('services.api.base_url') . "/products/hot-deal/{$domain}";
            $params = [
                'page' => $page,
                'limit' => $limit
            ];

            try {
                $response = Http::timeout(10)->get($endpoint, $params);

                if ($response->successful()) {
                    return $response->json();
                }

                Log::warning('Hot Deal API request failed.', [
                    'status' => $response->status(),
                    'endpoint' => $endpoint,
                    'params' => $params,
                ]);
            } catch (\Throwable $e) {
                Log::error('Hot Deal API request error.', [
                    'message' => $e->getMessage(),
                    'endpoint' => $endpoint,
                ]);
            }

            return [
                'success' => false,
                'message' => 'Hot Deals are unavailable.',
                'data' => []
            ];
        });
    }

    public function topSellData(Request $request)
    {
        $limit = $request->input('limit', 12);
        $page = $request->input('page', 1);
        $domain = $this->normalizeUserDomain(config('app.url', ''));

        $cacheKey = "top_sell_{$domain}_page_{$page}_limit_{$limit}";

        return Cache::remember($cacheKey, 60, function () use ($limit, $page, $domain) {
            
            $endpoint = config('services.api.base_url') . "/products/top-sell/{$domain}";
            $params = [
                'page' => $page,
                'limit' => $limit
            ];

            try {
                $response = Http::timeout(10)->get($endpoint, $params);

                if ($response->successful()) {
                    return $response->json();
                }

                Log::warning('Top Sell API request failed.', [
                    'status' => $response->status(),
                    'endpoint' => $endpoint,
                    'params' => $params,
                ]);
            } catch (\Throwable $e) {
                Log::error('Top Sell API request error.', [
                    'message' => $e->getMessage(),
                    'endpoint' => $endpoint,
                ]);
            }

            return [
                'success' => false,
                'message' => 'Top Sells are unavailable.',
                'data' => []
            ];
        });
    }

    public function menuCategoriesData(Request $request)
    {
        $limit = $request->input('limit', 40);
        $page = $request->input('page', 1);
        $domain = $this->normalizeUserDomain(config('app.url', ''));

        $cacheKey = "menu_categories_{$domain}_page_{$page}_limit_{$limit}";

        return Cache::remember($cacheKey, 60, function () use ($limit, $page, $domain) {
            $endpoint = config('services.api.base_url') . "/categories/menu/{$domain}";
            $params = [
                'page' => $page,
                'limit' => $limit
            ];

            try {
                $response = Http::timeout(10)->get($endpoint, $params);
                if ($response->successful()) {
                    return $response->json();
                }
            } catch (\Throwable $e) {
                Log::error('Menu Categories API request error.', ['message' => $e->getMessage(), 'endpoint' => $endpoint]);
            }

            return ['success' => false, 'message' => 'Categories are unavailable.', 'data' => []];
        });
    }

    public function featuredCategoriesData(Request $request)
    {
        $limit = $request->input('limit', 20);
        $page = $request->input('page', 1);
        $domain = $this->normalizeUserDomain(config('app.url', ''));

        $cacheKey = "featured_categories_{$domain}_page_{$page}_limit_{$limit}";

        return Cache::remember($cacheKey, 60, function () use ($limit, $page, $domain) {
            $endpoint = config('services.api.base_url') . "/categories/feature/{$domain}";
            $params = [
                'page' => $page,
                'limit' => $limit
            ];

            try {
                $response = Http::timeout(10)->get($endpoint, $params);
                if ($response->successful()) {
                    return $response->json();
                }
            } catch (\Throwable $e) {
                Log::error('Featured Categories API request error.', ['message' => $e->getMessage(), 'endpoint' => $endpoint]);
            }

            return ['success' => false, 'message' => 'Featured categories are unavailable.', 'data' => []];
        });
    }

    public function quickview(Request $request)
    {
        $data['data'] = Product::where(['id' => $request->id, 'status' => 1])->with('images')->withCount('reviews')->first();
        $data['data'] = $this->inventoryService->attachFullInventory($data['data']);
        $data = view('frontEnd.layouts.ajax.quickview', $data)->render();
        if ($data != '') {
            echo $data;
        }
    }
    public function livesearch(Request $request)
    {
        $keyword = $request->input('keyword');
        if (!$keyword) {
            return '';
        }

        $domain = $this->normalizeUserDomain(config('app.url', ''));
        $endpoint = config('services.api.base_url') . "/products/get-product/{$domain}";
        
        $params = [
            'search' => $keyword,
            'page' => 1,
            'limit' => 20
        ];

        try {
            $response = Http::timeout(10)->get($endpoint, $params);
            if ($response->successful()) {
                $payload = $response->json();
                $products = $payload['success'] ? $payload['data'] : [];
                return view('frontEnd.layouts.ajax.search', compact('products'));
            }
        } catch (\Throwable $e) {
            Log::error('Live search API request error.', [
                'message' => $e->getMessage(),
                'endpoint' => $endpoint,
                'keyword' => $keyword
            ]);
        }

        return '';
    }
    public function search(Request $request)
    {
        $keyword = $request->input('keyword');
        $page = (int) $request->input('page', 1);
        $limit = 24; 
        
        $domain = $this->normalizeUserDomain(config('app.url', ''));
        $endpoint = config('services.api.base_url') . "/products/get-product/{$domain}";
        
        $params = [
            'search' => $keyword,
            'page' => $page,
            'limit' => $limit
        ];

        $products = [];
        $total = 0;

        try {
            $response = Http::timeout(10)->get($endpoint, $params);
            if ($response->successful()) {
                $payload = $response->json();
                if ($payload['success']) {
                    $products = $payload['data'];
                    $total = $payload['meta']['total'] ?? 0;
                }
            }
        } catch (\Throwable $e) {
            Log::error('Search API request error.', [
                'message' => $e->getMessage(),
                'endpoint' => $endpoint,
                'keyword' => $keyword
            ]);
        }

        $paginatedProducts = new \Illuminate\Pagination\LengthAwarePaginator(
            $products,
            $total,
            $limit,
            $page,
            ['path' => route('search'), 'query' => $request->query()]
        );

        return view('frontEnd.layouts.pages.search', [
            'products' => $paginatedProducts,
            'keyword' => $keyword
        ]);
    }

    // public function shipping_charge(Request $request)
    // {
    //     // $foc = DB::table('foc')->first();

    //     $shipping = ShippingCharge::where(['id' => $request->id])->first();
    //     Session::put('shipping', $shipping->amount);
    //     return view('frontEnd.layouts.ajax.cart');
    // }

public function shipping_charge(Request $request)
{
    $shipping = ShippingCharge::where(['id' => $request->id])->first();

    Session::put('shipping', (int)$shipping->amount);
    Session::put('shipping_area_id', (int)$shipping->id);

    return view('frontEnd.layouts.ajax.cart');
}



    public function contact(Request $request)
    {
        return view('frontEnd.layouts.pages.contact');
    }

    public function about(Request $request)
    {
        $about = CreatePage::where(['slug' => 'about'])->first();
        return view('frontEnd.layouts.pages.about', compact('about'));
    }

    public function page($slug)
    {
        $page = CreatePage::where('slug', $slug)->firstOrFail();
        return view('frontEnd.layouts.pages.page', compact('page'));
    }
    public function districts(Request $request)
    {
        $areas = District::where(['district' => $request->id])->pluck('area_name', 'id');
        return response()->json($areas);
    }
    public function campaign($slug)
    {
        $campaign_data = Campaign::where('slug', $slug)->with('images')->first();
        $product = Product::where('id', $campaign_data->product_id)
            ->where('status', 1)
            ->with('image')
            ->first();
        $product = $this->inventoryService->attachFullInventory($product);
        Cart::instance('shopping')->destroy();
        $cart_count = Cart::instance('shopping')->count();
        if ($cart_count == 0) {
            Cart::instance('shopping')->add([
                'id' => $product->id,
                'name' => $product->name,
                'qty' => 1,
                'price' => $product->new_price,
                'options' => [
                    'slug' => $product->slug,
                    'image' => $product->image->image,
                    'old_price' => $product->old_price,
                    'purchase_price' => $product->purchase_price,
                ],
            ]);
        }
        $shippingcharge = ShippingCharge::where('status', 1)->get();
        $select_charge = ShippingCharge::where('status', 1)->first();
        Session::put('shipping', $select_charge->amount);
        return view('frontEnd.layouts.pages.campaign.campaign', compact('campaign_data', 'product', 'shippingcharge'));
    }

    public function payment_success(Request $request)
    {
        $order_id = $request->order_id;
        $shurjopay_service = new ShurjopayController();
        $json = $shurjopay_service->verify($order_id);
        $data = json_decode($json);

        if ($data[0]->sp_code != 1000) {
            Toastr::error('Your payment failed, try again', 'Oops!');
            if ($data[0]->value1 == 'customer_payment') {
                return redirect()->route('home');
            } else {
                return redirect()->route('home');
            }
        }

        if ($data[0]->value1 == 'customer_payment') {

            $customer = Customer::find(Auth::guard('customer')->user()->id);

            // order data save
            $order = new Order();
            $order->invoice_id = $data[0]->id;
            $order->amount = $data[0]->amount;
            $order->customer_id = Auth::guard('customer')->user()->id;
            $order->order_status = $data[0]->bank_status;
            $order->save();

            // payment data save
            $payment = new Payment();
            $payment->order_id = $order->id;
            $payment->customer_id = Auth::guard('customer')->user()->id;
            $payment->payment_method = 'shurjopay';
            $payment->amount = $order->amount;
            $payment->trx_id = $data[0]->bank_trx_id;
            $payment->sender_number = $data[0]->phone_no;
            $payment->payment_status = 'paid';
            $payment->save();
            // order details data save
            foreach (Cart::instance('shopping')->content() as $cart) {
                $order_details = new OrderDetails();
                $order_details->order_id = $order->id;
                $order_details->product_id = $cart->id;
                $order_details->product_name = $cart->name;
                $order_details->purchase_price = $cart->options->purchase_price;
                $order_details->sale_price = $cart->price;
                $order_details->qty = $cart->qty;
                $order_details->product_size_id = $cart->options->product_size_id ?? null;
                $order_details->product_color_id = $cart->options->product_color_id ?? null;
                $order_details->product_size = $cart->options->product_size ?? null;
                $order_details->product_color = $cart->options->product_color ?? null;
                $order_details->product_sku = $cart->options->sku ?? null;
                $order_details->save();
            }

            Cart::instance('shopping')->destroy();
            Toastr::error('Thanks, Your payment send successfully', 'Success!');
            return redirect()->route('home');
        }

        Toastr::error('Something wrong, please try agian', 'Error!');
        return redirect()->route('home');
    }
    public function payment_cancel(Request $request)
    {
        $order_id = $request->order_id;
        $shurjopay_service = new ShurjopayController();
        $json = $shurjopay_service->verify($order_id);
        $data = json_decode($json);

        Toastr::error('Your payment cancelled', 'Cancelled!');
        if ($data[0]->sp_code != 1000) {
            if ($data[0]->value1 == 'customer_payment') {
                return redirect()->route('home');
            } else {
                return redirect()->route('home');
            }
        }
    }

    public function offers()
    {
        return view('frontEnd.layouts.pages.offers');
    }

    // public function email_store(Request $request)
    // {


    //     $request->validate([
    //         'email' => 'required|email|unique:emails,email',
    //     ]);

    //     Email::create([
    //         'email' => $request->email,
    //     ]);

    //     Toastr::success('Success', 'Join our email list');
    //     return redirect()->back()->with('success', 'Email saved successfully!');
    // }


    public function email_store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:emails,email',
        ]);

        if ($validator->fails()) {
            Toastr::error($validator->errors()->first('email'), 'Validation Error');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Email::create([
            'email' => $request->email,
        ]);

        Toastr::success('Subscribed successfully!', 'Success');
        return redirect()->back();
    }


    // public function getProductDetails($id)
    // {


    //     $product = Product::find($id);


    //     $productcolors = Productcolor::where('product_id', $product->id)
    //         ->with('color')
    //         ->get();


    //     $image_colors = Productimage::where('product_id', $product->id)->first();

    //     $productsizes = DB::table('productsizes')
    //         ->join('sizes', 'productsizes.size_id', '=', 'sizes.id')
    //         ->where('productsizes.product_id', $product->id)
    //         ->select('productsizes.*', 'sizes.sizeName')
    //         ->get();

    //     if (!$product) {
    //         return response()->json(['status' => 'error', 'message' => 'Product not found'], 404);
    //     }

    //     return response()->json([
    //         'status' => 'success',
    //         'product' => $product,
    //         'productcolors' => $productcolors,
    //         'productsizes' => $productsizes,
    //          'image_colors' => $image_colors
    //     ]);
    // }


    public function getProductDetails($id)
    {
        $product = Product::find($id);

        // dd($product);

        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Product not found'
            ], 404);
        }

        // ধরো variants কলামে তোমার JSON string আছে
        $variants = json_decode($product->variants, true);
        $product = $this->inventoryService->attachFullInventory($product);

        return response()->json([
            'status' => 'success',
            'product' => $product,
            'variants' => $variants,
        ]);
    }



 public function orderDraft(Request $request)
{
    $cartData = Cart::instance('shopping')->content()->map(function ($item) {
        return [
            'id'       => $item->id,
            'name'     => $item->name,
            'qty'      => $item->qty,
            'price'    => $item->price,
            'subtotal' => $item->subtotal(),
            'image'    => $item->options->image ?? $item->image ?? null,
            'product_size_id' => $item->options->product_size_id ?? null,
            'product_color_id' => $item->options->product_color_id ?? null,
            'product_size' => $item->options->product_size ?? null,
            'product_color' => $item->options->product_color ?? null,
            'image_color' => $item->options->image_color ?? null,
            'photos' => $item->options->photos ?? null,
        ];
    })->toArray();

    IncompleteOrder::updateOrCreate(
        [
            'phone' => $request->phone,
            'ip_address' => $request->ip(),
        ],
        [
            'name'      => $request->name,
            'address'   => $request->address,
            'cart_data' => json_encode($cartData),
            'status'    => 'Incomplete',
        ]
    );

    return response()->json(['message' => 'Draft order saved']);
}


}