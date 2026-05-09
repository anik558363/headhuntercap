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

class ProductController extends Controller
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
        ->where('product_type', 'general_product')
        ->with('image', 'category');

    if ($request->keyword) {
        $query->where('name', 'LIKE', '%' . $request->keyword . '%');
    }

    $data = $query->paginate(50);

    return view('backEnd.product.index', compact('data'));
}

    
    public function create()
    {
        $categories = Category::where('parent_id', '=', '0')->where('status', 1)->select('id', 'name', 'status')->with('childrenCategories')->get();
        $brands = Brand::where('status', '1')->select('id', 'name', 'status')->get();
        $colors = Color::where('status', '1')->get();
        $sizes = Size::where('status', '1')->get();
        $frames = FrameColor::where('status', '1')->get();
        return view('backEnd.product.create', compact('categories', 'brands', 'colors', 'sizes', 'frames'));
    }


    public function store(Request $request)
    {

        //  dd($request->all());


        $this->validate($request, [
            'name' => 'required',
            'category_id' => 'required',
            'new_price' => 'required',
            'purchase_price' => 'required',
            'stock' => 'required',
            'description' => 'required',
        ]);

        $is_percentage = $request->input('is_percentage');


        $last_id = Product::orderBy('id', 'desc')->select('id')->first();
        $last_id = $last_id ? $last_id->id + 1 : 1;

        $input = $request->except(['image', 'image_color', 'files', 'proSize', 'proColor']);
        $slug = $input['slug'] = strtolower(preg_replace('/[\/\s]+/', '-', $request->name));

        $input['status'] = $request->status ? 1 : 0;
        $input['dynamic_image'] = $request->dynamic_image ? 1 : 0;
        $input['topsale'] = $request->topsale ? 1 : 0;
        $input['feature_product'] = $request->feature_product ? 1 : 0;
        $input['product_code'] = 'P' . str_pad($last_id, 4, '0', STR_PAD_LEFT);

        $product = new Product();
        $product->name = $request->name ?? null;
        $product->product_type = $request->product_type ?? 'general_product';
        $product->category_id = $request->category_id ?? $request->category_id;
        $product->subcategory_id = $request->subcategory_id ?? $request->subcategory_id;
        $product->childcategory_id = $request->childcategory_id ?? $request->childcategory_id;
        $product->brand_id = $request->brand_id ?? $request->brand_id ;
        $product->sale_title = $request->sale_title ? $request->sale_title : null;
        $product->free_delivery = $request->free_delivery ? $request->free_delivery : null;
        $product->purchase_price = $request->purchase_price ?? null;
        $product->old_price = $request->old_price ?? null;
        $product->new_price = $request->new_price ?? null;
        $product->additional_cost = $request->additional_cost ?? null;
        $product->courier_cost = $request->courier_cost;
        $product->cod = $request->cod;
        $product->is_percentage = $is_percentage ? $is_percentage : null;
        $product->cod_value = ($request->new_price * $request->cod) / 100;


        if ($is_percentage) {
            $product->additional_cost = ($product->new_price ?? null * $request->additional_cost ?? null) / 100;
            $product->addi_percentage = $request->additional_cost ?? null;
        } else {
            $product->additional_cost = $request->additional_cost ?? null;
            $product->addi_percentage = null;
        }

        $product->stock = $request->stock ?? null;
        $product->pro_unit = $request->pro_unit ?? null;
        $product->description = $request->description ?? null;
        $product->short_description = $request->short_description ?? null;
        $product->status = $input['status'];
        $product->dynamic_image = $input['dynamic_image'];
        $product->slug = $slug;
        $product->topsale = $input['topsale'];
        $product->feature_product = $input['feature_product'] ? $input['feature_product'] : 0;
        $product->is_size_price = isset($request->is_size_price) ? $request->is_size_price : 0;
        $product->product_code = $input['product_code'];

        $ProFrame = json_encode($request->ProFrame);

        $product->proframe = $ProFrame;


        $product->save();



        // Sync sizes and colors (Eloquent relationships must be defined)
        $product->sizes()->sync($request->proSize ?? []);
        $product->colors()->sync($request->proColor ?? []);



        // $images = $request->image;
        $images = $request->file('image');


        if ($images) {
            foreach ($images as $key => $image) {
                $name = time() . '-' . $image->getClientOriginalName();
                $name = strtolower(preg_replace('/\s+/', '-', $name));

                $uploadPath = 'uploads/product/';
                $image->move($uploadPath, $name);
                $imageUrl = $uploadPath . $name;

                $pimage = new Productimage();
                $pimage->product_id = $product->id;
                $pimage->image = $imageUrl;

                $pimage->save();
            }
        }


        Toastr::success('Success', 'Data insert successfully');
        return redirect()->route('products.index');
    }


    public function edit($id)
    {



        $edit_data = Product::with('images')->find($id);



        // dd($edit_data);

        // $image_colors = $edit_data->images->map(function ($image) {
        //     return ['image_color' => $image->image_color]; // Add more fields if necessary
        // });

        // $product_colors = FrameColor::where('product_id', $id)->get();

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

        return view('backEnd.product.edit', compact('edit_data', 'categories', 'subcategory', 'childcategory', 'brands', 'selectcolors', 'selectsizes', 'totalsizes', 'totalcolors', 'proFrame'));
    }
    public function price_edit()
    {
        $products = DB::table('products')->select('id', 'name', 'status', 'old_price', 'new_price', 'stock')->where('status', 1)->get();;
        return view('backEnd.product.price_edit', compact('products'));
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



        $variants = $request->input('variants');


        // dd($request->all());

        $this->validate($request, [
            'name' => 'required',
            'category_id' => 'required',
            // 'new_price' => 'required',
            // 'purchase_price' => 'required',
            'stock' => 'required',
            'description' => 'required',
        ]);



        $product = Product::find($request->id);




        if (!$product) {
            Toastr::error('Error', 'Product not found');
            return redirect()->back();
        }




        $input = $request->except(['image', 'image_color', 'files', 'proSize', 'proColor', 'product_colors']);

        $input['slug'] = strtolower(preg_replace('/[\/\s]+/', '-', $request->name));
        $input['status'] = $request->has('status') ? 1 : 0;
        $input['dynamic_image'] = $request->has('dynamic_image') ? 1 : 0;
        $input['topsale'] = $request->has('topsale') ? 1 : 0;
        $input['feature_product'] = $request->has('feature_product') ? 1 : 0;
        $input['product_code'] = 'P' . str_pad($product->id, 4, '0', STR_PAD_LEFT);


        $input['proframe'] = json_encode($request->proFrame);


        $product->update($input);




        // Update product colors
        DB::table('productcolors')->where('product_id', $product->id)->delete();
        if ($request->has('proColor') && is_array($request->proColor)) {
            foreach ($request->proColor as $color) {
                DB::table('productcolors')->insert([
                    'product_id' => $product->id,
                    'color_id' => $color,
                ]);
            }
        }

        // Sync colors and sizes (safe with fallback)
        $product->sizes()->sync($request->proSize ?? []);
        $product->colors()->sync($request->proColor ?? []);


        $images = $request->file('image');
        $image_color_files = $request->file('product_colors');

        // Upload images and attach color images as "image_color"
        if ($images) {
            foreach ($images as $key => $image) {
                $name = time() . '-' . $image->getClientOriginalName();
                $name = strtolower(preg_replace('/\s+/', '-', $name));

                $uploadPath = 'uploads/product/';
                $image->move($uploadPath, $name);
                $imageUrl = $uploadPath . $name;

                $pimage = new Productimage();
                $pimage->product_id = $product->id;
                $pimage->image = $imageUrl;

                // Upload corresponding color image if exists
                if (isset($image_color_files[$key])) {
                    $colorImage = $image_color_files[$key];
                    $colorName = $colorImage->getClientOriginalName();
                    $colorName = strtolower(preg_replace('/\s+/', '-', $colorName));
                    $colorPath = 'uploads/framecolor/';
                    $colorImage->move($colorPath, $colorName);
                    $pimage->image_color = $colorPath . $colorName;
                } else {
                    $pimage->image_color = null;
                }

                $pimage->save();
            }
        }

        Toastr::success('Success', 'Product updated successfully');
        return redirect()->route('products.index');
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
