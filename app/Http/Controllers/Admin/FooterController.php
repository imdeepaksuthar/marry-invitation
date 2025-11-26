<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFooterRequest;
use App\Http\Requests\UpdateFooterRequest;
use App\Models\Footer;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Footer::class);
        $footer = Footer::first();
        return view('admin.footer.index', compact('footer'));
    }

    public function create()
    {
        $this->authorize('create', Footer::class);
        return view('admin.footer.create');
    }

    public function store(StoreFooterRequest $request)
    {
        $this->authorize('create', Footer::class);
        
        Footer::create($request->validated());
        
        return redirect()->route('admin.footer.index')->with('success', 'Footer created successfully.');
    }

    public function edit(Footer $footer)
    {
        $this->authorize('update', $footer);
        return view('admin.footer.edit', compact('footer'));
    }

    public function update(UpdateFooterRequest $request, Footer $footer)
    {
        $this->authorize('update', $footer);
        
        $footer->update($request->validated());
        
        return redirect()->route('admin.footer.index')->with('success', 'Footer updated successfully.');
    }

    public function destroy(Footer $footer)
    {
        $this->authorize('delete', $footer);
        
        $footer->delete();
        
        return redirect()->route('admin.footer.index')->with('success', 'Footer deleted successfully.');
    }
}
