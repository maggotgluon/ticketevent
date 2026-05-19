@extends('layouts.admin')
@section('title', 'View Tickets')
@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <div class="flex justify-between items-center no-print">
        <h1 class="text-3xl font-black text-gray-900 uppercase tracking-tighter">Order #{{ $order->id }} Tickets</h1>
        <div class="flex space-x-2">
            <button onclick="window.print()" class="bg-gray-900 text-white px-6 py-2 rounded-xl font-bold hover:bg-black transition shadow-lg">Print All</button>
            <a href="{{ route('admin.orders.index') }}" class="bg-white border-2 border-gray-200 px-6 py-2 rounded-xl font-bold text-gray-600 hover:bg-gray-50 transition">Back</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        @foreach($order->tickets as $ticket)
        <div class="bg-white rounded-[2.5rem] border-4 shadow-2xl overflow-hidden flex flex-col page-break transition-transform hover:scale-[1.02]" 
             style="border-color: {{ $order->event->primary_color }}33;"> <!-- 33 is 20% opacity for border -->
            
            <div class="p-6 text-white flex justify-between items-center" style="background-color: {{ $order->event->primary_color }};">
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest opacity-80">Official Entry Pass</p>
                    <h2 class="text-xl font-black leading-tight line-clamp-1 uppercase tracking-tighter">{{ $order->event->title }}</h2>
                </div>
                <div class="bg-white/20 backdrop-blur-md border border-white/30 px-4 py-1 rounded-full text-[10px] font-black uppercase">
                    {{ $ticket->tier->name }}
                </div>
            </div>
            
            <div class="p-8 flex flex-col items-center text-center relative">
                <!-- Branding element -->
                <div class="absolute top-0 right-0 w-24 h-24 opacity-5 -mr-8 -mt-8 rounded-full" style="background-color: {{ $order->event->primary_color }};"></div>

                <div class="bg-white p-4 rounded-[2rem] border-4 border-dashed mb-6 shadow-inner" style="border-color: {{ $order->event->primary_color }}66;">
                    <img src="{{ route('tickets.qr', ['token' => $ticket->unique_token]) }}" class="w-48 h-48">
                </div>
                
                <div class="space-y-1">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Admit One</p>
                    <p class="text-2xl font-black text-gray-900 uppercase tracking-tighter">{{ $order->customer_name }}</p>
                </div>

                <div class="mt-8 pt-6 border-t-2 border-gray-50 w-full grid grid-cols-2 gap-4">
                    <div class="text-left border-r border-gray-100">
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Event Date</p>
                        <p class="text-sm font-black text-gray-800">{{ $order->event->event_date?->format('d M Y') ?? 'TBA' }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Entry Time</p>
                        <p class="text-sm font-black text-gray-800">{{ $order->event->event_date?->format('H:i') ?? 'TBA' }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-900 p-4 text-center border-t border-gray-800">
                <code class="text-[9px] text-gray-400 font-mono tracking-widest opacity-50 uppercase">{{ $ticket->unique_token }}</code>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
    @media print {
        .no-print { display: none !important; }
        body { background: white !important; padding: 0 !important; }
        .page-break { page-break-inside: avoid; margin-bottom: 2rem; border-width: 1px !important; }
        .shadow-2xl { shadow: none !important; }
    }
</style>
@endsection
