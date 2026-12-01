@extends('admin.layout')

@section('title', 'Categories')

@section('actions')
    <a class="btn" href="{{ route('admin.categories.create') }}">+ Add category</a>
@endsection

@section('content')
    <div class="card">
        <p class="muted">Categories appear in the menu, footer and home page tiles, lowest order number first. Categories with the same menu group share one dropdown in the menu. Hiding a category also hides its products from the shop.</p>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Order</th><th>Image</th><th>Category</th><th>Menu group</th><th class="num">Sub-categories</th><th class="num">Products</th><th>Shop</th><th></th></tr></thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->sort_order }}</td>
                            <td>@if ($category->image)<img class="thumb" src="{{ asset($category->image) }}" alt="">@endif</td>
                            <td><b>{{ $category->name }}</b><br><small class="muted">{{ $category->slug }}</small></td>
                            <td>{{ $category->menu_group ?? '—' }}</td>
                            <td class="num">{{ $category->subcategories_count }}</td>
                            <td class="num"><a href="{{ route('admin.products.index', ['category' => $category->slug]) }}">{{ $category->products_count }}</a></td>
                            <td><span class="badge {{ $category->is_active ? 'active' : 'hidden' }}">{{ $category->is_active ? 'Visible' : 'Hidden' }}</span></td>
                            <td><a class="btn light" href="{{ route('admin.categories.edit', $category) }}">Edit</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="muted">No categories yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
