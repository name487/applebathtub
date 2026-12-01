@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="stats">
        <div class="stat"><small>Net revenue</small><b>₹{{ number_format($stats['revenue']) }}</b></div>
        <div class="stat"><small>This month</small><b>₹{{ number_format($stats['revenueThisMonth']) }}</b></div>
        <div class="stat"><small>Paid orders</small><b>{{ $stats['paidOrders'] }}</b></div>
        <div class="stat"><small>To ship</small><b><a href="{{ route('admin.orders.index', ['status' => 'confirmed']) }}">{{ $stats['toShip'] }}</a></b></div>
        <div class="stat"><small>In transit</small><b><a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}">{{ $stats['inTransit'] }}</a></b></div>
        <div class="stat"><small>Refund requests</small><b><a href="{{ route('admin.refunds.index') }}">{{ $stats['refundRequests'] }}</a></b></div>
        <div class="stat"><small>New enquiries</small><b><a href="{{ route('admin.enquiries.index', ['status' => 'new']) }}">{{ $stats['newEnquiries'] }}</a></b></div>
        <div class="stat"><small>Customers</small><b><a href="{{ route('admin.customers.index') }}">{{ $stats['customers'] }}</a></b></div>
    </div>

    <div class="card">
        <h2>Latest orders</h2>
        @include('admin.orders.table', ['orders' => $recentOrders])
        <p><a href="{{ route('admin.orders.index') }}">All orders →</a></p>
    </div>

    @if (! config('services.razorpay.key_id') || ! config('services.shiprocket.email'))
        <div class="card">
            <h2>Setup checklist</h2>
            <ul>
                @unless (config('services.razorpay.key_id'))
                    <li>Add <code>RAZORPAY_KEY_ID</code>, <code>RAZORPAY_KEY_SECRET</code> and <code>RAZORPAY_WEBHOOK_SECRET</code> to <code>.env</code>. Customers cannot pay until this is done.</li>
                @endunless
                @unless (config('services.shiprocket.email'))
                    <li>Add <code>SHIPROCKET_EMAIL</code>, <code>SHIPROCKET_PASSWORD</code> and <code>SHIPROCKET_PICKUP_LOCATION</code> to <code>.env</code> to create shipments.</li>
                @endunless
            </ul>
        </div>
    @endif
@endsection
