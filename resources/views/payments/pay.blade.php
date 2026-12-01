@include('includes.header', ['pageTitle' => 'Payment | Apple Bath Tub', 'pageDescription' => 'Pay for your order securely.', 'pageStyles' => ['shop', 'account']])
<div class="banner shop-banner">
    <div class="wrap">
        <nav class="steps" aria-label="Order progress"><span class="done"><i>1</i>Shopping Cart</span><em>→</em><span class="done"><i>2</i>Checkout</span><em>→</em><span class="on"><i>3</i>Payment</span></nav>
    </div>
</div>
<section class="block">
    <div class="wrap">
        <div class="panel-box pay-box">
            <h1>Order {{ $order->number }}</h1>
            <p>Amount to pay</p>
            <div class="amount-big">₹{{ number_format($order->total) }}</div>
            <button class="gold" type="button" id="payBtn">Pay ₹{{ number_format($order->total) }}</button>
            <p class="hint" id="payNote" role="status"></p>
            <p class="secure">Payments are processed securely by Razorpay. We never see your card or bank details.</p>
            <p><a href="{{ route('account.orders.show', $order) }}">View order details</a></p>
        </div>
        <form id="verify" method="POST" action="{{ route('orders.pay.verify', $order) }}" hidden>
            @csrf
            <input type="hidden" name="razorpay_payment_id">
            <input type="hidden" name="razorpay_order_id">
            <input type="hidden" name="razorpay_signature">
        </form>
        <form id="failed" method="POST" action="{{ route('orders.pay.failed', $order) }}" hidden>
            @csrf
            <input type="hidden" name="failed" value="1">
        </form>
    </div>
</section>
@include('includes.footer')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {
    var verify = document.getElementById('verify'), note = document.getElementById('payNote'), button = document.getElementById('payBtn');
    var options = {
        key: @json($razorpayKey),
        amount: @json($order->total * 100),
        currency: 'INR',
        name: @json(config('shop.site.brand')),
        description: @json('Order '.$order->number),
        image: @json(asset('images/brand/logo.png')),
        order_id: @json($order->razorpay_order_id),
        prefill: { name: @json($order->name), email: @json($order->email), contact: @json(preg_replace('/\D/', '', $order->phone)) },
        notes: { order_number: @json($order->number) },
        theme: { color: '#0b6fb8' },
        handler: function (response) {
            note.textContent = 'Payment received. Confirming your order…';
            verify.razorpay_payment_id.value = response.razorpay_payment_id;
            verify.razorpay_order_id.value = response.razorpay_order_id;
            verify.razorpay_signature.value = response.razorpay_signature;
            verify.submit();
        },
        modal: {
            ondismiss: function () {
                button.disabled = false;
                note.textContent = 'Payment was not completed. Press the button to try again.';
            }
        }
    };
    if (typeof Razorpay === 'undefined') {
        note.textContent = 'The payment window could not load. Check your connection and reload this page.';
        button.disabled = true;
        return;
    }
    var checkout = new Razorpay(options);
    checkout.on('payment.failed', function (response) {
        note.textContent = (response.error && response.error.description ? response.error.description + ' ' : '') + 'You can try again with another method.';
    });
    button.onclick = function () {
        button.disabled = true;
        checkout.open();
    };
    checkout.open();
    button.disabled = true;
})();
</script>
</body>
</html>
