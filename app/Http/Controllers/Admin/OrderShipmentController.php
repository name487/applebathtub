<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Exceptions\ShippingException;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Shiprocket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * Shiprocket actions for one order: create shipment, assign courier, pickup, label, tracking, cancel.
 */
class OrderShipmentController extends Controller
{
    public function __construct(private Shiprocket $shiprocket) {}

    public function store(Request $request, Order $order): RedirectResponse
    {
        if (! $order->isPaid() || $order->status === OrderStatus::Cancelled) {
            return back()->with('error', 'Only paid, active orders can be shipped.');
        }

        if ($order->hasShipment()) {
            return back()->with('error', 'This order already has a Shiprocket shipment.');
        }

        $parcel = $request->validate([
            'weight' => ['required', 'numeric', 'min:0.1', 'max:5000'],
            'length' => ['required', 'integer', 'min:1', 'max:1000'],
            'breadth' => ['required', 'integer', 'min:1', 'max:1000'],
            'height' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        return $this->attempt(function () use ($order, $parcel): string {
            $result = $this->shiprocket->createOrder($order, [
                'weight' => (float) $parcel['weight'],
                'length' => (int) $parcel['length'],
                'breadth' => (int) $parcel['breadth'],
                'height' => (int) $parcel['height'],
            ]);

            $order->update([
                'shiprocket_order_id' => (string) $result['order_id'],
                'shiprocket_shipment_id' => (string) $result['shipment_id'],
                'shipping_status' => $result['status'] ?? 'NEW',
                'status' => OrderStatus::Processing,
            ]);

            return 'Shipment created in Shiprocket. Next, assign a courier.';
        });
    }

    public function assignCourier(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate(['courier_id' => ['nullable', 'integer', 'min:1']]);

        return $this->attempt(function () use ($order, $validated): string {
            $this->ensureShipment($order);
            $awb = $this->shiprocket->assignAwb($order->shiprocket_shipment_id, $validated['courier_id'] ?? null);

            $order->update([
                'awb_code' => $awb['awb_code'],
                'courier_name' => $awb['courier_name'],
                'shipping_status' => 'AWB ASSIGNED',
                'tracking_url' => 'https://shiprocket.co/tracking/'.$awb['awb_code'],
            ]);

            return "Courier assigned: {$awb['courier_name']} (AWB {$awb['awb_code']}).";
        });
    }

    public function schedulePickup(Order $order): RedirectResponse
    {
        return $this->attempt(function () use ($order): string {
            $this->ensureAwb($order);
            $result = $this->shiprocket->generatePickup($order->shiprocket_shipment_id);
            $date = $result['response']['pickup_scheduled_date'] ?? null;

            $order->update([
                'shipping_status' => 'PICKUP SCHEDULED',
                'pickup_scheduled_at' => $date ? Carbon::parse($date) : now(),
            ]);

            return 'Pickup requested'.($date ? " for {$date}" : '').'.';
        });
    }

    public function label(Order $order): RedirectResponse
    {
        return $this->attempt(function () use ($order): string {
            $this->ensureAwb($order);
            $order->update(['label_url' => $this->shiprocket->generateLabel($order->shiprocket_shipment_id)]);

            return 'Shipping label is ready to download.';
        });
    }

    public function track(Order $order): RedirectResponse
    {
        return $this->attempt(function () use ($order): string {
            $this->ensureAwb($order);
            $tracking = $this->shiprocket->track($order->awb_code);
            $current = $tracking['shipment_track'][0]['current_status'] ?? null;

            if (isset($tracking['track_url'])) {
                $order->tracking_url = $tracking['track_url'];
            }

            if ($current) {
                $order->applyShippingStatus($current);
            } else {
                $order->save();
            }

            return 'Tracking refreshed'.($current ? ": {$current}" : '').'.';
        });
    }

    public function destroy(Order $order): RedirectResponse
    {
        return $this->attempt(function () use ($order): string {
            $this->ensureShipment($order);
            $this->shiprocket->cancelOrder($order->shiprocket_order_id);

            $order->update([
                'shiprocket_order_id' => null,
                'shiprocket_shipment_id' => null,
                'awb_code' => null,
                'courier_name' => null,
                'label_url' => null,
                'tracking_url' => null,
                'pickup_scheduled_at' => null,
                'shipping_status' => 'CANCELED',
                'status' => $order->status === OrderStatus::Cancelled ? OrderStatus::Cancelled : OrderStatus::Confirmed,
            ]);

            return 'Shipment cancelled in Shiprocket. You can create a new one.';
        });
    }

    private function ensureShipment(Order $order): void
    {
        if (! $order->hasShipment()) {
            throw new ShippingException('Create the Shiprocket shipment first.');
        }
    }

    private function ensureAwb(Order $order): void
    {
        $this->ensureShipment($order);

        if ($order->awb_code === null) {
            throw new ShippingException('Assign a courier first.');
        }
    }

    /**
     * @param  callable(): string  $action
     */
    private function attempt(callable $action): RedirectResponse
    {
        try {
            return back()->with('status', $action());
        } catch (ShippingException $e) {
            return back()->with('error', 'Shiprocket: '.$e->getMessage());
        }
    }
}
