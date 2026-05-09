<?php

namespace App\Http\Controllers\Frontend;

use DB;

use Str;
use Auth;
use Cart;
use Hash;
use Mail;
use App\Models\Order;
use App\Models\Review;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Customer;
use App\Models\District;
use App\Models\Shipping;
use App\Models\SmsGateway;
use App\Models\OrderDetails;
use Illuminate\Http\Request;
// use Session;
use App\Models\GeneralSetting;
use App\Models\PaymentGateway;
use App\Models\ShippingCharge;
use App\Models\OrderByDistrict;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Http;
use App\Models\IncompleteOrder;

use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Session;
use shurjopayv2\ShurjopayLaravelPackage8\Http\Controllers\ShurjopayController;


class CustomerController extends Controller
{
    function __construct()
    {
        $this->middleware('customer', ['except' => ['register', 'store', 'verify', 'resendotp', 'account_verify', 'login', 'signin', 'logout', 'checkout', 'forgot_password', 'forgot_verify', 'forgot_reset', 'forgot_store', 'forgot_resend', 'order_save', 'order_success', 'order_track', 'order_track_result']]);
    }

    public function review(Request $request)
    {
        $this->validate($request, [
            'ratting' => 'required',
            'review' => 'required',
        ]);

        // data save
        $review              =   new Review();
        $review->name        =   Auth::guard('customer')->user()->name ? Auth::guard('customer')->user()->name : 'N / A';
        $review->email       =   Auth::guard('customer')->user()->email ? Auth::guard('customer')->user()->email : 'N / A';
        $review->product_id  =   $request->product_id;
        $review->review      =   $request->review;
        $review->ratting     =   $request->ratting;
        $review->customer_id =   Auth::guard('customer')->user()->id;
        $review->status      =   'pending';
        $review->save();

        Toastr::success('Thanks, Your review send successfully', 'Success!');
        return redirect()->back();
    }

    public function login()
    {
        return view('frontEnd.layouts.customer.login');
    }

    public function signin(Request $request)
    {
        $auth_check = Customer::where('phone', $request->phone)->first();
        if ($auth_check) {
            if (Auth::guard('customer')->attempt(['phone' => $request->phone, 'password' => $request->password])) {
                Toastr::success('You are login successfully', 'success!');
                if (Cart::instance('shopping')->count() > 0) {
                    return redirect()->route('customer.checkout');
                }
                return redirect()->intended('customer/account');
            }
            Toastr::error('message', 'Opps! your phone or password wrong');
            return redirect()->back();
        } else {
            Toastr::error('message', 'Sorry! You have no account');
            return redirect()->back();
        }
    }

    public function register()
    {
        return view('frontEnd.layouts.customer.register');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name'    => 'required',
            'phone'    => 'required|unique:customers',
            'password' => 'required|min:6'
        ]);

        $last_id = Customer::orderBy('id', 'desc')->first();
        $last_id = $last_id ? $last_id->id + 1 : 1;
        $store              = new Customer();
        $store->name        = $request->name;
        $store->slug        = strtolower(Str::slug($request->name . '-' . $last_id));
        $store->phone       = $request->phone;
        $store->email       = $request->email;
        $store->password    = bcrypt($request->password);
        $store->verify      = 1;
        $store->status      = 'active';
        $store->save();

        Toastr::success('Success', 'Account Create Successfully');
        return redirect()->route('customer.login');
    }
    public function verify()
    {
        return view('frontEnd.layouts.customer.verify');
    }
    public function resendotp(Request $request)
    {
        $customer_info = Customer::where('phone', session::get('verify_phone'))->first();
        $customer_info->verify = rand(1111, 9999);
        $customer_info->save();
        $site_setting = GeneralSetting::where('status', 1)->first();
        $sms_gateway = SmsGateway::where('status', 1)->first();
        if ($sms_gateway) {
            $url = "$sms_gateway->url";
            $data = [
                "api_key" => "$sms_gateway->api_key",
                "contacts" => $customer_info->phone,
                "type" => 'text',
                "senderid" => "$sms_gateway->serderid",
                "msg" => "Dear $customer_info->name!\r\nYour account verify OTP is $customer_info->verify \r\nThank you for using $site_setting->name"
            ];
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
            curl_close($ch);
        }
        Toastr::success('Success', 'Resend code send successfully');
        return redirect()->back();
    }
    public function account_verify(Request $request)
    {
        $this->validate($request, [
            'otp' => 'required',
        ]);
        $customer_info = Customer::where('phone', session::get('verify_phone'))->first();
        if ($customer_info->verify != $request->otp) {
            Toastr::error('Success', 'Your OTP not match');
            return redirect()->back();
        }

        $customer_info->verify = 1;
        $customer_info->status = 'active';
        $customer_info->save();
        Auth::guard('customer')->loginUsingId($customer_info->id);
        return redirect()->route('customer.account');
    }
    public function forgot_password()
    {
        return view('frontEnd.layouts.customer.forgot_password');
    }

    public function forgot_verify(Request $request)
    {
        $customer_info = Customer::where('phone', $request->phone)->first();
        if (!$customer_info) {
            Toastr::error('Your phone number not found');
            return back();
        }
        $customer_info->forgot = rand(1111, 9999);
        $customer_info->save();
        $site_setting = GeneralSetting::where('status', 1)->first();
        $sms_gateway = SmsGateway::where(['status' => 1, 'forget_pass' => 1])->first();
        if ($sms_gateway) {
            $url = "$sms_gateway->url";
            $data = [
                "api_key" => "$sms_gateway->api_key",
                "contacts" => $customer_info->phone,
                "type" => 'text',
                "senderid" => "$sms_gateway->serderid",
                "msg" => "Dear $customer_info->name!\r\nYour forgot password verify OTP is $customer_info->forgot \r\nThank you for using $site_setting->name"
            ];
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
            curl_close($ch);
        }

        session::put('verify_phone', $request->phone);
        Toastr::success('Your account register successfully');
        return redirect()->route('customer.forgot.reset');
    }

    public function forgot_resend(Request $request)
    {
        $customer_info = Customer::where('phone', session::get('verify_phone'))->first();
        $customer_info->forgot = rand(1111, 9999);
        $customer_info->save();
        $site_setting = GeneralSetting::where('status', 1)->first();
        $sms_gateway = SmsGateway::where(['status' => 1])->first();
        if ($sms_gateway) {
            $url = "$sms_gateway->url";
            $data = [
                "api_key" => "$sms_gateway->api_key",
                "contacts" => $customer_info->phone,
                "type" => 'text',
                "senderid" => "$sms_gateway->serderid",
                "msg" => "Dear $customer_info->name!\r\nYour forgot password verify OTP is $customer_info->forgot \r\nThank you for using $site_setting->name"
            ];
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
            curl_close($ch);
        }

        Toastr::success('Success', 'Resend code send successfully');
        return redirect()->back();
    }
    public function forgot_reset()
    {
        if (!Session::get('verify_phone')) {
            Toastr::error('Something wrong please try again');
            return redirect()->route('customer.forgot.password');
        };
        return view('frontEnd.layouts.customer.forgot_reset');
    }
    public function forgot_store(Request $request)
    {

        $customer_info = Customer::where('phone', session::get('verify_phone'))->first();

        if ($customer_info->forgot != $request->otp) {
            Toastr::error('Success', 'Your OTP not match');
            return redirect()->back();
        }

        $customer_info->forgot = 1;
        $customer_info->password = bcrypt($request->password);
        $customer_info->save();
        if (Auth::guard('customer')->attempt(['phone' => $customer_info->phone, 'password' => $request->password])) {
            Session::forget('verify_phone');
            Toastr::success('You are login successfully', 'success!');
            return redirect()->intended('customer/account');
        }
    }
    public function account()
    {
        return view('frontEnd.layouts.customer.account');
    }
    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        Toastr::success('You are logout successfully', 'success!');
        return redirect()->route('customer.login');
    }
    public function checkout()
    {
        // dd("??");

        $shippingcharge = ShippingCharge::where('status', 1)->where('front_view', 1)->get();
        $select_charge = ShippingCharge::where('status', 1)->first();
        $bkash_gateway = PaymentGateway::where(['status' => 1, 'type' => 'bkash'])->first();
        $shurjopay_gateway = PaymentGateway::where(['status' => 1, 'type' => 'shurjopay'])->first();

      $district = OrderByDistrict::where('status', 1)
              ->orderByRaw('LOWER(name) asc')
              ->get();




        Session::put('shipping', $select_charge->amount);

        // dd($shurjopay_gateway);
        return view('frontEnd.layouts.customer.checkout', compact('district', 'shippingcharge', 'bkash_gateway', 'shurjopay_gateway'));
    }


    public function order_save(Request $request)
    {
        
     

        $ip_add = $request->getClientIP();


        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'area' => 'required',
            'district' => 'required',
        ]);
        if (Cart::instance('shopping')->count() <= 0) {
            Toastr::error('Your shopping empty', 'Failed!');
            return redirect()->back();
        }



        $subtotal = Cart::instance('shopping')->subtotal();
        $subtotal = str_replace(',', '', $subtotal);
        $subtotal = str_replace('.00', '', $subtotal);
        $discount = Session::get('discount');

        $shippingfee  = Session::get('shipping');

        $shipping_area  = ShippingCharge::where('id', $request->area)->first();
        
       

        if (Auth::guard('customer')->user()) {
            $customer_id = Auth::guard('customer')->user()->id;
        } else {
            $exits_customer = Customer::where('phone', $request->phone)->select('phone', 'id')->first();
            if ($exits_customer) {
                $customer_id = $exits_customer->id;
            } else {
                $password = rand(111111, 999999);
                $store              = new Customer();
                $store->name        = $request->name;
                $store->slug        = $request->name;
                $store->ip_address  = $ip_add;
                $store->phone       = $request->phone;
                $store->email       = $request->email;
                $store->password    = bcrypt($password);
                $store->verify      = 1;
                $store->status      = 'active';
                $store->save();
                $customer_id = $store->id;
            }
        }

        
        // Wrap all database operations in a transaction for performance and data integrity
        \DB::transaction(function() use ($request, $ip_add, $customer_id, $subtotal, $shippingfee, $discount, $shipping_area, &$order) {
            // order data save
            $order                   = new Order();
            $order->invoice_id       = rand(11111, 99999);
            $order->ip_address       = $ip_add;

            $order->amount           = ($subtotal + $shippingfee) - $discount;
            $order->discount         = $discount ? $discount : 0;
            $order->shipping_charge  = $shippingfee;
            $order->customer_id      =  $customer_id;
            $order->order_status     = 1;
            $order->note             = $request->note;
            $order->district         = $request->district;
            $order->save();



            // payment data save
            $payment                 = new Payment();
            $payment->order_id       = $order->id;
            $payment->customer_id    = $customer_id;
            $payment->payment_method = $request->payment_method;
            $payment->amount         = $order->amount;
            $payment->payment_status = 'pending';
            $payment->save();

            $additional_cost = 0;
            $cod = 0;
            $courier_cost = 0;
            $addi_percentage = 0;


            // Prepare bulk data for order_details and product stock updates
            $orderDetailsData = [];
            $productQuantities = [];
            
            foreach (Cart::instance('shopping')->content() as $cart) {
                // Aggregate costs
                $additional_cost += $cart->options->additional_cost;
                $cod += $cart->options->cod;
                $courier_cost += $cart->options->courier_cost;
                $addi_percentage += $cart->options->addi_percentage;

                // Prepare order details data for bulk insert
                $externalProductId = $cart->options->external_product_id ?? null;
                if (!$externalProductId && is_string($cart->id) && Str::startsWith($cart->id, 'api-')) {
                    $externalProductId = (int) preg_replace('/\D+/', '', $cart->id);
                }
                $productId = $externalProductId ?: $cart->id;
                
                $photoPaths = json_encode($cart->options->photos, JSON_UNESCAPED_SLASHES);
                
                $orderDetailsData[] = [
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'product_name' => $cart->name,
                    'purchase_price' => $cart->options->purchase_price,
                    'additional_cost' => $cart->options->additional_cost,
                    'addi_percentage' => $cart->options->addi_percentage,
                    'cod' => $cart->options->cod,
                    'cod_value' => $cart->options->cod_value,
                    'courier_cost' => $cart->options->courier_cost,
                    'product_size_id' => $cart->options->product_size_id ?? null,
                    'product_color_id' => $cart->options->product_color_id ?? null,
                    'product_color' => $cart->options->product_color,
                    'product_size' => $cart->options->product_size,
                    'image_color' => $cart->options->image_color,
                    'writing' => $cart->options->writing,
                    'order_note' => $cart->options->order_note,
                    'photos' => $photoPaths,
                    'sale_price' => $cart->price,
                    'qty' => $cart->qty,
                    'image' => $cart->options->image,
                    'product_sku' => $cart->options->sku ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                // Aggregate product quantities for stock update
                if (is_string($productId) && Str::startsWith($productId, 'api-')) {
                    $productId = (int) preg_replace('/\D+/', '', $productId);
                }
                
                if (isset($productQuantities[$productId])) {
                    $productQuantities[$productId] += $cart->qty;
                } else {
                    $productQuantities[$productId] = $cart->qty;
                }
            }

            // Bulk insert order details (1 query instead of N queries)
            OrderDetails::insert($orderDetailsData);




            // shipping data save
            $shipping              =   new Shipping();
            $shipping->order_id    =   $order->id;
            $shipping->customer_id =   $customer_id;
            $shipping->name        =   $request->name;
            $shipping->email        =   $request->email;
            $shipping->phone       =   $request->phone;
            $shipping->address     =   $request->address;
            $shipping->additional_cost     =   $additional_cost;
            $shipping->cod     =   $cod;
            $shipping->courier_cost     =   $courier_cost;
            $shipping->ip_address     =   $ip_add;
            $shipping->area        =   $shipping_area->name;
            $shipping->save();


            // Update product stock in bulk (1 query instead of N queries)
            if (!empty($productQuantities)) {
                $productIds = array_keys($productQuantities);
                $products = Product::whereIn('id', $productIds)->get();
                
                foreach ($products as $product) {
                    $totalQty = $productQuantities[$product->id];
                    if ($product->stock >= $totalQty) {
                        $product->stock -= $totalQty;
                        $product->save();
                    }
                }
            }
            
            
            // Clean up incomplete orders
            IncompleteOrder::where('phone', $request->phone)
                ->where('ip_address', $request->ip())
                ->where('status', 'Incomplete')
                ->where('created_at', '>=', now()->subMinutes(5))
                ->delete();
        });



        Cart::instance('shopping')->destroy();
        Session::forget('discount');



        // Toastr::success('Thanks, Your order place successfully', 'Success!');
        
        //  show message withOut popUp
         return redirect('customer/order-success/');
        
        // Prepare SMS data for sending after response
        $sms_data = [
            'customer_name' => $request->name,
            'customer_phone' => $request->phone,
        ];

        if ($request->payment_method == 'bkash') {
            return redirect('/bkash/checkout-url/create?order_id=' . $order->id);
        } elseif ($request->payment_method == 'shurjopay') {
            $info = array(
                'currency' => "BDT",
                'amount' => $order->amount,
                'order_id' => uniqid(),
                'discsount_amount' => 0,
                'disc_percent' => 0,
                'client_ip' => $request->ip(),
                'customer_name' =>  $request->name,
                'customer_phone' => $request->phone,
                'email' => "customer@gmail.com",
                'customer_address' => $request->address,
                'customer_city' => $request->area,
                'customer_state' => $request->area,
                'customer_postcode' => "1212",
                'customer_country' => "BD",
                'value1' => $order->id
            );
            $shurjopay_service = new ShurjopayController();
            return $shurjopay_service->checkout($info);
        } else {
            // Check if request is AJAX
            if ($request->ajax() || $request->wantsJson()) {
                // Send response immediately to user
                $response = response()->json([
                    'success' => true,
                    'message' => 'ধন্যবাদ, আপনার অর্ডারটি সফলভাবে সম্পন্ন হয়েছে!',
                    'order_id' => $order->id
                ]);
                
                // Send SMS AFTER response is sent to client
                // This prevents SMS gateway latency from blocking the user
                register_shutdown_function(function() use ($sms_data) {
                    $site_setting = GeneralSetting::where('status', 1)->first();
                    $sms_gateway = SmsGateway::where(['status' => 1, 'order' => '1'])->first();
                    
                    if ($sms_gateway) {
                        $url = "$sms_gateway->url";
                        $data = [
                            "api_key" => "$sms_gateway->api_key",
                            "contacts" => $sms_data['customer_phone'],
                            "type" => 'text',
                            "senderid" => "$sms_gateway->serderid",
                            "msg" => "Dear {$sms_data['customer_name']}!\r\nYour order has been successfully placed. check your customer panel on our website to know more about your order. Thank you for using $site_setting->name"
                        ];
                        
                        $ch = curl_init();
                        curl_setopt($ch, CURLOPT_URL, $url);
                        curl_setopt($ch, CURLOPT_POST, 1);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        curl_setopt($ch, CURLOPT_TIMEOUT, 5); // 5 second timeout
                        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3); // 3 second connection timeout
                        $response = curl_exec($ch);
                        curl_close($ch);
                    }
                });
                
                return $response;
            }
            
            // For non-AJAX requests, send SMS synchronously before redirect
            $site_setting = GeneralSetting::where('status', 1)->first();
            $sms_gateway = SmsGateway::where(['status' => 1, 'order' => '1'])->first();
            if ($sms_gateway) {
                $url = "$sms_gateway->url";
                $data = [
                    "api_key" => "$sms_gateway->api_key",
                    "contacts" => $request->phone,
                    "type" => 'text',
                    "senderid" => "$sms_gateway->serderid",
                    "msg" => "Dear $request->name!\r\nYour order has been successfully placed. check your customer panel on our website to know more about your order. Thank you for using $site_setting->name"
                ];
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_TIMEOUT, 5); // 5 second timeout
                curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3); // 3 second connection timeout
                $response = curl_exec($ch);
                curl_close($ch);
            }
            
            // Traditional redirect for non-AJAX requests
            return redirect('customer/order-success/');
        }
    }


    public function orders()
    {
        $orders = Order::where('customer_id', Auth::guard('customer')->user()->id)->with('status')->latest()->get();
        return view('frontEnd.layouts.customer.orders', compact('orders'));
    }
    public function order_success()
    {
        // $order = Order::where('id', $id)->firstOrFail();
        return view('frontEnd.layouts.customer.order_success');
    }
    public function invoice(Request $request)
    {
        $order = Order::where(['id' => $request->id, 'customer_id' => Auth::guard('customer')->user()->id])->with('orderdetails', 'payment', 'shipping', 'customer')->firstOrFail();
        return view('frontEnd.layouts.customer.invoice', compact('order'));
    }
    public function order_note(Request $request)
    {
        $order = Order::where(['id' => $request->id, 'customer_id' => Auth::guard('customer')->user()->id])->firstOrFail();
        return view('frontEnd.layouts.customer.order_note', compact('order'));
    }
    public function profile_edit(Request $request)
    {
        $profile_edit = Customer::where(['id' => Auth::guard('customer')->user()->id])->firstOrFail();
        $districts = District::distinct()->select('district')->get();
        $areas = District::where(['district' => $profile_edit->district])->select('area_name', 'id')->get();
        return view('frontEnd.layouts.customer.profile_edit', compact('profile_edit', 'districts', 'areas'));
    }
    public function profile_update(Request $request)
    {
        $update_data = Customer::where(['id' => Auth::guard('customer')->user()->id])->firstOrFail();

        $image = $request->file('image');
        if ($image) {
            // image with intervention
            $name =  time() . '-' . $image->getClientOriginalName();
            $name = preg_replace('"\.(jpg|jpeg|png|webp)$"', '.webp', $name);
            $name = strtolower(Str::slug($name));
            $uploadpath = 'public/uploads/customer/';
            $imageUrl = $uploadpath . $name;
            $img = Image::make($image->getRealPath());
            $img->encode('webp', 90);
            $width = 120;
            $height = 120;
            $img->resize($width, $height);
            $img->save($imageUrl);
        } else {
            $imageUrl = $update_data->image;
        }

        $update_data->name        =   $request->name;
        $update_data->phone       =   $request->phone;
        $update_data->email       =   $request->email;
        $update_data->address     =   $request->address;
        $update_data->district    =   $request->district;
        $update_data->area        =   $request->area;
        $update_data->image       =   $imageUrl;
        $update_data->save();

        Toastr::success('Your profile update successfully', 'Success!');
        return redirect()->route('customer.account');
    }

    public function order_track()
    {
        return view('frontEnd.layouts.customer.order_track');
    }

    public function order_track_result(Request $request)
    {

        $phone = $request->phone;
        $invoice_id = $request->invoice_id;

        if ($phone != null && $invoice_id == null) {
            $order = DB::table('orders')
                ->join('shippings', 'orders.id', '=', 'shippings.order_id')
                ->where(['shippings.phone' => $request->phone])
                ->get();
        } else if ($invoice_id && $phone) {
            $order = DB::table('orders')
                ->join('shippings', 'orders.id', '=', 'shippings.order_id')
                ->where(['orders.invoice_id' => $request->invoice_id, 'shippings.phone' => $request->phone])
                ->get();
        }

        if ($order->count() == 0) {

            Toastr::error('message', 'Something Went Wrong !');
            return redirect()->back();
        }

        //   return $order->count();



        return view('frontEnd.layouts.customer.tracking_result', compact('order'));
    }


    public function change_pass()
    {
        return view('frontEnd.layouts.customer.change_password');
    }

    public function password_update(Request $request)
    {
        $this->validate($request, [
            'old_password' => 'required',
            'new_password' => 'required',
            'confirm_password' => 'required_with:new_password|same:new_password|'
        ]);

        $customer = Customer::find(Auth::guard('customer')->user()->id);
        $hashPass = $customer->password;

        if (Hash::check($request->old_password, $hashPass)) {

            $customer->fill([
                'password' => Hash::make($request->new_password)
            ])->save();

            Toastr::success('Success', 'Password changed successfully!');
            return redirect()->route('customer.account');
        } else {
            Toastr::error('Failed', 'Old password not match!');
            return redirect()->back();
        }
    }


    public function email_store(Request $request)
    {

        dd($request->all());

        $this->validate($request, [
            'name'    => 'required',
            'phone'    => 'required|unique:customers',
            'password' => 'required|min:6'
        ]);

        $last_id = Customer::orderBy('id', 'desc')->first();
        $last_id = $last_id ? $last_id->id + 1 : 1;
        $store              = new Customer();
        $store->name        = $request->name;
        $store->slug        = strtolower(Str::slug($request->name . '-' . $last_id));
        $store->phone       = $request->phone;
        $store->email       = $request->email;
        $store->password    = bcrypt($request->password);
        $store->verify      = 1;
        $store->status      = 'active';
        $store->save();

        Toastr::success('Success', 'Account Create Successfully');
        return redirect()->route('customer.login');
    }
}
