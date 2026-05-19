<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Ticket;
use App\Mail\TicketGenerated;
use App\Services\LineMessagingService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    protected $lineService;

    public function __construct(LineMessagingService $lineService)
    {
        $this->lineService = $lineService;
    }

    public function index()
    {
        $orders = Order::with(['event', 'items.tier', 'tickets'])->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['event', 'items.tier', 'tickets.tier']);
        if ($order->tickets->count() === 0 && $order->status === 'approved') {
            // Self-heal if approved but no tickets (migration edge case)
            $this->generateTickets($order);
            $order->refresh();
        }
        return view('admin.orders.show', compact('order'));
    }

    public function approve(Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'Order is already ' . $order->status);
        }

        return DB::transaction(function () use ($order) {
            $order->update(['status' => 'approved']);
            $this->generateTickets($order);

            // Email Delivery
            if ($order->customer_email) {
                try {
                    Mail::to($order->customer_email)->send(new TicketGenerated($order));
                } catch (\Exception $e) {
                    \Log::error('Email delivery failed: ' . $e->getMessage());
                }
            }

            // LINE Delivery
            if ($order->line_user_id) {
                $this->lineService->sendFlexTicket($order->line_user_id, route('order.show_customer', ['token' => $order->token]), $order);
            }

            return back()->with('success', 'Order approved and ' . $order->tickets()->count() . ' tickets generated.');
        });
    }

    protected function generateTickets(Order $order)
    {
        $order->load('items');
        foreach ($order->items as $item) {
            for ($i = 0; $i < $item->quantity; $i++) {
                Ticket::create([
                    'order_id' => $order->id,
                    'ticket_tier_id' => $item->ticket_tier_id,
                    'unique_token' => Str::random(16) . '-' . Str::random(16),
                ]);
            }
        }
    }
}
