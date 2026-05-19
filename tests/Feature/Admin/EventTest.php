<?php

namespace Tests\Feature\Admin;

use App\Models\Event;
use App\Models\User;
use App\Models\TicketTier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_view_events_index()
    {
        Event::create(['title' => 'Concert', 'description' => 'Cool concert', 'slug' => 'concert']);
        $response = $this->actingAs($this->admin)->get(route('admin.events.index'));
        $response->assertStatus(200);
        $response->assertSee('Concert');
    }
public function test_admin_can_create_event_with_tiers()
{
    $response = $this->actingAs($this->admin)->post(route('admin.events.store'), [
        'title' => 'Big Event',
        'description' => 'Huge event',
        'location_name' => 'Bangkok',
        'tiers' => [
            ['name' => 'VIP', 'price' => 1000, 'total_quantity' => 50],
            ['name' => 'Regular', 'price' => 500, 'total_quantity' => 200],
        ]
    ]);

    $response->assertRedirect(route('admin.events.index'));
    $this->assertDatabaseHas('events', ['title' => 'Big Event']);
    $this->assertDatabaseCount('ticket_tiers', 2);
}

public function test_admin_can_update_event_and_sync_tiers()
{
    $event = Event::create(['title' => 'Old Title', 'description' => 'Old desc', 'slug' => 'old-title']);
    $tier = $event->tiers()->create(['name' => 'T1', 'price' => 100, 'total_quantity' => 10, 'available_quantity' => 10]);

    $response = $this->actingAs($this->admin)->put(route('admin.events.update', $event), [
        'title' => 'New Title',
        'description' => 'New desc',
        'tiers' => [
            ['id' => $tier->id, 'name' => 'Updated T1', 'price' => 150, 'total_quantity' => 20],
            ['name' => 'New T2', 'price' => 200, 'total_quantity' => 5],
        ]
    ]);

    $response->assertRedirect(route('admin.events.index'));
        $this->assertDatabaseHas('events', ['title' => 'New Title']);
        $this->assertDatabaseHas('ticket_tiers', ['name' => 'Updated T1', 'price' => 150]);
        $this->assertDatabaseHas('ticket_tiers', ['name' => 'New T2', 'price' => 200]);
        $this->assertDatabaseCount('ticket_tiers', 2);
    }
}
