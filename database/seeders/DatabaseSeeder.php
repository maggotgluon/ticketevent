<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketTier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Users
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@ticketflow.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'role' => 'admin'
        ]);

        $scanner = User::create([
            'name' => 'Ticket Scanner',
            'email' => 'scanner@ticketflow.com',
            'password' => Hash::make('password'),
            'role' => 'scanner'
        ]);

        $customer = User::create([
            'name' => 'John Doe',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
        ]);

        // 2. Create Event
        $event = Event::create([
            'title' => 'Grand Opening Concert',
            'description' => 'Experience the magic of music.',
            'event_date' => now()->addMonth(),
            'primary_color' => '#2563eb',
            'slug' => 'grand-opening-concert'
        ]);

        // 3. Create Ticket Tiers
        $vipTier = TicketTier::create([
            'event_id' => $event->id,
            'name' => 'VIP',
            'price' => 2000,
            'total_quantity' => 50,
            'available_quantity' => 45,
        ]);

        $regTier = TicketTier::create([
            'event_id' => $event->id,
            'name' => 'Regular',
            'price' => 500,
            'total_quantity' => 200,
            'available_quantity' => 195,
        ]);

        // 4. Create Orders & Tickets
        $order = Order::create([
            'event_id' => $event->id,
            'user_id' => $customer->id,
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'status' => 'approved',
            'total_amount' => 2500,
            'token' => Str::random(32)
        ]);

        $order->items()->create(['ticket_tier_id' => $vipTier->id, 'quantity' => 1, 'price' => 2000]);
        $order->items()->create(['ticket_tier_id' => $regTier->id, 'quantity' => 1, 'price' => 500]);

        Ticket::create(['order_id' => $order->id, 'ticket_tier_id' => $vipTier->id, 'unique_token' => 'VIP-123', 'is_checked_in' => false]);
        Ticket::create(['order_id' => $order->id, 'ticket_tier_id' => $regTier->id, 'unique_token' => 'REG-123', 'is_checked_in' => true, 'checked_in_at' => now(), 'checked_in_by' => $scanner->id]);
    }
}
