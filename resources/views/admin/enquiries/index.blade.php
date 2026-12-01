@extends('admin.layout')

@section('title', 'Enquiries')

@section('content')
    <div class="card">
        <form class="filters" method="GET">
            <select name="status" onchange="this.form.submit()">
                <option value="">All enquiries</option>
                @foreach (\App\Models\Enquiry::STATUSES as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Received</th><th>Type</th><th>From</th><th>Message</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($enquiries as $enquiry)
                        <tr>
                            <td><a href="{{ route('admin.enquiries.show', $enquiry) }}">{{ $enquiry->created_at->format('d M Y H:i') }}</a></td>
                            <td>{{ ucfirst($enquiry->type) }}</td>
                            <td>{{ $enquiry->name ?? '—' }}<br><small class="muted">{{ $enquiry->phone }} {{ $enquiry->email }}</small></td>
                            <td><small>{{ \Illuminate\Support\Str::limit($enquiry->fields['Subject'] ?? $enquiry->fields['Message'] ?? $enquiry->fields['Remark'] ?? '', 90) }}</small></td>
                            <td><span class="badge {{ $enquiry->status }}">{{ ucfirst($enquiry->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="muted">No enquiries yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $enquiries->links() }}
    </div>
@endsection
