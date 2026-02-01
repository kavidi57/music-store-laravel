@extends('layouts.customer')

@section('content')
<div class="bg-gray-800 rounded-lg shadow-xl overflow-hidden border border-gray-700">
    <div class="md:flex">
        <!-- Cover Image -->
        <div class="md:w-1/3">
            @if($album->cover_image)
                <img src="{{ $album->cover_image }}" alt="{{ $album->title }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-gray-700 flex items-center justify-center text-gray-400 min-h-[400px]">No Image</div>
            @endif
        </div>

        <!-- Details -->
        <div class="p-8 md:w-2/3 flex flex-col justify-center">
            <div class="uppercase tracking-wide text-sm text-blue-400 font-semibold mb-1">Album</div>
            <h1 class="text-4xl font-extrabold text-white mb-2">{{ $album->title }}</h1>
            <a href="{{ route('customer.artists.show', $album->artist->id) }}" class="text-xl text-gray-300 hover:text-white transition mb-6 block">by {{ $album->artist->name }}</a>

            <div class="flex flex-wrap gap-2 mb-6">
                @foreach($album->genres as $genre)
                    <a href="{{ route('customer.genres.show', $genre->id) }}" class="px-3 py-1 rounded-full bg-gray-700 text-gray-300 text-sm hover:bg-gray-600 transition">{{ $genre->name }}</a>
                @endforeach
            </div>

            <p class="text-gray-400 mb-6">Released on {{ \Carbon\Carbon::parse($album->release_date)->format('F d, Y') }}</p>

            <div class="flex items-center mb-8">
                <span class="text-4xl font-bold text-white mr-6">${{ $album->price }}</span>
                <form action="{{ route('customer.cart.store') }}" method="POST" class="flex items-center">
                    @csrf
                    <input type="hidden" name="album_id" value="{{ $album->id }}">
                    <div class="mr-4">
                        <label class="sr-only">Quantity</label>
                        <input type="number" name="quantity" value="1" min="1" class="w-16 bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 text-center focus:outline-none focus:border-blue-500">
                    </div>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition transform hover:scale-105">Add to Cart</button>
                </form>
            </div>

            <!-- Additional Details (Description placeholder if needed) -->
             <div class="border-t border-gray-700 pt-6">
                <h3 class="text-lg font-semibold text-white mb-2">About this Album</h3>
                <p class="text-gray-400">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
            </div>
        </div>
    </div>
</div>

<!-- Related Albums -->
<div class="mt-12">
    <h2 class="text-2xl font-bold text-white mb-6">More from {{ $album->artist->name }}</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        @php
            $relatedAlbums = $album->artist->albums->where('id', '!=', $album->id)->take(4);
        @endphp
        @foreach($relatedAlbums as $related)
        <div class="bg-gray-800 rounded-lg shadow-lg overflow-hidden border border-gray-700 hover:bg-gray-750 transition">
             <a href="{{ route('customer.albums.show', $related->id) }}">
                @if($related->cover_image)
                    <img src="{{ $related->cover_image }}" alt="{{ $related->title }}" class="w-full h-40 object-cover">
                @else
                    <div class="w-full h-40 bg-gray-700 flex items-center justify-center text-gray-400">No Image</div>
                @endif
            </a>
            <div class="p-4">
                <h4 class="text-md font-bold text-white truncate">{{ $related->title }}</h4>
                <p class="text-blue-400 font-bold mt-1">${{ $related->price }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
