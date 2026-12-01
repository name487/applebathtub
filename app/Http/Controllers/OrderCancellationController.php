<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\RefundService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OrderCancellationController extends Controller
{
    /**
     * Cancel an unpaid order, or ask for a cancellation/return refund on a paid one.
     */
    public function store(Request $request, Order $order, RefundService $refunds): RedirectResponse
    {
        Gate::authorize('view', $order);

        $validated = $request->validate(['reason' => ['required', 'string', 'max:1000']]);

        if ($order->status === OrderStatus::Pending && ! $order->isPaid()) {
            $refunds->cancel($order);

            return back()->with('status', 'Your order has been cancelled.');
        }

        $canAsk = $order->isPaid() && ($order->status->isCancellable() || $order->status === OrderStatus::Delivered);

        if (! $canAsk) {
            return back()->with('error', 'This order can no longer be cancelled online. Please contact us.');
        }

        $refunds->request($order, $validated['reason']);

        return back()->with('status', 'Your request has been sent. Our team will review it and contact you shortly.');
    }
}
