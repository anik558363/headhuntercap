<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\GeneralSetting;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\CreatePage;
use App\Models\SocialMedia;
use App\Models\Contact;
use Carbon\Carbon;
use Response;
use Hash;
use Auth;
use Mail;
use Str;
use DB;
use Illuminate\Support\Facades\Cache;
use App\Services\InventoryService;
class FrontendController extends Controller
{
    public function __construct(private InventoryService $inventoryService)
    {
    }

   public function appconfig()
    {
        $data = GeneralSetting::where('status',1)->select('id','name','white_logo','dark_logo','favicon')->first();
        return response()->json(['status' => 'success','message'=>'Data fatch successfully','data'=>$data]);
    }
    
    public function slider()
    {
        $data = Banner::where(['status'=>1,'category_id'=>1])->select('id','image','status','category_id','link')->get();
        return response()->json(['status' => 'success','message'=>'Data fatch successfully','data'=>$data]);
    }
    
    public function categorymenu(){
        $data = Category::where(['status'=>1])->select('id','slug','name','image')->with('menusubcategories','menusubcategories.menuchildcategories')->get();
        return response()->json(['status' => 'success','message'=>'Data fatch successfully','data'=>$data]);
   }
   
   public function hotdealproduct(){
        $data = Product::where(['status'=>1])->select('id','slug','name','topsale','old_price','new_price','sku')->with('image')->get();
        $data = $this->inventoryService->attachAvailability($data);
        return response()->json(['status' => 'success','message'=>'Data fatch successfully','data'=>$data]);
   }
   
   public function homepageproduct(){
        $data = Category::where(['status'=>1])->select('id','slug','name')->with(['products' => function ($query) {
            $query->select('id','slug','name','old_price','new_price','category_id','sku');
        },'products.image'])->get();

        $allProducts = $data->pluck('products')->flatten();
        $availabilityMap = $this->inventoryService->fetchAvailabilityMap($allProducts->pluck('sku')->filter()->unique()->values()->all());

        $data->transform(function ($category) use ($availabilityMap) {
            $category->setRelation('products', $this->inventoryService->attachAvailability($category->products, $availabilityMap));
            return $category;
        });

        return response()->json(['status' => 'success','message'=>'Data fatch successfully','data'=>$data]);
   }
   
   public function footermenuleft(){
        $data = CreatePage::where(['status'=>1])->select('id','slug','name')->limit(3)->get();
        return response()->json(['status' => 'success','message'=>'Data fatch successfully','data'=>$data]);
   }
   public function footermenuright(){
        $data = CreatePage::where(['status'=>1])->select('id','slug','name')->skip(3)->limit(10)->get();
        return response()->json(['status' => 'success','message'=>'Data fatch successfully','data'=>$data]);
   }
   public function socialmedia(){
        $data = SocialMedia::where(['status'=>1])->get();
        return response()->json(['status' => 'success','message'=>'Data fatch successfully','data'=>$data]);
   }
   public function contactinfo(){
        $data = Contact::where(['status'=>1])->first();
        return response()->json(['status' => 'success','message'=>'Data fatch successfully','data'=>$data]);
   }

   public function hotDeal(Request $request, $domain)
    {
        $limit = $request->input('limit', 10);
        $page = $request->input('page', 1);

        $cacheKey = "hot_deal_{$domain}_page_{$page}_limit_{$limit}";

        return Cache::remember($cacheKey, 60, function () use ($limit, $page, $domain) {
            $products = Product::where('status', 1)
                ->where('topsale', 1) // Assuming topsale matches "Hot Deal" requirement
                ->with(['image', 'images', 'sizes', 'colors'])
                ->paginate($limit, ['*'], 'page', $page);

            $data = $products->getCollection()->map(function ($product) use ($domain) {
                
                // Resolve thumbnail
                $thumbnail = $product->image ? (filter_var($product->image->image, FILTER_VALIDATE_URL) ? $product->image->image : asset($product->image->image)) : null;
                
                // Resolve images
                $images = $product->images->map(function ($img) {
                     return filter_var($img->image, FILTER_VALIDATE_URL) ? $img->image : asset($img->image);
                })->toArray();
                if (empty($images) && $thumbnail) {
                    $images[] = $thumbnail;
                }

                // Resolve sizes
                $sizes = $product->sizes->map(function ($size) {
                    return [
                        'id' => $size->id,
                        'name' => $size->sizeName ?? $size->name
                    ];
                });

                // Resolve colors
                $colors = $product->colors->map(function ($color) {
                    return [
                        'id' => $color->id,
                        'name' => $color->colorName ?? $color->name
                    ];
                });

                return [
                    'id' => $product->id, 
                    'product_id' => $product->id,
                    'user_domain' => $domain, 
                    'seller_code' => $product->product_code,
                    'price' => $product->new_price,
                    'previous_price' => $product->old_price,
                    'description' => $product->description,
                    'status' => $product->status == 1 ? 'Active' : 'Inactive',
                    'is_home_page_view' => 1,
                    'hot_deal' => 1,
                    'top_sell' => $product->topsale,
                    'created_at' => $product->created_at,
                    'updated_at' => $product->updated_at,
                    'product_info' => [
                        'name' => $product->name,
                        'slug' => $product->slug,
                        'thumbnail' => $thumbnail,
                        'reserved_stock' => 0, 
                        'available_stock' => $product->stock,
                        'sizes' => $sizes,
                        'colors' => $colors,
                        'images' => $images
                    ]
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Fetch success',
                'data' => $data,
                'meta' => [
                    'total' => $products->total(),
                    'page' => $products->currentPage(),
                    'limit' => (int)$limit,
                    'last_page' => $products->lastPage()
                ]
            ]);
        });
    }
   
//   Home Page Function End ====================

    public function catproduct($id){
        $category = Category::where(['status'=>1, 'id'=>$id])->select('id','name','slug')->first();
        $data = Product::where(['status'=>1, 'category_id'=>$category->id])->select('id','slug','name','old_price','new_price', 'category_id','sku')->with('image')->orderBy('id','DESC')->get();
        $data = $this->inventoryService->attachAvailability($data);
        return response()->json(['status' => 'success','message'=>'Data fatch successfully','data'=>$data, 'category'=>$category]);
    }
   
   
   
    
}













