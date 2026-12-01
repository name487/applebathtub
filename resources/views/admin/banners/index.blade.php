@extends('admin.layout')

@section('title', 'Home banners')

@section('actions')
    <a class="btn" href="{{ route('admin.banners.create') }}">+ Add banner</a>
@endsection

@section('content')
    <div class="card">
        <p class="muted">These slides rotate at the top of the home page, lowest order number first. Hidden banners are kept but not shown.</p>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Order</th><th>Image</th><th>Banner</th><th>Button</th><th>Shop</th><th></th></tr></thead>
                <tbody>
                    @forelse ($banners as $banner)
                        <tr>
                            <td>{{ $banner->sort_order }}</td>
                            <td><img src="{{ asset($banner->image) }}" alt="" style="width:140px;height:64px;object-fit:cover;border-radius:6px;border:1px solid var(--line)"></td>
                            <td>@if ($banner->label)<small class="muted">{{ $banner->label }}</small><br>@endif<b>{{ $banner->title }}</b><br><small class="muted">{{ $banner->text }}</small></td>
                            <td>@if ($banner->button_text && $banner->link){{ $banner->button_text }}<br><small class="muted">{{ $banner->link }}</small>@else<span class="muted">—</span>@endif</td>
                            <td><span class="badge {{ $banner->is_active ? 'active' : 'hidden' }}">{{ $banner->is_active ? 'Visible' : 'Hidden' }}</span></td>
                            <td><a class="btn light" href="{{ route('admin.banners.edit', $banner) }}">Edit</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="muted">No banners yet. The home page shows no slider until you add one.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
