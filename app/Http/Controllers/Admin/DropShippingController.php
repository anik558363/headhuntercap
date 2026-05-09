<?php

namespace App\Http\Controllers\Admin;

use DB;
use Str;
use File;
use Image;
use Toastr;
use App\Models\Size;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Product;
use App\Models\Category;
use App\Models\FrameColor;
use App\Models\Productsize;
use App\Models\Subcategory;
use App\Models\Productcolor;
use App\Models\Productimage;
use App\Models\Productprice;
use Illuminate\Http\Request;
use App\Models\Childcategory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class DropShippingController extends Controller
{
    public function getSubcategory(Request $request)
    {
        $subcategory = DB::table("subcategories")
            ->where("category_id", $request->category_id)
            ->pluck('subcategoryName', 'id');
        return response()->json($subcategory);
    }
    public function getChildcategory(Request $request)
    {
        $childcategory = DB::table("childcategories")
            ->where("subcategory_id", $request->subcategory_id)
            ->pluck('childcategoryName', 'id');
        return response()->json($childcategory);
    }

    public function fetchBySku($sku)
    {
        $apiUrl = 'http://api.freelancerbangladesh.com/products/sku/' . urlencode($sku);

        try {
            $response = Http::timeout(10)->get($apiUrl);

            if (!$response->successful()) {
                return response()->json(['message' => 'Unable to fetch product'], $response->status());
            }

            $data = $response->json();

            // mother response: sizes/colors => [{id:..}, ...]
            $sizeIds  = collect($data['sizes']  ?? [])->pluck('id')->filter()->values()->toArray();
            $colorIds = collect($data['colors'] ?? [])->pluck('id')->filter()->values()->toArray();

            // send ids for js select2
            $data['sizeIds']  = $sizeIds;
            $data['colorIds'] = $colorIds;

            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Request failed'], 500);
        }
    }

    function __construct()
    {
        $this->middleware('permission:product-list|product-create|product-edit|product-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:product-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:product-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:product-delete', ['only' => ['destroy']]);
    }



 public function index(Request $request)
{
    $query = Product::orderBy('id', 'DESC')
        ->where('product_type', 'dropshipping_product')
        ->with('image', 'category');

    if ($request->keyword) {
        $query->where('name', 'LIKE', '%' . $request->keyword . '%');
    }

    $data = $query->paginate(50);

    return view('backEnd.dropshipping.index', compact('data'));
}

    
    
    public function create()
    {
        $categories = Category::where('parent_id', '=', '0')->where('status', 1)->select('id', 'name', 'status')->with('childrenCategories')->get();
        $brands = Brand::where('status', '1')->select('id', 'name', 'status')->get();
        $colors = Color::where('status', '1')->get();
        $sizes = Size::where('status', '1')->get();
        $frames = FrameColor::where('status', '1')->get();
        return view('backEnd.dropshipping.create', compact('categories', 'brands', 'colors', 'sizes', 'frames'));
    }



    public function store(Request $request)
    {



        $this->validate($request, [
            'name'        => 'required',
            'category_id' => 'required',
            'new_price'   => 'required',
            

        ]);

        $is_percentage = $request->input('is_percentage');

        $last_id = Product::orderBy('id', 'desc')->select('id')->first();
        $last_id = $last_id ? $last_id->id + 1 : 1;

        $input = $request->except(['image', 'image_color', 'files', 'proSize', 'proColor']);
        $slug  = $input['slug'] = strtolower(preg_replace('/[\/\s]+/', '-', $request->name)) . "-" . $last_id;

        $input['status']          = $request->status ? 1 : 0;
        $input['dynamic_image']   = $request->dynamic_image ? 1 : 0;
        $input['topsale']         = $request->topsale ? 1 : 0;
        $input['feature_product'] = $request->feature_product ? 1 : 0;
        $input['product_code']    = 'P' . str_pad($last_id, 4, '0', STR_PAD_LEFT);

        $product                     = new Product();
        $product->name               = $request->name;
        $product->product_type = $request->product_type ?? 'general_product';
        $product->sku               = $request->sku;
        $product->category_id        = $request->category_id;
        $product->subcategory_id     = $request->subcategory_id;
        $product->childcategory_id   = $request->childcategory_id;
        $product->brand_id           = $request->brand_id;
        $product->sale_title         = $request->sale_title ?: null;
        $product->free_delivery      = $request->free_delivery ?: null;
        $product->old_price          = $request->old_price;
        $product->new_price          = $request->new_price;
         $product->purchase_price          = $request->purchase_price ?: null ;
        $product->additional_cost    = $request->additional_cost;
        $product->courier_cost       = $request->courier_cost;
        $product->cod                = $request->cod;
        $product->pro_video                = $request->pro_video;
        $product->is_percentage      = $is_percentage ? $is_percentage : null;
        $product->cod_value          = ($request->new_price * $request->cod) / 100;

        if ($is_percentage) {
            $product->additional_cost = ($product->new_price * $request->additional_cost) / 100;
            $product->addi_percentage = $request->additional_cost;
        } else {
            $product->additional_cost = $request->additional_cost;
            $product->addi_percentage = null;
        }

        $product->stock          = $request->stock;
        $product->pro_unit       = $request->pro_unit;
        $product->description    = $request->description;
        $product->short_description    = $request->short_description;
        $product->status         = $input['status'];
        $product->dynamic_image  = $input['dynamic_image'];
        $product->slug           = $slug;
        $product->topsale        = $input['topsale'];
        $product->feature_product = $input['feature_product'] ? $input['feature_product'] : 0;
        $product->is_size_price  = isset($request->is_size_price) ? $request->is_size_price : 0;
        $product->product_code   = $input['product_code'];

        $ProFrame           = json_encode($request->ProFrame);
        $product->proframe  = $ProFrame;

        $product->save();



        // ---------- Colors sync ----------
        $product->sizes()->sync($request->proSize ?? []);
        $product->colors()->sync($request->proColor ?? []);

        // ---------- Images (text input: image[]) ----------
        // Form theke ashbe: image[] = ['uploads/product/xxx.jpg', 'uploads/product/yyy.png', ...]
        $images = $request->input('image', []);

        if (!empty($images)) {
            foreach ($images as $path) {
                // empty hole skip
                if (!$path) {
                    continue;
                }

                $pimage = new Productimage();
                $pimage->product_id = $product->id;
                $pimage->image      = $path; // শুধু path save করতেছি (e.g. uploads/product/xxx.jpg)

                $pimage->save();
            }
        }

        Toastr::success('Success', 'Data insert successfully');
        return redirect()->route('dropshipping.index');
    }



    public function edit($id)
    {

        $edit_data = Product::with('images')->find($id);

        $categories = Category::where('parent_id', '=', '0')->where('status', 1)->select('id', 'name', 'status')->get();
        $categoryId = Product::find($id)->category_id;
        $subcategoryId = Product::find($id)->subcategory_id;
        $subcategory = Subcategory::where('category_id', '=', $categoryId)->select('id', 'subcategoryName', 'status')->get();
        $childcategory = Childcategory::where('subcategory_id', '=', $subcategoryId)->select('id', 'childcategoryName', 'status')->get();
        $brands = Brand::where('status', '1')->select('id', 'name', 'status')->get();

        $totalsizes = Size::where('status', 1)->get();


        $totalcolors = Color::where('status', 1)->get();
        $selectcolors = Productcolor::where('product_id', $id)->get();
        $selectsizes = Productsize::where('product_id', $id)->get();


        $proFrame = FrameColor::where('status', '1')->get();

        return view('backEnd.dropshipping.edit', compact('edit_data', 'categories', 'subcategory', 'childcategory', 'brands', 'selectcolors', 'selectsizes', 'totalsizes', 'totalcolors', 'proFrame'));
    }


    public function price_edit()
    {
        $products = DB::table('products')->select('id', 'name', 'status', 'old_price', 'new_price', 'stock')->where('status', 1)->get();;
        return view('backEnd.dropshipping.price_edit', compact('products'));
    }

    public function price_update(Request $request)
    {
        $ids = $request->ids;
        $oldPrices = $request->old_price;
        $newPrices = $request->new_price;
        $stocks = $request->stock;
        foreach ($ids as $key => $id) {
            $product = Product::select('id', 'name', 'status', 'old_price', 'new_price', 'stock')->find($id);

            if ($product) {
                $product->update([
                    'old_price' => $oldPrices[$key],
                    'new_price' => $newPrices[$key],
                    'stock' => $stocks[$key],
                ]);
            }
        }
        Toastr::success('Success', 'Price update successfully');
        return redirect()->back();
    }





    public function update(Request $request)
    {


        // --------- variants input ----------
        $variants = $request->input('variants') ?? [];

        // --------- validate (store style) ----------
        $this->validate($request, [
            'name'        => 'required',
            'category_id' => 'required',
            'new_price'   => 'required',
           

        ]);

        // --------- find product ----------
        $product = Product::find($request->id);



        if (!$product) {
            Toastr::error('Error', 'Product not found');
            return redirect()->back();
        }

        // --------- percentage logic ----------
        $is_percentage = $request->input('is_percentage');

        // --------- slug (store er moto) ----------
        $slug = strtolower(preg_replace('/[\/\s]+/', '-', $request->name));

        // --------- toggles ----------
        $status          = $request->status ? 1 : 0;
        $dynamic_image   = $request->dynamic_image ? 1 : 0;
        $topsale         = $request->topsale ? 1 : 0;
        $feature_product = $request->feature_product ? 1 : 0;

        // --------- product code ----------
        $product_code = 'P' . str_pad($product->id, 4, '0', STR_PAD_LEFT);

        // --------- set product fields (store style) ----------
        $product->name             = $request->name;
        $product->sku              = $request->sku;
        $product->category_id      = $request->category_id;
        $product->subcategory_id   = $request->subcategory_id;
        $product->childcategory_id = $request->childcategory_id;
        $product->brand_id         = $request->brand_id;

        $product->sale_title       = $request->sale_title ?: null;
        $product->free_delivery    = $request->free_delivery ?: null;

        $product->old_price        = $request->old_price;
        $product->new_price        = $request->new_price;
        

        $product->courier_cost     = $request->courier_cost;
        $product->cod              = $request->cod;
        $product->pro_video        = $request->pro_video;

        $product->is_percentage    = $is_percentage ? $is_percentage : null;
        $product->cod_value        = ($request->new_price * $request->cod) / 100;

        // additional cost (store logic)
        if ($is_percentage) {
            $product->additional_cost = ($product->new_price * $request->additional_cost) / 100;
            $product->addi_percentage = $request->additional_cost;
        } else {
            $product->additional_cost = $request->additional_cost;
            $product->addi_percentage = null;
        }

        $product->stock             = $request->stock;
        $product->pro_unit          = $request->pro_unit;
        $product->description       = $request->description;
        $product->short_description = $request->short_description;

        $product->status           = $status;
        $product->dynamic_image    = $dynamic_image;
        $product->slug             = $slug;
        $product->topsale          = $topsale;
        $product->feature_product  = $feature_product;
        $product->is_size_price    = isset($request->is_size_price) ? $request->is_size_price : 0;
        $product->product_code     = $product_code;

        // proframe (store style)
        $ProFrame = json_encode($request->ProFrame);
        $product->proframe = $ProFrame;

        $product->save();

        // --------- sizes + colors sync (store style) ----------
        // যদি তুমি productsizes table এ variants handle করো, তবে sizes()->sync() off রাখাও okay
        $product->sizes()->sync($request->proSize ?? []);
        $product->colors()->sync($request->proColor ?? []);

        // --------- variants save/update (your existing logic) ----------
        foreach ($variants as $variant) {

            if (empty($variant['size'])) {
                continue;
            }

            $data = [
                'size_id'    => $variant['size'],
                'old_price'  => $variant['old_price'] ?? null,
                'new_price'  => $variant['new_price'] ?? null,
                'pro_name'   => $variant['pro_name'] ?? null,
                'updated_at' => now(),
            ];

            if (!empty($variant['id'])) {
                DB::table('productsizes')
                    ->where('id', $variant['id'])
                    ->update($data);
            } else {
                $data['product_id'] = $product->id;
                $data['created_at'] = now();
                DB::table('productsizes')->insert($data);
            }
        }

        // --------- remove old images (checkbox from edit page) ----------
        if ($request->filled('remove_images')) {
            Productimage::where('product_id', $product->id)
                ->whereIn('id', $request->remove_images)
                ->delete();
        }

        // --------- Images (TEXT INPUT: image[]) like store ----------
        // edit form থেকে ashbe: image[] = ['uploads/product/xxx.jpg', ...]
        $images = $request->input('image', []);

        if (!empty($images)) {
            foreach ($images as $path) {
                if (!$path) continue;

                $pimage = new Productimage();
                $pimage->product_id = $product->id;
                $pimage->image      = $path;
                $pimage->save();
            }
        }

        Toastr::success('Success', 'Product updated successfully');
        return redirect()->route('dropshipping.index');
    }



    public function inactive(Request $request)
    {
        $inactive = Product::find($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success', 'Data inactive successfully');
        return redirect()->back();
    }
    public function active(Request $request)
    {
        $active = Product::find($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success', 'Data active successfully');
        return redirect()->back();
    }
    public function destroy(Request $request)
    {
        $delete_data = Product::find($request->hidden_id);
        $delete_data->delete();
        Toastr::success('Success', 'Data delete successfully');
        return redirect()->back();
    }
    public function imgdestroy(Request $request)
    {
        $delete_data = Productimage::find($request->id);
        File::delete($delete_data->image);
        $delete_data->delete();
        Toastr::success('Success', 'Data delete successfully');
        return redirect()->back();
    }
    public function pricedestroy(Request $request)
    {
        $delete_data = Productprice::find($request->id);
        $delete_data->delete();
        Toastr::success('Success', 'Product price delete successfully');
        return redirect()->back();
    }
    public function update_deals(Request $request)
    {
        $products = Product::whereIn('id', $request->input('product_ids'))->update(['topsale' => $request->status]);
        return response()->json(['status' => 'success', 'message' => 'Hot deals product status change']);
    }
    public function update_feature(Request $request)
    {
        $products = Product::whereIn('id', $request->input('product_ids'))->update(['feature_product' => $request->status]);
        return response()->json(['status' => 'success', 'message' => 'Feature product status change']);
    }
    public function update_status(Request $request)
    {
        $products = Product::whereIn('id', $request->input('product_ids'))->update(['status' => $request->status]);
        return response()->json(['status' => 'success', 'message' => 'Product status change successfully']);
    }
}
