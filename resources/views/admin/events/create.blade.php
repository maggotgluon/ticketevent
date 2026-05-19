@extends('layouts.admin')
@section('title', 'Create Event')
@section('content')
<h1 class="text-2xl font-bold mb-4">Create Event</h1>
<form action="{{ route('admin.events.store') }}" method="POST" class="bg-white p-6 rounded shadow max-w-lg">
    @csrf
    <div class="mb-4">
        <label class="block mb-1">Title</label>
        <input type="text" name="title" class="w-full border p-2 rounded" required>
    </div>
    <div class="mb-4">
        <label class="block mb-1">Description</label>
        <textarea name="description" class="w-full border p-2 rounded" required></textarea>
    </div>
    <div class="mb-4">
        <label class="block mb-1">Price</label>
        <input type="number" step="0.01" name="price" class="w-full border p-2 rounded" required>
    </div>
    <div class="mb-4">
        <label class="block mb-1">Total Tickets</label>
        <input type="number" name="total_tickets" class="w-full border p-2 rounded" required>
    </div>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
</form>
@endsection
