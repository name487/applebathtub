@extends('admin.layout')

@section('title', $customer->name)

@section('content')
<div class="grid two">
    <div class="card">
        <h2>Orders</h2>
        @include('admin.orders.table', ['orders' => $orders])
    </div>
    <div>
        <div class="card">
            <h2>Details</h2>
            <dl class="info">
                <dt>Email</dt><dd><a href="mailto:{{ $customer->email }}">{{ $customer->email }}</a></dd>
                <dt>Phone</dt><dd>{{ $customer->phone ?? '—' }}</dd>
                <dt>Joined</dt><dd>{{ $customer->created_at->format('d M Y') }}</dd>
                <dt>Spent</dt><dd>₹{{ number_format($orders->filter->isPaid()->sum(fn ($order) => $order->total - $order->refunded_amount)) }}</dd>
            </dl>
        </div>
        <div class="card">
            <h2>Admin access</h2>
            @if ($customer->is(auth()->user()))
                <p class="muted">This is your account.</p>
            @else
                <form method="POST" action="{{ route('admin.customers.update', $customer) }}" data-confirm="{{ $customer->is_admin ? 'Remove admin access?' : 'Give this person full access to the admin panel?' }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="is_admin" value="{{ $customer->is_admin ? 0 : 1 }}">
                    <p>{{ $customer->is_admin ? 'This account can open the admin panel.' : 'This is a customer account.' }}</p>
                    <button class="btn {{ $customer->is_admin ? 'danger' : 'light' }}" type="submit">{{ $customer->is_admin ? 'Remove admin access' : 'Make admin' }}</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
