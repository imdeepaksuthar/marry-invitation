<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGalleryRequest;
use App\Http\Requests\UpdateGalleryRequest;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Gallery::class);
        $galleries = Gallery::latest()->get();
        return view('admin.gallery.index', compact('galleries'));
    }

    public function create()
    {
        $this->authorize('create', Gallery::class);
        return view('admin.gallery.create');
    }

    public function store(StoreGalleryRequest $request)
    {
        $this->authorize('create', Gallery::class);
        
        if ($request->hasFile('image_path')) {
            $imagePath = $request->file('image_path')->store('gallery', 'public');
            Gallery::create(['image_path' => $imagePath]);
        }
        
        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image uploaded successfully.');
    }

    public function edit(Gallery $gallery)
    {
        $this->authorize('update', $gallery);
        return view('admin.gallery.edit', compact('gallery'));
    }

    public function update(UpdateGalleryRequest $request, Gallery $gallery)
    {
        $this->authorize('update', $gallery);
        
        if ($request->hasFile('image_path')) {
            if ($gallery->image_path) {
                Storage::disk('public')->delete($gallery->image_path);
            }
            $imagePath = $request->file('image_path')->store('gallery', 'public');
            $gallery->update(['image_path' => $imagePath]);
        }
        
        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image updated successfully.');
    }

    public function destroy(Gallery $gallery)
    {
        $this->authorize('delete', $gallery);
        
        if ($gallery->image_path) {
            Storage::disk('public')->delete($gallery->image_path);
        }
        
        $gallery->delete();
        
        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image deleted successfully.');
    }
}
