@extends('admin.layout')

@section('title', 'Orders')

@section('content')
    <div class="card">
        <form class="filters" method="GET">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Order no., name, email, phone, AWB">
            <select name="status">
                <option value="">All statuses</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <select name="payment">
                <option value="">All payments</option>
                @foreach ($paymentStatuses as $status)
                    <option value="{{ $status->value }}" @selected(request('payment') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <button class="btn" type="submit">Filter</button>
            @if (request()->hasAny(['q', 'status', 'payment']))<a class="btn light" href="{{ route('admin.orders.index') }}">Clear</a>@endif
        </form>
        @include('admin.orders.table')
        {{ $orders->links() }}
    </div>
@endsection
