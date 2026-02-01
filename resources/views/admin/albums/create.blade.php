@extends('layouts.admin')

@section('content')
<div class="max-w-md mx-auto bg-gray-800 p-6 rounded shadow border border-gray-700">
    <h2 class="text-xl font-bold text-white mb-4">Add Album</h2>
    
    @if ($errors->any())
        <div class="bg-red-900 border border-red-700 text-red-200 px-4 py-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.albums.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Title</label>
            <input type="text" name="title" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Artist</label>
            <select name="artist_id" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500" required>
                <option value="">Select Artist</option>
                @foreach($artists as $artist)
                    <option value="{{ $artist->id }}">{{ $artist->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Genres</label>
            <select name="genres[]" multiple class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500 h-32">
                @foreach($genres as $genre)
                    <option value="{{ $genre->id }}">{{ $genre->name }}</option>
                @endforeach
            </select>
            <p class="text-gray-400 text-xs mt-1">Hold Ctrl (Windows) or Command (Mac) to select multiple.</p>
        </div>
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Price</label>
            <input type="number" step="0.01" name="price" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Cover Image</label>
            <input type="file" name="cover_image" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500">
        </div>
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Release Date</label>
            <input type="date" name="release_date" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500">
        </div>
        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500">Save</button>
            <a href="{{ route('admin.albums.index') }}" class="text-gray-400 hover:text-white">Cancel</a>
        </div>
    </form>
</div>
@endsection
