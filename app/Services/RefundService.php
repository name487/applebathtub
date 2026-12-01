<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\RefundStatus;
use App\Exceptions\ShippingException;
use App\Models\Order;
use App\Models\Refund;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RefundService
{
    public function __construct(private Razorpay $razorpay, private Shiprocket $shiprocket) {}

    /**
     * A customer asks to cancel a paid order or to return a delivered one.
     */
    public function request(Order $order, string $reason): Refund
    {
        if ($order->hasOpenRefundRequest()) {
            throw ValidationException::withMessages(['reason' => 'We already have a request for this order. Our team will get back to you.']);
        }

        $amount = $order->refundableAmount();

        if ($amount === 0) {
            throw ValidationException::withMessages(['reason' => 'There is nothing left to refund on this order.']);
        }

        return $order->refunds()->create([
            'amount' => $amount,
            'status' => RefundStatus::Requested,
            'reason' => $reason,
            'requested_by_customer' => true,
        ]);
    }

    /**
     * Admin refunds an order directly, without a customer request.
     */
    public function issue(Order $order, int $amount, ?string $note): Refund
    {
        $refund = $order->refunds()->create([
            'amount' => $amount,
            'status' => RefundStatus::Requested,
            'admin_note' => $note,
            'requested_by_customer' => false,
        ]);

        return $this->approve($refund, $amount, $note);
    }

    /**
     * Send the refund to Razorpay.
     */
    public function approve(Refund $refund, int $amount, ?string $note): Refund
    {
        $order = $refund->order;

        if ($refund->status !== RefundStatus::Requested) {
            throw ValidationException::withMessages(['amount' => 'This refund has already been handled.']);
        }

        if ($amount < 1 || $amount > $order->refundableAmount()) {
            throw ValidationException::withMessages(['amount' => 'The refund must be between ₹1 and ₹'.number_format($order->refundableAmount()).'.']);
        }

        $gatewayRefund = $this->razorpay->refund($order->razorpay_payment_id, $amount, 'refund-'.$refund->id, [
            'order_number' => $order->number,
        ]);

        $refund->update([
            'amount' => $amount,
            'admin_note' => $note ?? $refund->admin_note,
            'razorpay_refund_id' => $gatewayRefund['id'],
            'status' => RefundStatus::Processing,
        ]);

        if (($gatewayRefund['status'] ?? null) === 'processed') {
            $this->markProcessed($refund);
        }

        return $refund->refresh();
    }

    public function reject(Refund $refund, ?string $note): void
    {
        if ($refund->status !== RefundStatus::Requested) {
            throw ValidationException::withMessages(['admin_note' => 'This refund has already been handled.']);
        }

        $refund->update(['status' => RefundStatus::Rejected, 'admin_note' => $note]);
    }

    /**
     * Razorpay has paid the money back. Safe to call more than once.
     */
    public function markProcessed(Refund $refund): void
    {
        $order = DB::transaction(function () use ($refund): ?Order {
            $locked = Refund::whereKey($refund->id)->lockForUpdate()->first();

            if ($locked->status === RefundStatus::Processed) {
                return null;
            }

            $locked->update(['status' => RefundStatus::Processed, 'processed_at' => now()]);

            $order = Order::whereKey($locked->order_id)->lockForUpdate()->first();
            $refunded = min($order->total, $order->refunded_amount + $locked->amount);
            $fullyRefunded = $refunded >= $order->total;

            $order->update([
                'refunded_amount' => $refunded,
                'payment_status' => $fullyRefunded ? PaymentStatus::Refunded : PaymentStatus::PartiallyRefunded,
            ]);

            return $fullyRefunded && $order->status->isCancellable() ? $order : null;
        });

        $refund->refresh();

        if ($order !== null) {
            $this->cancel($order);
        }
    }

    public function markFailed(Refund $refund): void
    {
        if ($refund->status === RefundStatus::Processing) {
            $refund->update(['status' => RefundStatus::Failed]);
        }
    }

    /**
     * Cancel an order that has not been shipped, including its Shiprocket order if one exists.
     */
    public function cancel(Order $order): void
    {
        if ($order->shiprocket_order_id !== null && $order->status !== OrderStatus::Cancelled) {
            try {
                $this->shiprocket->cancelOrder($order->shiprocket_order_id);
            } catch (ShippingException $e) {
                report($e);
                $order->admin_note = trim($order->admin_note."\nShiprocket order could not be cancelled automatically: ".$e->getMessage());
            }
        }

        $order->forceFill(['status' => OrderStatus::Cancelled, 'cancelled_at' => now()])->save();
    }
}
