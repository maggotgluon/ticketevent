import './bootstrap';
import { animate, scroll, inView } from "motion";
import { Html5Qrcode, Html5QrcodeScanner } from "html5-qrcode";
import liff from '@line/liff';

window.animate = animate;
window.scroll = scroll;
window.inView = inView;
window.Html5Qrcode = Html5Qrcode;
window.Html5QrcodeScanner = Html5QrcodeScanner;
window.liff = liff;

// LIFF Initialization
const liffId = import.meta.env.VITE_LINE_LIFF_ID;

if (liffId) {
    liff.init({ liffId })
        .then(() => {
            console.log('LIFF Initialized');
            if (liff.isInClient()) {
                console.log('Running in LINE Client');
                handleLiffLogin();
            }
        })
        .catch((err) => {
            console.error('LIFF Initialization failed', err);
        });
}

async function handleLiffLogin() {
    if (!liff.isLoggedIn()) {
        liff.login();
    } else {
        const profile = await liff.getProfile();
        window.liffProfile = profile;
        
        // Auto-fill fields if they exist
        const nameInput = document.getElementById('cust-name');
        const emailInput = document.getElementById('cust-email');
        
        if (nameInput) {
            nameInput.value = profile.displayName;
        }
        if (emailInput) {
            emailInput.value = profile.userId + '@line-user.local'; // Fallback
            emailInput.disabled = true;
            emailInput.classList.add('bg-gray-100', 'cursor-not-allowed');
        }
        
        // Optionally, send a request to a new 'liff-auth' endpoint to sync session
        fetch('/api/liff-auth', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            },
            body: JSON.stringify({ profile: profile })
        });
    }
}
