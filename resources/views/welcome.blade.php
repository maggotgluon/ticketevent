<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TicketFlow - Discover Events</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased">
    <nav class="bg-white border-b sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-blue-600">TicketFlow</h1>
            <div class="space-x-4 flex items-center">
                @auth
                    <a href="{{ route('profile') }}" class="text-blue-600 font-bold hover:underline">{{ auth()->user()->name }}</a>
                @else
                    <a href="/login" class="text-gray-600 hover:text-blue-600 font-medium">Login</a>
                @endauth
                <a href="/admin/events" class="text-gray-400 text-xs hover:text-blue-600 transition">Admin Dashboard</a>
            </div>
        </div>
    </nav>

    <header class="bg-blue-600 py-24 text-white text-center relative overflow-hidden">
        <div class="relative z-10">
            <h1 class="text-5xl md:text-7xl font-extrabold mb-6 animate__animated animate__fadeInDown">Find Your Next Experience</h1>
            <p class="text-xl md:text-2xl text-blue-100 animate__animated animate__fadeInUp">The simplest way to book tickets for the best events.</p>
        </div>
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-16">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-4xl font-bold text-gray-900 mb-2">Featured Events</h2>
                <p class="text-gray-500">Handpicked experiences just for you.</p>
            </div>
        </div>

        <div id="events-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            <!-- Loading state -->
            <div class="col-span-full flex flex-col items-center py-20">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mb-4"></div>
                <p class="text-gray-400">Loading events...</p>
            </div>
        </div>
    </main>

    <footer class="bg-gray-900 text-gray-400 py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="mb-4">© 2026 TicketFlow. All rights reserved.</p>
            <div class="flex justify-center space-x-6">
                <a href="#" class="hover:text-white">Privacy Policy</a>
                <a href="#" class="hover:text-white">Terms of Service</a>
                <a href="#" class="hover:text-white">Contact Us</a>
            </div>
        </div>
    </footer>

    <script>
        async function fetchEvents() {
            try {
                const res = await fetch('/api/events');
                const events = await res.json();
                const grid = document.getElementById('events-grid');
                
                if (events.length === 0) {
                    grid.innerHTML = `
                        <div class="col-span-full text-center py-20 bg-white rounded-3xl border border-dashed">
                            <p class="text-gray-400 text-lg">No events found. Check back later!</p>
                            <a href="/admin/events/create" class="mt-4 inline-block text-blue-600 font-bold">Create First Event</a>
                        </div>
                    `;
                    return;
                }

                grid.innerHTML = events.map(event => {
                    const minPrice = event.tiers && event.tiers.length > 0 
                        ? Math.min(...event.tiers.map(t => parseFloat(t.price))) 
                        : (parseFloat(event.price) || 0);

                    return `
                        <div class="bg-white rounded-[2rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-gray-100 group flex flex-col h-full">
                            <div class="h-64 bg-gray-200 relative overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&q=80" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                                <div class="absolute top-6 right-6 bg-white/95 backdrop-blur px-4 py-2 rounded-2xl text-sm font-black text-blue-600 shadow-xl uppercase tracking-tighter">
                                    ${event.event_date ? new Date(event.event_date).toLocaleDateString('en-US', {day: '2-digit', month: 'short'}) : 'TBA'}
                                </div>
                            </div>
                            <div class="p-8 flex-1 flex flex-col">
                                <div class="mb-4">
                                    <h3 class="text-2xl font-bold text-gray-900 group-hover:text-blue-600 transition mb-2">${event.title}</h3>
                                    <div class="flex items-center text-gray-400 text-sm mb-4">
                                        <span class="mr-3 flex items-center">📍 ${event.location_name || 'Online'}</span>
                                    </div>
                                    <p class="text-gray-500 line-clamp-3 leading-relaxed">${event.description}</p>
                                </div>
                                
                                <div class="mt-auto pt-6 border-t flex items-center justify-between">
                                    <div>
                                        <span class="text-[10px] text-gray-400 block uppercase font-black tracking-widest mb-1">Price starting at</span>
                                        <span class="text-2xl font-black text-blue-600">฿${minPrice.toLocaleString()}</span>
                                    </div>
                                    <a href="/event/${event.slug}" class="bg-gray-900 hover:bg-blue-600 text-white px-8 py-3 rounded-2xl font-bold transition-all shadow-lg active:scale-95">Get Tickets</a>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
            } catch (err) {
                document.getElementById('events-grid').innerHTML = '<p class="col-span-full text-center text-red-500">Failed to load events. Please try refreshing.</p>';
            }
        }
        window.onload = fetchEvents;
    </script>
</body>
</html>
