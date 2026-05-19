<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventDetailController extends Controller
{
    public function show($slug)
    {
        $event = Event::where('slug', $slug)->with(['tiers', 'images', 'primaryImage'])->firstOrFail();
        return view('events.show', compact('event'));
    }
}
