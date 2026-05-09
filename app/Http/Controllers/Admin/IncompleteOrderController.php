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
use App\Models\Productsize;
use App\Models\Subcategory;
use App\Models\Productcolor;
use App\Models\Productimage;
use App\Models\Productprice;
use Illuminate\Http\Request;
use App\Models\Childcategory;
use App\Models\IncompleteOrder;
use App\Http\Controllers\Controller;
use App\Models\OrderByDistrict;
use App\Models\Shipping;
use App\Models\ShippingCharge;



class IncompleteOrderController extends Controller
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

        if ($request->keyword) {
            $data = IncompleteOrder::orderBy('id', 'DESC')->where('name', 'LIKE', '%' . $request->keyword . "%")->paginate(50);
        } else {
            $data = IncompleteOrder::orderBy('id', 'DESC')->paginate(50);
        }
        return view('backEnd.incompleteorder.index', compact('data'));
    }
    
    
public function order_create($id)
{
    $incompleteOrder = IncompleteOrder::findOrFail($id);

    $cartinfo = [];
    $subtotal = 0;

    if (!empty($incompleteOrder->cart_data)) {
        $decoded = json_decode($incompleteOrder->cart_data, true) ?: [];

        foreach ($decoded as $rowId => $item) {
            if (is_string($item)) {
                $item = json_decode($item, true);
            }
            if (!is_array($item)) {
                continue;
            }

            $obj = new \stdClass();
            $obj->rowId = $rowId;
            $obj->id    = $item['id']   ?? null;
            $obj->name  = $item['name'] ?? null;
            $obj->qty   = (int)($item['qty'] ?? 1);
            $obj->price = (float)($item['price'] ?? 0);

            $obj->image         = $item['image']         ?? null;
            $obj->product_size  = $item['product_size']  ?? null;
            $obj->product_color = $item['product_color'] ?? null;
            $obj->product_size_id  = $item['product_size_id']  ?? null;
            $obj->product_color_id = $item['product_color_id'] ?? null;
            $obj->image_color   = $item['image_color']   ?? null;

            $photos = $item['photos'] ?? [];
            if (is_string($photos)) {
                $photos = json_decode($photos, true) ?: [];
            }
            $obj->photos = $photos;

            $cartinfo[] = $obj;

            $subtotal += $obj->price * $obj->qty;
        }
    }

    // 🔹 shipping_charge_id থেকে amount বের করছি
    $shipping = 0;
    if (!empty($incompleteOrder->shipping_charge_id)) {
        $shippingCharge = ShippingCharge::find($incompleteOrder->shipping_charge_id);
        $shipping = $shippingCharge?->amount ?? 0;
    }

    // discount না থাকলে 0 ধরলাম
    $total_discount = $incompleteOrder->discount ?? 0;

    $district       = OrderByDistrict::where('status', 1)->get();
    $products       = Product::select('id', 'name', 'new_price', 'product_code')
                        ->where('status', 1)->get();
    $shippingcharge = ShippingCharge::where('status', 1)->get();

    return view('backEnd.incompleteorder.create', compact(
        'products',
        'shippingcharge',
        'district',
        'cartinfo',
        'incompleteOrder',
        'subtotal',
        'shipping',
        'total_discount'
    ));
}
    
    

   public function ajaxUpdateQty(Request $request)
{
    $request->validate([
        'order_id' => 'required|integer',
        'row_id'   => 'required|string',
        'qty'      => 'required|integer|min:1',
    ]);

    $orderId = $request->order_id;
    $rowId   = $request->row_id;
    $qty     = $request->qty;

    $order   = IncompleteOrder::findOrFail($orderId);
    $decoded = json_decode($order->cart_data, true) ?: [];

    if (isset($decoded[$rowId])) {
        $decoded[$rowId]['qty'] = $qty;
    }

    $subtotal = 0;
    foreach ($decoded as $item) {
        if (is_string($item)) {
            $item = json_decode($item, true);
        }
        if (!is_array($item)) continue;

        $price = (float)($item['price'] ?? 0);
        $q     = (int)($item['qty'] ?? 1);
        $subtotal += $price * $q;
    }

    // cart_data save
    $order->cart_data = json_encode($decoded);
    $order->save();

    // 🔹 এখানেও shipping_charge_id থেকে amount নিচ্ছি
    $shipping = 0;
    if (!empty($order->shipping_charge_id)) {
        $shippingCharge = ShippingCharge::find($order->shipping_charge_id);
        $shipping = $shippingCharge?->amount ?? 0;
    }

    $total_discount = $order->discount ?? 0;
    $grandTotal     = $subtotal + $shipping - $total_discount;

    return response()->json([
        'status'        => 'success',
        'subtotal'      => $subtotal,
        'shipping'      => $shipping,
        'discount'      => $total_discount,
        'grand_total'   => $grandTotal,
    ]);
}

public function ajaxUpdateShipping(Request $request)
{
    $request->validate([
        'order_id'          => 'required|integer',
        'shipping_charge_id'=> 'required|integer',
    ]);

    $orderId          = $request->order_id;
    $shippingChargeId = $request->shipping_charge_id;

    $order          = IncompleteOrder::findOrFail($orderId);
    $shippingCharge = ShippingCharge::findOrFail($shippingChargeId);

    // 🔹 শুধু shipping_charge_id update করছি
    $order->shipping_charge_id = $shippingChargeId;
    $order->save();

    // subtotal আবার হিসাব
    $decoded  = json_decode($order->cart_data, true) ?: [];
    $subtotal = 0;

    foreach ($decoded as $item) {
        if (is_string($item)) {
            $item = json_decode($item, true);
        }
        if (!is_array($item)) continue;

        $price = (float)($item['price'] ?? 0);
        $q     = (int)($item['qty'] ?? 1);
        $subtotal += $price * $q;
    }

    // 🔹 নতুন shipping amount
    $shipping       = $shippingCharge->amount;
    $total_discount = $order->discount ?? 0;
    $grandTotal     = $subtotal + $shipping - $total_discount;

    return response()->json([
        'status'        => 'success',
        'subtotal'      => $subtotal,
        'shipping'      => $shipping,
        'discount'      => $total_discount,
        'grand_total'   => $grandTotal,
    ]);
}

    
    public function store(Request $request)
    {



        $this->validate($request, [
            'name' => 'required',
            'category_id' => 'required',
            'new_price' => 'required',
            'purchase_price' => 'required',
            'stock' => 'required',
            'category_id' => 'required',
            'description' => 'required',
        ]);



        $last_id = IncompleteOrder::orderBy('id', 'desc')->select('id')->first();
        $last_id = $last_id ? $last_id->id + 1 : 1;
        $input = $request->except(['image', 'image_color', 'files', 'proSize', 'proColor']);

        $image_colors = $request->image_color;


        // dd($image_colors);



        $input['slug'] = strtolower(preg_replace('/[\/\s]+/', '-', $request->name . '-' . $last_id));

        $input['status'] = $request->status ? 1 : 0;
        $input['topsale'] = $request->topsale ? 1 : 0;
        $input['feature_product'] = $request->feature_product ? 1 : 0;
        $input['product_code'] = 'P' . str_pad($last_id, 4, '0', STR_PAD_LEFT);
        $save_data = IncompleteOrder::create($input);
        $save_data->sizes()->attach($request->proSize);
        $save_data->colors()->attach($request->proColor);

        // image with intervention
        $images = $request->file('image');

        if ($images) {
            foreach ($images as $key => $image) {
                // Generate a unique name for the image
                $name = time() . '-' . $image->getClientOriginalName();
                $name = strtolower(preg_replace('/\s+/', '-', $name));

                // Define the upload path
                $uploadPath = 'uploads/product/';
                $image->move($uploadPath, $name);
                $imageUrl = $uploadPath . $name;

                // Create a new ProductImage instance
                $pimage = new Productimage();
                $pimage->product_id = $save_data->id;
                $pimage->image = $imageUrl;

                // Ensure an image color exists for the corresponding image
                if (isset($image_colors[$key])) {
                    $pimage->image_color = $image_colors[$key]; // Assign the corresponding image color
                } else {
                    $pimage->image_color = null; // Assign null if no color is provided
                }

                $pimage->save();
            }
        }
        Toastr::success('Success', 'Data insert successfully');
        return redirect()->route('products.index');
    }

    public function edit($id)
    {
        $edit_data = IncompleteOrder::with('images')->find($id);
        // dd($edit_data);
        $image_colors = $edit_data->images->map(function ($image) {
            return ['image_color' => $image->image_color]; // Add more fields if necessary
        });
        $categories = Category::where('parent_id', '=', '0')->where('status', 1)->select('id', 'name', 'status')->get();
        $categoryId = IncompleteOrder::find($id)->category_id;
        $subcategoryId = IncompleteOrder::find($id)->subcategory_id;
        $subcategory = Subcategory::where('category_id', '=', $categoryId)->select('id', 'subcategoryName', 'status')->get();
        $childcategory = Childcategory::where('subcategory_id', '=', $subcategoryId)->select('id', 'childcategoryName', 'status')->get();
        $brands = Brand::where('status', '1')->select('id', 'name', 'status')->get();
        $totalsizes = Size::where('status', 1)->get();
        $totalcolors = Color::where('status', 1)->get();
        $selectcolors = Productcolor::where('product_id', $id)->get();
        $selectsizes = Productsize::where('product_id', $id)->get();
        return view('backEnd.incompleteorder.edit', compact('edit_data', 'image_colors', 'categories', 'subcategory', 'childcategory', 'brands', 'selectcolors', 'selectsizes', 'totalsizes', 'totalcolors'));
    }
    public function price_edit()
    {
        $products = DB::table('products')->select('id', 'name', 'status', 'old_price', 'new_price', 'stock')->where('status', 1)->get();;
        return view('backEnd.incompleteorder.price_edit', compact('products'));
    }
    public function price_update(Request $request)
    {
        $ids = $request->ids;
        $oldPrices = $request->old_price;
        $newPrices = $request->new_price;
        $stocks = $request->stock;
        foreach ($ids as $key => $id) {
            $product = IncompleteOrder::select('id', 'name', 'status', 'old_price', 'new_price', 'stock')->find($id);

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
        $this->validate($request, [
            'name' => 'required',
            'category_id' => 'required',
            'new_price' => 'required',
            'purchase_price' => 'required',
            'stock' => 'required',
            'category_id' => 'required',
            'description' => 'required',
        ]);

        $update_data = IncompleteOrder::find($request->id);
        $input = $request->except(['image', 'image_color', 'files', 'proSize', 'proColor']);
        $last_id = IncompleteOrder::orderBy('id', 'desc')->select('id')->first();
        $input['slug'] = strtolower(preg_replace('/[\/\s]+/', '-', $request->name . '-' . $last_id->id));
        $input['status'] = $request->status ? 1 : 0;
        $input['topsale'] = $request->topsale ? 1 : 0;
        $input['feature_product'] = $request->feature_product ? 1 : 0;
        $update_data->update($input);
        $update_data->sizes()->sync($request->proSize);
        $update_data->colors()->sync($request->proColor);


        $image_colors = $request->image_color;



        // image with intervention
        $images = $request->file('image');
        if ($images) {
            foreach ($images as $key => $image) {
                $name =  time() . '-' . $image->getClientOriginalName();
                $name = strtolower(preg_replace('/\s+/', '-', $name));
                $uploadPath = 'public/uploads/product/';
                $image->move($uploadPath, $name);
                $imageUrl = $uploadPath . $name;

                $pimage             = new Productimage();
                $pimage->product_id = $update_data->id;
                $pimage->image      = $imageUrl;

                // Ensure an image color exists for the corresponding image
                if (isset($image_colors[$key])) {
                    $pimage->image_color = $image_colors[$key]; // Assign the corresponding image color
                } else {
                    $pimage->image_color = null; // Assign null if no color is provided
                }


                $pimage->save();
            }
        }


        Toastr::success('Success', 'Data update successfully');
        return redirect()->route('products.index');
    }

    public function inactive(Request $request)
    {
        $inactive = IncompleteOrder::find($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success', 'Data inactive successfully');
        return redirect()->back();
    }
    public function active(Request $request)
    {
        $active = IncompleteOrder::find($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success', 'Data active successfully');
        return redirect()->back();
    }
    public function destroy(Request $request)
    {
        $delete_data = IncompleteOrder::find($request->hidden_id);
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
        $products = IncompleteOrder::whereIn('id', $request->input('product_ids'))->update(['topsale' => $request->status]);
        return response()->json(['status' => 'success', 'message' => 'Hot deals product status change']);
    }
    public function update_feature(Request $request)
    {
        $products = IncompleteOrder::whereIn('id', $request->input('product_ids'))->update(['feature_product' => $request->status]);
        return response()->json(['status' => 'success', 'message' => 'Feature product status change']);
    }
    public function update_status(Request $request)
    {
        $products = IncompleteOrder::whereIn('id', $request->input('product_ids'))->update(['status' => $request->status]);
        return response()->json(['status' => 'success', 'message' => 'Product status change successfully']);
    }
}
