<?php

namespace Tests\Feature\Webhooks;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShiprocketWebhookControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.shiprocket.webhook_token' => 'sr-hook-token']);
    }

    public function test_in_transit_update_marks_the_order_shipped(): void
    {
        $order = Order::factory()->paid()->create(['awb_code' => 'AWB9', 'shiprocket_shipment_id' => '1']);

        $this->postJson('/webhooks/delivery', ['awb' => 'AWB9', 'current_status' => 'IN TRANSIT'], ['x-api-key' => 'sr-hook-token'])
            ->assertOk();

        $order->refresh();
        $this->assertSame(OrderStatus::Shipped, $order->status);
        $this->assertSame('IN TRANSIT', $order->shipping_status);
        $this->assertNotNull($order->shipped_at);
    }

    public function test_return_to_origin_is_not_treated_as_delivered(): void
    {
        $order = Order::factory()->shipped()->create();

        $this->postJson('/webhooks/delivery', ['awb' => $order->awb_code, 'current_status' => 'RTO DELIVERED'], ['x-api-key' => 'sr-hook-token']);

        $this->assertSame(OrderStatus::Shipped, $order->refresh()->status);
    }

    public function test_rejects_requests_without_the_token_with_401(): void
    {
        $order = Order::factory()->shipped()->create();

        $this->postJson('/webhooks/delivery', ['awb' => $order->awb_code, 'current_status' => 'DELIVERED'], ['x-api-key' => 'guess'])
            ->assertUnauthorized();

        $this->assertSame(OrderStatus::Shipped, $order->refresh()->status);
    }
}
