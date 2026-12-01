@extends('admin.layout')

@section('title', ucfirst($enquiry->type).' enquiry')

@section('content')
<div class="grid two">
    <div class="card">
        <h2>Received {{ $enquiry->created_at->format('d M Y, h:i A') }}</h2>
        <dl class="info">
            @foreach ($enquiry->fields as $label => $value)
                <dt>{{ $label }}</dt><dd style="white-space:pre-line">{{ $value }}</dd>
            @endforeach
        </dl>
    </div>
    <div>
        <div class="card">
            <h2>Reply</h2>
            <div class="actions">
                @if ($enquiry->email)<a class="btn" href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode('Re: your enquiry - '.config('shop.site.brand')) }}">Email</a>@endif
                @if ($enquiry->phone)<a class="btn light" href="tel:{{ $enquiry->phone }}">Call</a>
                    <a class="btn light" href="https://wa.me/{{ preg_replace('/\D/', '', \Illuminate\Support\Str::startsWith(preg_replace('/\D/', '', $enquiry->phone), '91') ? $enquiry->phone : '91'.$enquiry->phone) }}" target="_blank" rel="noopener">WhatsApp</a>@endif
            </div>
        </div>
        <div class="card">
            <h2>Status</h2>
            <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}" class="actions">
                @csrf
                @method('PUT')
                <select name="status">
                    @foreach (\App\Models\Enquiry::STATUSES as $status)
                        <option value="{{ $status }}" @selected($enquiry->status === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button class="btn" type="submit">Save</button>
            </form>
        </div>
        <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" data-confirm="Delete this enquiry?">
            @csrf
            @method('DELETE')
            <button class="btn danger" type="submit">Delete</button>
        </form>
    </div>
</div>
@endsection
