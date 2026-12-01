<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShiprocketWebhookController extends Controller
{
    /**
     * Tracking updates from Shiprocket. Shiprocket sends the token you set in its
     * webhook settings in the x-api-key header.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $token = (string) config('services.shiprocket.webhook_token');

        if ($token === '' || ! hash_equals($token, (string) $request->header('x-api-key'))) {
            return response()->json(['message' => 'Invalid token.'], 401);
        }

        $awb = (string) $request->input('awb');
        $order = Order::query()
            ->when($awb !== '', fn ($query) => $query->where('awb_code', $awb))
            ->when($awb === '', fn ($query) => $query->where('number', (string) $request->input('order_id')))
            ->first();

        if ($order !== null && filled($request->input('current_status'))) {
            $order->applyShippingStatus((string) $request->input('current_status'));
        }

        return response()->json(['received' => true]);
    }
}
