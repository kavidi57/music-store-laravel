@extends('layouts.customer')

@section('content')
<!-- Artist Header -->
<div class="relative bg-gray-800 rounded-lg overflow-hidden mb-10 shadow-xl border border-gray-700">
    <div class="absolute inset-0 bg-gradient-to-r from-gray-900 to-gray-800 opacity-90"></div>
    <div class="relative max-w-7xl mx-auto py-12 px-6 flex flex-col md:flex-row items-center md:items-start">
        <div class="flex-shrink-0 mb-6 md:mb-0 md:mr-8">
            @if($artist->image)
                <img src="{{ $artist->image }}" alt="{{ $artist->name }}" class="w-48 h-48 rounded-full object-cover border-4 border-gray-700 shadow-lg">
            @else
                <div class="w-48 h-48 bg-gray-700 rounded-full flex items-center justify-center text-gray-400 text-6xl border-4 border-gray-600 shadow-lg">{{ strtoupper(substr($artist->name, 0, 1)) }}</div>
            @endif
        </div>
        <div class="text-center md:text-left">
            <h1 class="text-4xl font-extrabold tracking-tight text-white mb-4">{{ $artist->name }}</h1>
            <p class="text-lg text-gray-300 max-w-2xl leading-relaxed">{{ $artist->bio ?? 'No biography available.' }}</p>
        </div>
    </div>
</div>

<!-- Albums Grid -->
<div class="mb-8">
    <h2 class="text-2xl font-bold text-white mb-6 border-b border-gray-700 pb-2">Albums by {{ $artist->name }}</h2>
    
    @if($artist->albums->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($artist->albums as $album)
            <div class="bg-gray-800 rounded-lg shadow-lg overflow-hidden border border-gray-700 flex flex-col hover:bg-gray-750 transition">
                <a href="{{ route('customer.albums.show', $album->id) }}">
                    @if($album->cover_image)
                        <img src="{{ $album->cover_image }}" alt="{{ $album->title }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-700 flex items-center justify-center text-gray-400">No Image</div>
                    @endif
                </a>
                <div class="p-4 flex-1 flex flex-col">
                    <h3 class="text-lg font-bold text-white mb-1"><a href="{{ route('customer.albums.show', $album->id) }}" class="hover:text-blue-400">{{ $album->title }}</a></h3>
                    <p class="text-sm text-gray-500 mb-4">{{ \Carbon\Carbon::parse($album->release_date)->format('Y') }}</p>
                    <div class="mt-auto flex items-center justify-between">
                        <span class="text-blue-400 font-bold text-lg">${{ $album->price }}</span>
                        <form action="{{ route('customer.cart.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="album_id" value="{{ $album->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-3 py-1 rounded text-sm transition">Add</button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-400 italic">No albums found for this artist.</p>
    @endif
</div>
@endsection
