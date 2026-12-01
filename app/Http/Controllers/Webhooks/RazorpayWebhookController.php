<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Refund;
use App\Services\CheckoutService;
use App\Services\Razorpay;
use App\Services\RefundService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RazorpayWebhookController extends Controller
{
    /**
     * Payment and refund events from Razorpay. Covers customers who pay but close the browser
     * before returning to the site, and refunds that complete later.
     */
    public function __invoke(Request $request, Razorpay $razorpay, CheckoutService $checkout, RefundService $refunds): JsonResponse
    {
        if (! $razorpay->isValidWebhookSignature($request->getContent(), (string) $request->header('X-Razorpay-Signature'))) {
            return response()->json(['message' => 'Invalid signature.'], 400);
        }

        $payment = $request->input('payload.payment.entity', []);
        $refundEntity = $request->input('payload.refund.entity', []);

        switch ($request->input('event')) {
            case 'payment.captured':
            case 'order.paid':
                $order = Order::where('razorpay_order_id', $payment['order_id'] ?? '')->first();
                if ($order !== null && isset($payment['id'])) {
                    $checkout->markPaid($order, $payment['id']);
                }
                break;

            case 'payment.failed':
                $order = Order::where('razorpay_order_id', $payment['order_id'] ?? '')->first();
                if ($order !== null) {
                    $checkout->markFailed($order);
                }
                break;

            case 'refund.processed':
                $refund = Refund::where('razorpay_refund_id', $refundEntity['id'] ?? '')->first();
                if ($refund !== null) {
                    $refunds->markProcessed($refund);
                }
                break;

            case 'refund.failed':
                $refund = Refund::where('razorpay_refund_id', $refundEntity['id'] ?? '')->first();
                if ($refund !== null) {
                    $refunds->markFailed($refund);
                }
                break;
        }

        return response()->json(['received' => true]);
    }
}
