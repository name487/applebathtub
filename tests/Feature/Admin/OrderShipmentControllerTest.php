<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OrderShipmentControllerTest extends TestCase
{
    use RefreshDatabase;

    private const API = 'apiv2.shiprocket.in/v1/external/';

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.shiprocket.email' => 'api@example.com', 'services.shiprocket.password' => 'secret', 'services.shiprocket.pickup_location' => 'Mumbai Warehouse']);
    }

    public function test_creates_the_shiprocket_order_with_the_parcel_size(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            self::API.'auth/login' => Http::response(['token' => 'sr-token']),
            self::API.'orders/create/adhoc' => Http::response(['order_id' => 555, 'shipment_id' => 777, 'status' => 'NEW']),
        ]);
        $order = Order::factory()->paid()->create(['name' => 'Asha Mehta']);
        $order->items()->create(['product_id' => null, 'name' => 'Delux', 'unit_price' => 100000, 'quantity' => 1, 'line_total' => 100000]);

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.orders.shipment.store', $order), ['weight' => 60, 'length' => 153, 'breadth' => 77, 'height' => 55])
            ->assertSessionHas('status');

        $order->refresh();
        $this->assertSame('555', $order->shiprocket_order_id);
        $this->assertSame('777', $order->shiprocket_shipment_id);
        $this->assertSame(OrderStatus::Processing, $order->status);
        Http::assertSent(fn (Request $request) => str_ends_with($request->url(), 'orders/create/adhoc')
            && $request->hasHeader('Authorization', 'Bearer sr-token')
            && $request['order_id'] === $order->number
            && $request['pickup_location'] === 'Mumbai Warehouse'
            && $request['billing_customer_name'] === 'Asha'
            && $request['billing_last_name'] === 'Mehta'
            && $request['payment_method'] === 'Prepaid'
            && $request['weight'] === 60.0);
    }

    public function test_unpaid_orders_cannot_be_shipped(): void
    {
        Http::preventStrayRequests();
        $order = Order::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.orders.shipment.store', $order), ['weight' => 1, 'length' => 1, 'breadth' => 1, 'height' => 1])
            ->assertSessionHas('error');

        $this->assertNull($order->refresh()->shiprocket_order_id);
    }

    public function test_assigns_a_courier_and_awb(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            self::API.'auth/login' => Http::response(['token' => 'sr-token']),
            self::API.'courier/assign/awb' => Http::response(['awb_assign_status' => 1, 'response' => ['data' => ['awb_code' => '19041234', 'courier_name' => 'Delhivery Surface']]]),
        ]);
        $order = Order::factory()->paid()->create(['shiprocket_order_id' => '555', 'shiprocket_shipment_id' => '777']);

        $this->actingAs(User::factory()->admin()->create())->post(route('admin.orders.shipment.courier', $order));

        $order->refresh();
        $this->assertSame('19041234', $order->awb_code);
        $this->assertSame('Delhivery Surface', $order->courier_name);
    }

    public function test_shiprocket_errors_are_shown_to_the_admin(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            self::API.'auth/login' => Http::response(['token' => 'sr-token']),
            self::API.'courier/assign/awb' => Http::response(['message' => 'Pincode not serviceable'], 422),
        ]);
        $order = Order::factory()->paid()->create(['shiprocket_order_id' => '555', 'shiprocket_shipment_id' => '777']);

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.orders.shipment.courier', $order))
            ->assertSessionHas('error', 'Shiprocket: Pincode not serviceable');
    }

    public function test_refreshing_tracking_marks_the_order_delivered(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            self::API.'auth/login' => Http::response(['token' => 'sr-token']),
            self::API.'courier/track/awb/AWB123456' => Http::response(['tracking_data' => ['shipment_track' => [['current_status' => 'Delivered']], 'track_url' => 'https://shiprocket.co/tracking/AWB123456']]),
        ]);
        $order = Order::factory()->shipped()->create();

        $this->actingAs(User::factory()->admin()->create())->post(route('admin.orders.shipment.track', $order));

        $order->refresh();
        $this->assertSame(OrderStatus::Delivered, $order->status);
        $this->assertNotNull($order->delivered_at);
    }
}
