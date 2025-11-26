@extends('layouts.admin')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Intro Section</h1>
        @if(!$introSection)
            <a href="{{ route('admin.intro.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Create Intro Section</a>
        @endif
    </div>

    @if($introSection)
        <div class="border rounded-lg p-6">
            <div class="mb-4"><strong>Title:</strong> {{ $introSection->title }}</div>
            <div class="mb-4"><strong>Subtitle:</strong> {{ $introSection->subtitle }}</div>
            <div class="mt-4">
                <a href="{{ route('admin.intro.edit', $introSection) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mr-2">Edit</a>
                <form action="{{ route('admin.intro.destroy', $introSection) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </div>
        </div>
    @else
        <p class="text-gray-500">No intro section created yet.</p>
    @endif
</div>
@endsection

