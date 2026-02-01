@extends('layouts.admin')

@section('content')
<div class="max-w-md mx-auto bg-gray-800 p-6 rounded shadow border border-gray-700">
    <h2 class="text-xl font-bold text-white mb-4">Edit Album</h2>
    
    @if ($errors->any())
        <div class="bg-red-900 border border-red-700 text-red-200 px-4 py-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.albums.update', $album->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Title</label>
            <input type="text" name="title" value="{{ $album->title }}" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Artist</label>
            <select name="artist_id" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500" required>
                @foreach($artists as $artist)
                    <option value="{{ $artist->id }}" {{ $album->artist_id == $artist->id ? 'selected' : '' }}>{{ $artist->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Genres</label>
            <select name="genres[]" multiple class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500 h-32">
                @foreach($genres as $genre)
                    <option value="{{ $genre->id }}" {{ $album->genres->contains($genre->id) ? 'selected' : '' }}>{{ $genre->name }}</option>
                @endforeach
            </select>
            <p class="text-gray-400 text-xs mt-1">Hold Ctrl (Windows) or Command (Mac) to select multiple.</p>
        </div>
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Price</label>
            <input type="number" step="0.01" name="price" value="{{ $album->price }}" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Current Cover</label>
            @if($album->cover_image)
                <img src="{{ $album->cover_image }}" alt="{{ $album->title }}" class="h-20 w-20 object-cover rounded mb-2">
            @else
                <p class="text-gray-500 text-sm">No cover uploaded.</p>
            @endif
            <label class="block text-gray-300 mb-2 mt-2">Update Cover</label>
            <input type="file" name="cover_image" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500">
        </div>
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Release Date</label>
            <input type="date" name="release_date" value="{{ $album->release_date }}" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500">
        </div>
        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500">Update</button>
            <a href="{{ route('admin.albums.index') }}" class="text-gray-400 hover:text-white">Cancel</a>
        </div>
    </form>
</div>
@endsection
