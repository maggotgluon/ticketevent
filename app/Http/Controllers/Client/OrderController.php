<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function show($token)
    {
        $order = Order::where('token', $token)
            ->with(['event', 'items.tier', 'tickets.tier'])
            ->firstOrFail();

        return view('client.orders.show', compact('order'));
    }
}
