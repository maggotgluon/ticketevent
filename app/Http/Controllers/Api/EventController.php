<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        return response()->json(Event::with('tiers')->latest()->get());
    }

    public function show(Event $event)
    {
        return response()->json($event);
    }
}
