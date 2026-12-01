@include('includes.header', ['pageTitle' => 'Thank you | Apple Bath Tub', 'pageDescription' => 'Your order is confirmed.', 'pageStyles' => ['shop', 'account']])
<div class="banner shop-banner">
    <div class="wrap">
        <nav class="steps" aria-label="Order progress"><span class="done"><i>1</i>Shopping Cart</span><em>→</em><span class="done"><i>2</i>Checkout</span><em>→</em><span class="on"><i>3</i>Order Complete</span></nav>
    </div>
</div>
<section class="block">
    <div class="wrap">
        <div class="done-box sent">
            <div class="tick">✓</div>
            <h1>Thank you, {{ strtok($order->name, ' ') }}!</h1>
            <p>Your payment of <b>₹{{ number_format($order->total) }}</b> was successful and order <b>{{ $order->number }}</b> is confirmed.
                We have emailed a confirmation to {{ $order->email }}. You can follow delivery from your account.</p>
            <ul class="items" style="text-align:left;max-width:560px;margin:20px auto">
                @foreach ($order->items as $item)
                    <li><img src="{{ asset($item->image ?? 'images/brand/logo.png') }}" alt=""><div>{{ $item->name }} × {{ $item->quantity }}<small>{{ $item->options }}</small></div><b>₹{{ number_format($item->line_total) }}</b></li>
                @endforeach
            </ul>
            <p><a class="gold" href="{{ route('account.orders.show', $order) }}">Track your order</a> <a class="btn ghost" href="products.php">Continue shopping</a></p>
        </div>
    </div>
</section>
@include('includes.footer')
<script>
APP.write('enquiry', []);
try { localStorage.removeItem('lastOrder'); } catch (e) {}
</script>
</body>
</html>
