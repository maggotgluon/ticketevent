<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class TicketVerificationController extends Controller
{
    public function verify(Request $request)
    {
        $request->validate([
            'ticket_token' => 'required|string',
        ]);

        $order = Order::where('ticket_token', $request->ticket_token)
            ->with('event')
            ->first();

        if (!$order) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ticket not found or invalid token.'
            ], 404);
        }

        if ($order->status !== 'approved') {
            return response()->json([
                'status' => 'error',
                'message' => 'This order has not been approved yet.'
            ], 400);
        }

        if ($order->is_checked_in) {
            return response()->json([
                'status' => 'error',
                'message' => 'This ticket has already been used for check-in.'
            ], 400);
        }

        // Mark as checked in
        $order->update(['is_checked_in' => true]);

        return response()->json([
            'status' => 'success',
            'message' => 'Check-in successful.',
            'customer' => $order->customer_name,
            'event' => $order->event->title,
            'quantity' => $order->quantity
        ]);
    }
}
