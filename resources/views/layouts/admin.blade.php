<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 font-sans antialiased text-slate-900">
    <!-- Top Navigation -->
    <header class="bg-slate-900 text-white shadow-lg sticky top-0 z-40">
        <div class="container mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <button onclick="toggleSidebar()" class="md:hidden p-2 hover:bg-slate-800 rounded-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <a href="/" class="text-xl font-black text-blue-400 tracking-tighter">TICKET FLOW <span class="text-[10px] text-slate-500 font-bold ml-1 uppercase">Admin</span></a>
            </div>
            <div class="flex items-center space-x-6">
                <a href="{{ route('admin.scanner') }}" class="bg-yellow-400 text-black px-4 py-1.5 rounded-lg font-black text-xs uppercase shadow-lg shadow-yellow-500/20 hover:bg-yellow-300 transition-all">Gate Scanner</a>
                <div class="hidden md:block text-right">
                    <p class="text-xs font-bold leading-none">Administrator</p>
                    <p class="text-[10px] text-slate-400 uppercase tracking-widest mt-1">Super User</p>
                </div>
            </div>
        </div>
    </header>

    <div class="flex min-h-[calc(100-4rem)]">
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r transform -translate-x-full md:translate-x-0 md:relative transition-transform duration-200 ease-in-out">
            <nav class="p-6 space-y-1">
                <p class="px-3 text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Navigation</p>
                
                <a href="{{ route('admin.events.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.events.*') ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <span>Events</span>
                </a>

                <a href="{{ route('admin.coupons.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.coupons.*') ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <span>Coupons</span>
                </a>

                <a href="{{ route('admin.orders.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.orders.*') ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <span>Orders</span>
                </a>

                <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.users.*') ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <span>Users</span>
                </a>

                <div class="mt-10 pt-6 border-t">
                    <p class="px-3 text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Operations</p>
                    <a href="{{ route('admin.scanner') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-yellow-50 hover:text-yellow-700 transition-all">
                        <span>Check-in Scanner</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Overlay -->
        <div id="overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 hidden md:hidden"></div>

        <!-- Content -->
        <main class="flex-1 p-6 md:p-10 lg:p-12 overflow-x-hidden">
            @if(session('success'))
                <div class="bg-emerald-600 text-white p-4 mb-8 rounded-xl shadow-lg flex items-center animate__animated animate__fadeInDown">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    <p class="font-bold">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-600 text-white p-4 mb-8 rounded-xl shadow-lg flex items-center animate__animated animate__shakeX">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                    <p class="font-bold">{{ session('error') }}</p>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</body>
</html>
