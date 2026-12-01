<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\RefundStatus;
use App\Models\Order;
use App\Models\Refund;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RefundControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.razorpay.key_id' => 'rzp_test_key', 'services.razorpay.key_secret' => 'secret']);
    }

    public function test_approving_a_cancellation_refunds_in_full_and_cancels_the_order(): void
    {
        Http::preventStrayRequests();
        $refund = Refund::factory()->create();
        $order = $refund->order;
        Http::fake(["api.razorpay.com/v1/payments/{$order->razorpay_payment_id}/refund" => Http::response(['id' => 'rfnd_1', 'status' => 'processed', 'amount' => 10000000])]);

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.refunds.update', $refund), ['decision' => 'approve', 'amount' => 100000])
            ->assertSessionHas('status');

        $order->refresh();
        $this->assertSame(RefundStatus::Processed, $refund->refresh()->status);
        $this->assertSame('rfnd_1', $refund->razorpay_refund_id);
        $this->assertSame(PaymentStatus::Refunded, $order->payment_status);
        $this->assertSame(OrderStatus::Cancelled, $order->status);
        Http::assertSent(fn (Request $request) => $request['amount'] === 10000000);
    }

    public function test_pending_razorpay_refund_waits_for_the_webhook(): void
    {
        Http::preventStrayRequests();
        $refund = Refund::factory()->create();
        Http::fake(["api.razorpay.com/v1/payments/{$refund->order->razorpay_payment_id}/refund" => Http::response(['id' => 'rfnd_2', 'status' => 'pending', 'amount' => 5000000])]);

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.refunds.update', $refund), ['decision' => 'approve', 'amount' => 50000]);

        $this->assertSame(RefundStatus::Processing, $refund->refresh()->status);
        $this->assertSame(PaymentStatus::Paid, $refund->order->refresh()->payment_status);
        $this->assertSame(50000, $refund->order->refundableAmount());
    }

    public function test_cannot_refund_more_than_was_paid(): void
    {
        Http::preventStrayRequests();
        $refund = Refund::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.refunds.update', $refund), ['decision' => 'approve', 'amount' => 100001])
            ->assertSessionHasErrors('amount');

        $this->assertSame(RefundStatus::Requested, $refund->refresh()->status);
    }

    public function test_rejecting_a_request_keeps_the_order_paid(): void
    {
        $refund = Refund::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.refunds.update', $refund), ['decision' => 'reject', 'admin_note' => 'Already dispatched']);

        $this->assertSame(RefundStatus::Rejected, $refund->refresh()->status);
        $this->assertSame(PaymentStatus::Paid, $refund->order->refresh()->payment_status);
    }

    public function test_admin_issues_a_partial_refund_from_the_order_page(): void
    {
        Http::preventStrayRequests();
        $order = Order::factory()->paid()->create();
        Http::fake(["api.razorpay.com/v1/payments/{$order->razorpay_payment_id}/refund" => Http::response(['id' => 'rfnd_3', 'status' => 'processed', 'amount' => 2500000])]);

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.orders.refunds.store', $order), ['amount' => 25000, 'admin_note' => 'Goodwill']);

        $order->refresh();
        $this->assertSame(PaymentStatus::PartiallyRefunded, $order->payment_status);
        $this->assertSame(25000, $order->refunded_amount);
        $this->assertSame(OrderStatus::Confirmed, $order->status);
    }

    public function test_razorpay_error_is_shown_and_nothing_changes(): void
    {
        Http::preventStrayRequests();
        $refund = Refund::factory()->create();
        Http::fake(["api.razorpay.com/v1/payments/{$refund->order->razorpay_payment_id}/refund" => Http::response(['error' => ['description' => 'Insufficient balance']], 400)]);

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.refunds.update', $refund), ['decision' => 'approve', 'amount' => 1000])
            ->assertSessionHas('error', 'Razorpay: Insufficient balance');

        $this->assertSame(RefundStatus::Requested, $refund->refresh()->status);
    }
}
