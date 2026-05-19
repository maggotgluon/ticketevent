<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Mail\TicketGenerated;
use App\Services\LineMessagingService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    protected $lineService;

    public function __construct(LineMessagingService $lineService)
    {
        $this->lineService = $lineService;
    }

    public function index()
    {
        $orders = Order::with('event')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if (!$order->ticket_token) {
            return back()->with('error', 'Ticket has not been generated yet.');
        }
        return view('admin.orders.show', compact('order'));
    }

    public function approve(Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'Order is already ' . $order->status);
        }

        $order->update([
            'status' => 'approved',
            'ticket_token' => Str::random(32),
        ]);

        // 1. Email Delivery
        if ($order->customer_email) {
            Mail::to($order->customer_email)->send(new TicketGenerated($order));
        }

        // 2. LINE Delivery
        if ($order->line_user_id) {
            $qrUrl = route('tickets.qr', ['token' => $order->ticket_token]);
            $this->lineService->sendTicket($order->line_user_id, $qrUrl, $order->event->title);
        }

        return back()->with('success', 'Order approved and ticket delivered.');
    }
}
