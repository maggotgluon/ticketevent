@extends('layouts.admin')
@section('title', 'Events')
@section('content')
<div class="flex justify-between mb-6 items-center">
    <h1 class="text-3xl font-bold text-gray-800">Events Management</h1>
    <a href="{{ route('admin.events.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-xl font-bold shadow-lg transition">Create New Event</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($events as $event)
    <div class="bg-white rounded-2xl shadow-sm border hover:shadow-md transition p-6 flex flex-col justify-between">
        <div>
            <div class="flex justify-between items-start mb-4">
                <h2 class="text-xl font-bold text-gray-900">{{ $event->title }}</h2>
                <span class="bg-blue-100 text-blue-600 text-xs font-bold px-2 py-1 rounded-full uppercase">{{ $event->event_date?->format('d M') ?? 'TBA' }}</span>
            </div>
            <p class="text-gray-500 text-sm mb-6 line-clamp-2">{{ $event->description }}</p>
            
            <div class="space-y-2 mb-6">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Ticket Tiers</p>
                @foreach($event->tiers as $tier)
                <div class="flex justify-between items-center text-sm p-2 bg-gray-50 rounded-lg">
                    <span class="font-medium text-gray-700">{{ $tier->name }}</span>
                    <span class="text-blue-600 font-bold">฿{{ number_format($tier->price) }} <small class="text-gray-400 font-normal">({{ $tier->available_quantity }}/{{ $tier->total_quantity }})</small></span>
                </div>
                @endforeach
            </div>
        </div>

        <div class="flex items-center space-x-2 pt-4 border-t">
            <a href="{{ route('admin.events.show', $event) }}" class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-600 py-2 rounded-xl text-sm font-bold">Manage</a>
            <a href="{{ route('events.show_detail', $event->slug) }}" target="_blank" class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-600 py-2 rounded-xl text-sm font-bold">Preview</a>
            <a href="{{ route('admin.events.edit', $event) }}" class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-xl text-sm font-bold shadow-md">Edit</a>
        </div>
    </div>
    @endforeach
</div>
@endsection
