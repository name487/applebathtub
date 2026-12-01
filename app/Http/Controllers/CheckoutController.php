<?php

namespace App\Http\Controllers;

use App\Exceptions\PaymentGatewayException;
use App\Http\Requests\CheckoutRequest;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Request $request): View
    {
        $user = $request->user();

        return view('checkout', [
            'user' => $user,
            'lastOrder' => $user->orders()->first(),
        ]);
    }

    public function store(CheckoutRequest $request, CheckoutService $checkout): RedirectResponse
    {
        $order = $checkout->placeOrder($request->user(), $request->details(), $request->validated('cart_items'));

        try {
            $checkout->preparePayment($order);
        } catch (PaymentGatewayException $e) {
            return redirect()->route('account.orders.show', $order)->with('error', $e->getMessage());
        }

        return redirect()->route('orders.pay', $order);
    }
}
