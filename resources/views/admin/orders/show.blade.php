@extends('layouts.admin')
@section('title', 'View Ticket')
@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow-lg border-t-8 border-blue-600">
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">TICKET</h1>
        <p class="text-gray-500">Order ID: #{{ $order->id }}</p>
    </div>

    <div class="flex justify-center mb-6">
        <img src="{{ route('tickets.qr', ['token' => $order->ticket_token]) }}" alt="QR Code" class="w-64 h-64 border-4 border-gray-100 p-2">
    </div>

    <div class="space-y-4">
        <div>
            <label class="text-xs uppercase font-bold text-gray-400">Event</label>
            <p class="text-lg font-semibold">{{ $order->event->title }}</p>
        </div>
        <div>
            <label class="text-xs uppercase font-bold text-gray-400">Customer</label>
            <p class="text-lg font-semibold">{{ $order->customer_name }}</p>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-xs uppercase font-bold text-gray-400">Quantity</label>
                <p class="text-lg font-semibold">{{ $order->quantity }}</p>
            </div>
            <div>
                <label class="text-xs uppercase font-bold text-gray-400">Status</label>
                <p class="text-lg font-semibold text-green-600">{{ $order->is_checked_in ? 'Checked In' : 'Valid' }}</p>
            </div>
        </div>
        <div class="pt-4 border-t text-center">
            <p class="text-xs text-gray-400 font-mono">{{ $order->ticket_token }}</p>
        </div>
    </div>
    
    <div class="mt-8 flex space-x-2 no-print">
        <button onclick="window.print()" class="flex-1 bg-gray-800 text-white py-2 rounded-md font-bold">Print Ticket</button>
        <a href="{{ route('admin.orders.index') }}" class="flex-1 bg-gray-200 text-gray-800 py-2 rounded-md font-bold text-center">Back</a>
    </div>
</div>

<style>
    @media print {
        .no-print { display: none; }
        body { background: white; }
        .shadow-lg { shadow: none; }
    }
</style>
@endsection
