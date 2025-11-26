@extends('layouts.admin')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Footer</h1>
        @if(!$footer)
            <a href="{{ route('admin.footer.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Create Footer</a>
        @endif
    </div>
    @if($footer)
        <div class="border rounded-lg p-6">
            <div class="mb-4"><strong>Couple Names:</strong> {{ $footer->couple_names }}</div>
            <div class="mb-4"><strong>Event Date:</strong> {{ $footer->event_date->format('F d, Y') }}</div>
            <div class="mb-4"><strong>City:</strong> {{ $footer->city }}</div>
            <div class="mb-4"><strong>Message:</strong> {{ $footer->message }}</div>
            <div class="mt-4">
                <a href="{{ route('admin.footer.edit', $footer) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mr-2">Edit</a>
                <form action="{{ route('admin.footer.destroy', $footer) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </div>
        </div>
    @else
        <p class="text-gray-500">No footer created yet.</p>
    @endif
</div>
@endsection

