<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $event->title }} - Ticket Booking</title>
    
    <!-- Open Graph Metadata -->
    <meta property="og:title" content="{{ $event->title }}">
    <meta property="og:description" content="{{ $event->description }}">
    @if($event->primaryImage)
        <meta property="og:image" content="{{ asset('storage/' . $event->primaryImage->path) }}">
    @endif
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --primary-color: {{ $event->primary_color }}; }
        .bg-primary { background-color: var(--primary-color); }
        .text-primary { color: var(--primary-color); }
        .border-primary { border-color: var(--primary-color); }
        .hover\:bg-primary:hover { background-color: var(--primary-color); opacity: 0.9; }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased">
    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="/" class="text-2xl font-black text-primary uppercase tracking-tighter">TicketFlow</a>
                <div class="flex items-center space-x-4">
                    <a href="/login" class="bg-primary text-white px-6 py-2 rounded-full font-bold hover:opacity-90 transition">Login</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="relative h-[60vh] overflow-hidden">
        <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&q=80" 
             class="w-full h-full object-cover animate__animated animate__fadeIn">
        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent flex items-end">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 w-full">
                <div class="max-w-3xl">
                    <span class="inline-block bg-primary text-white text-xs font-black px-3 py-1 rounded-full uppercase tracking-widest mb-4">Official Event</span>
                    <h1 class="text-5xl md:text-7xl font-black text-white mb-6 animate__animated animate__slideInUp tracking-tighter leading-tight">{{ $event->title }}</h1>
                    <div class="flex flex-wrap gap-8 text-white/80 font-bold uppercase text-xs tracking-widest">
                        <span class="flex items-center"><span class="text-primary mr-2 text-xl">📅</span> {{ $event->event_date?->format('d M Y @ H:i') ?? 'TBA' }}</span>
                        <span class="flex items-center"><span class="text-primary mr-2 text-xl">📍</span> {{ $event->location_name ?? 'Online' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
            <div class="lg:col-span-2 space-y-12">
                <section>
                    <h2 class="text-3xl font-black mb-6 uppercase tracking-tight italic border-l-8 border-primary pl-6">About the Event</h2>
                    <p class="text-gray-600 leading-relaxed text-xl">{{ $event->description }}</p>
                </section>

                <section>
                    <h2 class="text-3xl font-black mb-8 uppercase tracking-tight italic border-l-8 border-primary pl-6">Select Tickets</h2>
                    <div class="space-y-6">
                        @foreach($event->tiers as $tier)
                        <div class="group bg-white p-8 rounded-[2.5rem] border-2 border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-8 shadow-sm hover:shadow-2xl hover:border-primary transition-all duration-500">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="text-2xl font-black text-gray-900 uppercase tracking-tighter">{{ $tier->name }}</h3>
                                    @if($tier->available_quantity < 10)
                                    <span class="bg-red-100 text-red-600 text-[10px] font-black px-2 py-0.5 rounded-full uppercase">Only {{ $tier->available_quantity }} Left</span>
                                    @endif
                                </div>
                                <p class="text-gray-500 text-sm mb-4 font-medium">{{ $tier->description ?? 'Standard admission for this tier.' }}</p>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-3xl font-black text-primary">฿{{ number_format($tier->price) }}</span>
                                    <span class="text-gray-400 text-xs font-bold uppercase">/ Person</span>
                                </div>
                            </div>
                            <div class="flex items-center space-x-6 bg-gray-50 p-4 rounded-3xl border border-gray-100">
                                <button onclick="changeQty({{ $tier->id }}, -1)" class="w-12 h-12 flex items-center justify-center bg-white rounded-2xl shadow-sm hover:bg-red-50 hover:text-red-600 transition font-black text-xl">-</button>
                                <span id="qty-{{ $tier->id }}" class="text-2xl font-black w-8 text-center">0</span>
                                <button onclick="changeQty({{ $tier->id }}, 1)" class="w-12 h-12 flex items-center justify-center bg-white rounded-2xl shadow-sm hover:bg-green-50 hover:text-green-600 transition font-black text-xl">+</button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>
            </div>

            <div class="lg:col-span-1">
                <div class="sticky top-24 bg-white p-8 rounded-[3rem] border-2 border-gray-50 shadow-2xl overflow-hidden relative">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-full -mr-16 -mt-16"></div>
                    
                    <h3 class="text-2xl font-black mb-8 uppercase tracking-tighter italic">Your Order</h3>
                    <div id="cart-items" class="space-y-4 mb-8">
                        <p class="text-gray-400 text-center py-10 font-medium">Select a ticket to start your experience.</p>
                    </div>
                    
                    <div class="space-y-6 pt-8 border-t-2 border-dashed border-gray-100">
                        <div class="relative group">
                            <input type="text" id="coupon-code" placeholder="ENTER PROMO CODE" class="w-full border-2 border-gray-100 bg-gray-50 p-4 rounded-2xl pr-24 uppercase font-black tracking-widest text-sm focus:border-primary focus:outline-none transition-all">
                            <button onclick="applyCoupon()" class="absolute right-2 top-2 bg-primary text-white px-4 py-2 rounded-xl font-black text-[10px] uppercase shadow-lg active:scale-95 transition-all">Apply</button>
                        </div>
                        
                        <div class="space-y-2">
                            <div class="flex justify-between items-center text-gray-400 font-bold uppercase text-[10px] tracking-widest">
                                <span>Subtotal</span>
                                <span id="subtotal">฿0</span>
                            </div>
                            <div id="discount-row" class="hidden justify-between items-center text-green-600 font-black uppercase text-[10px] tracking-widest">
                                <span>Discount</span>
                                <span id="discount-amount">-฿0</span>
                            </div>
                            <div class="flex justify-between items-center pt-2">
                                <span class="font-black text-gray-900 uppercase tracking-tighter text-xl italic">Total</span>
                                <span id="total-price" class="text-3xl font-black text-primary tracking-tighter">฿0</span>
                            </div>
                        </div>
                        
                        <div id="checkout-form" class="hidden space-y-4 pt-6 border-t-2 border-gray-50 animate__animated animate__fadeIn">
                            <input type="text" id="cust-name" placeholder="YOUR FULL NAME" value="{{ auth()->check() ? auth()->user()->name : '' }}" {{ auth()->check() ? 'disabled' : '' }} class="w-full border-2 border-gray-100 bg-gray-50 p-4 rounded-2xl font-bold placeholder:text-gray-300 focus:border-primary focus:outline-none transition-all {{ auth()->check() ? 'opacity-50' : '' }}">
                            <input type="email" id="cust-email" placeholder="EMAIL ADDRESS" value="{{ auth()->check() ? auth()->user()->email : '' }}" {{ auth()->check() ? 'disabled' : '' }} class="w-full border-2 border-gray-100 bg-gray-50 p-4 rounded-2xl font-bold placeholder:text-gray-300 focus:border-primary focus:outline-none transition-all {{ auth()->check() ? 'opacity-50' : '' }}">
                            <div class="bg-gray-50 p-4 rounded-2xl border-2 border-dashed border-gray-200 text-center relative hover:border-primary transition-all group">
                                <label class="text-[10px] text-gray-400 uppercase font-black block mb-2 group-hover:text-primary">Upload Transfer Receipt (Slip)</label>
                                <input type="file" id="cust-proof" class="text-[10px] font-bold cursor-pointer opacity-0 absolute inset-0 w-full h-full">
                                <span id="file-name" class="text-xs font-bold text-gray-300 uppercase italic">Click to select file</span>
                            </div>
                            <button onclick="submitOrder()" class="w-full bg-primary text-white py-5 rounded-[2rem] font-black text-xl shadow-xl hover:scale-[1.02] active:scale-95 transition-all uppercase tracking-tighter italic">Confirm & Pay</button>
                        </div>
                        
                        <button id="show-checkout-btn" disabled onclick="showCheckout()" class="w-full bg-gray-900 text-white py-5 rounded-[2rem] font-black text-xl disabled:opacity-20 transition-all uppercase tracking-tighter italic shadow-xl active:scale-95">Checkout Now</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        const tiers = @json($event->tiers);
        let cart = {};
        let coupon = null;

        document.getElementById('cust-proof')?.addEventListener('change', (e) => {
            const fileName = e.target.files[0]?.name || 'Click to select file';
            document.getElementById('file-name').innerText = fileName;
        });

        function changeQty(id, delta) {
            const current = cart[id] || 0;
            const next = Math.max(0, current + delta);
            if (next === 0) delete cart[id]; else cart[id] = next;
            document.getElementById(`qty-${id}`).innerText = next;
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cart-items');
            const subtotalDisplay = document.getElementById('subtotal');
            const totalDisplay = document.getElementById('total-price');
            const btn = document.getElementById('show-checkout-btn');
            
            let subtotal = 0;
            let html = '';
            
            for (const [id, qty] of Object.entries(cart)) {
                const tier = tiers.find(t => t.id == id);
                subtotal += tier.price * qty;
                html += `
                    <div class="flex justify-between items-center group">
                        <span class="font-black uppercase text-xs tracking-tighter italic">${tier.name} <span class="text-primary">x ${qty}</span></span>
                        <span class="font-black text-gray-900 italic">฿${(tier.price * qty).toLocaleString()}</span>
                    </div>`;
            }
            
            container.innerHTML = html || '<p class="text-gray-400 text-center py-10 font-medium">Select a ticket to start your experience.</p>';
            subtotalDisplay.innerText = `฿${subtotal.toLocaleString()}`;
            
            let discount = 0;
            if (coupon) {
                if (coupon.type === 'percentage') discount = subtotal * (coupon.value / 100);
                else discount = Math.min(subtotal, coupon.value);
            }
            
            const total = subtotal - discount;
            document.getElementById('discount-row').classList.toggle('hidden', discount === 0);
            document.getElementById('discount-row').classList.add('flex');
            document.getElementById('discount-amount').innerText = `-฿${discount.toLocaleString()}`;
            totalDisplay.innerText = `฿${total.toLocaleString()}`;
            btn.disabled = subtotal === 0;
        }

        async function applyCoupon() {
            const code = document.getElementById('coupon-code').value;
            if(!code) return;
            const res = await fetch('/api/coupons/validate', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ code })
            });
            if (res.ok) {
                coupon = await res.json();
                alert('COUPON ACTIVATED!');
                renderCart();
            } else {
                alert('INVALID OR EXPIRED COUPON');
            }
        }

        function showCheckout() {
            document.getElementById('show-checkout-btn').classList.add('hidden');
            document.getElementById('checkout-form').classList.remove('hidden');
        }

        async function submitOrder() {
            const name = document.getElementById('cust-name').value;
            const email = document.getElementById('cust-email').value;
            const proof = document.getElementById('cust-proof').files[0];
            
            const isLiff = window.liffProfile && window.liffProfile.userId;
            
            if (!name || (!email && !isLiff) || !proof) return alert('MISSING REQUIRED FIELDS');
            
            const formData = new FormData();
            formData.append('event_id', {{ $event->id }});
            formData.append('customer_name', name);
            if (email) formData.append('customer_email', email);
            if (isLiff) formData.append('line_user_id', window.liffProfile.userId);
            @if(auth()->check())
            formData.append('user_id', {{ auth()->id() }});
            @endif
            formData.append('payment_proof', proof);
            if (coupon) formData.append('coupon_code', document.getElementById('coupon-code').value);
            
            let i = 0;
            for (const [id, qty] of Object.entries(cart)) {
                formData.append(`items[${i}][tier_id]`, id);
                formData.append(`items[${i}][quantity]`, qty);
                i++;
            }

            try {
                const res = await fetch('/api/orders', {
                    method: 'POST',
                    body: formData
                });

                if (res.ok) {
                    alert('SUCCESS! ORDER SUBMITTED.');
                    window.location.href = '/profile';
                } else {
                    const data = await res.json();
                    alert('ERROR: ' + (data.message || JSON.stringify(data.errors)));
                }
            } catch (e) {
                alert('NETWORK ERROR');
            }
        }
    </script>
</body>
</html>
