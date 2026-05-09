<?php

namespace App\Http\Controllers\Admin;

use DB;
use Str;
use File;
use Image;
use Toastr;
use App\Models\Size;
use App\Models\User;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Courierapi;
use App\Models\OrderStatus;
use App\Models\Productsize;
use App\Models\Subcategory;
use App\Models\Productcolor;
use App\Models\Productimage;
use App\Models\Productprice;
use Illuminate\Http\Request;
use App\Models\Childcategory;
use App\Models\IncompleteOrder;
use App\Models\OrderByDistrict;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class OrderByDistrictController  extends Controller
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
            $data = OrderByDistrict::orderBy('id', 'DESC')->where('name', 'LIKE', '%' . $request->keyword . "%")->paginate(50);
        } else {
            $data = OrderByDistrict::orderBy('id', 'DESC')->paginate(50);
        }
        return view('backEnd.orderbydistrict.index', compact('data'));
    }
    public function create()
    {
        $categories = Category::where('parent_id', '=', '0')->where('status', 1)->select('id', 'name', 'status')->with('childrenCategories')->get();
        $brands = Brand::where('status', '1')->select('id', 'name', 'status')->get();
        $colors = Color::where('status', '1')->get();
        $sizes = Size::where('status', '1')->get();
        return view('backEnd.orderbydistrict.create', compact('categories', 'brands', 'colors', 'sizes'));
    }


    public function store(Request $request)
    {
        // Validate form input
        $this->validate($request, [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'nullable|boolean', // Optional status field
        ]);

        // Create and save data
        $orderByDistrict = new OrderByDistrict();
        $orderByDistrict->name = $request->name;
        $orderByDistrict->description = $request->description;
        $orderByDistrict->status = $request->has('status') ? 1 : 0; // Handle checkbox status
        $orderByDistrict->save();

        // Show success notification
        Toastr::success('Data inserted successfully', 'Success');

        // Redirect to product index
        return redirect()->route('orderbydistrict.index');
    }

    public function edit($id)
    {
        $orderByDistrict = OrderByDistrict::findOrFail($id); // Get the record or throw 404

        return view('backEnd.orderbydistrict.edit', compact('orderByDistrict'));
    }

    public function price_edit()
    {
        $products = DB::table('products')->select('id', 'name', 'status', 'old_price', 'new_price', 'stock')->where('status', 1)->get();;
        return view('backEnd.orderbydistrict.price_edit', compact('products'));
    }
    public function price_update(Request $request)
    {
        $ids = $request->ids;
        $oldPrices = $request->old_price;
        $newPrices = $request->new_price;
        $stocks = $request->stock;
        foreach ($ids as $key => $id) {
            $product = OrderByDistrict::select('id', 'name', 'status', 'old_price', 'new_price', 'stock')->find($id);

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
        // Validate input
        $this->validate($request, [
            'id' => 'required|exists:order_by_districts,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'nullable|boolean',
        ]);

        // Find record
        $orderByDistrict = OrderByDistrict::findOrFail($request->id);

        // dd($orderByDistrict);

        // Update fields
        $orderByDistrict->name = $request->name;
        $orderByDistrict->description = $request->description;
        $orderByDistrict->status = $request->has('status') ? 1 : 0;
        $orderByDistrict->save();

        // Success message
        Toastr::success('Data updated successfully', 'Success');

        return redirect()->route('orderbydistrict.index');
    }


    public function inactive(Request $request)
    {
        $inactive = OrderByDistrict::find($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success', 'Data inactive successfully');
        return redirect()->back();
    }
    public function active(Request $request)
    {
        $active = OrderByDistrict::find($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success', 'Data active successfully');
        return redirect()->back();
    }

    public function destroy(Request $request)
    {
        $delete_data = OrderByDistrict::find($request->hidden_id);

        if ($delete_data) {
            $delete_data->delete();
            Toastr::success('Success', 'Data deleted successfully');
        } else {
            Toastr::error('Error', 'Data not found');
        }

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
        $products = OrderByDistrict::whereIn('id', $request->input('product_ids'))->update(['topsale' => $request->status]);
        return response()->json(['status' => 'success', 'message' => 'Hot deals product status change']);
    }
    public function update_feature(Request $request)
    {
        $products = OrderByDistrict::whereIn('id', $request->input('product_ids'))->update(['feature_product' => $request->status]);
        return response()->json(['status' => 'success', 'message' => 'Feature product status change']);
    }
    public function update_status(Request $request)
    {
        $products = OrderByDistrict::whereIn('id', $request->input('product_ids'))->update(['status' => $request->status]);
        return response()->json(['status' => 'success', 'message' => 'Product status change successfully']);
    }

    public function showorder(Request $request, $slug)
    {
        // if ($slug == 'all') {
        //     $order_status = (object) [
        //         'name' => 'All',
        //         'orders_count' => Order::count(),
        //     ];

        //     $show_data = Order::latest()->with('shipping', 'status', 'orderdetails');

        //     if ($request->keyword) {
        //         $show_data = $show_data->where(function ($query) use ($request) {
        //             $query->orWhere('invoice_id', 'LIKE', '%' . $request->keyword . '%')
        //                 ->orWhereHas('shipping', function ($subQuery) use ($request) {
        //                     $subQuery->where('phone', $request->keyword);
        //                 });
        //         });
        //     }

        //     $show_data = $show_data->paginate(10);
        // } else {
        //     $order_status = OrderStatus::where('slug', $slug)->withCount('orders')->firstOrFail();
        //     $show_data = Order::where('order_status', $order_status->id)
        //         ->latest()
        //         ->with('shipping', 'status')
        //         ->paginate(10);
        // }

        // $users = User::all();
        // $steadfast = Courierapi::where(['status' => 1, 'type' => 'steadfast'])->first();
        // $pathao_info = Courierapi::where(['status' => 1, 'type' => 'pathao'])
        //     ->select('id', 'type', 'url', 'token', 'status')
        //     ->first();

        // if ($pathao_info) {
        //     $response = Http::get($pathao_info->url . '/api/v1/countries/1/city-list');
        //     $pathaocities = $response->json();

        //     $response2 = Http::withHeaders([
        //         'Authorization' => 'Bearer ' . $pathao_info->token,
        //         'Content-Type' => 'application/json',
        //     ])->get($pathao_info->url . '/api/v1/stores');

        //     $pathaostore = $response2->json();
        // } else {
        //     $pathaocities = [];
        //     $pathaostore = [];
        // }
        $show_data = DB::table('orders as o')
            ->join('order_by_districts as d', 'o.district', '=', 'd.id')
            ->select('d.name', 'd.id', DB::raw('count(o.id) as total_orders'))
            ->groupBy('d.name', 'd.id')
            ->get();
        return view('backEnd.orderbydistrict.showorder', compact('show_data'));
    }


    public function singleDistrict($id)
    {
        // District এর অর্ডার গুলো আনছি
        $show_data = Order::where('district', $id)
            ->latest()
            ->with('shipping', 'status', 'orderdetails')
            ->paginate(10);

        return view('backEnd.orderbydistrict.singleDistrict', compact('show_data'));
    }
}
