@extends('admin.layout')

@section('title', 'Pages')

@section('content')
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead><tr><th>Page</th><th>Web address</th><th>Last updated</th><th></th></tr></thead>
                <tbody>
                    @foreach ($pages as $page)
                        <tr>
                            <td><b>{{ $page->title }}</b></td>
                            <td><a href="{{ url($page->slug) }}" target="_blank">/{{ $page->slug }} ↗</a></td>
                            <td>{{ $page->updated_at->format('d M Y H:i') }}</td>
                            <td><a class="btn light" href="{{ route('admin.pages.edit', $page) }}">Edit</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
