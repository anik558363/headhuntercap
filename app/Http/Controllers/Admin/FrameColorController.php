<?php

namespace App\Http\Controllers\Admin;

use File;
use Image;
use Toastr;
use App\Models\Color;
use App\Models\FrameColor;
use Illuminate\Http\Request;
use App\Models\BannerCategory;
use App\Http\Controllers\Controller;

class FrameColorController extends Controller
{
    // function __construct()
    // {
    //      $this->middleware('permission:banner-list|banner-create|banner-edit|banner-delete', ['only' => ['index','store']]);
    //      $this->middleware('permission:banner-create', ['only' => ['create','store']]);
    //      $this->middleware('permission:banner-edit', ['only' => ['edit','update']]);
    //      $this->middleware('permission:banner-delete', ['only' => ['destroy']]);
    // }

    public function index(Request $request)
    {



        $data = FrameColor::orderBy('id', 'DESC')->get();

        return view('backEnd.framecolor.index', compact('data'));
    }

    public function create()
    {

        $categories = Color::orderBy('id', 'DESC')->select('id', 'colorName')->get();

        return view('backEnd.framecolor.create', compact('categories'));
    }
    public function store(Request $request)
    {


        $this->validate($request, [
            'name' => 'required',

        ]);
        // image with intervention
        $file = $request->file('image');
        $name = time() . $file->getClientOriginalName();
        $uploadPath = 'public/uploads/framecolor/';
        $file->move($uploadPath, $name);
        $fileUrl = $uploadPath . $name;

        $input = $request->all();
        $input['status'] = $request->status ? 1 : 0;
        $input['image'] = $fileUrl;
        FrameColor::create($input);
        Toastr::success('Success', 'Data insert successfully');
        return redirect()->route('frame_color.index');
    }

    public function edit($id)
    {
        $edit_data = FrameColor::find($id);
        $categories = Color::select('id', 'colorName')->get();
        return view('backEnd.framecolor.edit', compact('edit_data', 'categories'));
    }

    public function update(Request $request)
    {



        $this->validate($request, [
            'name' => 'required',

        ]);

        $update_data = FrameColor::find($request->id);


        $input = $request->all();

        $input['status'] = $request->status ? 1 : 0;

        $image = $request->file('image');
        if ($image) {

            $name = time() . $image->getClientOriginalName();
            $uploadPath = 'public/uploads/framecolor/';
            $image->move($uploadPath, $name);
            $fileUrl = $uploadPath . $name;


            $input['image'] = $fileUrl;


            if (file_exists(public_path($update_data->image))) {
                File::delete(public_path($update_data->image));
            }
        } else {

            $input['image'] = $update_data->image;
        }


        $input['status'] = $request->status ? 1 : 0;

        $update_data->update($input);


        Toastr::success('Success', 'Data updated successfully');
        return redirect()->route('frame_color.index');
    }


    public function inactive(Request $request)
    {
        $inactive = FrameColor::find($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success', 'Data inactive successfully');
        return redirect()->back();
    }
    public function active(Request $request)
    {
        $active = FrameColor::find($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success', 'Data active successfully');
        return redirect()->back();
    }
    public function destroy(Request $request)
    {
        $delete_data = FrameColor::find($request->hidden_id);

        File::delete($delete_data->image);

        $delete_data->delete();
        Toastr::success('Success', 'Data delete successfully');
        return redirect()->back();
    }
}
