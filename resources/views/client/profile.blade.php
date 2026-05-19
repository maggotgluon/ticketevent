@extends('layouts.client')
@section('title', 'Profile')
@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div class="bg-white p-8 rounded-[2.5rem] border-2 border-gray-100 shadow-2xl flex flex-col md:flex-row items-center gap-8">
        <div class="w-32 h-32 bg-blue-100 rounded-[2rem] overflow-hidden">
            <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}" class="w-full h-full object-cover">
        </div>
        <div class="flex-1 text-center md:text-left">
            <h1 class="text-4xl font-black text-gray-900 uppercase tracking-tighter italic">{{ auth()->user()->name }}</h1>
            <p class="text-gray-500 font-bold uppercase text-sm tracking-widest mt-1">{{ auth()->user()->email }}</p>
            @if(auth()->user()->is_admin)
                <span class="inline-block bg-yellow-400 text-black px-3 py-1 rounded-full text-[10px] font-black uppercase mt-4 tracking-widest">Administrator</span>
            @endif
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="bg-gray-100 text-gray-600 px-8 py-3 rounded-2xl font-black shadow-sm hover:bg-red-50 hover:text-red-600 transition-all active:scale-95 uppercase italic tracking-tighter">Logout</button>
        </form>
    </div>

    <div class="mt-16">
        <h2 class="text-3xl font-black mb-8 uppercase tracking-tight italic border-l-8 border-blue-600 pl-6">Your Tickets</h2>
        
        @php 
            $orders = auth()->user()->orders()->with('event', 'tickets')->latest()->get(); 
            $groupedOrders = $orders->groupBy('event_id');
        @endphp
        
        @if($groupedOrders->count() > 0)
            <div class="space-y-8">
                @foreach($groupedOrders as $eventId => $eventOrders)
                <div class="bg-white p-8 rounded-[2.5rem] border-2 border-gray-100 shadow-sm">
                    <h3 class="text-2xl font-black text-gray-900 uppercase tracking-tighter italic mb-6 border-b pb-4">{{ $eventOrders->first()->event->title }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($eventOrders as $order)
                        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Order #{{ $order->id }} • {{ strtoupper($order->status) }}</p>
                            @if($order->status === 'approved')
                                <a href="{{ route('order.show_customer', $order->token) }}" class="block text-blue-600 font-bold hover:underline">View Your {{ $order->tickets->count() }} Tickets</a>
                            @else
                                <p class="text-gray-500 font-bold text-sm italic">Waiting for approval...</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-20 bg-white rounded-[3rem] border-2 border-dashed border-gray-100">
                <p class="text-gray-400 font-bold uppercase tracking-widest italic mb-6">No orders found yet.</p>
                <a href="/" class="bg-blue-600 text-white px-10 py-4 rounded-2xl font-black shadow-xl hover:scale-105 transition-all uppercase tracking-tighter italic">Discover Events</a>
            </div>
        @endif
    </div>
</div>
@endsection
