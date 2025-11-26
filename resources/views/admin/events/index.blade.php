@extends('layouts.admin')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Wedding Events</h1>
        <a href="{{ route('admin.events.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Event</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($events as $event)
        <div class="border rounded-lg p-6">
            <h3 class="text-xl font-bold mb-2">{{ $event->title }}</h3>
            <p class="text-gray-600 mb-1">{{ $event->event_date->format('l, F d, Y') }}</p>
            <p class="text-gray-600 mb-2">{{ \Carbon\Carbon::createFromFormat('H:i:s', $event->event_time)->format('g:i A') }}</p>
            <p class="font-semibold mb-1">{{ $event->venue_name }}</p>
            <p class="text-sm text-gray-600 mb-4">{{ $event->venue_address }}</p>
            <div>
                <a href="{{ route('admin.events.edit', $event) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mr-2">Edit</a>
                <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="inline">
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

