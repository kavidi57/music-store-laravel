@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-white">Genres</h2>
    <a href="{{ route('admin.genres.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500">Add Genre</a>
</div>

<div class="bg-gray-800 shadow rounded-lg overflow-hidden border border-gray-700">
    <table class="min-w-full divide-y divide-gray-700">
        <thead class="bg-gray-700">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-gray-800 divide-y divide-gray-700">
            @foreach($genres as $genre)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-gray-300">{{ $genre->name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <a href="{{ route('admin.genres.edit', $genre->id) }}" class="text-blue-400 hover:text-blue-300 mr-4">Edit</a>
                    <form action="{{ route('admin.genres.destroy', $genre->id) }}" method="POST" class="inline">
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
