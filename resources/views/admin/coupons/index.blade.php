@extends('layouts.admin')
@section('title', 'Coupons')
@section('content')
<div class="flex justify-between mb-4">
    <h1 class="text-2xl font-bold">Coupons</h1>
    <a href="{{ route('admin.coupons.create') }}" class="bg-green-500 text-white px-4 py-2 rounded">Create Coupon</a>
</div>
<div class="bg-white rounded shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="p-4 text-left">Code</th>
                <th class="p-4 text-left">Type</th>
                <th class="p-4 text-left">Value</th>
                <th class="p-4 text-left">Usage</th>
                <th class="p-4 text-left">Expires</th>
                <th class="p-4 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($coupons as $coupon)
            <tr class="border-t">
                <td class="p-4 font-bold">{{ $coupon->code }}</td>
                <td class="p-4 text-sm">{{ ucfirst($coupon->type) }}</td>
                <td class="p-4">{{ $coupon->type === 'percentage' ? $coupon->value.'%' : '฿'.number_format($coupon->value, 2) }}</td>
                <td class="p-4">{{ $coupon->used }} / {{ $coupon->limit ?? '∞' }}</td>
                <td class="p-4 text-sm text-gray-500">{{ $coupon->expires_at?->format('d M Y') ?? 'Never' }}</td>
                <td class="p-4">
                    <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" onsubmit="return confirm('Delete this coupon?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
