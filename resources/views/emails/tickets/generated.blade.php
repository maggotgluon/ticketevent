<x-mail::message>
# Hello, {{ $order->customer_name }}!

Your order for **{{ $order->event->title }}** has been approved.

You have received **{{ $order->tickets->count() }}** tickets. You can view and print your tickets using the link below:

<x-mail::button :url="route('order.show_customer', ['token' => $order->token])">
View My Tickets
</x-mail::button>

*Note: In production, this link would lead to a secure client profile page.*

**Order Summary:**
@foreach($order->items as $item)
- {{ $item->tier->name }} x {{ $item->quantity }}
@endforeach

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
