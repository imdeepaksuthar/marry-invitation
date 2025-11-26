<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIntroSectionRequest;
use App\Http\Requests\UpdateIntroSectionRequest;
use App\Models\IntroSection;
use Illuminate\Http\Request;

class IntroSectionController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', IntroSection::class);
        $introSection = IntroSection::first();
        return view('admin.intro.index', compact('introSection'));
    }

    public function create()
    {
        $this->authorize('create', IntroSection::class);
        return view('admin.intro.create');
    }

    public function store(StoreIntroSectionRequest $request)
    {
        $this->authorize('create', IntroSection::class);
        
        IntroSection::create($request->validated());
        
        return redirect()->route('admin.intro.index')->with('success', 'Intro section created successfully.');
    }

    public function edit(IntroSection $intro)
    {
        $this->authorize('update', $intro);
        return view('admin.intro.edit', compact('intro'));
    }

    public function update(UpdateIntroSectionRequest $request, IntroSection $intro)
    {
        $this->authorize('update', $intro);
        
        $intro->update($request->validated());
        
        return redirect()->route('admin.intro.index')->with('success', 'Intro section updated successfully.');
    }

    public function destroy(IntroSection $intro)
    {
        $this->authorize('delete', $intro);
        
        $intro->delete();
        
        return redirect()->route('admin.intro.index')->with('success', 'Intro section deleted successfully.');
    }
}
