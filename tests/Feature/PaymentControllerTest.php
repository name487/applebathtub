<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Mail\NewOrderAlert;
use App\Mail\OrderConfirmed;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PaymentControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.razorpay.key_id' => 'rzp_test_key', 'services.razorpay.key_secret' => 'secret']);
    }

    /**
     * @return array<string, string>
     */
    private function payment(Order $order, string $secret = 'secret'): array
    {
        return [
            'razorpay_order_id' => $order->razorpay_order_id,
            'razorpay_payment_id' => 'pay_ABC123',
            'razorpay_signature' => hash_hmac('sha256', $order->razorpay_order_id.'|pay_ABC123', $secret),
        ];
    }

    public function test_pay_page_opens_razorpay_checkout_for_the_order(): void
    {
        $order = Order::factory()->create();

        $this->actingAs($order->user)->get(route('orders.pay', $order))
            ->assertOk()
            ->assertSee('checkout.razorpay.com/v1/checkout.js', false)
            ->assertSee($order->razorpay_order_id);
    }

    public function test_genuine_payment_confirms_the_order_and_sends_emails(): void
    {
        Mail::fake();
        $order = Order::factory()->create();

        $this->actingAs($order->user)->post(route('orders.pay.verify', $order), $this->payment($order))
            ->assertRedirect(route('orders.complete', $order));

        $order->refresh();
        $this->assertSame(PaymentStatus::Paid, $order->payment_status);
        $this->assertSame(OrderStatus::Confirmed, $order->status);
        $this->assertSame('pay_ABC123', $order->razorpay_payment_id);
        Mail::assertSent(OrderConfirmed::class, fn ($mail) => $mail->hasTo($order->email));
        Mail::assertSent(NewOrderAlert::class, fn ($mail) => $mail->hasTo(config('shop.admin_email')));
    }

    public function test_forged_signature_does_not_mark_the_order_paid(): void
    {
        Mail::fake();
        $order = Order::factory()->create();

        $this->actingAs($order->user)->post(route('orders.pay.verify', $order), $this->payment($order, 'wrong-secret'))
            ->assertRedirect(route('account.orders.show', $order))
            ->assertSessionHas('error');

        $this->assertSame(PaymentStatus::Unpaid, $order->refresh()->payment_status);
        Mail::assertNothingSent();
    }

    public function test_a_signature_for_another_order_is_rejected(): void
    {
        $order = Order::factory()->create();
        $other = Order::factory()->create(['user_id' => $order->user_id]);

        $this->actingAs($order->user)->post(route('orders.pay.verify', $order), $this->payment($other));

        $this->assertSame(PaymentStatus::Unpaid, $order->refresh()->payment_status);
    }

    public function test_customers_cannot_open_someone_elses_order(): void
    {
        $order = Order::factory()->create();

        $this->actingAs(User::factory()->create())->get(route('orders.pay', $order))->assertForbidden();
        $this->actingAs(User::factory()->create())->get(route('account.orders.show', $order))->assertForbidden();
    }

    public function test_paying_twice_only_sends_one_confirmation(): void
    {
        Mail::fake();
        $order = Order::factory()->create();

        $this->actingAs($order->user)->post(route('orders.pay.verify', $order), $this->payment($order));
        $this->actingAs($order->user)->post(route('orders.pay.verify', $order), $this->payment($order));

        Mail::assertSent(OrderConfirmed::class, 1);
    }

    public function test_thank_you_page_shows_only_for_paid_orders(): void
    {
        $unpaid = Order::factory()->create();
        $paid = Order::factory()->paid()->create(['user_id' => $unpaid->user_id]);

        $this->actingAs($unpaid->user)->get(route('orders.complete', $unpaid))->assertRedirect(route('account.orders.show', $unpaid));
        $this->actingAs($unpaid->user)->get(route('orders.complete', $paid))->assertOk()->assertSee($paid->number);
    }
}
