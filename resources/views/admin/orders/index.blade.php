@extends('layouts.admin')
@section('title', 'Orders')
@section('content')
<h1 class="text-2xl font-bold mb-4">Orders</h1>
<div class="bg-white rounded shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="p-4 text-left">Customer</th>
                <th class="p-4 text-left">Event</th>
                <th class="p-4 text-left">Qty</th>
                <th class="p-4 text-left">Status</th>
                <th class="p-4 text-left">Proof</th>
                <th class="p-4 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr class="border-t">
                <td class="p-4">{{ $order->customer_name }}<br><small>{{ $order->customer_email ?? $order->line_user_id }}</small></td>
                <td class="p-4">{{ $order->event->title }}</td>
                <td class="p-4">{{ $order->quantity }}</td>
                <td class="p-4">
                    <span class="px-2 py-1 rounded text-sm {{ $order->status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>
                <td class="p-4">
                    @if($order->payment_proof_path)
                    <a href="{{ asset('storage/' . $order->payment_proof_path) }}" target="_blank" class="text-blue-600">View Slip</a>
                    @endif
                </td>
                <td class="p-4">
                    @if($order->status === 'pending')
                    <a href="{{ route('admin.orders.approve', $order) }}" class="bg-blue-600 text-white px-2 py-1 rounded text-sm">Approve</a>
                    @else
                    <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline text-sm font-bold">View Ticket</a>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
