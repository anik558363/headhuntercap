<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderByDistrict;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\ApiClient;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Toastr;

class OrderReceiveController extends Controller
{
    public function send(Request $request)
    {
        
       
        
        // Check if AJAX request
        $isAjax = $request->ajax() || $request->wantsJson();
        
        $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);
        
   

        $order = Order::with(['shipping', 'customer', 'orderdetails'])->findOrFail($request->order_id);
        
             $deliverCharge = (float) ($order->shipping_charge ?? 0);

    if (!in_array($deliverCharge, [70.0, 120.0], true)) {
        $message = 'ডেলিভারি চার্জ অবশ্যই ৭০ অথবা ১২০ টাকা হতে হবে।';

        if ($isAjax) {
            return response()->json(['status' => 'failed', 'message' => $message], 422);
        }

        Toastr::error($message, 'Failed');
        return back();
    }



        $sellerCode = $this->getSellerCode();

        if (!$sellerCode) {
            $message = 'Seller code not found. Please configure it in the admin table.';
            if ($isAjax) {
                return response()->json(['status' => 'failed', 'message' => $message], 422);
            }
            Toastr::error($message, 'Failed');
            return back();
        }
      
        $items = $order->orderdetails
            ->map(function ($detail) {
                return $this->mapOrderItem($detail);
            })
            ->filter()
            ->values()
            ->all();

        if (empty($items)) {
            $message = 'No order items found for this order.';
            if ($isAjax) {
                return response()->json(['status' => 'failed', 'message' => $message], 422);
            }
            Toastr::error($message, 'Failed');
            return back();
        }

        $shipping = $order->shipping;
        $customer = $order->customer;

        $payload = [
            'seller_code'     => $sellerCode,
            'status'          => 'received',
            'courier_status'  => 'pending',
            'deliver_charge'  => max(0, (float) ($order->shipping_charge ?? 0)),
            'notes'           => $order->note ?? '',

            'customer_name'  => $shipping?->name  ?? $customer?->name  ?? '',
            'customer_phone' => $shipping?->phone ?? $customer?->phone ?? '',

            'district'      => $this->resolveDistrictName($order->district),
            'location_type' => $shipping?->area ?? '',

            'area'    => $shipping?->area ?? '',
            'address' => $shipping?->address ?? '',

            'items' => $items,
        ];

        // Only add customer_email if not null or empty
        $customerEmail = $shipping?->email ?? $customer?->email ?? null;
        if (!empty($customerEmail)) {
            $payload['customer_email'] = $customerEmail;
        }


        try {
            $baseUrl = rtrim((string) config('services.api.base_url'), '/');
            $endpoint = ($baseUrl !== '' ? $baseUrl : 'http://api.freelancerbangladesh.com') . '/orders/receive';

            $response = app(ApiClient::class)->request()
                ->post($endpoint, $payload);
        } catch (\Exception $e) {
            Log::error('Dropshipping request failed.', [
                'message' => $e->getMessage(),
            ]);
            $message = 'Dropshipping request failed. Please try again.';
            if ($isAjax) {
                return response()->json(['status' => 'failed', 'message' => $message], 500);
            }
            Toastr::error($message, 'Failed');
            return back();
        }

        if ($response->successful()) {
            if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'is_complete_order')) {
                $order->is_complete_order = 1;
                $order->save();
            }
            $message = 'Order sent to dropshipping successfully.';
            if ($isAjax) {
                return response()->json(['status' => 'success', 'message' => $message]);
            }
            Toastr::success($message, 'Success');
        } else {
            $message = $response->json('message') ?? $response->body() ?: 'Dropshipping request failed.';
            if ($isAjax) {
                return response()->json(['status' => 'failed', 'message' => $message], 422);
            }
            Toastr::error($message, 'Failed');
        }

        return back();
    }

    private function getSellerCode(): ?string
    {
        if (!Schema::hasTable('users') || !Schema::hasColumn('users', 'seller_code')) {
            return null;
        }

        $query = DB::table('users')->select('seller_code');

        if (Schema::hasColumn('users', 'id') && auth()->check()) {
            $query->where('id', auth()->id());
        }

        $sellerCode = $query->value('seller_code');

        return $sellerCode ?: null;
    }

    private function resolveDistrictName($district): string
    {
        if (!$district) {
            return '';
        }

        if (Schema::hasTable('order_by_districts') && is_numeric($district)) {
            $record = OrderByDistrict::select('name')->find($district);
            if ($record && $record->name) {
                return $record->name;
            }
        }

        return (string) $district;
    }

    /**
     * Map an order item into an array format that can be sent to dropshipping api.
     *
     * @param  \App\Models\OrderDetail  $detail
     * @return array|null
     */
    private function mapOrderItem($detail): ?array
    {
        if (!$detail) {
            return null;
        }

        $productSizeId = $this->normalizeSizeId(
            $detail->product_size_id ?? $detail->product_size ?? null
        );
        $productColorIds = $this->normalizeColorIds(
            $detail->product_color_id ?? $detail->product_color ?? null
        );
        $productColorId = !empty($productColorIds) ? $productColorIds[0] : null;

        return [
            'product_sku' => $detail->product_sku,
            'quantity' => (int) $detail->qty,
            'price' => (float) $detail->sale_price,
            'product_size_id' => $productSizeId,
            'product_color_id' => $productColorId,
        ];
    }

    private function normalizeSizeId($value): ?int
    {
        if ($value === null || $value === '' || $value === 'N/A') {
            return null;
        }

        if (is_numeric($value)) {
            return (int) $value;
        }

        return null;
    }

    private function normalizeColorIds($value): array
    {
        if ($value === null || $value === '' || $value === 'N/A') {
            return [];
        }

        if (is_array($value)) {
            return $this->castColorIds($value);
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $this->castColorIds($decoded);
            }

            $parts = array_filter(array_map('trim', explode(',', $value)), function ($item) {
                return $item !== '';
            });

            return $this->castColorIds($parts);
        }

        return [];
    }

    private function castColorIds(array $values): array
    {
        return array_values(array_map(function ($item) {
            return is_numeric($item) ? (int) $item : $item;
        }, array_filter($values, function ($item) {
            return $item !== null && $item !== '';
        })));
    }
}