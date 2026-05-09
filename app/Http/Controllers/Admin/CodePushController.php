<?php

namespace App\Http\Controllers\admin;

use App\Models\Injector;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;

class CodePushController extends Controller
{
    public function index()
    {
        $data = Injector::first();

        return view('backEnd.injector.index', ['data' => $data]);
    }

    public function update(Request $request)
    {

        $update_data = Injector::find($request->id);
        $input = $request->all();
        $input['status'] = $request->status ? 1 : 0;
        $update_data->update($input);

        Toastr::success('Success', 'Data update successfully');
        return redirect()->back();
    }
}
