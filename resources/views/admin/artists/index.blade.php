@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-white">Artists</h2>
    <a href="{{ route('admin.artists.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500">Add Artist</a>
</div>

<div class="bg-gray-800 shadow rounded-lg overflow-hidden border border-gray-700">
    <table class="min-w-full divide-y divide-gray-700">
        <thead class="bg-gray-700">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Image</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Bio</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-gray-800 divide-y divide-gray-700">
            @foreach($artists as $artist)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($artist->image)
                        <img src="{{ $artist->image }}" alt="{{ $artist->name }}" class="h-10 w-10 rounded-full object-cover">
                    @else
                        <div class="h-10 w-10 rounded-full bg-gray-600 flex items-center justify-center text-xs text-white">N/A</div>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-300">{{ $artist->name }}</td>
                <td class="px-6 py-4 text-gray-300 truncate max-w-xs">{{ Str::limit($artist->bio, 50) }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <a href="{{ route('admin.artists.edit', $artist->id) }}" class="text-blue-400 hover:text-blue-300 mr-4">Edit</a>
                    <form action="{{ route('admin.artists.destroy', $artist->id) }}" method="POST" class="inline">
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
