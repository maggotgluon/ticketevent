@extends('layouts.admin')
@section('title', 'Gate Scanner')
@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-2xl font-bold mb-4 text-center">Gate Scanner</h1>
    
    <div id="scanner-container" class="bg-white p-4 rounded-lg shadow-lg">
        <div id="reader" style="width: 100%"></div>
        <div id="result-container" class="mt-4 p-4 rounded hidden text-center">
            <h2 id="result-title" class="text-xl font-bold"></h2>
            <p id="result-msg" class="mt-2"></p>
            <button onclick="resetScanner()" class="mt-4 bg-blue-600 text-white px-6 py-2 rounded">Scan Next</button>
        </div>
    </div>

    <div class="mt-6 bg-gray-50 p-4 rounded border">
        <h3 class="font-bold mb-2">Instructions:</h3>
        <ul class="list-disc list-inside text-sm text-gray-600">
            <li>Allow camera access when prompted.</li>
            <li>Point the camera at the customer's QR code.</li>
            <li>The system will automatically verify and check them in.</li>
        </ul>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    const html5QrCode = new Html5Qrcode("reader");
    const resultContainer = document.getElementById('result-container');
    const resultTitle = document.getElementById('result-title');
    const resultMsg = document.getElementById('result-msg');
    const readerDiv = document.getElementById('reader');

    const qrConfig = { fps: 10, qrbox: { width: 250, height: 250 } };

    function startScanner() {
        html5QrCode.start(
            { facingMode: "environment" }, 
            qrConfig,
            onScanSuccess
        );
    }

    async function onScanSuccess(decodedText, decodedResult) {
        // Stop scanning while processing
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
                resultMsg.innerHTML = `
                    <strong>Event:</strong> ${data.event}<br>
                    <strong>Customer:</strong> ${data.customer}<br>
                    <strong>Quantity:</strong> ${data.quantity}
                `;
            } else {
                resultContainer.classList.add('bg-red-100', 'text-red-800');
                resultTitle.innerText = "INVALID TICKET";
                resultMsg.innerText = data.message || "Something went wrong.";
            }
        } catch (error) {
            resultContainer.classList.add('bg-red-100', 'text-red-800');
            resultTitle.innerText = "ERROR";
            resultMsg.innerText = "Network error. Please check your connection.";
        }
    }

    function resetScanner() {
        resultContainer.classList.add('hidden');
        readerDiv.classList.remove('hidden');
        startScanner();
    }

    // Start on load
    window.onload = startScanner;
</script>
@endsection
