@extends('layouts.customer')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-white">Order #{{ $order->id }}</h1>
        <a href="{{ route('customer.orders.index') }}" class="text-blue-400 hover:text-blue-300">Back to Orders</a>
    </div>

    <!-- Order Status -->
    <div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 p-6 mb-6">
        <h2 class="text-xl font-semibold text-white mb-4">Order Status</h2>
        <div class="flex items-center">
            <div class="flex-1">
                <div class="h-2 bg-gray-600 rounded-full">
                    <div class="h-2 bg-blue-500 rounded-full" style="width: {{ $order->status == 'completed' ? '100%' : ($order->status == 'processed' ? '66%' : '33%') }}"></div>
                </div>
            </div>
        </div>
        <div class="flex justify-between mt-2 text-sm text-gray-400">
            <span class="{{ $order->status == 'pending' ? 'text-blue-400 font-bold' : '' }}">Pending</span>
            <span class="{{ $order->status == 'processed' ? 'text-blue-400 font-bold' : '' }}">Processed</span>
            <span class="{{ $order->status == 'completed' ? 'text-blue-400 font-bold' : '' }}">Completed</span>
        </div>
        <p class="mt-4 text-white text-lg font-medium">Current Status: <span class="capitalize text-blue-400">{{ $order->status }}</span></p>
    </div>

    <div class="flex flex-col md:flex-row gap-6">
        <!-- Order Items -->
        <div class="md:w-2/3">
            <div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-700">
                    <h2 class="text-xl font-semibold text-white">Items</h2>
                </div>
                <ul class="divide-y divide-gray-700">
                    @foreach($order->items as $item)
                        <li class="p-6 flex items-center">
                            @if($item->album->cover_image)
                                <img src="{{ $item->album->cover_image }}" alt="{{ $item->album->title }}" class="w-16 h-16 object-cover rounded mr-4">
                            @else
                                <div class="w-16 h-16 bg-gray-700 rounded mr-4 flex items-center justify-center text-gray-500 text-xs">No Image</div>
                            @endif
                            <div class="flex-1">
                                <h3 class="text-white font-medium">{{ $item->album->title }}</h3>
                                <p class="text-gray-400 text-sm">{{ $item->album->artist->name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-white font-medium">${{ $item->price }}</p>
                                <p class="text-gray-500 text-sm">Qty: {{ $item->quantity }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="px-6 py-4 bg-gray-900 flex justify-between items-center">
                    <span class="text-gray-300 font-medium">Total Amount</span>
                    <span class="text-2xl font-bold text-white">${{ $order->total }}</span>
                </div>
            </div>
        </div>

        <!-- Delivery & Payment Info -->
        <div class="md:w-1/3 space-y-6">
            <div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 p-6">
                <h2 class="text-xl font-semibold text-white mb-4 border-b border-gray-700 pb-2">Delivery Address</h2>
                @if($order->delivery)
                    <p class="text-white font-medium">{{ $order->delivery->recipient_name }}</p>
                    <p class="text-gray-400 text-sm mt-1">{{ $order->delivery->address_line1 }}</p>
                    @if($order->delivery->address_line2)
                        <p class="text-gray-400 text-sm">{{ $order->delivery->address_line2 }}</p>
                    @endif
                    <p class="text-gray-400 text-sm">{{ $order->delivery->city }}, {{ $order->delivery->postal_code }}</p>
                    <p class="text-gray-400 text-sm mt-2 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        {{ $order->delivery->phone_number }}
                    </p>
                @else
                    <p class="text-gray-500 italic">No delivery information available.</p>
                @endif
            </div>

            <div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 p-6">
                <h2 class="text-xl font-semibold text-white mb-4 border-b border-gray-700 pb-2">Payment Info</h2>
                @if($order->payment)
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-400">Method:</span>
                        <span class="text-white capitalize">{{ str_replace('_', ' ', $order->payment->payment_method) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Status:</span>
                        <span class="text-green-400 capitalize">{{ $order->payment->status }}</span>
                    </div>
                @else
                     <p class="text-gray-500 italic">No payment information available.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
