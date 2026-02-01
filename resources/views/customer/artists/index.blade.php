@extends('layouts.customer')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white mb-2">Artists</h1>
    <p class="text-gray-400">Browse our collection of talented artists.</p>
</div>

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
    @foreach($artists as $artist)
    <a href="{{ route('customer.artists.show', $artist->id) }}" class="group">
        <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700 hover:bg-gray-750 transition flex flex-col items-center p-6 text-center h-full">
            <div class="relative w-32 h-32 mb-4">
                @if($artist->image)
                    <img src="{{ $artist->image }}" alt="{{ $artist->name }}" class="w-full h-full object-cover rounded-full group-hover:scale-110 transition duration-300 border-4 border-gray-700 group-hover:border-blue-500">
                @else
                    <div class="w-full h-full bg-gray-700 rounded-full flex items-center justify-center text-gray-400 text-2xl group-hover:bg-gray-600 transition border-4 border-gray-700 group-hover:border-blue-500">{{ strtoupper(substr($artist->name, 0, 1)) }}</div>
                @endif
            </div>
            <h3 class="text-lg font-bold text-white mb-1 group-hover:text-blue-400 transition">{{ $artist->name }}</h3>
            <p class="text-sm text-gray-500">{{ $artist->albums_count }} Albums</p>
        </div>
    </a>
    @endforeach
</div>
@endsection
