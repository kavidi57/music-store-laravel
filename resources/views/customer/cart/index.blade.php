@extends('layouts.customer')

@section('content')
<h1 class="text-2xl font-bold text-white mb-6">Shopping Cart</h1>

@if($cart && $cart->items->count() > 0)
<div class="bg-gray-800 shadow rounded-lg overflow-hidden border border-gray-700">
    <table class="min-w-full divide-y divide-gray-700">
        <thead class="bg-gray-700">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Album</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Price</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Quantity</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Total</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-gray-800 divide-y divide-gray-700">
            @foreach($cart->items as $item)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-white">{{ $item->album->title }}</div>
                    <div class="text-sm text-gray-400">{{ $item->album->artist->name }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-300">${{ $item->album->price }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-300">{{ $item->quantity }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-300">${{ number_format($item->album->price * $item->quantity, 2) }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <form action="{{ route('customer.cart.destroy', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-300">Remove</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-8 flex justify-between items-center bg-gray-800 p-6 rounded shadow border border-gray-700">
    <div>
        <span class="text-gray-300 text-lg">Total Amount:</span>
        <span class="text-3xl font-bold text-white ml-2">${{ number_format($cart->items->sum(fn($i) => $i->quantity * $i->album->price), 2) }}</span>
    </div>
    <div class="flex space-x-4">
        <a href="{{ route('customer.dashboard') }}" class="text-gray-400 hover:text-white px-4 py-2">Continue Shopping</a>
        <a href="{{ route('customer.checkout.index') }}" class="bg-green-600 text-white px-6 py-3 rounded font-bold hover:bg-green-500 shadow">Proceed to Checkout</a>
    </div>
</div>
@else
    <div class="text-center py-12 bg-gray-800 rounded shadow border border-gray-700">
        <p class="text-gray-400 text-lg mb-4">Your cart is empty.</p>
        <a href="{{ route('customer.dashboard') }}" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-500">Browse Albums</a>
    </div>
@endif
@endsection
