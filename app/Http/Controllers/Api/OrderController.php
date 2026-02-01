<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Album;
use App\Models\Delivery;
use App\Http\Resources\OrderResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'items' => 'required|array|min:1',
            'items.*.album_id' => 'required|exists:albums,id',
            'items.*.quantity' => 'required|integer|min:1',
            'recipient_name' => 'required|string',
            'address_line1' => 'required|string',
            'city' => 'required|string',
            'postal_code' => 'required|numeric|digits_between:4,10',
            'phone_number' => 'required|numeric|digits_between:10,15',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            $total = 0;
            $orderItems = [];

            // Calculate Total
            foreach ($request->items as $item) {
                $album = Album::findOrFail($item['album_id']);
                $subtotal = $album->price * $item['quantity'];
                $total += $subtotal;
            }

            // Create Order
            $order = Order::create([
                'user_id' => $request->user()->id,
                'total' => $total,
                'status' => 'pending',
                'payment_status' => 'unpaid', // API orders default to unpaid
                'payment_method' => 'cod',    // Default for API for now
            ]);

            // Create Order Items
            foreach ($request->items as $item) {
                $album = Album::findOrFail($item['album_id']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'album_id' => $album->id,
                    'quantity' => $item['quantity'],
                    'price' => $album->price,
                ]);
            }

            // Create Delivery Record
            Delivery::create([
                'order_id' => $order->id,
                'recipient_name' => $request->recipient_name,
                'address_line1' => $request->address_line1,
                'address_line2' => $request->address_line2 ?? null,
                'city' => $request->city,
                'postal_code' => $request->postal_code,
                'phone_number' => $request->phone_number,
            ]);

            DB::commit();

            return new OrderResource($order->load('items.album'));

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Order creation failed: ' . $e->getMessage()], 500);
        }
    }
}
