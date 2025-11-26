<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWeddingEventRequest;
use App\Http\Requests\UpdateWeddingEventRequest;
use App\Models\WeddingEvent;
use Illuminate\Http\Request;

class WeddingEventController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', WeddingEvent::class);
        $events = WeddingEvent::all();
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        $this->authorize('create', WeddingEvent::class);
        return view('admin.events.create');
    }

    public function store(StoreWeddingEventRequest $request)
    {
        $this->authorize('create', WeddingEvent::class);
        
        WeddingEvent::create($request->validated());
        
        return redirect()->route('admin.events.index')->with('success', 'Wedding event created successfully.');
    }

    public function edit(WeddingEvent $event)
    {
        $this->authorize('update', $event);
        return view('admin.events.edit', compact('event'));
    }

    public function update(UpdateWeddingEventRequest $request, WeddingEvent $event)
    {
        $this->authorize('update', $event);
        
        $event->update($request->validated());
        
        return redirect()->route('admin.events.index')->with('success', 'Wedding event updated successfully.');
    }

    public function destroy(WeddingEvent $event)
    {
        $this->authorize('delete', $event);
        
        $event->delete();
        
        return redirect()->route('admin.events.index')->with('success', 'Wedding event deleted successfully.');
    }
}
