@extends('admin.layout')

@section('title', 'Customers')

@section('content')
    <div class="card">
        <form class="filters" method="GET">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Name, email or phone">
            <button class="btn" type="submit">Search</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th class="num">Orders</th><th>Joined</th><th></th></tr></thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td><a href="{{ route('admin.customers.show', $customer) }}"><b>{{ $customer->name }}</b></a></td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->phone ?? '—' }}</td>
                            <td class="num">{{ $customer->orders_count }}</td>
                            <td>{{ $customer->created_at->format('d M Y') }}</td>
                            <td>@if ($customer->is_admin)<span class="badge confirmed">Admin</span>@endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="muted">No customers yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $customers->links() }}
    </div>
@endsection
