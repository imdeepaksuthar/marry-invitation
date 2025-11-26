@extends('layouts.admin')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Footer</h1>
    <form action="{{ route('admin.footer.update', $footer) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="couple_names" class="block text-sm font-medium text-gray-700">Couple Names</label>
            <input type="text" name="couple_names" id="couple_names" value="{{ old('couple_names', $footer->couple_names) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('couple_names')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="mb-4">
            <label for="event_date" class="block text-sm font-medium text-gray-700">Event Date</label>
            <input type="date" name="event_date" id="event_date" value="{{ old('event_date', $footer->event_date->format('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('event_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="mb-4">
            <label for="city" class="block text-sm font-medium text-gray-700">City</label>
            <input type="text" name="city" id="city" value="{{ old('city', $footer->city) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('city')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="mb-4">
            <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
            <textarea name="message" id="message" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('message', $footer->message) }}</textarea>
            @error('message')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
            <a href="{{ route('admin.footer.index') }}" class="ml-4 text-gray-600 hover:text-gray-800">Cancel</a>
        </div>
    </form>
</div>
@endsection

