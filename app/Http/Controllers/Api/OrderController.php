<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required_without:line_user_id|email|nullable',
            'line_user_id' => 'required_without:customer_email|string|nullable',
            'quantity' => 'required|integer|min:1',
            'payment_method' => 'required|string',
            'payment_proof' => 'required|image|max:2048',
        ]);

        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('payment_proofs', 'public');
            $validated['payment_proof_path'] = $path;
        }

        $order = Order::create($validated);

        return response()->json([
            'message' => 'Order submitted successfully. Waiting for approval.',
            'order' => $order
        ], 201);
    }
}
