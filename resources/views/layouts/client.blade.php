<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - TicketFlow</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased">
    <nav class="bg-white border-b sticky top-0 z-50 no-print">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-blue-600">TicketFlow</a>
        </div>
    </nav>

    <main class="py-12">
        @yield('content')
    </main>

    <footer class="bg-gray-900 text-gray-400 py-12 mt-20 no-print">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>© 2026 TicketFlow. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
