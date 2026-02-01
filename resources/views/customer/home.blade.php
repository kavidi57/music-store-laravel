@extends('layouts.customer')

@section('content')
<!-- Hero Section -->
<div class="relative bg-gray-800 rounded-lg overflow-hidden mb-10 shadow-2xl">
    <div class="absolute inset-0">
        <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="Music Store">
        <div class="absolute inset-0 bg-gray-900 opacity-60"></div>
    </div>
    <div class="relative max-w-7xl mx-auto py-24 px-4 sm:py-32 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">Discover Music You Love</h1>
        <p class="mt-6 text-xl text-gray-300 max-w-3xl">Explore thousands of albums from your favorite artists. From timeless classics to the latest hits, we have it all.</p>
        <div class="mt-10">
            <a href="{{ route('customer.albums.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition duration-300 text-lg">Browse Albums</a>
        </div>
    </div>
</div>

<!-- Best Selling Section -->
<div class="mb-12">
    <div class="flex justify-between items-end mb-6">
        <h2 class="text-3xl font-bold text-white">Best Selling Albums</h2>
        <a href="{{ route('customer.albums.index') }}" class="text-blue-400 hover:text-blue-300 text-sm font-semibold">View All</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        @foreach($bestSelling as $album)
        <div class="bg-gray-800 rounded-lg shadow-lg overflow-hidden border border-gray-700 transition hover:bg-gray-750 group">
            <a href="{{ route('customer.albums.show', $album->id) }}" class="block relative">
                @if($album->cover_image)
                    <img src="{{ $album->cover_image }}" alt="{{ $album->title }}" class="w-full h-48 object-cover transform group-hover:scale-105 transition duration-500">
                @else
                    <div class="w-full h-48 bg-gray-700 flex items-center justify-center text-gray-400">No Image</div>
                @endif
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition duration-300"></div>
            </a>
            <div class="p-4">
                <h3 class="text-lg font-bold text-white mb-1 truncate">{{ $album->title }}</h3>
                <p class="text-gray-400 text-sm mb-2 truncate">{{ $album->artist ? $album->artist->name : 'Unknown Artist' }}</p>
                <div class="flex items-center justify-between mt-2">
                    <span class="text-blue-400 font-bold text-lg">${{ $album->price }}</span>
                    <form action="{{ route('customer.cart.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="album_id" value="{{ $album->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white p-2 rounded-full shadow-md transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- New Releases Section -->
<div class="mb-12">
    <div class="flex justify-between items-end mb-6">
        <h2 class="text-3xl font-bold text-white">New Releases</h2>
        <a href="{{ route('customer.albums.index') }}" class="text-blue-400 hover:text-blue-300 text-sm font-semibold">View All</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($newReleases as $album)
        <div class="bg-gray-800 rounded-lg shadow-lg overflow-hidden border border-gray-700 flex hover:bg-gray-750 transition">
            <div class="w-1/3 flex-shrink-0 relative">
                 <a href="{{ route('customer.albums.show', $album->id) }}">
                    @if($album->cover_image)
                        <img src="{{ $album->cover_image }}" alt="{{ $album->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gray-700 flex items-center justify-center text-gray-400 text-xs">No Image</div>
                    @endif
                </a>
            </div>
            <div class="p-4 flex flex-col justify-between w-2/3">
                <div>
                    <h3 class="text-lg font-bold text-white mb-1 line-clamp-1"><a href="{{ route('customer.albums.show', $album->id) }}">{{ $album->title }}</a></h3>
                    <p class="text-gray-400 text-sm mb-2">{{ $album->artist ? $album->artist->name : 'Unknown Artist' }}</p>
                    <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($album->release_date)->format('M d, Y') }}</p>
                </div>
                <div class="flex items-center justify-between mt-2">
                    <span class="text-blue-400 font-bold">${{ $album->price }}</span>
                    <form action="{{ route('customer.cart.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="album_id" value="{{ $album->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="text-sm bg-gray-700 hover:bg-gray-600 text-white px-3 py-1 rounded border border-gray-600">Add</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
