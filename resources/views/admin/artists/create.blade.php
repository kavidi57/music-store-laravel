@extends('layouts.admin')

@section('content')
<div class="max-w-md mx-auto bg-gray-800 p-6 rounded shadow border border-gray-700">
    <h2 class="text-xl font-bold text-white mb-4">Add Artist</h2>
    
    @if ($errors->any())
        <div class="bg-red-900 border border-red-700 text-red-200 px-4 py-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.artists.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Name</label>
            <input type="text" name="name" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Bio</label>
            <textarea name="bio" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500"></textarea>
        </div>
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Image</label>
            <input type="file" name="image" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500">
        </div>
        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500">Save</button>
            <a href="{{ route('admin.artists.index') }}" class="text-gray-400 hover:text-white">Cancel</a>
        </div>
    </form>
</div>
@endsection
