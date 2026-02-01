@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-white">Order Details #{{ $order->id }}</h2>
    <a href="{{ route('admin.orders.index') }}" class="text-gray-400 hover:text-white">Back to Orders</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Order Info -->
    <div class="bg-gray-800 p-6 rounded shadow border border-gray-700">
        <h3 class="text-lg font-bold text-white mb-4">Customer & Status</h3>
        <p class="text-gray-300"><strong>Customer:</strong> {{ $order->user->name }} ({{ $order->user->email }})</p>
        <p class="text-gray-300"><strong>Date:</strong> {{ $order->created_at->format('M d, Y H:i') }}</p>
        <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="mt-4">
            @csrf
            @method('PUT')
            <label class="block text-gray-300 mb-2">Update Status:</label>
            <div class="flex">
                <select name="status" class="bg-gray-700 border border-gray-600 text-white rounded-l px-3 py-2 focus:outline-none focus:border-blue-500">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-r hover:bg-blue-500">Update</button>
            </div>
        </form>
    </div>

    <!-- Delivery Info -->
    <div class="bg-gray-800 p-6 rounded shadow border border-gray-700">
        <h3 class="text-lg font-bold text-white mb-4">Delivery Details</h3>
        <p class="text-gray-300"><strong>Recipient:</strong> {{ $order->delivery->recipient_name }}</p>
        <p class="text-gray-300"><strong>Phone:</strong> {{ $order->delivery->phone_number }}</p>
        <p class="text-gray-300"><strong>Address:</strong> {{ $order->delivery->address_line1 }}</p>
        @if($order->delivery->address_line2)
            <p class="text-gray-300"><strong>Address (cont.):</strong> {{ $order->delivery->address_line2 }}</p>
        @endif
        <p class="text-gray-300"><strong>City:</strong> {{ $order->delivery->city }}</p>
        <p class="text-gray-300"><strong>Postal Code:</strong> {{ $order->delivery->postal_code }}</p>
    </div>
</div>

<!-- Items -->
<div class="mt-6 bg-gray-800 shadow rounded-lg overflow-hidden border border-gray-700">
    <div class="px-6 py-4 border-b border-gray-700">
        <h3 class="text-lg font-bold text-white">Order Items</h3>
    </div>
    <table class="min-w-full divide-y divide-gray-700">
        <thead class="bg-gray-700">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Album</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Price</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Quantity</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Subtotal</th>
            </tr>
        </thead>
        <tbody class="bg-gray-800 divide-y divide-gray-700">
            @foreach($order->items as $item)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-gray-300">{{ $item->album->title }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-300">${{ $item->price }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-300">{{ $item->quantity }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-300">${{ number_format($item->price * $item->quantity, 2) }}</td>
            </tr>
            @endforeach
            <tr class="bg-gray-700">
                <td colspan="3" class="px-6 py-4 text-right font-bold text-white">Total:</td>
                <td class="px-6 py-4 font-bold text-white">${{ number_format($order->total, 2) }}</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
