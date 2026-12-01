<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\RefundService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $orders = Order::query()
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->query('status')))
            ->when($request->filled('payment'), fn ($query) => $query->where('payment_status', $request->query('payment')))
            ->when($search !== '', fn ($query) => $query->where(fn ($inner) => $inner
                ->where('number', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('awb_code', 'like', "%{$search}%")))
            ->withCount('items')
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => OrderStatus::cases(),
            'paymentStatuses' => PaymentStatus::cases(),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['items.product', 'refunds', 'user']);

        $parcel = [
            'weight' => round($order->items->sum(fn ($item) => ($item->product?->weight_kg ?? 10) * $item->quantity), 2),
            'length' => (int) $order->items->max(fn ($item) => $item->product?->length_cm ?? 50),
            'breadth' => (int) $order->items->max(fn ($item) => $item->product?->breadth_cm ?? 50),
            'height' => (int) $order->items->sum(fn ($item) => ($item->product?->height_cm ?? 50) * $item->quantity),
        ];

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => OrderStatus::cases(),
            'parcel' => $parcel,
        ]);
    }

    /**
     * Change the order status by hand and keep internal notes.
     */
    public function update(Request $request, Order $order, RefundService $refunds): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $status = OrderStatus::from($validated['status']);
        $order->admin_note = $validated['admin_note'];

        if ($status === OrderStatus::Cancelled && $order->status !== OrderStatus::Cancelled) {
            $refunds->cancel($order);
            $message = $order->isPaid() && $order->refundableAmount() > 0
                ? 'Order cancelled. Remember to issue the refund below.'
                : 'Order cancelled.';

            return back()->with('status', $message);
        }

        $order->status = $status;
        if ($status === OrderStatus::Delivered) {
            $order->delivered_at ??= now();
        }
        if ($status === OrderStatus::Shipped) {
            $order->shipped_at ??= now();
        }
        $order->save();

        return back()->with('status', 'Order updated.');
    }
}
