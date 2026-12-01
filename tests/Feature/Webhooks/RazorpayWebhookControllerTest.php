<?php

namespace Tests\Feature\Webhooks;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\RefundStatus;
use App\Models\Order;
use App\Models\Refund;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class RazorpayWebhookControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.razorpay.webhook_secret' => 'whsec']);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function sendWebhook(array $payload, string $secret = 'whsec'): TestResponse
    {
        $body = json_encode($payload);

        return $this->call('POST', '/webhooks/razorpay', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_RAZORPAY_SIGNATURE' => hash_hmac('sha256', $body, $secret),
        ], $body);
    }

    public function test_payment_captured_confirms_an_order_the_customer_left(): void
    {
        Mail::fake();
        $order = Order::factory()->create();

        $this->sendWebhook([
            'event' => 'payment.captured',
            'payload' => ['payment' => ['entity' => ['id' => 'pay_W1', 'order_id' => $order->razorpay_order_id]]],
        ])->assertOk();

        $order->refresh();
        $this->assertSame(PaymentStatus::Paid, $order->payment_status);
        $this->assertSame(OrderStatus::Confirmed, $order->status);
    }

    public function test_rejects_an_unsigned_webhook_with_400(): void
    {
        $order = Order::factory()->create();

        $this->sendWebhook([
            'event' => 'payment.captured',
            'payload' => ['payment' => ['entity' => ['id' => 'pay_W1', 'order_id' => $order->razorpay_order_id]]],
        ], 'attacker')->assertStatus(400);

        $this->assertSame(PaymentStatus::Unpaid, $order->refresh()->payment_status);
    }

    public function test_refund_processed_updates_the_order(): void
    {
        $refund = Refund::factory()->create(['status' => RefundStatus::Processing, 'razorpay_refund_id' => 'rfnd_1', 'amount' => 40000]);

        $this->sendWebhook([
            'event' => 'refund.processed',
            'payload' => ['refund' => ['entity' => ['id' => 'rfnd_1']]],
        ])->assertOk();

        $this->assertSame(RefundStatus::Processed, $refund->refresh()->status);
        $this->assertSame(PaymentStatus::PartiallyRefunded, $refund->order->payment_status);
        $this->assertSame(40000, $refund->order->refunded_amount);
    }

    public function test_repeated_refund_webhook_is_counted_once(): void
    {
        $refund = Refund::factory()->create(['status' => RefundStatus::Processing, 'razorpay_refund_id' => 'rfnd_1', 'amount' => 40000]);
        $payload = ['event' => 'refund.processed', 'payload' => ['refund' => ['entity' => ['id' => 'rfnd_1']]]];

        $this->sendWebhook($payload);
        $this->sendWebhook($payload);

        $this->assertSame(40000, $refund->order->refresh()->refunded_amount);
    }
}
