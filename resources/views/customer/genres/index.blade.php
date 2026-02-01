@extends('layouts.customer')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white mb-2">Genres</h1>
    <p class="text-gray-400">Explore music by genre.</p>
</div>

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
    @foreach($genres as $genre)
    <a href="{{ route('customer.genres.show', $genre->id) }}" class="group">
        <div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 hover:bg-blue-900 hover:border-blue-600 transition p-6 text-center h-full flex flex-col justify-center items-center">
            <div class="w-16 h-16 bg-gray-700 rounded-full flex items-center justify-center text-gray-300 mb-4 group-hover:bg-blue-800 group-hover:text-white transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-white group-hover:text-white transition">{{ $genre->name }}</h3>
            <span class="text-xs text-gray-500 mt-2 group-hover:text-blue-200">{{ $genre->albums_count }} Albums</span>
        </div>
    </a>
    @endforeach
</div>
@endsection
