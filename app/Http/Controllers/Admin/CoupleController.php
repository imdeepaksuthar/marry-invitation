<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCoupleRequest;
use App\Http\Requests\UpdateCoupleRequest;
use App\Models\Couple;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CoupleController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Couple::class);
        $couples = Couple::all();
        return view('admin.couples.index', compact('couples'));
    }

    public function create()
    {
        $this->authorize('create', Couple::class);
        return view('admin.couples.create');
    }

    public function store(StoreCoupleRequest $request)
    {
        $this->authorize('create', Couple::class);
        
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('couples', 'public');
        }
        
        Couple::create($data);
        
        return redirect()->route('admin.couples.index')->with('success', 'Couple created successfully.');
    }

    public function edit(Couple $couple)
    {
        $this->authorize('update', $couple);
        return view('admin.couples.edit', compact('couple'));
    }

    public function update(UpdateCoupleRequest $request, Couple $couple)
    {
        $this->authorize('update', $couple);
        
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            if ($couple->image) {
                Storage::disk('public')->delete($couple->image);
            }
            $data['image'] = $request->file('image')->store('couples', 'public');
        }
        
        $couple->update($data);
        
        return redirect()->route('admin.couples.index')->with('success', 'Couple updated successfully.');
    }

    public function destroy(Couple $couple)
    {
        $this->authorize('delete', $couple);
        
        if ($couple->image) {
            Storage::disk('public')->delete($couple->image);
        }
        
        $couple->delete();
        
        return redirect()->route('admin.couples.index')->with('success', 'Couple deleted successfully.');
    }
}
