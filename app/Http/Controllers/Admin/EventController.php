<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\TicketTier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('tiers')->latest()->get();
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location_name' => 'nullable|string',
            'google_maps_url' => 'nullable|url',
            'event_date' => 'nullable|date',
            'tiers' => 'required|array|min:1',
            'tiers.*.name' => 'required|string',
            'tiers.*.price' => 'required|numeric|min:0',
            'tiers.*.total_quantity' => 'required|integer|min:1',
        ]);

        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $count = 1;
        while (Event::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $event = Event::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location_name' => $validated['location_name'] ?? null,
            'google_maps_url' => $validated['google_maps_url'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'primary_color' => $request->primary_color ?? '#2563eb',
            'slug' => $slug,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('events', 'public');
                $event->images()->create([
                    'path' => $path,
                    'is_primary' => ($index === 0)
                ]);
            }
        }

        foreach ($validated['tiers'] as $tier) {
            $event->tiers()->create([
                'name' => $tier['name'],
                'price' => $tier['price'],
                'total_quantity' => $tier['total_quantity'],
                'available_quantity' => $tier['total_quantity'],
            ]);
        }

        return redirect()->route('admin.events.index')->with('success', 'Event and Tiers created successfully.');
    }

    public function show(Event $event)
    {
        $event->load(['orders.tickets.tier', 'orders.items.tier']);
        return view('admin.events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $event->load('tiers');
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location_name' => 'nullable|string',
            'google_maps_url' => 'nullable|url',
            'event_date' => 'nullable|date',
            'tiers' => 'required|array|min:1',
            'tiers.*.id' => 'nullable|exists:ticket_tiers,id',
            'tiers.*.name' => 'required|string',
            'tiers.*.price' => 'required|numeric|min:0',
            'tiers.*.total_quantity' => 'required|integer|min:1',
        ]);

        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $count = 1;
        while (Event::where('slug', $slug)->where('id', '!=', $event->id ?? 0)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $event->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location_name' => $validated['location_name'] ?? null,
            'google_maps_url' => $validated['google_maps_url'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'primary_color' => $request->primary_color ?? '#2563eb',
            'slug' => $slug,
        ]);

        $keepIds = collect($validated['tiers'])->pluck('id')->filter()->toArray();
        $event->tiers()->whereNotIn('id', $keepIds)->delete();

        foreach ($validated['tiers'] as $tierData) {
            if (isset($tierData['id'])) {
                $tier = TicketTier::find($tierData['id']);
                $tier->update([
                    'name' => $tierData['name'],
                    'price' => $tierData['price'],
                    'total_quantity' => $tierData['total_quantity'],
                ]);
            } else {
                TicketTier::create([
                    'event_id' => $event->id,
                    'name' => $tierData['name'],
                    'price' => $tierData['price'],
                    'total_quantity' => $tierData['total_quantity'],
                    'available_quantity' => $tierData['total_quantity'],
                ]);
            }
        }

        return redirect()->route('admin.events.index')->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Event deleted successfully.');
    }
}
