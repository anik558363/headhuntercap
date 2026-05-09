<?php

namespace App\Http\Controllers\Admin;

use DB;
use Log;
use Str;
use Image;
use Toastr;
// use File;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class CategoryController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:category-list|category-create|category-edit|category-delete', ['only' => ['index', 'store']]);
        $this->middleware('permission:category-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:category-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:category-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $data = Category::orderBy('id', 'DESC')->with('category')->get();
        // return $data;
        return view('backEnd.category.index', compact('data'));
    }
    public function create()
    {
        $categories = Category::orderBy('id', 'DESC')->select('id', 'name')->get();
        return view('backEnd.category.create', compact('categories'));
    }
    public function store(Request $request)
    {



        $this->validate($request, [
            'name' => 'required',
            'image' => 'required',
            'banner_image' => 'required',
            // 'short_title' => 'required',
            'order_no' => 'nullable',
            'status' => 'required',

        ]);



        // image with intervention
        $image = $request->file('image');
        if ($image) {
            $name =  time() . '-' . $image->getClientOriginalName();
            $name = preg_replace('"\.(jpg|jpeg|png|webp)$"', '.webp', $name);
            $name = strtolower(preg_replace('/\s+/', '-', $name));
            $uploadpath = 'uploads/category/';
            $imageUrl = $uploadpath . $name;
            $img = Image::make($image->getRealPath());
            $img->encode('webp', 90);
            $width = "";
            $height = "";
            $img->height() > $img->width() ? $width = null : $height = null;
            $img->resize($width, $height, function ($constraint) {
                $constraint->aspectRatio();
            });
            $img->save($imageUrl);
        } else {
            $imageUrl = null;
        }
        

        $banner_image = $request->file('banner_image');
        if ($banner_image) {
            $name =  time() . '-banner_image' . '-' . $image->getClientOriginalName();
            $name = preg_replace('"\.(jpg|jpeg|png|webp)$"', '.webp', $name);
            $name = strtolower(preg_replace('/\s+/', '-', $name));
            $uploadpath = 'uploads/category/';
            $bannerUrl = $uploadpath . $name;
            $banner_im = Image::make($banner_image->getRealPath());
            $banner_im->encode('webp', 90);
            $width = "";
            $height = "";
            $banner_im->height() > $banner_im->width() ? $width = null : $height = null;
            $banner_im->resize($width, $height, function ($constraint) {
                $constraint->aspectRatio();
            });
            $banner_im->save($bannerUrl);
        } else {
            $bannerUrl = null;
        }




        $input = $request->all();
        $input['slug'] = strtolower(preg_replace('/\s+/', '-', $request->name));
        $input['slug'] = str_replace('/', '', $input['slug']);

        $input['parent_id'] = $request->parent_id ? $request->parent_id : 0;
        $input['front_view'] = $request->front_view ? 1 : 0;
        $input['order_no'] = $request->order_no;
        $input['image'] = $imageUrl;
        $input['banner_image'] = $bannerUrl;
        Category::create($input);
        Toastr::success('Success', 'Data insert successfully');
        return redirect()->route('categories.index');
    }

    public function edit($id)
    {
        $edit_data = Category::find($id);
        $categories = Category::select('id', 'name')->get();
        return view('backEnd.category.edit', compact('edit_data', 'categories'));
    }

    public function update(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',

            'short_title' => 'required',
            'order_no' => 'nullable',
            'status' => 'required',

        ]);




        $update_data = Category::find($request->id);
        $input = $request->all();


        $image = $request->file('image');
        if ($image) {
            // image with intervention
            $name =  time() . '-' . $image->getClientOriginalName();
            $name = preg_replace('"\.(jpg|jpeg|png|webp)$"', '.webp', $name);
            $name = strtolower(preg_replace('/\s+/', '-', $name));
            $uploadpath = 'uploads/category/';
            $imageUrl = $uploadpath . $name;
            $img = Image::make($image->getRealPath());
            $img->encode('webp', 90);
            $width = "";
            $height = "";
            $img->height() > $img->width() ? $width = null : $height = null;
            $img->resize($width, $height, function ($constraint) {
                $constraint->aspectRatio();
            });
            $img->save($imageUrl);
            $input['image'] = $imageUrl;
            File::delete($update_data->image);
        } else {
            $input['image'] = $update_data->image;
        }


        $banner_image = $request->file('banner_image');
        if ($banner_image) {
            // image with intervention
            $name =  time() . '-banner_image' . '-' . $banner_image->getClientOriginalName();
            $name = preg_replace('"\.(jpg|jpeg|png|webp)$"', '.webp', $name);
            $name = strtolower(preg_replace('/\s+/', '-', $name));
            $uploadpath = 'uploads/category/';
            $bannerUrl = $uploadpath . $name;
            $banner_im = Image::make($banner_image->getRealPath());
            $banner_im->encode('webp', 90);
            $width = "";
            $height = "";
            $banner_im->height() > $banner_im->width() ? $width = null : $height = null;
            $banner_im->resize($width, $height, function ($constraint) {
                $constraint->aspectRatio();
            });
            $banner_im->save($bannerUrl);
            $input['banner_image'] = $bannerUrl;
            File::delete($update_data->banner_image);
        } else {
            $input['banner_image'] = $update_data->banner_image;
        }




        $input['slug'] = strtolower(preg_replace('/\s+/', '-', $request->name));
        $input['slug'] = str_replace('/', '', $input['slug']);
        $input['order_no'] = $request->order_no;

        $input['parent_id'] = $request->parent_id ? $request->parent_id : 0;
        $input['front_view'] = $request->front_view ? 1 : 0;
        $input['status'] = $request->status ? 1 : 0;

        $update_data->update($input);

        Toastr::success('Success', 'Data update successfully');
        return redirect()->route('categories.index');
    }

    public function inactive(Request $request)
    {
        $inactive = Category::find($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success', 'Data inactive successfully');
        return redirect()->back();
    }
    public function active(Request $request)
    {
        $active = Category::find($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success', 'Data active successfully');
        return redirect()->back();
    }


    // public function destroy(Request $request)
    // {

    //       $hasSubCategories = DB::table('subcategories')
    //                         ->where('category_id', $request->hidden_id)
    //                         ->exists();
    //       $hasProducts = DB::table('products')
    //                         ->where('category_id', $request->hidden_id)
    //                         ->exists();

    //     if($hasProducts){
    //         Toastr::error('Error','This category has products');
    //         return redirect()->back();
    //     }
    //     if($hasSubCategories){
    //         Toastr::error('Error','This category has subcategories');
    //         return redirect()->back();
    //     }
    //     $delete_data = Category::find($request->hidden_id);
    //     $delete_data->delete();
    //     Toastr::success('Success','Data delete successfully');
    //     return redirect()->back();
    // }

    public function destroy(Request $request)
    {
        $category = Category::find($request->hidden_id);


        // dd($category->first());

        if (!$category) {
            Toastr::error('Error', 'Category not found');
            return redirect()->back();
        }

        // Check for subcategories
        $hasSubCategories = DB::table('subcategories')
            ->where('category_id', $request->hidden_id)
            ->exists();

        // Check for products
        $hasProducts = DB::table('products')
            ->where('category_id', $request->hidden_id)
            ->exists();

        if ($hasProducts) {
            Toastr::error('Error', 'This category has products');
            return redirect()->back();
        }

        if ($hasSubCategories) {
            Toastr::error('Error', 'This category has subcategories');
            return redirect()->back();
        }


        // ✅ Delete the image from local storage
        // if ($category->image) {

        //     dd(public_path($category->image));

        //     File::delete(public_path($category->image));

        //     Log::info("Deleted image: " . $category->image);
        // }

        $imagePath = str_replace('public/', '', $category->image);
        $fullPath = public_path($imagePath);

        if ($category->image && File::exists($fullPath)) {
            File::delete($fullPath);
            Log::info("Deleted image: " . $fullPath);
        }

        // Delete the category record
        $category->delete();

        Toastr::success('Success', 'Category and category image has been deleted');
        return redirect()->back();
    }
}
