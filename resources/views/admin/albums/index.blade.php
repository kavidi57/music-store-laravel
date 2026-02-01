@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-white">Albums</h2>
    <a href="{{ route('admin.albums.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500">Add Album</a>
</div>

<div class="bg-gray-800 shadow rounded-lg overflow-hidden border border-gray-700">
    <table class="min-w-full divide-y divide-gray-700">
        <thead class="bg-gray-700">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Cover</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Title</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Artist</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Genres</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Price</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-gray-800 divide-y divide-gray-700">
            @foreach($albums as $album)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($album->cover_image)
                        <img src="{{ $album->cover_image }}" alt="{{ $album->title }}" class="h-10 w-10 object-cover rounded">
                    @else
                        <div class="h-10 w-10 bg-gray-600 rounded flex items-center justify-center text-xs text-white">N/A</div>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-300">{{ $album->title }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-300">{{ $album->artist->name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-300">
                    @foreach($album->genres as $genre)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-900 text-blue-200 mr-1">
                            {{ $genre->name }}
                        </span>
                    @endforeach
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-300">${{ $album->price }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <a href="{{ route('admin.albums.edit', $album->id) }}" class="text-blue-400 hover:text-blue-300 mr-4">Edit</a>
                    <form action="{{ route('admin.albums.destroy', $album->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-300" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
