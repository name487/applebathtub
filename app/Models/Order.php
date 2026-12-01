<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\RefundStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'number', 'user_id', 'status', 'payment_status', 'name', 'company', 'email', 'phone', 'address', 'city',
    'state', 'pincode', 'gstin', 'needs_installation', 'notes', 'subtotal', 'shipping_fee', 'total',
    'refunded_amount', 'razorpay_order_id', 'razorpay_payment_id', 'paid_at', 'shiprocket_order_id',
    'shiprocket_shipment_id', 'awb_code', 'courier_name', 'shipping_status', 'tracking_url', 'label_url',
    'pickup_scheduled_at', 'shipped_at', 'delivered_at', 'cancelled_at', 'admin_note',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'payment_status' => PaymentStatus::class,
            'needs_installation' => 'boolean',
            'subtotal' => 'integer',
            'shipping_fee' => 'integer',
            'total' => 'integer',
            'refunded_amount' => 'integer',
            'paid_at' => 'datetime',
            'pickup_scheduled_at' => 'datetime',
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return HasMany<Refund, $this>
     */
    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class)->latest();
    }

    public function isPaid(): bool
    {
        return in_array($this->payment_status, [PaymentStatus::Paid, PaymentStatus::PartiallyRefunded], true);
    }

    /**
     * Amount still available to refund, after processed refunds and those already in progress.
     */
    public function refundableAmount(): int
    {
        if (! $this->isPaid()) {
            return 0;
        }

        $inProgress = $this->refunds()
            ->where('status', RefundStatus::Processing)
            ->sum('amount');

        return max(0, $this->total - $this->refunded_amount - (int) $inProgress);
    }

    public function hasOpenRefundRequest(): bool
    {
        return $this->refunds()->where('status', RefundStatus::Requested)->exists();
    }

    public function hasShipment(): bool
    {
        return $this->shiprocket_shipment_id !== null;
    }

    /**
     * Update the order from a Shiprocket tracking status such as "IN TRANSIT" or "DELIVERED".
     */
    public function applyShippingStatus(string $shippingStatus): void
    {
        $status = strtoupper(trim($shippingStatus));
        $this->shipping_status = $status;

        if ($this->status !== OrderStatus::Cancelled) {
            $isReturn = str_contains($status, 'RTO');

            if ($status === 'DELIVERED') {
                $this->status = OrderStatus::Delivered;
                $this->delivered_at ??= now();
            } elseif (! $isReturn && collect(['PICKED UP', 'SHIPPED', 'IN TRANSIT', 'OUT FOR DELIVERY', 'REACHED'])->contains(fn ($s) => str_contains($status, $s))) {
                $this->status = OrderStatus::Shipped;
                $this->shipped_at ??= now();
            } elseif ($this->status === OrderStatus::Confirmed) {
                $this->status = OrderStatus::Processing;
            }
        }

        $this->save();
    }
}
