@extends('layouts.customer')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold text-white mb-6">Checkout</h1>

    <div class="flex flex-col md:flex-row gap-8">
        <!-- Delivery Details Form -->
        <div class="md:w-2/3">
            <form action="{{ route('customer.checkout.store') }}" method="POST" id="checkout-form">
                @csrf
                
                <div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 p-6 mb-6">
                    <h2 class="text-xl font-semibold text-white mb-4 border-b border-gray-700 pb-2">Delivery Details</h2>
                    
                    <div class="mb-4">
                        <label class="block text-gray-300 mb-2">Recipient Name</label>
                        <input type="text" name="recipient_name" value="{{ Auth::user()->name }}" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500" required>
                        @error('recipient_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-300 mb-2">Phone Number</label>
                        <input type="text" name="phone_number" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500" required>
                        @error('phone_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-300 mb-2">Address Line 1</label>
                        <input type="text" name="address_line1" placeholder="Street address, P.O. box, etc." class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500" required>
                        @error('address_line1') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-300 mb-2">Address Line 2 (Optional)</label>
                        <input type="text" name="address_line2" placeholder="Apartment, suite, unit, etc." class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500">
                        @error('address_line2') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-300 mb-2">City</label>
                            <input type="text" name="city" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500" required>
                            @error('city') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-300 mb-2">Postal Code</label>
                            <input type="text" name="postal_code" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500" required>
                            @error('postal_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 p-6 mb-6">
                    <h2 class="text-xl font-semibold text-white mb-4 border-b border-gray-700 pb-2">Payment Method</h2>
                    
                    <div class="space-y-4">
                        <label class="flex items-center space-x-3 cursor-pointer p-4 bg-gray-700 rounded border border-gray-600 hover:bg-gray-600 transition">
                            <input type="radio" name="payment_method" value="credit_card" class="h-5 w-5 text-blue-600" checked>
                            <div class="flex items-center space-x-2">
                                <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                <span class="text-white font-medium">Credit Card</span>
                            </div>
                        </label>

                        <label class="flex items-center space-x-3 cursor-pointer p-4 bg-gray-700 rounded border border-gray-600 hover:bg-gray-600 transition">
                            <input type="radio" name="payment_method" value="paypal" class="h-5 w-5 text-blue-600">
                            <div class="flex items-center space-x-2">
                                <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <span class="text-white font-medium">PayPal</span>
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-4 rounded-lg shadow-lg hover:bg-blue-500 transition text-lg">Place Order</button>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="md:w-1/3">
            <div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 p-6 sticky top-24">
                <h2 class="text-xl font-semibold text-white mb-4 border-b border-gray-700 pb-2">Order Summary</h2>
                <ul class="divide-y divide-gray-700 mb-4">
                    @foreach($cart->items as $item)
                    <li class="py-3 flex justify-between">
                        <div class="flex flex-col">
                            <span class="text-gray-300 font-medium">{{ $item->album->title }}</span>
                            <span class="text-gray-500 text-xs">Qty: {{ $item->quantity }}</span>
                        </div>
                        <span class="text-gray-300 font-medium">${{ number_format($item->album->price * $item->quantity, 2) }}</span>
                    </li>
                    @endforeach
                </ul>
                <div class="flex justify-between items-center bg-gray-900 p-4 rounded mb-4">
                    <span class="text-gray-300 font-bold">Total</span>
                    <span class="text-2xl font-bold text-white">${{ number_format($cart->items->sum(fn($i) => $i->quantity * $i->album->price), 2) }}</span>
                </div>
                <a href="{{ route('customer.cart.index') }}" class="block text-center text-blue-400 hover:text-blue-300 text-sm">Edit Cart</a>
            </div>
        </div>
    </div>
</div>
@endsection
