@extends('layouts.admin')
@section('title', 'Events')
@section('content')
<div class="flex justify-between mb-4">
    <h1 class="text-2xl font-bold">Events</h1>
    <a href="{{ route('admin.events.create') }}" class="bg-green-500 text-white px-4 py-2 rounded">Create Event</a>
</div>
<div class="bg-white rounded shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="p-4 text-left">Title</th>
                <th class="p-4 text-left">Price</th>
                <th class="p-4 text-left">Tickets</th>
                <th class="p-4 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($events as $event)
            <tr class="border-t">
                <td class="p-4">{{ $event->title }}</td>
                <td class="p-4">{{ number_format($event->price, 2) }}</td>
                <td class="p-4">{{ $event->total_tickets }}</td>
                <td class="p-4">
                    <a href="{{ route('admin.events.edit', $event) }}" class="text-blue-600">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
