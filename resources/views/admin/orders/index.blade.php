@extends('layouts.admin')
@section('title', 'Orders')
@section('content')
<h1 class="text-3xl font-bold mb-6 text-gray-800">Orders Management</h1>
<div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="p-4 text-left text-xs font-bold text-gray-400 uppercase">Customer</th>
                <th class="p-4 text-left text-xs font-bold text-gray-400 uppercase">Event</th>
                <th class="p-4 text-left text-xs font-bold text-gray-400 uppercase">Items</th>
                <th class="p-4 text-left text-xs font-bold text-gray-400 uppercase">Total</th>
                <th class="p-4 text-left text-xs font-bold text-gray-400 uppercase">Status</th>
                <th class="p-4 text-left text-xs font-bold text-gray-400 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr class="border-t hover:bg-gray-50 transition">
                <td class="p-4">
                    <div class="font-bold text-gray-900">{{ $order->customer_name }}</div>
                    <div class="text-xs text-gray-400">{{ $order->customer_email ?? $order->line_user_id }}</div>
                </td>
                <td class="p-4 text-sm text-gray-600">{{ $order->event->title }}</td>
                <td class="p-4">
                    @foreach($order->items as $item)
                    <div class="text-xs text-gray-500">• {{ $item->tier->name }} x {{ $item->quantity }}</div>
                    @endforeach
                </td>
                <td class="p-4 font-bold text-blue-600">฿{{ number_format($order->total_amount, 2) }}</td>
                <td class="p-4">
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $order->status === 'approved' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                        {{ strtoupper($order->status) }}
                    </span>
                </td>
                <td class="p-4">
                    <div class="flex space-x-2">
                        @if($order->status === 'pending')
                        <a href="{{ route('admin.orders.approve', $order) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg text-xs font-bold shadow-sm">Approve</a>
                        @else
                        <a href="{{ route('admin.orders.show', $order) }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-3 py-1.5 rounded-lg text-xs font-bold">View Ticket</a>
                        @endif
                        @if($order->payment_proof_path)
                        <a href="{{ asset('storage/' . $order->payment_proof_path) }}" target="_blank" class="text-gray-400 hover:text-blue-600 self-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </a>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
