@extends('layouts.customer')

@section('content')
<div class="mb-8 border-b border-gray-700 pb-6">
    <h1 class="text-3xl font-bold text-white mb-2">{{ $genre->name }} Albums</h1>
    <p class="text-gray-400">Browsing all albums in the {{ $genre->name }} genre.</p>
</div>

@if($genre->albums->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($genre->albums as $album)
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
                <p class="text-gray-400 text-sm mb-2">{{ $album->artist->name }}</p>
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
    <div class="text-center py-12">
        <p class="text-gray-500 text-lg">No albums found in this genre yet.</p>
        <a href="{{ route('customer.dashboard') }}" class="text-blue-500 hover:text-blue-400 mt-4 inline-block">Go back home</a>
    </div>
@endif
@endsection
