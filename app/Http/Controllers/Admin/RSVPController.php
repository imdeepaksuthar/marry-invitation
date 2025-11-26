<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rsvp;
use Illuminate\Http\Request;

class RSVPController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Rsvp::class);
        $rsvps = Rsvp::latest()->get();
        return view('admin.rsvp.index', compact('rsvps'));
    }
}
