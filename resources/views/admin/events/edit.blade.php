@extends('layouts.admin')
@section('title', 'Edit Event')
@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Event</h1>
<form action="{{ route('admin.events.update', $event) }}" method="POST" class="bg-white p-6 rounded shadow max-w-lg">
    @csrf
    @method('PUT')
    <div class="mb-4">
        <label class="block mb-1">Title</label>
        <input type="text" name="title" value="{{ $event->title }}" class="w-full border p-2 rounded" required>
    </div>
    <div class="mb-4">
        <label class="block mb-1">Description</label>
        <textarea name="description" class="w-full border p-2 rounded" required>{{ $event->description }}</textarea>
    </div>
    <div class="mb-4">
        <label class="block mb-1">Price</label>
        <input type="number" step="0.01" name="price" value="{{ $event->price }}" class="w-full border p-2 rounded" required>
    </div>
    <div class="mb-4">
        <label class="block mb-1">Total Tickets</label>
        <input type="number" name="total_tickets" value="{{ $event->total_tickets }}" class="w-full border p-2 rounded" required>
    </div>
    <div class="flex space-x-2">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
        <a href="{{ route('admin.events.index') }}" class="bg-gray-300 px-4 py-2 rounded">Cancel</a>
    </div>
</form>

<form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="mt-8" onsubmit="return confirm('Are you sure?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="text-red-600 text-sm underline">Delete Event</button>
</form>
@endsection
