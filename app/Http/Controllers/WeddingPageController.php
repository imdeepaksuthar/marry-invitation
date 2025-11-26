<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRsvpRequest;
use App\Models\Couple;
use App\Models\Footer;
use App\Models\Gallery;
use App\Models\HeroSection;
use App\Models\IntroSection;
use App\Models\Rsvp;
use App\Models\WeddingEvent;
use Illuminate\Http\Request;

class WeddingPageController extends Controller
{
    public function index()
    {
        $hero = HeroSection::first();
        $intro = IntroSection::first();
        $couples = Couple::all();
        $events = WeddingEvent::all();
        $galleries = Gallery::latest()->get();
        $footer = Footer::first();
        
        return view('public.index', compact('hero', 'intro', 'couples', 'events', 'galleries', 'footer'));
    }

    public function storeRsvp(StoreRsvpRequest $request)
    {
        Rsvp::create($request->validated());
        
        return redirect()->route('wedding.index')->with('success', 'Thank you for your RSVP!');
    }
}
