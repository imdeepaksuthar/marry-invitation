@extends('layouts.app')

@section('content')
<!-- Hero Section -->
@if($hero)
<section class="relative h-screen flex items-center justify-center bg-cover bg-center" style="background-image: url('{{ $hero->banner_image ? \Illuminate\Support\Facades\Storage::url($hero->banner_image) : 'https://via.placeholder.com/1920x1080' }}');">
    <div class="absolute inset-0 bg-black bg-opacity-40"></div>
    <div class="relative z-10 text-center text-white px-4">
        <p class="text-lg md:text-xl mb-4 font-sans">WE ARE GETTING MARRIED</p>
        <h1 class="text-5xl md:text-7xl font-serif mb-4">{{ $hero->couple_names }}</h1>
        <p class="text-lg md:text-xl font-sans">{{ $hero->wedding_date->format('F d, Y') }}</p>
    </div>
</section>
@endif

<!-- Intro Section -->
@if($intro)
<section class="bg-amber-50 py-20 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-4xl md:text-5xl font-serif text-rose-400 mb-4">{{ $intro->title }}</h2>
        <p class="text-xl text-amber-800 font-sans">{{ $intro->subtitle }}</p>
    </div>
</section>
@endif

<!-- Couple Section -->
@if($couples->count() > 0)
<section class="bg-amber-50 py-20 px-4">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-4xl md:text-5xl font-serif text-rose-400 text-center mb-8">The Couple</h2>
        <p class="text-center text-amber-900 mb-12 max-w-2xl mx-auto">
            Two hearts, one journey. We are so excited to celebrate our special day with you. We can't wait to start our forever, surrounded by the people we love most.
        </p>
        <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            @foreach($couples as $couple)
            <div class="text-center">
                <div class="mb-4">
                    <img src="{{ $couple->image ? \Illuminate\Support\Facades\Storage::url($couple->image) : 'https://via.placeholder.com/300' }}" alt="{{ $couple->name }}" class="w-48 h-48 rounded-full mx-auto object-cover">
                </div>
                <h3 class="text-2xl font-sans text-amber-900 mb-2">{{ $couple->name }}</h3>
                <p class="text-amber-700 text-sm">{{ $couple->role_title }}</p>
                @if($couple->description)
                <p class="text-amber-800 mt-4">{{ $couple->description }}</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Wedding Events -->
@if($events->count() > 0)
<section class="bg-amber-50 py-20 px-4">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-4xl md:text-5xl font-serif text-rose-400 text-center mb-12">Wedding Events</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($events as $event)
            <div class="bg-gray-100 rounded-lg p-6">
                <h3 class="text-xl font-bold text-amber-900 mb-4">{{ $event->title }}</h3>
                <p class="text-amber-700 mb-2">{{ $event->event_date->format('l, F d, Y') }}</p>
                <p class="text-amber-700 mb-4">{{ \Carbon\Carbon::createFromFormat('H:i:s', $event->event_time)->format('g:i A') }}</p>
                <p class="font-bold text-amber-900 mb-2">{{ $event->venue_name }}</p>
                <p class="text-amber-700 text-sm">{{ $event->venue_address }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Gallery Section -->
@if($galleries->count() > 0)
<section class="bg-amber-50 py-20 px-4">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-4xl md:text-5xl font-serif text-rose-400 text-center mb-12">Our Moments</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($galleries as $gallery)
            <div class="aspect-square overflow-hidden rounded-lg">
                <img src="{{ \Illuminate\Support\Facades\Storage::url($gallery->image_path) }}" alt="Gallery image" class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- RSVP Section -->
<section class="bg-amber-50 py-20 px-4">
    <div class="max-w-2xl mx-auto">
        <h2 class="text-4xl md:text-5xl font-serif text-rose-400 text-center mb-8">RSVP</h2>
        <p class="text-center text-amber-900 mb-8">Please kindly respond by September 12, 2025.</p>
        
        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('wedding.rsvp.store') }}" method="POST" class="bg-white rounded-lg p-8 shadow-lg">
            @csrf
            <div class="mb-4">
                <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                <input type="text" name="full_name" id="full_name" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-rose-400">
                @error('full_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input type="email" name="email" id="email" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-rose-400">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Will you be attending?</label>
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="radio" name="will_attend" value="yes" required class="mr-2">
                        <span>Yes, with pleasure!</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="will_attend" value="no" required class="mr-2">
                        <span>Regretfully decline</span>
                    </label>
                </div>
                @error('will_attend')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
            <button type="submit" class="w-full bg-rose-400 text-white py-3 rounded-md hover:bg-rose-500 transition-colors">Submit RSVP</button>
        </form>
    </div>
</section>

<!-- Footer -->
@if($footer)
<footer class="bg-slate-200 py-12 px-4">
    <div class="max-w-4xl mx-auto text-center text-amber-900">
        <h3 class="text-2xl font-bold mb-4">{{ $footer->couple_names }}</h3>
        <p class="mb-2">{{ $footer->event_date->format('F d, Y') }} | {{ $footer->city }}</p>
        <p class="text-sm">{{ $footer->message }}</p>
    </div>
</footer>
@endif
@endsection

