@extends('layouts.admin')

@section('content')
<div class="max-w-md mx-auto bg-gray-800 p-6 rounded shadow border border-gray-700">
    <h2 class="text-xl font-bold text-white mb-4">Edit Artist</h2>
    
    @if ($errors->any())
        <div class="bg-red-900 border border-red-700 text-red-200 px-4 py-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.artists.update', $artist->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Name</label>
            <input type="text" name="name" value="{{ $artist->name }}" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Bio</label>
            <textarea name="bio" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500">{{ $artist->bio }}</textarea>
        </div>
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Current Image</label>
            @if($artist->image)
                <img src="{{ $artist->image }}" alt="{{ $artist->name }}" class="h-20 w-20 object-cover rounded mb-2">
            @else
                <p class="text-gray-500 text-sm">No image uploaded.</p>
            @endif
            <label class="block text-gray-300 mb-2 mt-2">Update Image</label>
            <input type="file" name="image" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500">
        </div>
        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500">Update</button>
            <a href="{{ route('admin.artists.index') }}" class="text-gray-400 hover:text-white">Cancel</a>
        </div>
    </form>
</div>
@endsection
