@extends('layouts.admin')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-gray-800 rounded-lg p-6 shadow-lg border border-gray-700">
        <h3 class="text-gray-400 text-sm font-medium mb-2">Total Albums</h3>
        <p class="text-3xl font-bold text-white">{{ \App\Models\Album::count() }}</p>
    </div>
    <div class="bg-gray-800 rounded-lg p-6 shadow-lg border border-gray-700">
        <h3 class="text-gray-400 text-sm font-medium mb-2">Total Artists</h3>
        <p class="text-3xl font-bold text-white">{{ \App\Models\Artist::count() }}</p>
    </div>
    <div class="bg-gray-800 rounded-lg p-6 shadow-lg border border-gray-700">
        <h3 class="text-gray-400 text-sm font-medium mb-2">Total Users</h3>
        <p class="text-3xl font-bold text-white">{{ \App\Models\User::count() }}</p>
    </div>
    <div class="bg-gray-800 rounded-lg p-6 shadow-lg border border-gray-700">
        <h3 class="text-gray-400 text-sm font-medium mb-2">Total Orders</h3>
        <p class="text-3xl font-bold text-white">{{ \App\Models\Order::count() }}</p>
    </div>
</div>

<div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 p-6">
    <h3 class="text-xl font-bold text-white mb-4">Recent Activity</h3>
    <p class="text-gray-400">Welcome to the Admin Dashboard. Use the sidebar to manage your store.</p>
</div>
@endsection
