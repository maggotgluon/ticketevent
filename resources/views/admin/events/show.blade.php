@extends('layouts.admin')
@section('title', $event->title)
@section('content')
<div class="bg-white p-6 rounded shadow">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">{{ $event->title }}</h1>
        <div class="flex space-x-2">
            <a href="{{ route('admin.events.edit', $event) }}" class="bg-yellow-500 text-white px-4 py-2 rounded">Edit</a>
            <form action="{{ route('admin.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Delete this event?')">
                @csrf @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">Delete Event</button>
            </form>
        </div>
    </div>

    <h2 class="text-xl font-bold mb-4">Orders & Tickets</h2>
    <table class="w-full border-collapse text-sm">
        <thead>
            <tr class="bg-gray-50 text-left">
                <th class="p-3 border">Order ID</th>
                <th class="p-3 border">Customer</th>
                <th class="p-3 border">Status</th>
                <th class="p-3 border">Tickets</th>
            </tr>
        </thead>
        <tbody>
            @foreach($event->orders as $order)
            <tr>
                <td class="p-3 border">{{ $order->id }}</td>
                <td class="p-3 border">{{ $order->customer_name }}</td>
                <td class="p-3 border capitalize">{{ $order->status }}</td>
                <td class="p-3 border">
                    @foreach($order->tickets as $ticket)
                        <div class="mb-1 text-xs p-1 border rounded {{ $ticket->is_checked_in ? 'bg-green-50' : 'bg-gray-50' }}">
                            {{ $ticket->tier->name }}: {{ $ticket->is_checked_in ? 'Checked-in' : 'Pending' }}
                        </div>
                    @endforeach
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
