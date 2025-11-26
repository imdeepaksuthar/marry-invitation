@extends('layouts.admin')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Hero Section</h1>
        @if(!$heroSection)
            <a href="{{ route('admin.hero.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Create Hero Section</a>
        @endif
    </div>

    @if($heroSection)
        <div class="border rounded-lg p-6">
            <div class="mb-4">
                <strong>Couple Names:</strong> {{ $heroSection->couple_names }}
            </div>
            <div class="mb-4">
                <strong>Wedding Date:</strong> {{ $heroSection->wedding_date->format('F d, Y') }}
            </div>
            @if($heroSection->banner_image)
            <div class="mb-4">
                <strong>Banner Image:</strong><br>
                <img src="{{ \Illuminate\Support\Facades\Storage::url($heroSection->banner_image) }}" alt="Banner" class="mt-2 h-32 w-auto">
            </div>
            @endif
            <div class="mt-4">
                <a href="{{ route('admin.hero.edit', $heroSection) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mr-2">Edit</a>
                <form action="{{ route('admin.hero.destroy', $heroSection) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </div>
        </div>
    @else
        <p class="text-gray-500">No hero section created yet.</p>
    @endif
</div>
@endsection

