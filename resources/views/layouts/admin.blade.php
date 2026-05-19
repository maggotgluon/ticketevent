<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 p-4 text-white">
        <div class="container mx-auto flex justify-between">
            <a href="{{ route('admin.events.index') }}" class="font-bold">Ticket Admin</a>
            <div>
                <a href="{{ route('admin.scanner') }}" class="mr-4 font-bold text-yellow-300">Scanner</a>
                <a href="{{ route('admin.events.index') }}" class="mr-4">Events</a>
                <a href="{{ route('admin.orders.index') }}">Orders</a>
            </div>
        </div>
    </nav>
    <div class="container mx-auto p-6">
        @if(session('success'))
            <div class="bg-green-200 text-green-800 p-4 mb-4 rounded">{{ session('success') }}</div>
        @endif
        @yield('content')
    </div>
</body>
</html>
