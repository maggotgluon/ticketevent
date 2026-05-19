<?php

namespace Tests\Feature\Admin;

use App\Models\Coupon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CouponTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = \App\Models\User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_view_coupons_index()
    {
        Coupon::create([
            'code' => 'TESTCOUPON',
            'type' => 'fixed',
            'value' => 100
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.coupons.index'));

        $response->assertStatus(200);
        $response->assertSee('TESTCOUPON');
    }

    public function test_admin_can_create_coupon()
    {
        $response = $this->actingAs($this->admin)->post(route('admin.coupons.store'), [
            'code' => 'NEWYEAR',
            'type' => 'percentage',
            'value' => 20,
            'limit' => 100
        ]);

        $response->assertRedirect(route('admin.coupons.index'));
        $this->assertDatabaseHas('coupons', ['code' => 'NEWYEAR']);
    }

    public function test_admin_can_delete_coupon()
    {
        $coupon = Coupon::create(['code' => 'DELME', 'type' => 'fixed', 'value' => 10]);

        $response = $this->actingAs($this->admin)->delete(route('admin.coupons.destroy', $coupon));

        $response->assertRedirect(route('admin.coupons.index'));
        $this->assertDatabaseMissing('coupons', ['code' => 'DELME']);
    }
}
