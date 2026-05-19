# Ticket Booking Application Project Plan

This document outlines the architecture, features, and development plan for a custom ticket booking application. The system supports ticket purchases via standard web browsers and LINE LIFF, with dual delivery via email and LINE Messaging API.

## 1. Project Architecture & Technology Stack

- **Backend Framework:** Laravel (PHP)
- **Database:** MySQL
- **Customer Frontend:** Unified Web Frontend (Responsive HTML, CSS, JS; adaptable for standard web or LINE LIFF)
- **Admin Frontend:** Laravel Blade templates
- **QR Scanner:** Web-based using `html5-qrcode` JavaScript library
- **Integrations:**
    - LINE Messaging API (Ticket delivery)
    - LINE LIFF SDK (Authentication & webview)
    - Laravel Mail (Email ticket delivery)
- **Hosting:** Shared Hosting Environment

## 2. Database Schema

The core database consists of two tables:

### `events` Table
- `id` (INT, Primary Key)
- `title` (VARCHAR)
- `description` (TEXT)
- `price` (DECIMAL)
- `total_tickets` (INT)
- `created_at` (TIMESTAMP)

### `orders` Table
- `id` (INT, Primary Key)
- `event_id` (INT, Foreign Key referencing events.id)
- `customer_name` (VARCHAR)
- `customer_email` (VARCHAR, Nullable if only LINE ID provided)
- `quantity` (INT)
- `ticket_token` (VARCHAR, Unique, generated upon approval)
- `line_user_id` (VARCHAR, Nullable)
- `status` (VARCHAR, default 'pending')
- `payment_method` (VARCHAR, e.g., 'bank_transfer')
- `payment_proof_path` (VARCHAR, path to uploaded slip)
- `is_checked_in` (BOOLEAN, default false)
- `created_at` (TIMESTAMP)

## 3. User Flows

### Customer Journey (Unified Web & LIFF)
1.  **Discovery:** User accesses the link via a standard browser or inside LINE (OpenChat, OA).
2.  **Context Detection:** Frontend JS determines if the environment is LINE LIFF or a standard browser.
    - **If LIFF:** Grabs `line_user_id` automatically. Prompts user to add OA as friend if needed.
    - **If Standard Web:** Requires user to manually enter their email address.
3.  **Selection:** User views event details, selects quantity, and payment method (e.g., Bank Transfer).
4.  **Checkout:** User performs external payment, uploads the slip image, and submits the order. Order status is set to pending.
5.  **Delivery:**
    - **If LINE ID exists:** Ticket (QR Code) sent via LINE Messaging API upon admin approval.
    - **If Email exists:** Ticket (QR Code) sent via Email upon admin approval.
6.  **Check-in:** User presents QR code (from phone screen or email) at the event gate.

### Admin Flow
1.  **Event Management:** Admin uses the Laravel dashboard to CRUD events.
2.  **Verification:** Admin reviews pending orders and views uploaded payment slips.
3.  **Approval:** Admin clicks "Approve." System generates a unique `ticket_token`, creates a QR code, and triggers the delivery (LINE and/or Email).
4.  **Gate Scanning:** Admin opens the web-based scanner (mobile browser).
5.  **Validation:** Admin scans the user's QR code. The system checks the `ticket_token` against the database.
6.  **Confirmation:** If valid, `is_checked_in` becomes true, and the scanner displays success.

## 4. Development Phases

### Phase 1: Foundation
- Initialize Laravel project.
- Configure `.env` (Database, Mail, LINE credentials).
- Create and run migrations for `events` and `orders` tables.

### Phase 2: Core Logic (Models & Admin)
- Create `Event` and `Order` Eloquent Models.
- Build Admin Controllers and Blade views for Event management.
- Build Admin Controllers for viewing and approving Orders.

### Phase 3: Unified Frontend & Checkout API
- Create API endpoints for the frontend (`GET /events`, `POST /orders`).
- Develop the HTML/JS frontend, incorporating the LIFF SDK.
- Implement secure file upload logic for payment slips.

### Phase 4: Ticket Generation & Delivery
- Integrate a QR code generation library (e.g., `simplesoftwareio/simple-qrcode`).
- Implement the `TicketGenerated` Mailable for email delivery.
- Implement the LINE Messaging API call for LINE delivery.
- Tie generation and delivery to the Admin "Approve" action.

### Phase 5: Gate Scanner App
- Create the Blade view for the scanner utilizing `html5-qrcode`.
- Build the API endpoint (`POST /verify-ticket`) to validate tokens and update the database.
