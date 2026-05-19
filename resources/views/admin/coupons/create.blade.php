@extends('layouts.admin')
@section('title', 'Create Coupon')
@section('content')
<h1 class="text-2xl font-bold mb-4">Create Coupon</h1>
<form action="{{ route('admin.coupons.store') }}" method="POST" class="bg-white p-6 rounded shadow max-w-lg space-y-4">
    @csrf
    <div>
        <label class="block mb-1 font-bold">Coupon Code</label>
        <input type="text" name="code" class="w-full border p-2 rounded uppercase" placeholder="SUMMER20" required>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block mb-1 font-bold">Type</label>
            <select name="type" class="w-full border p-2 rounded">
                <option value="percentage">Percentage (%)</option>
                <option value="fixed">Fixed Amount ($)</option>
            </select>
        </div>
        <div>
            <label class="block mb-1 font-bold">Value</label>
            <input type="number" step="0.01" name="value" class="w-full border p-2 rounded" required>
        </div>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block mb-1 font-bold">Usage Limit</label>
            <input type="number" name="limit" class="w-full border p-2 rounded" placeholder="Empty for unlimited">
        </div>
        <div>
            <label class="block mb-1 font-bold">Expiry Date</label>
            <input type="date" name="expires_at" class="w-full border p-2 rounded">
        </div>
    </div>
    <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold">Save Coupon</button>
</form>
@endsection
