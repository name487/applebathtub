@php
    use App\Enums\OrderStatus;
    $steps = [
        'Order placed' => true,
        'Payment received' => $order->paid_at !== null,
        'Shipped' => $order->shipped_at !== null,
        'Delivered' => $order->delivered_at !== null,
    ];
    $canCancelUnpaid = $order->status === OrderStatus::Pending && ! $order->isPaid();
    $canRequest = $order->isPaid() && ($order->status->isCancellable() || $order->status === OrderStatus::Delivered) && ! $order->hasOpenRefundRequest() && $order->refundableAmount() > 0;
@endphp
@include('includes.header', ['pageTitle' => 'Order '.$order->number.' | Apple Bath Tub', 'pageDescription' => 'Order details and tracking.', 'pageStyles' => ['shop', 'account']])
<div class="banner">
    <div class="wrap">
        <h1>Order {{ $order->number }}</h1>
        <div class="crumbs"><a href="index.php">Home</a> / <a href="{{ route('account') }}">My Account</a> / {{ $order->number }}</div>
    </div>
</div>
<section class="block">
    <div class="wrap">
        @include('includes.flash')
        <div class="account-grid">
            <div>
                <div class="panel-box">
                    <div class="order-head">
                        <span>Placed on {{ $order->created_at->format('d M Y, h:i A') }}</span>
                        <span><span class="badge {{ $order->status->value }}">{{ $order->status->label() }}</span>
                            <span class="badge {{ $order->payment_status->value }}">{{ $order->payment_status->label() }}</span></span>
                    </div>
                    <ul class="items">
                        @foreach ($order->items as $item)
                            <li><img src="{{ asset($item->image ?? 'images/brand/logo.png') }}" alt="">
                                <div>{{ $item->name }} × {{ $item->quantity }}<small>{{ $item->options }}</small><small>₹{{ number_format($item->unit_price) }} each</small></div>
                                <b>₹{{ number_format($item->line_total) }}</b></li>
                        @endforeach
                    </ul>
                    <dl class="sums">
                        <dt>Subtotal</dt><dd>₹{{ number_format($order->subtotal) }}</dd>
                        <dt>Delivery</dt><dd>{{ $order->shipping_fee ? '₹'.number_format($order->shipping_fee) : 'Free' }}</dd>
                        <dt class="grand">Total</dt><dd class="grand">₹{{ number_format($order->total) }}</dd>
                        @if ($order->refunded_amount)
                            <dt>Refunded</dt><dd>−₹{{ number_format($order->refunded_amount) }}</dd>
                        @endif
                    </dl>
                    @if ($order->status === OrderStatus::Pending && ! $order->isPaid())
                        <p><a class="gold wide" href="{{ route('orders.pay', $order) }}">Pay ₹{{ number_format($order->total) }} now</a></p>
                    @endif
                </div>

                @if ($order->refunds->isNotEmpty())
                    <div class="panel-box">
                        <h2>Cancellations &amp; refunds</h2>
                        <table class="orders-table">
                            <thead><tr><th>Date</th><th>Amount</th><th>Status</th><th>Note</th></tr></thead>
                            <tbody>
                                @foreach ($order->refunds as $refund)
                                    <tr>
                                        <td>{{ $refund->created_at->format('d M Y') }}</td>
                                        <td>₹{{ number_format($refund->amount) }}</td>
                                        <td><span class="badge {{ $refund->status->value }}">{{ $refund->status->label() }}</span></td>
                                        <td>{{ $refund->admin_note ?? $refund->reason }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <p class="hint">Refunds reach your original payment method within 5–7 working days after processing.</p>
                    </div>
                @endif
            </div>
            <div>
                <div class="panel-box">
                    <h2>Delivery</h2>
                    @if ($order->status === OrderStatus::Cancelled)
                        <p>This order was cancelled{{ $order->cancelled_at ? ' on '.$order->cancelled_at->format('d M Y') : '' }}.</p>
                    @else
                        <ul class="timeline">
                            @foreach ($steps as $label => $done)
                                <li class="{{ $done ? 'done' : '' }}">{{ $label }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @if ($order->awb_code)
                        <p><b>{{ $order->courier_name }}</b><br>AWB {{ $order->awb_code }}<br>
                            @if ($order->shipping_status)<small>Latest: {{ $order->shipping_status }}</small><br>@endif
                            @if ($order->tracking_url)<a href="{{ $order->tracking_url }}" target="_blank" rel="noopener">Track shipment</a>@endif</p>
                    @endif
                    <p><b>Deliver to</b><br>{{ $order->name }}<br>{{ $order->address }}<br>{{ $order->city }}, {{ $order->state }} {{ $order->pincode }}<br>{{ $order->phone }}</p>
                </div>

                @if ($canCancelUnpaid || $canRequest)
                    <div class="panel-box">
                        <details class="request" @if ($errors->has('reason')) open @endif>
                            <summary>{{ $canCancelUnpaid ? 'Cancel this order' : ($order->status === OrderStatus::Delivered ? 'Request a return & refund' : 'Cancel order & request refund') }}</summary>
                            <form method="POST" action="{{ route('account.orders.cancel', $order) }}">
                                @csrf
                                <div class="field"><label for="reason">Reason</label><textarea id="reason" name="reason" rows="3" required maxlength="1000">{{ old('reason') }}</textarea></div>
                                <button class="btn ghost" type="submit">Send request</button>
                            </form>
                        </details>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@include('includes.footer')
</body>
</html>
