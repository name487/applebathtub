<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Exceptions\PaymentGatewayException;
use App\Models\Order;
use App\Services\CheckoutService;
use App\Services\Razorpay;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Page that opens Razorpay Checkout for an unpaid order.
     */
    public function show(Order $order, CheckoutService $checkout, Razorpay $razorpay): View|RedirectResponse
    {
        Gate::authorize('view', $order);

        if ($order->isPaid() || $order->status === OrderStatus::Cancelled) {
            return redirect()->route('account.orders.show', $order);
        }

        try {
            $checkout->preparePayment($order);
        } catch (PaymentGatewayException $e) {
            return redirect()->route('account.orders.show', $order)->with('error', $e->getMessage());
        }

        return view('payments.pay', ['order' => $order, 'razorpayKey' => $razorpay->keyId()]);
    }

    /**
     * Razorpay Checkout posts here after a successful payment.
     */
    public function verify(Request $request, Order $order, CheckoutService $checkout, Razorpay $razorpay): RedirectResponse
    {
        Gate::authorize('view', $order);

        $validated = $request->validate([
            'razorpay_payment_id' => ['required', 'string', 'max:100'],
            'razorpay_order_id' => ['required', 'string', 'max:100'],
            'razorpay_signature' => ['required', 'string', 'max:200'],
        ]);

        $isGenuine = $validated['razorpay_order_id'] === $order->razorpay_order_id
            && $razorpay->isValidPaymentSignature($order->razorpay_order_id, $validated['razorpay_payment_id'], $validated['razorpay_signature']);

        if (! $isGenuine) {
            return redirect()->route('account.orders.show', $order)
                ->with('error', 'We could not confirm your payment. If money was taken from your account, please contact us with order number '.$order->number.'.');
        }

        $checkout->markPaid($order, $validated['razorpay_payment_id']);

        return redirect()->route('orders.complete', $order);
    }

    /**
     * Razorpay Checkout reported a failed payment or the customer closed it.
     */
    public function failed(Request $request, Order $order, CheckoutService $checkout): RedirectResponse
    {
        Gate::authorize('view', $order);

        if ($request->boolean('failed')) {
            $checkout->markFailed($order);
        }

        return redirect()->route('account.orders.show', $order)
            ->with('error', 'Payment was not completed. You can try again from this page.');
    }

    /**
     * Thank-you page after payment.
     */
    public function complete(Order $order): View|RedirectResponse
    {
        Gate::authorize('view', $order);

        if (! $order->isPaid()) {
            return redirect()->route('account.orders.show', $order);
        }

        return view('thank-you', ['order' => $order->load('items')]);
    }
}
