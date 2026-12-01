<!DOCTYPE html>
<html lang="en">
<body style="margin:0;padding:24px;background:#f3f8fb;font-family:Arial,Helvetica,sans-serif;color:#17232e">
<div style="max-width:560px;margin:0 auto;background:#fff;border:1px solid #e3eaf0;border-radius:10px;padding:28px">
    <h1 style="color:#083b63;font-size:22px;margin:0 0 12px">Thank you for your order, {{ strtok($order->name, ' ') }}!</h1>
    <p>We have received your payment of <b>₹{{ number_format($order->total) }}</b> for order <b>{{ $order->number }}</b>. Our team will prepare your order and send you tracking details once it ships.</p>
    <table style="width:100%;border-collapse:collapse;margin:18px 0">
        @foreach ($order->items as $item)
            <tr>
                <td style="padding:8px 0;border-bottom:1px solid #e3eaf0">{{ $item->name }} × {{ $item->quantity }}<br><small style="color:#667585">{{ $item->options }}</small></td>
                <td style="padding:8px 0;border-bottom:1px solid #e3eaf0;text-align:right">₹{{ number_format($item->line_total) }}</td>
            </tr>
        @endforeach
        <tr><td style="padding:8px 0"><b>Total</b></td><td style="padding:8px 0;text-align:right"><b>₹{{ number_format($order->total) }}</b></td></tr>
    </table>
    <p><b>Delivery address</b><br>{{ $order->address }}, {{ $order->city }}, {{ $order->state }} {{ $order->pincode }}</p>
    <p><a href="{{ route('account.orders.show', $order) }}" style="display:inline-block;background:#0b6fb8;color:#fff;padding:10px 20px;border-radius:30px;text-decoration:none">View your order</a></p>
    <p style="color:#667585;font-size:13px">{{ config('shop.site.company') }} · {{ config('shop.site.email') }}</p>
</div>
</body>
</html>
