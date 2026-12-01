<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'number' => 'ABT-'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
            'user_id' => User::factory(),
            'status' => OrderStatus::Pending,
            'payment_status' => PaymentStatus::Unpaid,
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '9876543210',
            'address' => fake()->streetAddress(),
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'pincode' => '400058',
            'subtotal' => 100000,
            'shipping_fee' => 0,
            'total' => 100000,
            'razorpay_order_id' => 'order_'.Str::random(14),
        ];
    }

    public function paid(): static
    {
        return $this->state(fn () => [
            'status' => OrderStatus::Confirmed,
            'payment_status' => PaymentStatus::Paid,
            'razorpay_payment_id' => 'pay_'.Str::random(14),
            'paid_at' => now(),
        ]);
    }

    public function shipped(): static
    {
        return $this->paid()->state(fn () => [
            'status' => OrderStatus::Shipped,
            'shiprocket_order_id' => '1001',
            'shiprocket_shipment_id' => '2001',
            'awb_code' => 'AWB123456',
            'courier_name' => 'Delhivery',
            'shipped_at' => now(),
        ]);
    }
}
