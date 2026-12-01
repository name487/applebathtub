<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_finds_an_order_by_customer_phone(): void
    {
        $match = Order::factory()->create(['phone' => '9000011111']);
        $other = Order::factory()->create(['phone' => '9888877777']);

        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin/orders?q=900001')
            ->assertSee($match->number)
            ->assertDontSee($other->number);
    }

    public function test_order_page_suggests_a_parcel_size_from_the_products(): void
    {
        $order = Order::factory()->paid()->create();
        $product = Product::factory()->create(['weight_kg' => 60, 'length_cm' => 153, 'breadth_cm' => 77, 'height_cm' => 55]);
        $order->items()->create(['product_id' => $product->id, 'name' => $product->name, 'unit_price' => 100000, 'quantity' => 2, 'line_total' => 200000]);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee('name="weight" type="number" step="0.01" min="0.1" value="120"', false)
            ->assertSee('name="height" type="number" min="1" value="110"', false);
    }

    public function test_admin_marks_an_order_delivered(): void
    {
        $order = Order::factory()->shipped()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.orders.update', $order), ['status' => 'delivered', 'admin_note' => 'Signed by customer']);

        $order->refresh();
        $this->assertSame(OrderStatus::Delivered, $order->status);
        $this->assertNotNull($order->delivered_at);
        $this->assertSame('Signed by customer', $order->admin_note);
    }
}
