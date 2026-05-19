@extends('layouts.admin')
@section('title', 'Create Event')
@section('content')
<h1 class="text-2xl font-bold mb-4">Create Advanced Event</h1>
<form action="{{ route('admin.events.store') }}" method="POST" class="space-y-6 max-w-4xl" enctype="multipart/form-data">
    @csrf
    <div class="bg-white p-6 rounded shadow grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <label class="block mb-1 font-bold">Event Title</label>
            <input type="text" name="title" class="w-full border p-2 rounded" required>
        </div>
        <div class="md:col-span-2">
            <label class="block mb-1 font-bold">Description</label>
            <textarea name="description" class="w-full border p-2 rounded h-32" required></textarea>
        </div>
        <div>
            <label class="block mb-1 font-bold">Location Name</label>
            <input type="text" name="location_name" class="w-full border p-2 rounded" placeholder="e.g. IMPACT Arena">
        </div>
        <div>
            <label class="block mb-1 font-bold">Google Maps URL</label>
            <input type="url" name="google_maps_url" class="w-full border p-2 rounded" placeholder="https://goo.gl/maps/...">
        </div>
        <div>
            <label class="block mb-1 font-bold">Event Date & Time</label>
            <input type="datetime-local" name="event_date" class="w-full border p-2 rounded">
        </div>
        <div>
            <label class="block mb-1 font-bold">Primary Brand Color</label>
            <input type="color" name="primary_color" value="#2563eb" class="w-full h-11 border p-1 rounded">
        </div>
        <div class="md:col-span-2">
            <label class="block mb-1 font-bold">Event Images (Primary image first)</label>
            <input type="file" name="images[]" multiple class="w-full border p-2 rounded">
            <p class="text-xs text-slate-400 mt-1">Recommended: 1200x630px for social sharing.</p>
        </div>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4 flex justify-between">
            Ticket Tiers
            <button type="button" onclick="addTier()" class="bg-blue-100 text-blue-600 px-3 py-1 rounded text-sm">+ Add Tier</button>
        </h2>
        <div id="tiers-container" class="space-y-4">
            <div class="tier-row grid grid-cols-1 md:grid-cols-4 gap-4 p-4 border rounded relative">
                <div class="md:col-span-2">
                    <label class="text-xs uppercase text-gray-400">Tier Name</label>
                    <input type="text" name="tiers[0][name]" class="w-full border p-2 rounded" placeholder="VIP, Regular..." required>
                </div>
                <div>
                    <label class="text-xs uppercase text-gray-400">Price</label>
                    <input type="number" step="0.01" name="tiers[0][price]" class="w-full border p-2 rounded" required>
                </div>
                <div>
                    <label class="text-xs uppercase text-gray-400">Quantity</label>
                    <input type="number" name="tiers[0][total_quantity]" class="w-full border p-2 rounded" required>
                </div>
            </div>
        </div>
    </div>

    <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold text-lg">Save Event & Tiers</button>
</form>

<script>
    let tierCount = 1;
    function addTier() {
        const container = document.getElementById('tiers-container');
        const row = document.createElement('div');
        row.className = 'tier-row grid grid-cols-1 md:grid-cols-4 gap-4 p-4 border rounded relative';
        row.innerHTML = `
            <div class="md:col-span-2">
                <label class="text-xs uppercase text-gray-400">Tier Name</label>
                <input type="text" name="tiers[${tierCount}][name]" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="text-xs uppercase text-gray-400">Price</label>
                <input type="number" step="0.01" name="tiers[${tierCount}][price]" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="text-xs uppercase text-gray-400">Quantity</label>
                <input type="number" name="tiers[${tierCount}][total_quantity]" class="w-full border p-2 rounded" required>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="absolute -right-2 -top-2 bg-red-500 text-white w-6 h-6 rounded-full text-xs">X</button>
        `;
        container.appendChild(row);
        tierCount++;
    }
</script>
@endsection
