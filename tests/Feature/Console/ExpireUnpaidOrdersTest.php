<?php

namespace Tests\Feature\Console;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpireUnpaidOrdersTest extends TestCase
{
    use RefreshDatabase;

    public function test_cancels_only_old_unpaid_orders(): void
    {
        $this->freezeTime();
        $old = Order::factory()->create(['created_at' => now()->subHours(25)]);
        $recent = Order::factory()->create(['created_at' => now()->subHours(2)]);
        $paid = Order::factory()->paid()->create(['created_at' => now()->subDays(3)]);

        $this->artisan('shop:expire-unpaid-orders')->assertSuccessful();

        $this->assertSame(OrderStatus::Cancelled, $old->refresh()->status);
        $this->assertSame(OrderStatus::Pending, $recent->refresh()->status);
        $this->assertSame(OrderStatus::Confirmed, $paid->refresh()->status);
    }
}
