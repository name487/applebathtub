<!DOCTYPE html>
<html lang="en">
<body style="font-family:Arial,Helvetica,sans-serif;color:#17232e">
<h2>New paid order {{ $order->number }}</h2>
<p><b>₹{{ number_format($order->total) }}</b> paid by {{ $order->name }} ({{ $order->email }}, {{ $order->phone }}).</p>
<ul>
    @foreach ($order->items as $item)
        <li>{{ $item->name }} × {{ $item->quantity }} — {{ $item->options }} — ₹{{ number_format($item->line_total) }}</li>
    @endforeach
</ul>
<p>Deliver to: {{ $order->address }}, {{ $order->city }}, {{ $order->state }} {{ $order->pincode }}</p>
@if ($order->needs_installation)<p><b>Customer needs installation assistance.</b></p>@endif
@if ($order->notes)<p>Notes: {{ $order->notes }}</p>@endif
<p><a href="{{ route('admin.orders.show', $order) }}">Open in admin panel</a></p>
</body>
</html>
