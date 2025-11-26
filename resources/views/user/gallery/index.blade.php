@extends('layouts.user')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Gallery</h1>
        <a href="{{ route('user.gallery.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Image</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($galleries as $gallery)
        <div class="border rounded-lg overflow-hidden">
            <img src="{{ \Illuminate\Support\Facades\Storage::url($gallery->image_path) }}" alt="Gallery" class="w-full h-48 object-cover">
            <div class="p-4">
                <a href="{{ route('user.gallery.edit', $gallery) }}" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 mr-2">Edit</a>
                <form action="{{ route('user.gallery.destroy', $gallery) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

