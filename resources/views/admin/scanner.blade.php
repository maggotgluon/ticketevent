@extends('layouts.admin')
@section('title', 'Gate Scanner')
@section('content')
<div class="max-w-xl mx-auto space-y-8">
    <h1 class="text-2xl font-bold mb-4 text-center">Gate Scanner</h1>
    
    <div id="scanner-container" class="bg-white p-4 rounded-lg shadow-lg">
        <div id="reader" style="width: 100%; min-height: 300px;"></div>
        <div id="result-container" class="mt-4 p-4 rounded hidden text-center">
            <h2 id="result-title" class="text-xl font-bold"></h2>
            <p id="result-msg" class="mt-2"></p>
            <button onclick="resetScanner()" class="mt-4 bg-blue-600 text-white px-6 py-2 rounded">Scan Next</button>
        </div>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <h2 class="font-bold mb-4">Recent Scans</h2>
        <div id="recent-scans" class="space-y-2 text-sm">
            @php $recent = \App\Models\Ticket::where('is_checked_in', true)->with('order', 'scanner')->latest('checked_in_at')->limit(20)->get(); @endphp
            @foreach($recent as $t)
                <div class="p-2 border-b flex justify-between">
                    <span>{{ $t->order->customer_name }}</span>
                    <span class="text-gray-500">{{ $t->checked_in_at->format('H:i') }} ({{ $t->scanner->name ?? 'Admin' }})</span>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script>
    console.log("Scanner script loaded");
    
    // Initialize the scanner after DOM is ready
    document.addEventListener('DOMContentLoaded', () => {
        console.log("DOM loaded, initializing scanner");
        
        const html5QrCode = new Html5Qrcode("reader");
        const resultContainer = document.getElementById('result-container');
        const resultTitle = document.getElementById('result-title');
        const resultMsg = document.getElementById('result-msg');
        const readerDiv = document.getElementById('reader');

        const qrConfig = { fps: 10, qrbox: { width: 250, height: 250 } };

        function startScanner() {
            readerDiv.classList.remove('hidden');
            Html5Qrcode.getCameras().then(devices => {
                if (devices && devices.length) {
                    html5QrCode.start(
                        { facingMode: "environment" }, 
                        qrConfig,
                        onScanSuccess
                    ).catch(err => {
                        console.error("Scanner start error:", err);
                        alert("Could not start camera: " + err);
                    });
                } else {
                    alert("No cameras found.");
                }
            }).catch(err => {
                console.error("Get cameras error:", err);
                alert("Camera permission denied or error: " + err);
            });
        }

        async function onScanSuccess(decodedText, decodedResult) {
            await html5QrCode.stop();
            readerDiv.classList.add('hidden');
            verifyTicket(decodedText);
        }

        async function verifyTicket(token) {
            resultContainer.classList.remove('hidden', 'bg-green-100', 'bg-red-100', 'text-green-800', 'text-red-800');
            resultTitle.innerText = "Verifying...";
            resultMsg.innerText = "Please wait...";

            try {
                const response = await fetch('/api/verify-ticket', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ticket_token: token })
                });

                const data = await response.json();

                if (response.ok) {
                    resultContainer.classList.add('bg-green-100', 'text-green-800');
                    resultTitle.innerText = "CHECK-IN SUCCESS!";
                    resultMsg.innerHTML = `<strong>Event:</strong> ${data.event}<br><strong>Customer:</strong> ${data.customer}`;
                } else {
                    resultContainer.classList.add('bg-red-100', 'text-red-800');
                    resultTitle.innerText = "INVALID TICKET";
                    resultMsg.innerText = data.message || "Something went wrong.";
                }
            } catch (error) {
                resultContainer.classList.add('bg-red-100', 'text-red-800');
                resultTitle.innerText = "ERROR";
                resultMsg.innerText = "Network error.";
            }
        }

        window.resetScanner = function() {
            resultContainer.classList.add('hidden');
            readerDiv.classList.remove('hidden');
            startScanner();
        }

        startScanner();
    });
</script>
@endsection
