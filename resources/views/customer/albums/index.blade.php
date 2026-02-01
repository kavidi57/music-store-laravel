@extends('layouts.customer')

@section('content')
<div class="flex flex-col md:flex-row gap-8">
    <!-- Sidebar Filters -->
    <div class="w-full md:w-64 flex-shrink-0">
        <div class="bg-gray-800 rounded-lg shadow p-6 border border-gray-700 top-24 sticky">
            <h3 class="text-xl font-bold text-white mb-4">Filters</h3>
            <form action="{{ route('customer.albums.index') }}" method="GET">
                <div class="mb-4">
                    <label class="block text-gray-300 mb-2">Artist</label>
                    <select name="artist_id" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500">
                        <option value="">All Artists</option>
                        @foreach($artists as $artist)
                            <option value="{{ $artist->id }}" {{ request('artist_id') == $artist->id ? 'selected' : '' }}>{{ $artist->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-300 mb-2">Genre</label>
                    <select name="genre_id" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500">
                        <option value="">All Genres</option>
                        @foreach($genres as $genre)
                            <option value="{{ $genre->id }}" {{ request('genre_id') == $genre->id ? 'selected' : '' }}>{{ $genre->name }}</option>
                        @endforeach
                    </select>
                </div>

                 <div class="mb-4">
                    <label class="block text-gray-300 mb-2">Max Price</label>
                    <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="e.g. 50" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-300 mb-2">Sort By</label>
                    <select name="sort" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest Releases</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest Releases</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-2 px-4 rounded transition">Apply Filters</button>
                <a href="{{ route('customer.albums.index') }}" class="block text-center text-gray-400 hover:text-white mt-2 text-sm">Clear Filters</a>
            </form>
        </div>
    </div>

    <!-- Album Grid -->
    <div class="flex-1">
        <div class="mb-6 flex justify-between items-center">
            <h2 class="text-2xl font-bold text-white">All Albums</h2>
            <span class="text-gray-400 text-sm">{{ $albums->total() }} results</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($albums as $album)
            <div class="bg-gray-800 rounded-lg shadow-lg overflow-hidden border border-gray-700 flex flex-col hover:bg-gray-750 transition duration-300">
                <a href="{{ route('customer.albums.show', $album->id) }}">
                    @if($album->cover_image)
                        <img src="{{ $album->cover_image }}" alt="{{ $album->title }}" class="w-full h-56 object-cover">
                    @else
                        <div class="w-full h-56 bg-gray-700 flex items-center justify-center text-gray-400">No Image</div>
                    @endif
                </a>
                <div class="p-5 flex-1 flex flex-col">
                    <h3 class="text-xl font-bold text-white mb-1"><a href="{{ route('customer.albums.show', $album->id) }}" class="hover:text-blue-400 transition">{{ $album->title }}</a></h3>
                    <p class="text-gray-400 mb-1">{{ $album->artist->name }}</p>
                    <p class="text-gray-500 text-sm mb-4">{{ \Carbon\Carbon::parse($album->release_date)->format('M Y') }}</p>
                    
                    <div class="mt-auto flex items-center justify-between">
                        <span class="text-2xl font-bold text-blue-400">${{ $album->price }}</span>
                        <form action="{{ route('customer.cart.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="album_id" value="{{ $album->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg font-medium shadow transition transform hover:scale-105">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $albums->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection
