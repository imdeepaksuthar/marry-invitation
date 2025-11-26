@extends('layouts.admin')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Hero Section</h1>
    
    <form action="{{ route('admin.hero.update', $hero) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="couple_names" class="block text-sm font-medium text-gray-700">Couple Names</label>
            <input type="text" name="couple_names" id="couple_names" value="{{ old('couple_names', $hero->couple_names) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('couple_names')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="wedding_date" class="block text-sm font-medium text-gray-700">Wedding Date</label>
            <input type="date" name="wedding_date" id="wedding_date" value="{{ old('wedding_date', $hero->wedding_date->format('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('wedding_date')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        
        <x-image-upload name="banner_image" label="Banner Image" value="{{ $hero->banner_image }}" />
        
        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
            <a href="{{ route('admin.hero.index') }}" class="ml-4 text-gray-600 hover:text-gray-800">Cancel</a>
        </div>
    </form>
</div>
@endsection

