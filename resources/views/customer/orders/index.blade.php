@extends('layouts.customer')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold text-white mb-6">My Orders</h1>

    @if($orders->count() > 0)
        <div class="bg-gray-800 shadow rounded-lg overflow-hidden border border-gray-700">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Order ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-gray-800 divide-y divide-gray-700">
                    @foreach($orders as $order)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-white font-medium">#{{ $order->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-300">{{ $order->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-300">${{ $order->total }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($order->status == 'completed') bg-green-100 text-green-800 
                                    @elseif($order->status == 'pending') bg-yellow-100 text-yellow-800 
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('customer.orders.show', $order->id) }}" class="text-blue-400 hover:text-blue-300">View Details</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-12 bg-gray-800 rounded shadow border border-gray-700">
            <p class="text-gray-400 text-lg mb-4">You have no orders yet.</p>
            <a href="{{ route('customer.dashboard') }}" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-500">Start Shopping</a>
        </div>
    @endif
</div>
@endsection
