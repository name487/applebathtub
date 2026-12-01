<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Mail\NewOrderAlert;
use App\Mail\OrderConfirmed;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class CheckoutService
{
    public function __construct(private PriceCalculator $prices, private Razorpay $razorpay) {}

    /**
     * Create an unpaid order from the customer's cart. Prices are always recalculated here;
     * any price sent by the browser is ignored.
     *
     * @param  array<string, mixed>  $details  Validated billing and delivery details.
     * @param  list<array{id: string, qty: int, options?: ?string, sel?: ?array<string, mixed>}>  $cart
     */
    public function placeOrder(User $user, array $details, array $cart): Order
    {
        $products = Product::active()->whereIn('id', array_column($cart, 'id'))->get()->keyBy('id');
        $items = [];

        foreach ($cart as $line) {
            $product = $products->get($line['id']);

            if ($product === null) {
                throw ValidationException::withMessages(['cart' => 'A product in your cart is no longer available. Please review your cart.']);
            }

            $selection = $this->prices->normalize($product, $line['sel'] ?? null);
            $unitPrice = $this->prices->unitPrice($product, $selection);

            if ($unitPrice === 0) {
                throw ValidationException::withMessages(['cart' => "{$product->name} is priced on request. Please remove it and contact us for a quotation."]);
            }

            $quantity = (int) $line['qty'];
            $items[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'options' => Str::limit(strip_tags((string) ($line['options'] ?? '')), 250, ''),
                'selection' => $selection,
                'image' => $product->images[0] ?? null,
                'unit_price' => $unitPrice,
                'quantity' => $quantity,
                'line_total' => $unitPrice * $quantity,
            ];
        }

        $subtotal = array_sum(array_column($items, 'line_total'));
        $shippingFee = config('shop.shipping_fee');

        return DB::transaction(function () use ($user, $details, $items, $subtotal, $shippingFee): Order {
            $order = $user->orders()->create([
                ...$details,
                'number' => $this->newOrderNumber(),
                'status' => OrderStatus::Pending,
                'payment_status' => PaymentStatus::Unpaid,
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total' => $subtotal + $shippingFee,
            ]);
            $order->items()->createMany($items);

            return $order;
        });
    }

    /**
     * Make sure the order has a Razorpay order to pay against.
     */
    public function preparePayment(Order $order): Order
    {
        if ($order->razorpay_order_id === null) {
            $gatewayOrder = $this->razorpay->createOrder($order->total, $order->number, ['order_number' => $order->number]);
            $order->update(['razorpay_order_id' => $gatewayOrder['id']]);
        }

        return $order;
    }

    /**
     * Record a successful payment. Safe to call more than once (browser callback and webhook).
     */
    public function markPaid(Order $order, string $paymentId): void
    {
        $updated = Order::whereKey($order->id)
            ->where('payment_status', '!=', PaymentStatus::Paid)
            ->whereNull('razorpay_payment_id')
            ->update([
                'razorpay_payment_id' => $paymentId,
                'payment_status' => PaymentStatus::Paid,
                'status' => OrderStatus::Confirmed,
                'paid_at' => now(),
                'cancelled_at' => null,
            ]);

        $order->refresh();

        if ($updated === 1) {
            $this->sendConfirmation($order);
        }
    }

    public function markFailed(Order $order): void
    {
        if ($order->payment_status === PaymentStatus::Unpaid) {
            $order->update(['payment_status' => PaymentStatus::Failed]);
        }
    }

    private function sendConfirmation(Order $order): void
    {
        try {
            Mail::to($order->email)->send(new OrderConfirmed($order));
            Mail::to(config('shop.admin_email'))->send(new NewOrderAlert($order));
        } catch (Throwable $e) {
            report($e);
        }
    }

    private function newOrderNumber(): string
    {
        do {
            $number = config('shop.order_prefix').'-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (Order::where('number', $number)->exists());

        return $number;
    }
}
