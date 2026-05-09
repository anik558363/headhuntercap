<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Toastr;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $allCoupons = Coupon::all();
         return view('backEnd.coupon.index',compact('allCoupons'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
         return view('backEnd.coupon.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
     public function store(Request $request)
        {
          
            $validatedData = $request->validate([
                'code' => 'required|string|max:255|unique:coupons,code',
                'discount_type' => 'required|in:percent,amount',
                'discount' => 'required|numeric|min:0',
                'limit_per_user' => 'required|integer|min:1',
                'total_use_limit' => 'required|integer|min:1',
                'expire_date' => 'required|date|after:today',
                'description' => 'required|string|max:500',
            ]);
        
           
            Coupon::create([
                'code' => $validatedData['code'],
                'discount_type' => $validatedData['discount_type'],
                'discount' => $validatedData['discount'],
                'limit_per_user' => $validatedData['limit_per_user'],
                'total_use_limit' => $validatedData['total_use_limit'],
                'available_limit' => $validatedData['total_use_limit'],
                'expire_date' => $validatedData['expire_date'],
                'description' => $validatedData['description'],
            ]);
        
            Toastr::success('Success','Data insert successfully');
            return redirect()->route('coupon.index');
        }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $edit_data = Coupon::find($id);
       
        return view('backEnd.coupon.edit',compact('edit_data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
        {
            
            $validatedData = $request->validate([
                'code' => 'required|string|max:255|unique:coupons,code,' . $id,
                'discount_type' => 'required|in:percent,amount',
                'discount' => 'required|numeric|min:0',
                'limit_per_user' => 'required|integer|min:1',
                'total_use_limit' => 'required|integer|min:1',
                'expire_date' => 'required|date|after:today',
                'status' => 'required|in:1,2,3',
                'description' => 'required|string|max:500',
            ]);
           
            $coupon = Coupon::findOrFail($id);
            $coupon->update([
                'code' => $validatedData['code'],
                'discount_type' => $validatedData['discount_type'],
                'discount' => $validatedData['discount'],
                'limit_per_user' => $validatedData['limit_per_user'],
                'total_use_limit' => $validatedData['total_use_limit'],
                'expire_date' => $validatedData['expire_date'],
                'status' => $validatedData['status'],
                'description' => $validatedData['description'],
            ]);
        
           Toastr::success('Success','Data insert successfully');
            return redirect()->route('coupon.index');
        }


    public function inactive(Request $request)
    {
        $inactive = Package::find($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success','Data inactive successfully');
        return redirect()->back();
    }
    public function active(Request $request)
    {
        $active = Package::find($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success','Data active successfully');
        return redirect()->back();
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $delete_data = Coupon::find($id);
        $delete_data->delete();
        Toastr::success('Success','Data delete successfully');
        return redirect()->back();
    }
}
