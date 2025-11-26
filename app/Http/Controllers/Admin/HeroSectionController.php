<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHeroSectionRequest;
use App\Http\Requests\UpdateHeroSectionRequest;
use App\Models\HeroSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSectionController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', HeroSection::class);
        $heroSection = HeroSection::first();
        return view('admin.hero.index', compact('heroSection'));
    }

    public function create()
    {
        $this->authorize('create', HeroSection::class);
        return view('admin.hero.create');
    }

    public function store(StoreHeroSectionRequest $request)
    {
        $this->authorize('create', HeroSection::class);
        
        $data = $request->validated();
        
        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = $request->file('banner_image')->store('hero', 'public');
        }
        
        HeroSection::create($data);
        
        return redirect()->route('admin.hero.index')->with('success', 'Hero section created successfully.');
    }

    public function edit(HeroSection $hero)
    {
        $this->authorize('update', $hero);
        return view('admin.hero.edit', compact('hero'));
    }

    public function update(UpdateHeroSectionRequest $request, HeroSection $hero)
    {
        $this->authorize('update', $hero);
        
        $data = $request->validated();
        
        if ($request->hasFile('banner_image')) {
            if ($hero->banner_image) {
                Storage::disk('public')->delete($hero->banner_image);
            }
            $data['banner_image'] = $request->file('banner_image')->store('hero', 'public');
        }
        
        $hero->update($data);
        
        return redirect()->route('admin.hero.index')->with('success', 'Hero section updated successfully.');
    }

    public function destroy(HeroSection $hero)
    {
        $this->authorize('delete', $hero);
        
        if ($hero->banner_image) {
            Storage::disk('public')->delete($hero->banner_image);
        }
        
        $hero->delete();
        
        return redirect()->route('admin.hero.index')->with('success', 'Hero section deleted successfully.');
    }
}
