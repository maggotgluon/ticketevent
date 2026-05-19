<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketVerificationController extends Controller
{
    public function verify(Request $request)
    {
        $request->validate([
            'ticket_token' => 'required|string',
        ]);

        $ticket = Ticket::where('unique_token', $request->ticket_token)
            ->with(['order.event', 'tier'])
            ->first();

        if (!$ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ticket not found or invalid token.'
            ], 404);
        }

        if ($ticket->order->status !== 'approved') {
            return response()->json([
                'status' => 'error',
                'message' => 'The order for this ticket has not been approved.'
            ], 400);
        }

        if ($ticket->is_checked_in) {
            return response()->json([
                'status' => 'error',
                'message' => "ALREADY CHECKED-IN!\nAt: " . $ticket->checked_in_at->format('H:i:s d/m/Y')
            ], 400);
        }

        // Mark as checked in
        $ticket->update([
            'is_checked_in' => true,
            'checked_in_at' => now(),
            'checked_in_by' => auth()->id(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Check-in successful.',
            'customer' => $ticket->order->customer_name,
            'event' => $ticket->order->event->title,
            'quantity' => '1 (' . $ticket->tier->name . ')',
            'order_id' => $ticket->order_id
        ]);
    }
}
