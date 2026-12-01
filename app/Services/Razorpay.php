<?php

namespace App\Services;

use App\Exceptions\PaymentGatewayException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * Minimal Razorpay REST client: orders, signature checks and refunds.
 *
 * @see https://razorpay.com/docs/api/
 */
class Razorpay
{
    public function isConfigured(): bool
    {
        return filled(config('services.razorpay.key_id')) && filled(config('services.razorpay.key_secret'));
    }

    public function keyId(): ?string
    {
        return config('services.razorpay.key_id');
    }

    /**
     * Create a Razorpay order for the given amount in rupees.
     *
     * @param  array<string, string>  $notes
     * @return array{id: string, amount: int, currency: string, status: string}
     */
    public function createOrder(int $amountInRupees, string $receipt, array $notes = []): array
    {
        return $this->send(fn (PendingRequest $http) => $http->post('orders', [
            'amount' => $amountInRupees * 100,
            'currency' => 'INR',
            'receipt' => $receipt,
            'notes' => $notes,
        ]));
    }

    /**
     * Refund (part of) a captured payment. Amount is in rupees.
     *
     * @param  array<string, string>  $notes
     * @return array{id: string, status: string, amount: int}
     */
    public function refund(string $paymentId, int $amountInRupees, string $receipt, array $notes = []): array
    {
        return $this->send(fn (PendingRequest $http) => $http->post("payments/{$paymentId}/refund", [
            'amount' => $amountInRupees * 100,
            'receipt' => $receipt,
            'notes' => $notes,
        ]));
    }

    /**
     * Signature sent to the browser after a successful Checkout payment.
     */
    public function isValidPaymentSignature(string $orderId, string $paymentId, string $signature): bool
    {
        $expected = hash_hmac('sha256', $orderId.'|'.$paymentId, (string) config('services.razorpay.key_secret'));

        return hash_equals($expected, $signature);
    }

    /**
     * Signature on webhook requests (X-Razorpay-Signature header).
     */
    public function isValidWebhookSignature(string $payload, string $signature): bool
    {
        $secret = (string) config('services.razorpay.webhook_secret');

        if ($secret === '' || $signature === '') {
            return false;
        }

        return hash_equals(hash_hmac('sha256', $payload, $secret), $signature);
    }

    /**
     * @param  callable(PendingRequest): Response  $request
     * @return array<string, mixed>
     */
    private function send(callable $request): array
    {
        if (! $this->isConfigured()) {
            throw new PaymentGatewayException('Online payments are not set up yet. Please contact us to complete your order.');
        }

        $http = Http::baseUrl(config('services.razorpay.base_url'))
            ->withBasicAuth(config('services.razorpay.key_id'), config('services.razorpay.key_secret'))
            ->acceptJson()
            ->connectTimeout(5)
            ->timeout(20);

        $response = $request($http);

        if ($response->failed()) {
            report(new PaymentGatewayException('Razorpay request failed: '.$response->body()));

            throw new PaymentGatewayException($response->json('error.description') ?? 'The payment service did not respond. Please try again.');
        }

        return $response->json();
    }
}
