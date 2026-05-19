<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Booking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://static.line-scdn.net/liff/edge/2/sdk.js"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div id="app" class="max-w-md mx-auto p-4">
        <header class="mb-6">
            <h1 class="text-3xl font-bold text-center text-blue-600">Event Tickets</h1>
        </header>

        <div id="event-list" class="space-y-4">
            <!-- Events loaded here -->
            <p class="text-center">Loading events...</p>
        </div>

        <div id="order-form" class="hidden mt-8 bg-white p-6 rounded-lg shadow-lg">
            <h2 class="text-xl font-bold mb-4">Book Tickets</h2>
            <form id="booking-form">
                <input type="hidden" id="event_id" name="event_id">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Event</label>
                    <input type="text" id="event_title" readonly class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-50 p-2">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input type="text" id="customer_name" name="customer_name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                </div>
                <div id="email-field" class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input type="email" id="customer_email" name="customer_email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Quantity</label>
                    <input type="number" id="quantity" name="quantity" min="1" value="1" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Upload Payment Slip (Bank Transfer)</label>
                    <input type="file" id="payment_proof" name="payment_proof" accept="image/*" required class="mt-1 block w-full">
                </div>
                <input type="hidden" id="line_user_id" name="line_user_id">
                <input type="hidden" name="payment_method" value="bank_transfer">
                
                <div class="flex space-x-2">
                    <button type="button" onclick="hideForm()" class="flex-1 bg-gray-300 py-2 rounded-md">Cancel</button>
                    <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded-md">Submit Order</button>
                </div>
            </form>
        </div>

        <div id="success-msg" class="hidden mt-8 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative text-center">
            <strong class="font-bold">Success!</strong>
            <p class="block sm:inline">Your order has been submitted and is waiting for approval.</p>
        </div>
    </div>

    <script>
        const API_BASE = '/api';
        let lineId = null;

        async function initLiff() {
            try {
                // User should set LIFF ID in environment later
                // await liff.init({ liffId: "YOUR_LIFF_ID" });
                if (liff.isLoggedIn()) {
                    const profile = await liff.getProfile();
                    lineId = profile.userId;
                    document.getElementById('line_user_id').value = lineId;
                    document.getElementById('customer_name').value = profile.displayName;
                    document.getElementById('email-field').classList.add('hidden');
                }
            } catch (err) {
                console.log('LIFF init failed or not in LINE browser', err);
            }
        }

        async function loadEvents() {
            const res = await fetch(`${API_BASE}/events`);
            const events = await res.json();
            const list = document.getElementById('event-list');
            list.innerHTML = events.map(event => `
                <div class="bg-white p-4 rounded-lg shadow border-l-4 border-blue-500">
                    <h3 class="text-lg font-bold">${event.title}</h3>
                    <p class="text-gray-600 text-sm mb-2">${event.description}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-blue-600 font-bold">฿${parseFloat(event.price).toLocaleString()}</span>
                        <button onclick="showForm(${event.id}, '${event.title}')" class="bg-blue-600 text-white px-4 py-1 rounded">Book Now</button>
                    </div>
                </div>
            `).join('');
        }

        function showForm(id, title) {
            document.getElementById('event_id').value = id;
            document.getElementById('event_title').value = title;
            document.getElementById('event-list').classList.add('hidden');
            document.getElementById('order-form').classList.remove('hidden');
        }

        function hideForm() {
            document.getElementById('order-form').classList.add('hidden');
            document.getElementById('event-list').classList.remove('hidden');
        }

        document.getElementById('booking-form').onsubmit = async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            try {
                const res = await fetch(`${API_BASE}/orders`, {
                    method: 'POST',
                    body: formData
                });
                
                if (res.ok) {
                    document.getElementById('order-form').classList.add('hidden');
                    document.getElementById('success-msg').classList.remove('hidden');
                } else {
                    const data = await res.json();
                    alert('Error: ' + JSON.stringify(data.errors));
                }
            } catch (err) {
                alert('Submission failed');
            }
        };

        // window.onload = () => {
        //     initLiff();
        //     loadEvents();
        // };
        // For testing without LIFF ID
        loadEvents();
    </script>
</body>
</html>
