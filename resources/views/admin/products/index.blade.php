@extends('admin.layout')

@section('title', 'Products')

@section('actions')
    <a class="btn" href="{{ route('admin.products.create') }}">+ Add product</a>
@endsection

@section('content')
    <div class="card">
        <form class="filters" method="GET">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name or code">
            <select name="category">
                <option value="">All categories</option>
                @foreach ($categories as $id => $category)
                    <option value="{{ $id }}" @selected(request('category') === $id)>{{ $category['name'] }}</option>
                @endforeach
            </select>
            <label style="font-weight:400;align-self:center"><input type="checkbox" name="featured" value="1" @checked(request('featured'))> Featured only</label>
            <button class="btn" type="submit">Filter</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th></th><th>Product</th><th>Category</th><th class="num">Price</th><th>Parcel</th><th>Shop</th></tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td><img class="thumb" src="{{ asset($product->images[0] ?? 'images/brand/logo.png') }}" alt=""></td>
                            <td><a href="{{ route('admin.products.edit', $product) }}"><b>{{ $product->name }}</b></a><br><small class="muted">{{ $product->id }}</small></td>
                            <td>{{ $categories[$product->category]['name'] ?? $product->category }}<br><small class="muted">{{ $categories[$product->category]['subs'][$product->sub] ?? $product->sub }}</small></td>
                            <td class="num">{{ $product->price ? '₹'.number_format($product->price) : 'On request' }}</td>
                            <td><small>{{ $product->weight_kg }} kg · {{ $product->length_cm }}×{{ $product->breadth_cm }}×{{ $product->height_cm }} cm</small></td>
                            <td><span class="badge {{ $product->is_active ? 'active' : 'hidden' }}">{{ $product->is_active ? 'Visible' : 'Hidden' }}</span>@if ($product->is_featured)<br><span class="badge confirmed">Featured</span>@endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="muted">No products found. Run <code>php artisan db:seed</code> to import the catalogue.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $products->links() }}
    </div>
@endsection
