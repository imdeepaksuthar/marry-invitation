@extends('layouts.admin')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Create Wedding Event</h1>
    <form action="{{ route('admin.events.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="mb-4">
            <label for="event_date" class="block text-sm font-medium text-gray-700">Event Date</label>
            <input type="date" name="event_date" id="event_date" value="{{ old('event_date') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('event_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="mb-4">
            <label for="event_time" class="block text-sm font-medium text-gray-700">Event Time</label>
            <input type="time" name="event_time" id="event_time" value="{{ old('event_time') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('event_time')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="mb-4">
            <label for="venue_name" class="block text-sm font-medium text-gray-700">Venue Name</label>
            <input type="text" name="venue_name" id="venue_name" value="{{ old('venue_name') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('venue_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="mb-4">
            <label for="venue_address" class="block text-sm font-medium text-gray-700">Venue Address</label>
            <textarea name="venue_address" id="venue_address" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('venue_address') }}</textarea>
            @error('venue_address')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Create</button>
            <a href="{{ route('admin.events.index') }}" class="ml-4 text-gray-600 hover:text-gray-800">Cancel</a>
        </div>
    </form>
</div>
@endsection

