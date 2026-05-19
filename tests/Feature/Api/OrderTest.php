<?php

namespace Tests\Feature\Api;

use App\Models\Event;
use App\Models\TicketTier;
use App\Models\Coupon;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_can_submit_order_with_multiple_tiers()
    {
        $event = Event::create([
            'title' => 'Test Event',
            'description' => 'Test Description',
            'slug' => 'test-event'
        ]);

        $tier1 = $event->tiers()->create([
            'name' => 'VIP',
            'price' => 1000,
            'total_quantity' => 10,
            'available_quantity' => 10
        ]);

        $tier2 = $event->tiers()->create([
            'name' => 'Regular',
            'price' => 500,
            'total_quantity' => 20,
            'available_quantity' => 20
        ]);

        $response = $this->postJson('/api/orders', [
            'event_id' => $event->id,
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'payment_proof' => UploadedFile::fake()->image('slip.jpg'),
            'items' => [
                ['tier_id' => $tier1->id, 'quantity' => 2],
                ['tier_id' => $tier2->id, 'quantity' => 1],
            ]
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('orders', [
            'customer_name' => 'John Doe',
            'total_amount' => 2500, // (1000*2) + (500*1)
        ]);
        $this->assertDatabaseCount('order_items', 2);
    }

    public function test_can_apply_coupon_to_order()
    {
        $event = Event::create(['title' => 'Event', 'description' => 'Desc', 'slug' => 'slug']);
        $tier = $event->tiers()->create(['name' => 'T1', 'price' => 1000, 'total_quantity' => 10, 'available_quantity' => 10]);
        
        $coupon = Coupon::create([
            'code' => 'DISCOUNT10',
            'type' => 'percentage',
            'value' => 10,
            'limit' => 10,
            'used' => 0
        ]);

        $response = $this->postJson('/api/orders', [
            'event_id' => $event->id,
            'customer_name' => 'John',
            'customer_email' => 'john@ex.com',
            'payment_proof' => UploadedFile::fake()->image('slip.jpg'),
            'coupon_code' => 'DISCOUNT10',
            'items' => [['tier_id' => $tier->id, 'quantity' => 1]]
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('orders', [
            'total_amount' => 900, // 1000 - 10%
            'discount_amount' => 100
        ]);
        
        $coupon->refresh();
        $this->assertEquals(1, $coupon->used);
    }

    public function test_cannot_book_more_than_available()
    {
        $event = Event::create(['title' => 'Event', 'description' => 'Desc', 'slug' => 'slug']);
        $tier = $event->tiers()->create(['name' => 'T1', 'price' => 100, 'total_quantity' => 5, 'available_quantity' => 5]);

        $response = $this->postJson('/api/orders', [
            'event_id' => $event->id,
            'customer_name' => 'John',
            'customer_email' => 'john@ex.com',
            'payment_proof' => UploadedFile::fake()->image('slip.jpg'),
            'items' => [['tier_id' => $tier->id, 'quantity' => 6]]
        ]);

        $response->assertStatus(422);
    }
}
