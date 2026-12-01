<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CheckoutControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.razorpay.key_id' => 'rzp_test_key', 'services.razorpay.key_secret' => 'secret']);
    }

    /**
     * @param  list<array<string, mixed>>  $cart
     * @return array<string, mixed>
     */
    private function checkoutData(array $cart): array
    {
        return [
            'name' => 'Asha Mehta',
            'phone' => '9876543210',
            'email' => 'asha@example.com',
            'address' => '12 Juhu Lane',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'pincode' => '400058',
            'needs_installation' => '1',
            'terms' => '1',
            'cart' => json_encode($cart),
        ];
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/checkout')->assertRedirect(route('login'));
    }

    public function test_places_an_order_at_the_server_price_and_opens_payment(): void
    {
        Http::preventStrayRequests();
        Http::fake(['api.razorpay.com/v1/orders' => Http::response(['id' => 'order_RZP1', 'amount' => 33800000, 'currency' => 'INR', 'status' => 'created'])]);
        $product = Product::factory()->create(['price' => 100000, 'series' => ['j-series', 'jx-series']]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/checkout', $this->checkoutData([
            ['id' => $product->id, 'qty' => 2, 'options' => 'White, JX4 Platinum', 'price' => 1, 'sel' => ['color' => 'White', 'size' => 0, 'series' => 'jx-series', 'pack' => 3]],
        ]));

        $order = Order::sole();
        $response->assertRedirect(route('orders.pay', $order));
        $this->assertSame(169000, $order->items->sole()->unit_price);
        $this->assertSame(338000, $order->total);
        $this->assertSame($user->id, $order->user_id);
        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame(PaymentStatus::Unpaid, $order->payment_status);
        $this->assertTrue($order->needs_installation);
        $this->assertSame('order_RZP1', $order->razorpay_order_id);
        Http::assertSent(fn (Request $request) => $request['amount'] === 33800000 && $request['receipt'] === $order->number);
    }

    public function test_rejects_a_hidden_product(): void
    {
        $product = Product::factory()->inactive()->create();

        $this->actingAs(User::factory()->create())
            ->post('/checkout', $this->checkoutData([['id' => $product->id, 'qty' => 1]]))
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_rejects_a_product_priced_on_request(): void
    {
        $product = Product::factory()->priceOnRequest()->create();

        $this->actingAs(User::factory()->create())
            ->post('/checkout', $this->checkoutData([['id' => $product->id, 'qty' => 1]]))
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_rejects_an_empty_cart_and_a_bad_pincode(): void
    {
        $data = ['pincode' => '4000'] + $this->checkoutData([]);

        $this->actingAs(User::factory()->create())
            ->post('/checkout', $data)
            ->assertSessionHasErrors(['cart_items', 'pincode']);
    }

    public function test_keeps_the_order_when_payments_are_not_configured(): void
    {
        config(['services.razorpay.key_id' => null]);
        $product = Product::factory()->create();

        $response = $this->actingAs(User::factory()->create())
            ->post('/checkout', $this->checkoutData([['id' => $product->id, 'qty' => 1]]));

        $order = Order::sole();
        $response->assertRedirect(route('account.orders.show', $order));
        $response->assertSessionHas('error');
        $this->assertNull($order->razorpay_order_id);
    }
}
