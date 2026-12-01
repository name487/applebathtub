<div class="table-wrap">
    <table>
        <thead><tr><th>Order</th><th>Date</th><th>Customer</th><th>Status</th><th>Payment</th><th>Delivery</th><th class="num">Total</th></tr></thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td><a href="{{ route('admin.orders.show', $order) }}"><b>{{ $order->number }}</b></a></td>
                    <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $order->name }}<br><small class="muted">{{ $order->city }}</small></td>
                    <td><span class="badge {{ $order->status->value }}">{{ $order->status->label() }}</span></td>
                    <td><span class="badge {{ $order->payment_status->value }}">{{ $order->payment_status->label() }}</span></td>
                    <td><small>{{ $order->shipping_status ?? '—' }}</small></td>
                    <td class="num">₹{{ number_format($order->total) }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted">No orders yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
