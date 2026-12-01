<?php

namespace App\Services;

use App\Exceptions\ShippingException;
use App\Models\Order;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Shiprocket API client: login, orders, couriers, pickups, labels and tracking.
 *
 * @see https://apidocs.shiprocket.in/
 */
class Shiprocket
{
    private const TOKEN_CACHE_KEY = 'shiprocket.token';

    public function isConfigured(): bool
    {
        return filled(config('services.shiprocket.email')) && filled(config('services.shiprocket.password'));
    }

    /**
     * Create the order in Shiprocket.
     *
     * @param  array{weight: float, length: int, breadth: int, height: int}  $parcel
     * @return array{order_id: int|string, shipment_id: int|string, status?: string}
     */
    public function createOrder(Order $order, array $parcel): array
    {
        $order->loadMissing('items');
        [$firstName, $lastName] = $this->splitName($order->name);

        $response = $this->send(fn (PendingRequest $http) => $http->post('orders/create/adhoc', [
            'order_id' => $order->number,
            'order_date' => ($order->paid_at ?? $order->created_at)->format('Y-m-d H:i'),
            'pickup_location' => config('services.shiprocket.pickup_location'),
            'comment' => $order->notes,
            'billing_customer_name' => $firstName,
            'billing_last_name' => $lastName,
            'billing_address' => $order->address,
            'billing_city' => $order->city,
            'billing_pincode' => $order->pincode,
            'billing_state' => $order->state,
            'billing_country' => 'India',
            'billing_email' => $order->email,
            'billing_phone' => preg_replace('/\D/', '', $order->phone),
            'shipping_is_billing' => true,
            'order_items' => $order->items->map(fn ($item) => [
                'name' => Str::limit($item->name.($item->options ? ' ('.$item->options.')' : ''), 250, ''),
                'sku' => $item->product_id ?? 'item-'.$item->id,
                'units' => $item->quantity,
                'selling_price' => $item->unit_price,
            ])->all(),
            'payment_method' => 'Prepaid',
            'shipping_charges' => $order->shipping_fee,
            'sub_total' => $order->subtotal,
            'length' => $parcel['length'],
            'breadth' => $parcel['breadth'],
            'height' => $parcel['height'],
            'weight' => $parcel['weight'],
        ]));

        if (empty($response['shipment_id'])) {
            throw new ShippingException($response['message'] ?? 'Shiprocket did not create a shipment.');
        }

        return $response;
    }

    /**
     * Assign a courier and AWB number. Without a courier id Shiprocket picks one from your courier priority.
     *
     * @return array{awb_code: string, courier_name: ?string}
     */
    public function assignAwb(string $shipmentId, ?int $courierId = null): array
    {
        $response = $this->send(fn (PendingRequest $http) => $http->post('courier/assign/awb', array_filter([
            'shipment_id' => $shipmentId,
            'courier_id' => $courierId,
        ])));

        $data = $response['response']['data'] ?? [];

        if (empty($data['awb_code'])) {
            throw new ShippingException($data['awb_assign_error'] ?? $response['message'] ?? 'Shiprocket could not assign a courier.');
        }

        return ['awb_code' => (string) $data['awb_code'], 'courier_name' => $data['courier_name'] ?? null];
    }

    /**
     * Ask the courier to collect the parcel.
     *
     * @return array<string, mixed>
     */
    public function generatePickup(string $shipmentId): array
    {
        return $this->send(fn (PendingRequest $http) => $http->post('courier/generate/pickup', [
            'shipment_id' => [$shipmentId],
        ]));
    }

    public function generateLabel(string $shipmentId): string
    {
        $response = $this->send(fn (PendingRequest $http) => $http->post('courier/generate/label', [
            'shipment_id' => [$shipmentId],
        ]));

        if (empty($response['label_url'])) {
            throw new ShippingException($response['response'] ?? $response['message'] ?? 'Shiprocket could not create the label.');
        }

        return $response['label_url'];
    }

    /**
     * Latest tracking data for an AWB number.
     *
     * @return array<string, mixed>
     */
    public function track(string $awb): array
    {
        $response = $this->send(fn (PendingRequest $http) => $http->retry([200, 600])->get("courier/track/awb/{$awb}"));

        return $response['tracking_data'] ?? [];
    }

    public function cancelOrder(string $shiprocketOrderId): void
    {
        $this->send(fn (PendingRequest $http) => $http->post('orders/cancel', ['ids' => [$shiprocketOrderId]]));
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function splitName(string $name): array
    {
        $parts = preg_split('/\s+/', trim($name), 2);

        return [$parts[0], $parts[1] ?? ''];
    }

    /**
     * @param  callable(PendingRequest): Response  $request
     * @return array<string, mixed>
     */
    private function send(callable $request): array
    {
        $response = $request($this->http($this->token()));

        if ($response->status() === 401) {
            Cache::forget(self::TOKEN_CACHE_KEY);
            $response = $request($this->http($this->token()));
        }

        if ($response->failed()) {
            report(new ShippingException('Shiprocket request failed: '.$response->body()));

            throw new ShippingException($this->errorMessage($response));
        }

        return $response->json() ?? [];
    }

    private function token(): string
    {
        if (! $this->isConfigured()) {
            throw new ShippingException('Shiprocket is not set up. Add SHIPROCKET_EMAIL and SHIPROCKET_PASSWORD to .env.');
        }

        /* Tokens are valid for 10 days; refresh a day early. */
        return Cache::remember(self::TOKEN_CACHE_KEY, now()->addDays(9), function (): string {
            $response = $this->http()->post('auth/login', [
                'email' => config('services.shiprocket.email'),
                'password' => config('services.shiprocket.password'),
            ]);

            if ($response->failed() || ! $response->json('token')) {
                throw new ShippingException('Could not log in to Shiprocket: '.$this->errorMessage($response));
            }

            return $response->json('token');
        });
    }

    private function http(?string $token = null): PendingRequest
    {
        $http = Http::baseUrl(config('services.shiprocket.base_url'))
            ->acceptJson()
            ->asJson()
            ->connectTimeout(5)
            ->timeout(30);

        return $token ? $http->withToken($token) : $http;
    }

    private function errorMessage(Response $response): string
    {
        $errors = $response->json('errors');

        if (is_array($errors) && $errors !== []) {
            return collect($errors)->flatten()->implode(' ');
        }

        return $response->json('message') ?? 'Shiprocket returned an error ('.$response->status().').';
    }
}
