<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Delivery;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Auth::user()->cart;

        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('customer.cart.index')->with('error', 'Your cart is empty.');
        }

        return view('customer.checkout.index', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'recipient_name' => 'required|string|max:255',
            'phone_number' => 'required|numeric|digits_between:10,15',
            'address_line1' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|numeric|digits_between:4,10',
            'payment_method' => 'required|in:credit_card,paypal,bank_transfer',
        ]);

        $user = Auth::user();
        $cart = $user->cart;

        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('customer.cart.index')->with('error', 'Your cart is empty.');
        }

        try {
            DB::transaction(function () use ($user, $cart, $request) {
                // Calculate total
                $total = $cart->items->sum(function ($item) {
                    return $item->quantity * $item->album->price;
                });

                // Create Order
                $order = Order::create([
                    'user_id' => $user->id,
                    'total' => $total,
                    'status' => 'pending',
                    'payment_status' => 'paid', // Assuming web checkout only proceeds if payment is successful (simulated)
                    'payment_method' => $request->payment_method,
                ]);

                // Create Order Items
                foreach ($cart->items as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'album_id' => $item->album_id,
                        'quantity' => $item->quantity,
                        'price' => $item->album->price,
                    ]);
                }

                // Create Delivery Details
                Delivery::create([
                    'order_id' => $order->id,
                    'recipient_name' => $request->recipient_name,
                    'phone_number' => $request->phone_number,
                    'address_line1' => $request->address_line1,
                    'address_line2' => $request->address_line2,
                    'city' => $request->city,
                    'postal_code' => $request->postal_code,
                ]);

                // Create Payment Record
                Payment::create([
                    'order_id' => $order->id,
                    'amount' => $total,
                    'payment_method' => $request->payment_method,
                    'status' => 'completed', // Simulated success
                ]);

                // Clear Cart
                $cart->items()->delete();
            });

            return redirect()->route('customer.dashboard')->with('success', 'Order placed successfully! Thank you for your purchase.');

        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again. ' . $e->getMessage());
        }
    }
}
