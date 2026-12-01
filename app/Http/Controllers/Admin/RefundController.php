<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RefundStatus;
use App\Exceptions\PaymentGatewayException;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Refund;
use App\Services\RefundService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RefundController extends Controller
{
    public function __construct(private RefundService $refunds) {}

    public function index(Request $request): View
    {
        $status = $request->query('status', RefundStatus::Requested->value);

        return view('admin.refunds.index', [
            'refunds' => Refund::with('order')
                ->when($status !== 'all', fn ($query) => $query->where('status', $status))
                ->latest()
                ->paginate(25)
                ->withQueryString(),
            'status' => $status,
            'statuses' => RefundStatus::cases(),
        ]);
    }

    /**
     * Refund an order directly from the order page.
     */
    public function store(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1', 'max:'.max(1, $order->refundableAmount())],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->refunds->issue($order, (int) $validated['amount'], $validated['admin_note'] ?? null);
        } catch (PaymentGatewayException $e) {
            return back()->with('error', 'Razorpay: '.$e->getMessage());
        }

        return back()->with('status', 'Refund of ₹'.number_format($validated['amount']).' sent to Razorpay.');
    }

    /**
     * Approve or reject a customer's request.
     */
    public function update(Request $request, Refund $refund): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'amount' => ['required_if:decision,approve', 'nullable', 'integer', 'min:1'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validated['decision'] === 'reject') {
            $this->refunds->reject($refund, $validated['admin_note'] ?? null);

            return back()->with('status', 'Request rejected.');
        }

        try {
            $this->refunds->approve($refund, (int) $validated['amount'], $validated['admin_note'] ?? null);
        } catch (PaymentGatewayException $e) {
            return back()->with('error', 'Razorpay: '.$e->getMessage());
        }

        return back()->with('status', 'Refund approved and sent to Razorpay.');
    }
}
