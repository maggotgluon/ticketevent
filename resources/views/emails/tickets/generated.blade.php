<x-mail::message>
# Hello, {{ $order->customer_name }}!

Your order for **{{ $order->event->title }}** has been approved.

Here is your ticket QR code. Please present this at the entrance.

<div style="text-align: center;">
    <img src="data:image/png;base64,{{ $qrCode }}" alt="Ticket QR Code">
    <p>Token: {{ $order->ticket_token }}</p>
</div>

**Details:**
- **Quantity:** {{ $order->quantity }}
- **Event Date:** {{ $order->event->created_at->format('d M Y') }}

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
