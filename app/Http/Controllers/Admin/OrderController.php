<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\District;
use App\Models\OrderStatus;
use App\Models\Order;
use App\Models\OrderDetails;

use App\Models\Shipping;
use App\Models\ShippingCharge;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\Courierapi;
use App\Models\OrderByDistrict;
use Session;
use Cart;
use Toastr;
use Mail;
use DB;
use Illuminate\Support\Facades\File;
use App\Models\IncompleteOrder;




class OrderController extends Controller
{

    public function index($slug, Request $request)
    {
        // Base query (common for all)
        $query = Order::latest()->with('shipping', 'status', 'orderdetails', 'user', 'product', 'product.image');

        if ($slug === 'all') {
            $order_status = (object) [
                'name' => 'All',
                'orders_count' => Order::count(),
            ];
        } else {
            // Specific status
            $order_status = OrderStatus::where('slug', $slug)
                ->withCount('orders')
                ->firstOrFail();

            $query->where('order_status', $order_status->id);
        }

        // ЁЯФН Keyword Search (invoice / phone / name) тАФ рж╕ржм slug-ржПржЗ ржХрж╛ржЬ ржХрж░ржмрзЗ
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('invoice_id', 'LIKE', "%{$keyword}%")
                    ->orWhereHas('shipping', function ($sub) use ($keyword) {
                        $sub->where('phone', 'LIKE', "%{$keyword}%")
                            ->orWhere('name', 'LIKE', "%{$keyword}%");
                    });
            });
        }

        // ЁЯУЕ Date Range Filter (updated_at) тАФ рж╕ржм slug-ржПржЗ ржХрж╛ржЬ ржХрж░ржмрзЗ
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('updated_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
            ]);
        } elseif ($request->filled('start_date')) {
            $query->whereDate('updated_at', '>=', $request->start_date);
        } elseif ($request->filled('end_date')) {
            $query->whereDate('updated_at', '<=', $request->end_date);
        }

        // тЬЕ Pagination keeps tab + filters
        $show_data = $query->paginate(100)->withQueryString();

        $users = User::get();
        $steadfast = Courierapi::where(['status' => 1, 'type' => 'steadfast'])->first();
        $pathao_info = Courierapi::where(['status' => 1, 'type' => 'pathao'])
            ->select('id', 'type', 'url', 'token', 'status')
            ->first();

        // pathao courier
        if ($pathao_info) {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $pathao_info->token,
                'Content-Type' => 'application/json',
            ])->get($pathao_info->url . '/aladdin/api/v1/city-list');

            $pathaocities = $response->json();

            $response2 = Http::withHeaders([
                'Authorization' => 'Bearer ' . $pathao_info->token,
                'Content-Type' => 'application/json',
            ])->get($pathao_info->url . '/aladdin/api/v1/stores');
            $pathaostore = $response2->json();
        } else {
            $pathaocities = [];
            $pathaostore = [];
        }

        // slug ржнрж┐ржЙрждрзЗ ржкрж╛ржарж┐рзЯрзЗ ржжрж╛ржУ (ржЗржЪрзНржЫрж╛ ржХрж░рж▓рзЗ)
        return view('backEnd.order.index', compact(
            'show_data',
            'order_status',
            'users',
            'steadfast',
            'pathaostore',
            'pathaocities',
            'slug'
        ));
    }



    public function pathaocity(Request $request)
    {
        $pathao_info = Courierapi::where(['status' => 1, 'type' => 'pathao'])
            ->select('id', 'type', 'url', 'token', 'status')
            ->first();

        if ($pathao_info) {
            $headers = [
                'Authorization' => 'Bearer ' . $pathao_info->token,
                'Content-Type' => 'application/json',
            ];

            $response = Http::withHeaders($headers)
                ->get($pathao_info->url . '/aladdin/api/v1/cities/' . $request->city_id . '/zone-list');

            $pathaozones = $response->json();

            return response()->json($pathaozones);
        } else {
            return response()->json([]);
        }
    }

    public function pathaozone(Request $request)
    {
        $pathao_info = Courierapi::where([
            'status' => 1,
            'type' => 'pathao'
        ])->select('id', 'type', 'url', 'token', 'status')->first();

        if ($pathao_info) {
            $headers = [
                'Authorization' => 'Bearer ' . $pathao_info->token,
                'Content-Type' => 'application/json',
            ];

            $response = Http::withHeaders($headers)
                ->get($pathao_info->url . '/aladdin/api/v1/zones/' . $request->zone_id . '/area-list');

            $pathaoareas = $response->json();

            return response()->json($pathaoareas);
        } else {
            return response()->json([]);
        }
    }


    public function order_pathao(Request $request)
    {
        $orders_id = $request->order_ids;

        foreach ($orders_id as $order_id) {
            $order = Order::with('shipping')->find($order_id);
            $order_count = OrderDetails::select('order_id')->where('order_id', $order->id)->count();

            // pathao
            $pathao_info = Courierapi::where(['status' => 1, 'type' => 'pathao'])->select('id', 'type', 'url', 'token', 'status')->first();
            if ($pathao_info) {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $pathao_info->token,
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])->post($pathao_info->url . '/aladdin/api/v1/orders', [
                    'store_id' => $request->pathaostore,
                    'merchant_order_id' => $order->invoice_id,
                    'sender_name' => 'Test',
                    'sender_phone' => $order->shipping ? $order->shipping->phone : '',
                    'recipient_name' => $order->shipping ? $order->shipping->name : '',
                    'recipient_phone' => $order->shipping ? $order->shipping->phone : '',
                    'recipient_address' => $order->shipping ? $order->shipping->address : '',
                    'recipient_city' => $request->pathaocity,
                    'recipient_zone' => $request->pathaozone,
                    'recipient_area' => $request->pathaoarea,
                    'delivery_type' => 48,
                    'item_type' => 2,
                    'special_instruction' => 'Special note- product must be check after delivery',
                    'item_quantity' => 1,
                    'item_weight' => 0.5,
                    'amount_to_collect' => round($order->amount),
                    'item_description' => 'Special note- product must be check after delivery',
                ]);

                if ($response->status() == '200') {
                    $responseData = $response->json();
                    $consignmentId = $responseData['data']['consignment_id'] ?? 'N/A';
                    Toastr::success($consignmentId, 'Courier Tracking ID');
                    return response()->json(['status' => 'success', 'message' => $consignmentId]);
                } else {
                    $responseData = $response->json();
                    $errorMessage = $responseData['message'] ?? 'Courier Order Failed';
                    Toastr::error($errorMessage, 'Courier Order Failed');
                    return response()->json(['status' => 'failed', 'message' => $errorMessage]);
                }
            }
        }
        return redirect()->back();
    }

    public function invoice($invoice_id)
    {
        $order = Order::where(['invoice_id' => $invoice_id])->with('orderdetails', 'payment', 'shipping', 'customer')->firstOrFail();
        // dd($order);
        return view('backEnd.order.invoice', compact('order'));
    }

    public function process($invoice_id)
    {
        $data = Order::where(['invoice_id' => $invoice_id])->select('id', 'invoice_id', 'order_status')->with('orderdetails')->first();
        $shippingcharge = ShippingCharge::where('status', 1)->get();



        return view('backEnd.order.process', compact('data', 'shippingcharge'));
    }

    public function order_process(Request $request)
    {

        // dd($request->all());

        $link = OrderStatus::find($request->status)->slug;
        $order = Order::find($request->id);
        $courier = $order->order_status;
        $order->order_status = $request->status;
        $order->admin_note = $request->admin_note;
        $order->save();

        $shipping_update = Shipping::where('order_id', $order->id)->first();
        $shippingfee = ShippingCharge::find($request->area);
        if ($shippingfee->name != $request->area) {
            if ($order->shipping_charge > $shippingfee->amount) {
                $total = $order->amount + ($shippingfee->amount - $order->shipping_charge);
                $order->shipping_charge = $shippingfee->amount;
                $order->amount = $total;
                $order->save();
            } else {
                $total = $order->amount + ($shippingfee->amount - $order->shipping_charge);
                $order->shipping_charge = $shippingfee->amount;
                $order->amount = $total;
                $order->save();
            }
        }

        $shipping_update->name = $request->name;
        $shipping_update->phone = $request->phone;
        $shipping_update->address = $request->address;
        $shipping_update->area = $shippingfee->name;
        $shipping_update->save();

        if ($request->status == 5 && $courier != 5) {
            $courier_info = Courierapi::where(['status' => 1, 'type' => 'steadfast'])->first();

            if ($courier_info) {
                $consignmentData = [
                    'invoice' => $order->invoice_id,
                    'recipient_name' => $order->shipping ? $order->shipping->name : 'InboxHat',
                    'recipient_phone' => $order->shipping ? $order->shipping->phone : '01750578495',
                    'recipient_address' => $order->shipping ? $order->shipping->address : '01750578495',
                    'cod_amount' => $order->amount
                ];
                $client = new Client();
                $response = $client->post('$courier_info->url', [
                    'json' => $consignmentData,
                    'headers' => [
                        'Api-Key' => '$courier_info->api_key',
                        'Secret-Key' => '$courier_info->secret_key',
                        'Accept' => 'application/json',
                    ],
                ]);

                $responseData = json_decode($response->getBody(), true);
            } else {
                return "ok";
            }
            Toastr::success('Success', 'Order status change successfully');
            return redirect('admin/order/' . $link);
        }
        Toastr::success('Success', 'Order status change successfully');
        return redirect('admin/order/' . $link);
    }


    public function destroy(Request $request)
    {
        // Get all related order details
        $orderDetails = OrderDetails::where('order_id', $request->id)->get();

        foreach ($orderDetails as $detail) {
            // Delete main product image
            if ($detail->image && File::exists(public_path($detail->image))) {
                File::delete(public_path($detail->image));
            }

            // Delete frame color image
            if ($detail->image_color && File::exists(public_path($detail->image_color))) {
                File::delete(public_path($detail->image_color));
            }

            // Delete uploaded photos (stored as JSON array)
            if ($detail->photos) {
                $photoPaths = json_decode($detail->photos, true);
                if (is_array($photoPaths)) {
                    foreach ($photoPaths as $photoPath) {
                        if (File::exists(public_path($photoPath))) {
                            File::delete(public_path($photoPath));
                        }
                    }
                }
            }
        }

        // Delete records from database
        Order::where('id', $request->id)->delete();
        OrderDetails::where('order_id', $request->id)->delete();
        Shipping::where('order_id', $request->id)->delete();
        Payment::where('order_id', $request->id)->delete();

        Toastr::success('Success', 'Order deleted successfully');
        return redirect()->back();
    }

    public function order_assign(Request $request)
    {

        $products = Order::whereIn('id', $request->input('order_ids'))->update(['user_id' => $request->user_id]);
        return response()->json(['status' => 'success', 'message' => 'Order user id assign']);
    }

    public function order_status(Request $request)
    {
        $orders = Order::whereIn('id', $request->input('order_ids'))->update(['order_status' => $request->order_status]);

        if ($request->order_status == 5) {
            $orders = Order::whereIn('id', $request->input('order_ids'))->get();
            foreach ($orders as $order) {
                $orders_details = OrderDetails::select('id', 'order_id', 'product_id')->where('order_id', $order->id)->get();
                foreach ($orders_details as $order_details) {
                    $product = Product::select('id', 'stock')->find($order_details->product_id);
                    $product->stock -= $order_details->qty;
                    $product->save();
                }
            }
        }
        return response()->json(['status' => 'success', 'message' => 'Order status change successfully']);
    }

    public function bulk_destroy(Request $request)
    {
        $orders_id = $request->order_ids;
        foreach ($orders_id as $order_id) {
            $order = Order::where('id', $order_id)->delete();
            $order_details = OrderDetails::where('order_id', $order_id)->delete();
            $shipping = Shipping::where('order_id', $order_id)->delete();
            $payment = Payment::where('order_id', $order_id)->delete();
        }
        return response()->json(['status' => 'success', 'message' => 'Order delete successfully']);
    }
    public function order_print(Request $request)
    {
        $orders = Order::whereIn('id', $request->input('order_ids'))->with('orderdetails', 'payment', 'shipping', 'customer')->get();

        $view = view('backEnd.order.print', ['orders' => $orders])->render();
        return response()->json(['status' => 'success', 'view' => $view]);
    }

    // public function bulk_courier($slug, Request $request)
    // {

    //     $courier_info = Courierapi::where(['status' => 1, 'type' => $slug])->first();

    //     // dd($courier_info->url);

    //     if ($courier_info) {
    //         $orders_id = $request->order_ids;
    //         foreach ($orders_id as $order_id) {
    //             $order = Order::find($order_id);
    //             $courier = $order->order_status;
    //             if ($courier != 5) {
    //                 $consignmentData = [
    //                     'invoice' => $order->invoice_id,
    //                     'recipient_name' => $order->shipping ? $order->shipping->name : 'InboxHat',
    //                     'recipient_phone' => $order->shipping ? $order->shipping->phone : '01750578495',
    //                     'recipient_address' => $order->shipping ? $order->shipping->address : '01750578495',
    //                     'cod_amount' => $order->amount
    //                 ];

    //                 $client = new Client();
    //                 $response = $client->post($courier_info->url, [ // Remove single quotes
    //                     'json' => $consignmentData,
    //                     'headers' => [
    //                         'Api-Key' => $courier_info->api_key, // Remove single quotes
    //                         'Secret-Key' => $courier_info->secret_key, // Remove single quotes
    //                         'Accept' => 'application/json',
    //                     ],
    //                 ]);

    //                 $responseData = json_decode($response->getBody(), true);

    //                 if ($responseData['status'] == 200) {
    //                     $message = 'Your order was placed successfully';
    //                     $status = 'success';
    //                     $order->order_status = 4;
    //                     $order->save();
    //                 } else {


    //                     $message = $responseData['errors']['invoice'][0] ?? 'Order failed';
    //                     $status = 'failed';
    //                 }
    //                 return response()->json(['status' => $status, 'message' => $message]);
    //             }
    //         }
    //     } else {
    //         return "stop";
    //     }
    // }


    // public function bulk_courier($slug, Request $request)
    // {
    //     $courier_info = Courierapi::where(['status' => 1, 'type' => $slug])->first();

    //     if (!$courier_info) {
    //         return response()->json([
    //             'status' => 'failed',
    //             'message' => 'Courier config not found'
    //         ], 404);
    //     }

    //     $order_ids = $request->order_ids;

    //     if (!is_array($order_ids) || count($order_ids) === 0) {
    //         return response()->json([
    //             'status' => 'failed',
    //             'message' => 'No orders selected'
    //         ], 422);
    //     }

    //     $client = new Client();

    //     $sent = 0;
    //     $skipped = 0;
    //     $failed = 0;
    //     $errors = [];

    //     foreach ($order_ids as $order_id) {



    //         $order = Order::with(['shipping', 'orderdetails'])->find($order_id);

    //         if (!$order) {
    //             $failed++;
    //             $errors[] = "Order ID {$order_id} not found";
    //             continue;
    //         }

    //         if ($order->is_complete_order == 1) {
    //             $skipped++;
    //             continue;
    //         }


    //         $productNames = $order->orderdetails
    //             ->pluck('product_name')
    //             ->filter()
    //             ->unique()
    //             ->implode(', ');

    //         $note = $productNames ?: ($order->note ?? '');

    //         $consignmentData = [
    //             'invoice'            => $order->invoice_id,
    //             'recipient_name'     => $order->shipping->name ?? 'InboxHat',
    //             'recipient_phone'    => $order->shipping->phone ?? '01750578495',
    //             'recipient_address'  => $order->shipping->address ?? 'N/A',
    //             'cod_amount'         => $order->amount,


    //             'note'               => $note,
    //         ];
    //         try {
    //             $response = $client->post($courier_info->url, [
    //                 'json' => $consignmentData,
    //                 'headers' => [
    //                     'Api-Key'     => $courier_info->api_key,
    //                     'Secret-Key'  => $courier_info->secret_key,
    //                     'Accept'      => 'application/json',
    //                 ],
    //                 'timeout' => 30,
    //             ]);

    //             $responseData = json_decode($response->getBody(), true);

    //             if (($responseData['status'] ?? null) == 200) {
    //                 $sent++;
    //                 $order->is_complete_order = 1; // sent to courier
    //                 $order->save();
    //             } else {
    //                 $failed++;
    //                 $msg = $responseData['errors']['invoice'][0] ?? 'Order failed';
    //                 $errors[] = "Invoice {$order->invoice_id}: {$msg}";
    //             }
    //         } catch (\Exception $e) {
    //             $failed++;
    //             $errors[] = "Invoice {$order->invoice_id}: " . $e->getMessage();
    //         }
    //     }

    //     $message = "Sent: {$sent}, Skipped: {$skipped}, Failed: {$failed}";

    //     // errors বেশি হলে সব দেখাবে না, ছোট করে দিচ্ছি
    //     if ($failed > 0) {
    //         $message .= " | Errors: " . implode(" | ", array_slice($errors, 0, 5));
    //     }

    //     return response()->json([
    //         'status'  => ($sent > 0 && $failed == 0) ? 'success' : (($sent > 0) ? 'success' : 'failed'),
    //         'message' => $message,
    //         'meta'    => [
    //             'sent' => $sent,
    //             'skipped' => $skipped,
    //             'failed' => $failed,
    //         ]
    //     ]);
    // }


    public function bulk_courier($slug, Request $request)
    {
        $courier_info = Courierapi::where([
            'status' => 1,
            'type'   => $slug,
        ])->first();

        if (!$courier_info) {
            return response()->json([
                'status'  => 'failed',
                'message' => 'Courier config not found',
            ], 404);
        }

        $order_ids = $request->input('order_ids', []);

        if (!is_array($order_ids) || count($order_ids) === 0) {
            return response()->json([
                'status'  => 'failed',
                'message' => 'No orders selected',
            ], 422);
        }

        $client = new \GuzzleHttp\Client();

        $sent = 0;
        $skipped = 0;
        $failed = 0;
        $errors = [];

        foreach ($order_ids as $order_id) {
            $order = Order::with(['shipping', 'orderdetails'])->find($order_id);

            if (!$order) {
                $failed++;
                $errors[] = "Order ID {$order_id} not found";
                continue;
            }

            if ((int) $order->is_complete_order === 1) {
                $skipped++;
                continue;
            }

            $productNote = $order->orderdetails
                ->map(function ($item) {
                    $name = trim((string) ($item->product_name ?? 'Product'));
                    $qty  = (int) ($item->qty ?? 1);

                    return $name . ' Qty: ' . $qty;
                })
                ->filter()
                ->implode(', ');

            $orderNote = trim((string) ($order->note ?? ''));

            $finalNote = trim($productNote);

            if ($finalNote === '') {
                $finalNote = 'N/A';
            }

            $consignmentData = [
                'invoice'           => $order->invoice_id,
                'recipient_name'    => $order->shipping->name ?? 'InboxHat',
                'recipient_phone'   => $order->shipping->phone ?? '01750578495',
                'recipient_address' => $order->shipping->address ?? 'N/A',
                'cod_amount'        => round($order->amount),


                'item_description'  => $finalNote,


                'note'              => $finalNote,
            ];

            try {
                $response = $client->post($courier_info->url, [
                    'json' => $consignmentData,
                    'headers' => [
                        'Api-Key'    => $courier_info->api_key,
                        'Secret-Key' => $courier_info->secret_key,
                        'Accept'     => 'application/json',
                    ],
                    'timeout' => 30,
                ]);

                $responseData = json_decode($response->getBody(), true);

                if (($responseData['status'] ?? null) == 200) {
                    $sent++;

                    $order->is_complete_order = 1;
                    $order->save();
                } else {
                    $failed++;
                    $msg = $responseData['errors']['invoice'][0]
                        ?? $responseData['message']
                        ?? 'Order failed';

                    $errors[] = "Invoice {$order->invoice_id}: {$msg}";
                }
            } catch (\Exception $e) {
                $failed++;
                $errors[] = "Invoice {$order->invoice_id}: " . $e->getMessage();
            }
        }

        $message = "Sent: {$sent}, Skipped: {$skipped}, Failed: {$failed}";

        if ($failed > 0) {
            $message .= " | Errors: " . implode(" | ", array_slice($errors, 0, 5));
        }

        return response()->json([
            'status'  => ($sent > 0) ? 'success' : 'failed',
            'message' => $message,
            'meta'    => [
                'sent'    => $sent,
                'skipped' => $skipped,
                'failed'  => $failed,
            ],
        ]);
    }

    public function stock_report(Request $request)
    {
        $products = Product::select('id', 'name', 'new_price', 'stock')
            ->where('status', 1);
        if ($request->keyword) {
            $products = $products->where('name', 'LIKE', '%' . $request->keyword . "%");
        }
        if ($request->category_id) {
            $products = $products->where('category_id', $request->category_id);
        }
        if ($request->start_date && $request->end_date) {
            $products = $products->whereBetween('updated_at', [$request->start_date, $request->end_date]);
        }
        $total_purchase = $products->sum(\DB::raw('purchase_price * stock'));
        $total_stock = $products->sum('stock');
        $total_price = $products->sum(\DB::raw('new_price * stock'));
        $products = $products->paginate(10);
        $categories = Category::where('status', 1)->get();
        return view('backEnd.reports.stock', compact('products', 'categories', 'total_purchase', 'total_stock', 'total_price'));
    }

    public function order_report(Request $request)
    {
        $users = User::where('status', 1)->get();
        $orders = OrderDetails::with('shipping', 'order')->whereHas('order', function ($query) {
            $query->where('order_status', 6);
        });

        if ($request->keyword) {
            $orders = $orders->where('name', 'LIKE', '%' . $request->keyword . "%");
        }
        if ($request->user_id) {
            $orders = $orders->whereHas('order', function ($query) use ($request) {
                $query->where('user_id', $request->user_id);
            });
        }
        if ($request->start_date && $request->end_date) {
            $orders = $orders->whereBetween('updated_at', [$request->start_date, $request->end_date]);
        }


        $total_purchase = $orders->sum(\DB::raw('purchase_price * qty'));
        $additional_cost = $orders->sum(\DB::raw('additional_cost * qty'));
        $total_item = $orders->sum('qty');
        $total_sales = $orders->sum(\DB::raw('sale_price * qty'));
        $orders = $orders->paginate(10);
        return view('backEnd.reports.order', compact('orders', 'users', 'total_purchase', 'total_item', 'total_sales', 'additional_cost'));
    }


    public function order_create()
    {
        $district = OrderByDistrict::where('status', 1)->get();
        $products = Product::select('id', 'name', 'new_price', 'product_code')->where(['status' => 1])->get();
        $cartinfo  = Cart::instance('pos_shopping')->content();
        $shippingcharge = ShippingCharge::where('status', 1)->get();

        return view('backEnd.order.create', compact('products', 'cartinfo', 'shippingcharge', "district"));
    }



    public function order_store(Request $request)
    {
        $ip_add = $request->getClientIP();

        $this->validate($request, [
            'name'     => 'required',
            'phone'    => 'required',
            'address'  => 'required',
            'area'     => 'required',   // ShippingCharge id
            'district' => 'required',
        ]);

        // 🔹 এখানে দেখব incomplete_order থেকে আসছে নাকি normal cart থেকে
        $incompleteOrderId = $request->input('incomplete_order_id');

        // ---------------------------
        // 1) Subtotal + items prepare
        // ---------------------------

        $items    = [];   // পরে OrderDetails বানাবো
        $subtotal = 0;

        if ($incompleteOrderId) {
            // ✅ Incomplete order থেকে ডাটা নেবো
            $incompleteOrder = IncompleteOrder::findOrFail($incompleteOrderId);

            $decoded = json_decode($incompleteOrder->cart_data, true) ?: [];

            foreach ($decoded as $rowId => $item) {
                if (is_string($item)) {
                    $item = json_decode($item, true);
                }
                if (!is_array($item)) {
                    continue;
                }

                $price = (float)($item['price'] ?? 0);
                $qty   = (int)($item['qty'] ?? 1);

                $subtotal += $price * $qty;

                $items[] = $item; // পরে OrderDetails এ use করব
            }

            // discount চাইলে incomplete_orders এ column ধরে নিতে পারো
            $discount = $incompleteOrder->discount ?? 0;
        } else {
            // ✅ পুরোনো system: Cart::instance থেকে subtotal
            if (Cart::instance('pos_shopping')->count() <= 0) {
                Toastr::error('Your shopping empty', 'Failed!');
                return redirect()->back();
            }

            $subtotal = Cart::instance('pos_shopping')->subtotal();
            $subtotal = str_replace(',', '', $subtotal);
            $subtotal = str_replace('.00', '', $subtotal);

            $discount = Session::get('pos_discount') + Session::get('product_discount');

            foreach (Cart::instance('pos_shopping')->content() as $cart) {
                $items[] = [
                    'id'    => $cart->id,
                    'name'  => $cart->name,
                    'qty'   => $cart->qty,
                    'price' => $cart->price,
                    'options' => [
                        'purchase_price'   => $cart->options->purchase_price ?? 0,
                        'product_discount' => $cart->options->product_discount ?? 0,
                        'product_size'     => $cart->options->product_size ?? null,
                        'product_size_id'  => $cart->options->product_size_id ?? null,
                        'product_color'    => $cart->options->product_color ?? null,
                        'product_color_id' => $cart->options->product_color_id ?? null,
                        'image'            => $cart->options->image ?? null,
                    ],
                ];
            }
        }

        // ---------------------------
        // 2) Shipping charge
        // ---------------------------
        $shippingfee = ShippingCharge::findOrFail($request->area); // id

        // ---------------------------
        // 3) Customer create / get
        // ---------------------------
        $exits_customer = Customer::where('phone', $request->phone)
            ->select('phone', 'id')->first();

        if ($exits_customer) {
            $customer_id = $exits_customer->id;
        } else {
            $password = rand(111111, 999999);
            $store              = new Customer();
            $store->name        = $request->name;
            $store->slug        = $request->name;
            $store->phone       = $request->phone;
            $store->password    = bcrypt($password);
            $store->verify      = 1;
            $store->status      = 'active';
            $store->save();
            $customer_id = $store->id;
        }

        // ---------------------------
        // 4) Order save
        // ---------------------------
        $order                   = new Order();
        $order->invoice_id       = rand(11111, 99999);
        $order->amount           = ($subtotal + $shippingfee->amount) - ($discount ?? 0);
        $order->discount         = $discount ?? 0;
        $order->shipping_charge  = $shippingfee->amount;
        $order->customer_id      = $customer_id;
        $order->district         = $request->district;
        $order->order_status     = 1;
        $order->note             = $request->note;
        $order->save();

        // ---------------------------
        // 5) Shipping info save
        // ---------------------------
        $shipping              = new Shipping();
        $shipping->order_id    = $order->id;
        $shipping->customer_id = $customer_id;
        $shipping->name        = $request->name;
        $shipping->phone       = $request->phone;
        $shipping->address     = $request->address;
        $shipping->area        = $shippingfee->name; // area name
        $shipping->save();

        // ---------------------------
        // 6) Payment save
        // ---------------------------
        $payment                 = new Payment();
        $payment->order_id       = $order->id;
        $payment->customer_id    = $customer_id;
        $payment->payment_method = 'Cash On Delivery';
        $payment->amount         = $order->amount;
        $payment->payment_status = 'pending';
        $payment->save();

        // ---------------------------
        // 7) OrderDetails save
        // ---------------------------
        foreach ($items as $item) {
            if (is_string($item)) {
                $item = json_decode($item, true);
            }
            if (!is_array($item)) continue;

            $options = $item['options'] ?? [];
            if (!array_key_exists('product_size_id', $options)) {
                $options['product_size_id'] = $item['product_size_id'] ?? null;
            }
            if (!array_key_exists('product_color_id', $options)) {
                $options['product_color_id'] = $item['product_color_id'] ?? null;
            }
            if (!array_key_exists('product_size', $options)) {
                $options['product_size'] = $item['product_size'] ?? null;
            }
            if (!array_key_exists('product_color', $options)) {
                $options['product_color'] = $item['product_color'] ?? null;
            }
            if (!array_key_exists('image', $options)) {
                $options['image'] = $item['image'] ?? null;
            }

            $order_details                   = new OrderDetails();
            $order_details->order_id         = $order->id;
            $order_details->product_id       = $item['id']   ?? null;
            $order_details->product_name     = $item['name'] ?? null;
            $order_details->purchase_price   = $options['purchase_price']   ?? 0;
            $order_details->product_discount = $options['product_discount'] ?? 0;
            $order_details->sale_price       = $item['price'] ?? 0;
            $order_details->product_size_id  = $options['product_size_id']  ?? null;
            $order_details->product_color_id = $options['product_color_id'] ?? null;
            $order_details->product_size     = $options['product_size']     ?? null;
            $order_details->product_color    = $options['product_color']    ?? null;
            $order_details->image            = $options['image']            ?? null;
            $order_details->qty              = $item['qty']  ?? 1;
            $order_details->product_sku      = $options['sku'] ?? null;

            $order_details->save();
        }

        // ---------------------------
        // 8) Cart / Incomplete clean up
        // ---------------------------
        if ($incompleteOrderId) {
            IncompleteOrder::where('id', $incompleteOrderId)
                ->update(['status' => 'completed']);
        } else {
            // পুরোনো কার্ট ফ্লো
            Cart::instance('pos_shopping')->destroy();
            Session::forget('pos_shipping');
            Session::forget('pos_discount');
            Session::forget('product_discount');
        }

        Toastr::success('Thanks, Your order placed successfully', 'Success!');
        return redirect('admin/order/pending');
    }


    public function cart_add(Request $request)
    {
        $product = Product::select('id', 'name', 'stock', 'new_price', 'old_price', 'purchase_price', 'slug', 'sku')->where(['id' => $request->id])->first();
        $qty = 1;
        $cartinfo = Cart::instance('pos_shopping')->add([
            'id' => $product->id,
            'name' => $product->name,
            'qty' => $qty,
            'price' => $product->new_price,
            'options' => [
                'slug' => $product->slug,
                'image' => $product->image->image,
                'old_price' => $product->old_price,
                'purchase_price' => $product->purchase_price,
                'product_discount' => 0,
                'sku' => $product->sku ?? null,
            ],
        ]);

        return response()->json(compact('cartinfo'));
    }
    public function cart_content()
    {
        $cartinfo = Cart::instance('pos_shopping')->content();
        return view('backEnd.order.cart_content', compact('cartinfo'));
    }
    public function cart_details()
    {
        $cartinfo = Cart::instance('pos_shopping')->content();
        $discount = 0;
        foreach ($cartinfo as $cart) {
            $discount += $cart->options->product_discount * $cart->qty;
        }
        Session::put('product_discount', $discount);
        return view('backEnd.order.cart_details', compact('cartinfo'));
    }
    public function cart_increment(Request $request)
    {
        $qty = $request->qty + 1;



        $cartinfo = Cart::instance('pos_shopping')->update($request->id, $qty);
        Session::put('orderId', $request->order_id);

        return response()->json($cartinfo);
    }
    public function cart_decrement(Request $request)
    {

        $qty = $request->qty - 1;
        $cartinfo = Cart::instance('pos_shopping')->update($request->id, $qty);
        Session::put('orderId', $request->order_id);



        return response()->json($cartinfo);
    }
    public function cart_remove(Request $request)
    {
        $remove = Cart::instance('pos_shopping')->remove($request->id);
        $cartinfo = Cart::instance('pos_shopping')->content();
        return response()->json($cartinfo);
    }
    public function product_discount(Request $request)
    {
        $discount = $request->discount;
        $cart = Cart::instance('pos_shopping')->content()->where('rowId', $request->id)->first();
        $cartinfo = Cart::instance('pos_shopping')->update($request->id, [
            'options' => [
                'slug' => $cart->options->slug,
                'image' => $cart->options->image,
                'old_price' => $cart->options->old_price,
                'purchase_price' => $cart->options->purchase_price,
                'product_discount' => $request->discount,
            ],
        ]);
        return response()->json($cartinfo);
    }


    public function cart_shipping(Request $request)
    {
        $shipping = ShippingCharge::where(['status' => 1, 'id' => $request->id])->first()->amount;
        Session::put('pos_shipping', $shipping);
        return response()->json($shipping);
    }



    public function cart_clear(Request $request)
    {
        DB::table('order_details')->where('order_id', $request->oreder_id)->delete();

        return redirect()->back();
    }

    public function order_edit($invoice_id)
    {

        $products = Product::select('id', 'name', 'new_price', 'product_code')->where(['status' => 1])->get();
        $shippingcharge = ShippingCharge::where('status', 1)->get();
        $order = Order::where('invoice_id', $invoice_id)->first();
        $cartinfo  = Cart::instance('pos_shopping')->destroy();
        $shippinginfo  = Shipping::where('order_id', $order->id)->first();
        Session::put('product_discount', $order->discount);
        Session::put('pos_shipping', $order->shipping_charge);
        $orderdetails = OrderDetails::where('order_id', $order->id)->get();

        foreach ($orderdetails as $ordetails) {
            $cartinfo = Cart::instance('pos_shopping')->add([
                'id' => $ordetails->product_id,
                'name' => $ordetails->product_name,
                'qty' => $ordetails->qty,
                'price' => $ordetails->sale_price,
                'options' => [
                    'image' => $ordetails->image,
                    'purchase_price' => $ordetails->purchase_price,
                    'product_discount' => $ordetails->product_discount,
                    'product_size' => $ordetails->product_size,
                    'product_color' => $ordetails->product_color,
                    'product_size_id' => $ordetails->product_size_id,
                    'product_color_id' => $ordetails->product_color_id,
                    'image_color' => $ordetails->image_color,
                    'details_id' => $ordetails->id,
                    'photos' => $ordetails->photos,
                    'order_note' => $ordetails->order_note,
                    'writing' => $ordetails->writing,
                ],
            ]);
        }

        $cartinfo  = Cart::instance('pos_shopping')->content();

        return view('backEnd.order.edit', compact('products', 'cartinfo', 'shippingcharge', 'shippinginfo', 'order'));
    }


    public function order_update(Request $request)
    {
        $this->validate($request, [
            'name'   => 'required',
            'phone'  => 'required',
            'address' => 'required',
            'status' => 'required|exists:order_statuses,id',
        ]);

        if (Cart::instance('pos_shopping')->count() <= 0) {
            Toastr::error('Your shopping cart is empty', 'Failed!');
            return redirect()->back();
        }

        $subtotal = str_replace([',', '.00'], '', Cart::instance('pos_shopping')->subtotal());

        $exits_customer = Customer::where('phone', $request->phone)
            ->select('phone', 'id')
            ->first();

        if ($exits_customer) {
            $customer_id = $exits_customer->id;
        } else {
            $password = rand(111111, 999999);

            $store = new Customer();
            $store->name = $request->name;
            $store->slug = $request->name;
            $store->phone = $request->phone;
            $store->password = bcrypt($password);
            $store->verify = 1;
            $store->status = 'active';
            $store->save();

            $customer_id = $store->id;
        }

        $order = Order::where('id', $request->order_id)->firstOrFail();

        $order->invoice_id = rand(11111, 99999);
        $order->shipping_charge = $request->shipping_charge;
        $order->customer_id = $customer_id;
        $order->discount = $request->discount ?? 0;
        $order->order_status = $request->status;
        $order->note = $request->order_note;
        $order->amount = ($subtotal + $order->shipping_charge) - $order->discount;
        $order->save();

        $shipping = Shipping::where('order_id', $request->order_id)->first();
        if ($shipping) {
            $shipping->order_id = $order->id;
            $shipping->customer_id = $customer_id;
            $shipping->name = $request->name;
            $shipping->phone = $request->phone;
            $shipping->address = $request->address;
            $shipping->save();
        }

        $payment = Payment::where('order_id', $request->order_id)->first();
        if ($payment) {
            $payment->order_id = $order->id;
            $payment->customer_id = $customer_id;
            $payment->payment_method = 'Cash On Delivery';
            $payment->amount = $order->amount;
            $payment->payment_status = 'pending';
            $payment->save();
        }

        $cartItems = Cart::instance('pos_shopping')->content();
        $cartProductIds = [];

        foreach ($cartItems as $cart) {
            $exits = OrderDetails::where('id', $cart->options->details_id)->first();

            if ($exits) {
                $order_details = OrderDetails::find($exits->id);

                if ($order_details) {
                    $order_details->product_discount = $cart->options->product_discount;
                    $order_details->sale_price = $cart->price;
                    $order_details->qty = $cart->qty;
                    $order_details->order_note = $cart->options->order_note;
                    $order_details->save();

                    $cartProductIds[] = $order_details->id;
                }
            } else {
                $order_details = new OrderDetails();
                $order_details->order_id = $order->id;
                $order_details->product_id = $cart->id;
                $order_details->product_name = $cart->name;
                $order_details->purchase_price = $cart->options->purchase_price;
                $order_details->product_discount = $cart->options->product_discount;
                $order_details->sale_price = $cart->price;
                $order_details->image = $cart->options->image;
                $order_details->qty = $cart->qty;
                $order_details->product_size = $cart->options->product_size ?? null;
                $order_details->product_color = $cart->options->product_color ?? null;
                $order_details->image_color = $cart->options->image_color ?? null;
                $order_details->photos = $cart->options->photos ?? null;
                $order_details->order_note = $cart->options->order_note ?? null;
                $order_details->writing = $cart->options->writing ?? null;
                $order_details->save();

                $cartProductIds[] = $order_details->id;
            }
        }

        OrderDetails::where('order_id', $order->id)
            ->whereNotIn('id', $cartProductIds)
            ->delete();

        Cart::instance('pos_shopping')->destroy();
        Session::forget('pos_shipping');
        Session::forget('pos_discount');
        Session::forget('product_discount');

        Toastr::success('Thanks, Your order has been placed successfully', 'Success!');

        $statusPage = OrderStatus::find($request->status);

        if ($statusPage && $statusPage->slug) {
            return redirect('admin/order/' . $statusPage->slug);
        }

        return redirect('admin/order/pending');
    }


    public function updateOrderCosts(Request $request)
    {
        // dd($request->all());

        $ids = $request->input('ids');
        $additionalCost = $request->input('additional_cost');
        $courierCost = $request->input('courier_cost');
        $cod = $request->input('cod');
        $is_percentage = $request->input('is_percentage');

        // Prepare the data array for the update
        $data = [];

        if ($additionalCost !== null) {
            if ($is_percentage == 'true') {
                // Fetch the orders that need to be updated
                $orders = DB::table('order_details')->whereIn('id', $ids)->get();

                foreach ($orders as $order) {
                    // Calculate the additional cost (percentage-based calculation)
                    $additionParValue = ($order->sale_price * $additionalCost) / 100;
                    // Perform the update for each order
                    DB::table('order_details')
                        ->where('id', $order->id)
                        ->update([
                            'additional_cost' => $additionParValue,   // Calculate and update additional cost
                            'addi_percentage' => $additionalCost,     // Update percentage value
                        ]);
                }

                return response()->json(['success' => true]);
            } else {
                $data['additional_cost'] = $additionalCost;
                $data['addi_percentage'] = null;
            }
        }

        if ($courierCost !== null) {
            $data['courier_cost'] = $courierCost;
        }

        if ($cod !== null) {
            $data['cod'] = $cod;

            // Fetch the new_price and calculate cod_value for each order
            $orders = DB::table('order_details')->whereIn('id', $ids)->get();

            foreach ($orders as $order) {
                $codValue = ($order->sale_price * $cod) / 100;

                DB::table('order_details')
                    ->where('id', $order->id)
                    ->update([
                        'cod' => $cod,
                        'cod_value' => $codValue,
                    ]);
            }

            return response()->json(['success' => true]);
        }

        // If there's no cod provided, just update the other fields
        DB::table('order_details')
            ->whereIn('id', $ids)
            ->update($data);

        return response()->json(['success' => true]);
    }


    public function showForm()
    {
        return view('backEnd.order.froad');
    }


    public function checkFraud(Request $request)
    {
        $request->validate([
            'phone' => 'required'
        ]);

        $phone = $request->input('phone');
        $token = 'ScCjabwOxvcmvx3yAVD8kWAirSNRb5twJJFoNfAIHb0rJ1Cg2jWRLZSsvHeT'; // replace with your real token

        $response = Http::withToken($token)->post('https://bdcourier.com/api/courier-check', [
            'phone' => $phone
        ]);


        if ($response->successful()) {
            $data = $response->json();
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        }

        return redirect()->back()->with('error', $response->body());
    }


    public function ratio(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'id'    => 'required|integer',
        ]);

        $phone = $request->phone;
        $id    = $request->id;

        $token = 'WryDBnv1tZ4rmaMUNFqhiDD5NmafxN7kBL3MMxczBVJPdd5hmrQyxohtzToT';

        $response = Http::withToken($token)->post(
            'https://bdcourier.com/api/courier-check',
            ['phone' => $phone]
        );



        if (!$response->successful()) {
            session()->flash('toastr_error', 'API request failed');
            return back();
        }

        $data = $response->json();


        // ✅ Your actual path
        $summary = $data['courierData']['summary'] ?? null;

        if (!$summary) {
            session()->flash('toastr_error', 'No summary data found');
            return back();
        }

        $order = Order::find($id);
        if (!$order) {
            session()->flash('toastr_error', 'Order not found');
            return back();
        }

        // ✅ Exact keys from API
        $total     = (int) ($summary['total_parcel'] ?? 0);
        $success   = (int) ($summary['success_parcel'] ?? 0);
        $cancelled = (int) ($summary['cancelled_parcel'] ?? 0);

        // pending calculate (never negative)
        $pending = $total - ($success + $cancelled);
        if ($pending < 0) $pending = 0;

        // ✅ Save to DB (your columns)
        $order->success_ratio = $summary['success_ratio'] ?? null;
        $order->total_parcel  = $total;

        // delivered = success_parcel
        $order->delivered     = $success;

        // cancelled = cancelled_parcel
        $order->cancelled     = $cancelled;

        // pending = calculated
        $order->pending       = $pending;

        // API doesn't provide return ratio -> keep null or 0
        $order->return_ratio  = null; // or 0

        $order->save();

        session()->flash('toastr_success', 'Courier data updated');
        return back();
    }
}
