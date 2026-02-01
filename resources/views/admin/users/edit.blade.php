@extends('layouts.admin')

@section('content')
<div class="max-w-md mx-auto bg-gray-800 p-6 rounded shadow border border-gray-700">
    <h2 class="text-xl font-bold text-white mb-4">Edit User</h2>
    
    @if ($errors->any())
        <div class="bg-red-900 border border-red-700 text-red-200 px-4 py-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Name</label>
            <input type="text" name="name" value="{{ $user->name }}" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Email</label>
            <input type="email" name="email" value="{{ $user->email }}" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-300 mb-2">Role</label>
            <select name="role_id" class="w-full bg-gray-700 border border-gray-600 text-white rounded px-3 py-2 focus:outline-none focus:border-blue-500">
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500">Update</button>
            <a href="{{ route('admin.users.index') }}" class="text-gray-400 hover:text-white">Cancel</a>
        </div>
    </form>
</div>
@endsection
