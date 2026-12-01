@php use App\Enums\OrderStatus; @endphp
@extends('admin.layout')

@section('title', 'Order '.$order->number)

@section('actions')
    <span class="badge {{ $order->status->value }}">{{ $order->status->label() }}</span>
    <span class="badge {{ $order->payment_status->value }}">{{ $order->payment_status->label() }}</span>
@endsection

@section('content')
<div class="grid two">
    <div>
        <div class="card">
            <h2>Items</h2>
            <div class="table-wrap">
                <table>
                    <thead><tr><th></th><th>Product</th><th class="num">Price</th><th class="num">Qty</th><th class="num">Total</th></tr></thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td><img class="thumb" src="{{ asset($item->image ?? 'images/brand/logo.png') }}" alt=""></td>
                                <td>@if ($item->product)<a href="{{ route('admin.products.edit', $item->product) }}">{{ $item->name }}</a>@else{{ $item->name }}@endif<br><small class="muted">{{ $item->options }}</small></td>
                                <td class="num">₹{{ number_format($item->unit_price) }}</td>
                                <td class="num">{{ $item->quantity }}</td>
                                <td class="num">₹{{ number_format($item->line_total) }}</td>
                            </tr>
                        @endforeach
                        <tr><td colspan="4" class="num">Subtotal</td><td class="num">₹{{ number_format($order->subtotal) }}</td></tr>
                        <tr><td colspan="4" class="num">Delivery</td><td class="num">₹{{ number_format($order->shipping_fee) }}</td></tr>
                        <tr><td colspan="4" class="num"><b>Total</b></td><td class="num"><b>₹{{ number_format($order->total) }}</b></td></tr>
                        @if ($order->refunded_amount)
                            <tr><td colspan="4" class="num">Refunded</td><td class="num">−₹{{ number_format($order->refunded_amount) }}</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h2>Shipping with Shiprocket</h2>
            @if (! $order->isPaid())
                <p class="muted">Shipping becomes available once the order is paid.</p>
            @elseif ($order->status === OrderStatus::Cancelled)
                <p class="muted">This order is cancelled.</p>
            @else
                <ol class="steps">
                    <li @class(['done' => $order->hasShipment()])>Create shipment @if ($order->shiprocket_order_id)<small class="muted">(Shiprocket order {{ $order->shiprocket_order_id }}, shipment {{ $order->shiprocket_shipment_id }})</small>@endif</li>
                    <li @class(['done' => $order->awb_code])>Assign courier @if ($order->awb_code)<small class="muted">({{ $order->courier_name }}, AWB {{ $order->awb_code }})</small>@endif</li>
                    <li @class(['done' => $order->pickup_scheduled_at])>Schedule pickup @if ($order->pickup_scheduled_at)<small class="muted">({{ $order->pickup_scheduled_at->format('d M Y') }})</small>@endif</li>
                    <li @class(['done' => $order->delivered_at])>Delivered @if ($order->shipping_status)<small class="muted">(latest: {{ $order->shipping_status }})</small>@endif</li>
                </ol>

                @if (! $order->hasShipment())
                    <form method="POST" action="{{ route('admin.orders.shipment.store', $order) }}">
                        @csrf
                        <p class="muted">Parcel size is worked out from the products. Adjust it if you are packing differently.</p>
                        <div class="row">
                            <div class="field"><label>Weight (kg)</label><input name="weight" type="number" step="0.01" min="0.1" value="{{ old('weight', $parcel['weight']) }}" required></div>
                            <div class="field"><label>Length (cm)</label><input name="length" type="number" min="1" value="{{ old('length', $parcel['length']) }}" required></div>
                            <div class="field"><label>Breadth (cm)</label><input name="breadth" type="number" min="1" value="{{ old('breadth', $parcel['breadth']) }}" required></div>
                            <div class="field"><label>Height (cm)</label><input name="height" type="number" min="1" value="{{ old('height', $parcel['height']) }}" required></div>
                        </div>
                        <button class="btn" type="submit">Create shipment in Shiprocket</button>
                    </form>
                @else
                    <div class="actions">
                        @unless ($order->awb_code)
                            <form method="POST" action="{{ route('admin.orders.shipment.courier', $order) }}" class="actions">
                                @csrf
                                <input name="courier_id" type="number" min="1" placeholder="Courier ID (optional)" title="Leave empty to use your Shiprocket courier priority">
                                <button class="btn" type="submit">Assign courier</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.orders.shipment.pickup', $order) }}">@csrf<button class="btn" type="submit">{{ $order->pickup_scheduled_at ? 'Request pickup again' : 'Schedule pickup' }}</button></form>
                            <form method="POST" action="{{ route('admin.orders.shipment.label', $order) }}">@csrf<button class="btn light" type="submit">Generate label</button></form>
                            @if ($order->label_url)<a class="btn light" href="{{ $order->label_url }}" target="_blank" rel="noopener">Download label</a>@endif
                            <form method="POST" action="{{ route('admin.orders.shipment.track', $order) }}">@csrf<button class="btn light" type="submit">Refresh tracking</button></form>
                            @if ($order->tracking_url)<a class="btn light" href="{{ $order->tracking_url }}" target="_blank" rel="noopener">Tracking page</a>@endif
                        @endunless
                        @unless ($order->status === OrderStatus::Delivered)
                            <form method="POST" action="{{ route('admin.orders.shipment.destroy', $order) }}" data-confirm="Cancel this shipment in Shiprocket?">@csrf @method('DELETE')<button class="btn danger" type="submit">Cancel shipment</button></form>
                        @endunless
                    </div>
                @endif
            @endif
        </div>

        <div class="card">
            <h2>Refunds</h2>
            @if ($order->refunds->isEmpty())
                <p class="muted">No refunds.</p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Date</th><th>Amount</th><th>Status</th><th>Reason / note</th><th></th></tr></thead>
                        <tbody>
                            @foreach ($order->refunds as $refund)
                                <tr>
                                    <td>{{ $refund->created_at->format('d M Y') }}<br><small class="muted">{{ $refund->requested_by_customer ? 'Customer request' : 'By admin' }}</small></td>
                                    <td>₹{{ number_format($refund->amount) }}</td>
                                    <td><span class="badge {{ $refund->status->value }}">{{ $refund->status->label() }}</span>@if ($refund->razorpay_refund_id)<br><small class="muted">{{ $refund->razorpay_refund_id }}</small>@endif</td>
                                    <td>{{ $refund->reason }}@if ($refund->admin_note)<br><small class="muted">Note: {{ $refund->admin_note }}</small>@endif</td>
                                    <td>@if ($refund->status === \App\Enums\RefundStatus::Requested)<a href="{{ route('admin.refunds.index') }}">Review</a>@endif</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            @if ($order->refundableAmount() > 0)
                <form method="POST" action="{{ route('admin.orders.refunds.store', $order) }}" data-confirm="Send this refund to the customer through Razorpay?">
                    @csrf
                    <div class="row">
                        <div class="field"><label>Amount (₹) <small>up to {{ number_format($order->refundableAmount()) }}</small></label><input name="amount" type="number" min="1" max="{{ $order->refundableAmount() }}" value="{{ $order->refundableAmount() }}" required></div>
                        <div class="field"><label>Note for customer</label><input name="admin_note" maxlength="1000"></div>
                    </div>
                    <button class="btn danger" type="submit">Refund via Razorpay</button>
                </form>
            @endif
        </div>
    </div>

    <div>
        <div class="card">
            <h2>Customer</h2>
            <dl class="info">
                <dt>Name</dt><dd>{{ $order->name }}@if ($order->company)<br>{{ $order->company }}@endif</dd>
                <dt>Email</dt><dd><a href="mailto:{{ $order->email }}">{{ $order->email }}</a></dd>
                <dt>Phone</dt><dd><a href="tel:{{ $order->phone }}">{{ $order->phone }}</a></dd>
                <dt>Address</dt><dd>{{ $order->address }}<br>{{ $order->city }}, {{ $order->state }} {{ $order->pincode }}</dd>
                @if ($order->gstin)<dt>GSTIN</dt><dd>{{ $order->gstin }}</dd>@endif
                <dt>Installation</dt><dd>{{ $order->needs_installation ? 'Needed' : 'Not needed' }}</dd>
                @if ($order->notes)<dt>Notes</dt><dd>{{ $order->notes }}</dd>@endif
                <dt>Account</dt><dd><a href="{{ route('admin.customers.show', $order->user) }}">{{ $order->user->email }}</a></dd>
            </dl>
        </div>
        <div class="card">
            <h2>Payment</h2>
            <dl class="info">
                <dt>Placed</dt><dd>{{ $order->created_at->format('d M Y H:i') }}</dd>
                <dt>Paid</dt><dd>{{ $order->paid_at?->format('d M Y H:i') ?? '—' }}</dd>
                <dt>Razorpay order</dt><dd>{{ $order->razorpay_order_id ?? '—' }}</dd>
                <dt>Payment ID</dt><dd>{{ $order->razorpay_payment_id ?? '—' }}</dd>
            </dl>
        </div>
        <div class="card">
            <h2>Update order</h2>
            <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                @csrf
                @method('PUT')
                <div class="field"><label>Status</label>
                    <select name="status">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($order->status === $status)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field"><label>Internal note</label><textarea name="admin_note" rows="4" maxlength="2000">{{ old('admin_note', $order->admin_note) }}</textarea></div>
                <button class="btn" type="submit">Save</button>
            </form>
        </div>
    </div>
</div>
@endsection
