@extends('layouts.admin')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Couple</h1>
    <form action="{{ route('admin.couples.update', $couple) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $couple->name) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="mb-4">
            <label for="role_title" class="block text-sm font-medium text-gray-700">Role Title</label>
            <input type="text" name="role_title" id="role_title" value="{{ old('role_title', $couple->role_title) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('role_title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <x-image-upload name="image" label="Image" value="{{ $couple->image }}" />
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" id="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $couple->description) }}</textarea>
            @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
            <a href="{{ route('admin.couples.index') }}" class="ml-4 text-gray-600 hover:text-gray-800">Cancel</a>
        </div>
    </form>
</div>
@endsection

