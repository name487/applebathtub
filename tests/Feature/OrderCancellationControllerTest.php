<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\RefundStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCancellationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_unpaid_order_is_cancelled_straight_away(): void
    {
        $order = Order::factory()->create();

        $this->actingAs($order->user)->post(route('account.orders.cancel', $order), ['reason' => 'Changed my mind'])
            ->assertSessionHas('status');

        $this->assertSame(OrderStatus::Cancelled, $order->refresh()->status);
        $this->assertDatabaseCount('refunds', 0);
    }

    public function test_paid_order_creates_a_refund_request_for_the_full_amount(): void
    {
        $order = Order::factory()->paid()->create();

        $this->actingAs($order->user)->post(route('account.orders.cancel', $order), ['reason' => 'Ordered the wrong size']);

        $refund = $order->refunds()->sole();
        $this->assertSame(RefundStatus::Requested, $refund->status);
        $this->assertSame($order->total, $refund->amount);
        $this->assertSame(OrderStatus::Confirmed, $order->refresh()->status);
    }

    public function test_only_one_open_request_is_allowed(): void
    {
        $order = Order::factory()->paid()->create();

        $this->actingAs($order->user)->post(route('account.orders.cancel', $order), ['reason' => 'First']);
        $this->actingAs($order->user)->post(route('account.orders.cancel', $order), ['reason' => 'Second'])
            ->assertSessionHasErrors('reason');

        $this->assertSame(1, $order->refunds()->count());
    }

    public function test_shipped_order_cannot_be_cancelled_online(): void
    {
        $order = Order::factory()->shipped()->create();

        $this->actingAs($order->user)->post(route('account.orders.cancel', $order), ['reason' => 'Too late'])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('refunds', 0);
    }

    public function test_customers_cannot_cancel_someone_elses_order(): void
    {
        $order = Order::factory()->create();

        $this->actingAs(User::factory()->create())
            ->post(route('account.orders.cancel', $order), ['reason' => 'Mischief'])
            ->assertForbidden();

        $this->assertSame(OrderStatus::Pending, $order->refresh()->status);
    }
}
