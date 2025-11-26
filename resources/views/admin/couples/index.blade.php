@extends('layouts.admin')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Couples</h1>
        <a href="{{ route('admin.couples.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Couple</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($couples as $couple)
        <div class="border rounded-lg p-6">
            <img src="{{ $couple->image ? \Illuminate\Support\Facades\Storage::url($couple->image) : 'https://via.placeholder.com/200' }}" alt="{{ $couple->name }}" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
            <h3 class="text-xl font-bold mb-2">{{ $couple->name }}</h3>
            <p class="text-gray-600 mb-2">{{ $couple->role_title }}</p>
            <div class="mt-4">
                <a href="{{ route('admin.couples.edit', $couple) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mr-2">Edit</a>
                <form action="{{ route('admin.couples.destroy', $couple) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

