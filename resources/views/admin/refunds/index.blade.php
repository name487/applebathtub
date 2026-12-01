@extends('admin.layout')

@section('title', 'Refunds')

@section('content')
    <div class="card">
        <form class="filters" method="GET">
            <select name="status" onchange="this.form.submit()">
                <option value="all" @selected($status === 'all')>All refunds</option>
                @foreach ($statuses as $option)
                    <option value="{{ $option->value }}" @selected($status === $option->value)>{{ $option->label() }}</option>
                @endforeach
            </select>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Requested</th><th>Order</th><th>Reason</th><th>Status</th><th>Decision</th></tr></thead>
                <tbody>
                    @forelse ($refunds as $refund)
                        <tr>
                            <td>{{ $refund->created_at->format('d M Y H:i') }}<br><small class="muted">{{ $refund->requested_by_customer ? 'Customer' : 'Admin' }}</small></td>
                            <td><a href="{{ route('admin.orders.show', $refund->order) }}"><b>{{ $refund->order->number }}</b></a><br>
                                <small class="muted">{{ $refund->order->name }} · paid ₹{{ number_format($refund->order->total) }} · {{ $refund->order->status->label() }}</small></td>
                            <td>{{ $refund->reason ?? '—' }}@if ($refund->admin_note)<br><small class="muted">Note: {{ $refund->admin_note }}</small>@endif</td>
                            <td><span class="badge {{ $refund->status->value }}">{{ $refund->status->label() }}</span><br>₹{{ number_format($refund->amount) }}</td>
                            <td>
                                @if ($refund->status === \App\Enums\RefundStatus::Requested)
                                    <form method="POST" action="{{ route('admin.refunds.update', $refund) }}" class="actions" data-confirm="Submit this decision?">
                                        @csrf
                                        @method('PUT')
                                        <input name="amount" type="number" min="1" max="{{ $refund->order->refundableAmount() }}" value="{{ min($refund->amount, $refund->order->refundableAmount()) }}" style="width:120px" title="Amount to refund (₹)">
                                        <input name="admin_note" placeholder="Note for customer" maxlength="1000">
                                        <button class="btn" name="decision" value="approve" type="submit">Approve &amp; refund</button>
                                        <button class="btn danger" name="decision" value="reject" type="submit">Reject</button>
                                    </form>
                                @else
                                    <small class="muted">{{ $refund->processed_at?->format('d M Y') ?? $refund->updated_at->format('d M Y') }}</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="muted">Nothing here.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $refunds->links() }}
    </div>
@endsection
