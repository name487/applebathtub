@extends('admin.layout')

@section('title', $category->exists ? 'Edit '.$category->name : 'Add category')

@section('actions')
    @if ($category->exists)
        <a class="btn light" href="{{ url('products?cat='.$category->slug) }}" target="_blank">View in shop ↗</a>
    @endif
@endsection

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
    @csrf
    @if ($category->exists) @method('PUT') @endif
    <div class="grid two">
        <div class="card">
            <h2>Details</h2>
            <div class="field"><label>Name</label><input name="name" value="{{ old('name', $category->name) }}" required maxlength="80"></div>
            @if ($category->exists)
                <div class="field"><label>Web address</label><input value="products?cat={{ $category->slug }}" disabled><small class="muted">The address cannot change because products and links use it.</small></div>
            @else
                <div class="field"><label>Web address <small>(optional, made from the name)</small></label><input name="slug" value="{{ old('slug') }}" maxlength="40" placeholder="e.g. shower-panels"></div>
            @endif
            <div class="row">
                <div class="field"><label>Menu group <small>(optional)</small></label>
                    <input name="menu_group" value="{{ old('menu_group', $category->menu_group) }}" maxlength="40" list="menu-groups" placeholder="e.g. Steam & Sauna">
                    <datalist id="menu-groups">@foreach ($menuGroups as $group)<option value="{{ $group }}">@endforeach</datalist>
                    <small class="muted">Leave empty to give this category its own menu item.</small>
                </div>
                <div class="field"><label>Order <small>(lower shows first)</small></label><input name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $category->sort_order) }}" required></div>
            </div>
            <div class="field"><label style="font-weight:400"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active))> Show in the shop</label></div>
        </div>
        <div class="card">
            <h2>Tile image</h2>
            @if ($category->image)
                <img src="{{ asset($category->image) }}" alt="" style="width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:8px;border:1px solid var(--line);margin-bottom:12px">
            @endif
            <div class="field"><label>{{ $category->image ? 'Replace image' : 'Upload image' }} <small>(shown on the home page tiles; WebP, JPG or PNG up to 4 MB)</small></label><input type="file" name="upload" accept=".webp,.jpg,.jpeg,.png"></div>
        </div>
    </div>
    <div class="card actions">
        <button class="btn" type="submit">{{ $category->exists ? 'Save category' : 'Create category' }}</button>
        <a class="btn light" href="{{ route('admin.categories.index') }}">Back</a>
    </div>
</form>

@if ($category->exists)
    <div class="card">
        <h2>Sub-categories</h2>
        @if ($errors->subcategory->any())
            <div class="alert bad">@foreach ($errors->subcategory->all() as $error){{ $error }}<br>@endforeach</div>
        @endif
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name &amp; order</th><th>Web address</th><th class="num">Products</th><th></th></tr></thead>
                <tbody>
                    @forelse ($category->subcategories as $subcategory)
                        <tr>
                            <td>
                                <form method="POST" action="{{ route('admin.subcategories.update', $subcategory) }}" class="actions">
                                    @csrf
                                    @method('PUT')
                                    <input name="name" value="{{ $subcategory->name }}" required maxlength="80">
                                    <input name="sort_order" type="number" min="0" max="9999" value="{{ $subcategory->sort_order }}" style="width:80px" title="Order">
                                    <button class="btn light" type="submit">Save</button>
                                </form>
                            </td>
                            <td><small class="muted">products?cat={{ $category->slug }}&amp;sub={{ $subcategory->slug }}</small></td>
                            <td class="num">{{ $subcategory->products_count }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.subcategories.destroy', $subcategory) }}" data-confirm="Delete this sub-category?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger" type="submit" @disabled($subcategory->products_count > 0) title="{{ $subcategory->products_count ? 'Move its products first' : '' }}">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="muted">No sub-categories. Products in this category are listed together.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <h2 style="margin-top:18px">Add a sub-category</h2>
        <form method="POST" action="{{ route('admin.categories.subcategories.store', $category) }}">
            @csrf
            <div class="row">
                <div class="field"><label>Name</label><input name="name" required maxlength="80" value="{{ old('name') }}"></div>
                <div class="field"><label>Web address <small>(optional)</small></label><input name="slug" maxlength="40" placeholder="made from the name"></div>
                <div class="field"><label>Order <small>(optional)</small></label><input name="sort_order" type="number" min="0" max="9999"></div>
            </div>
            <button class="btn" type="submit">Add sub-category</button>
        </form>
    </div>

    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Delete this category?">
        @csrf
        @method('DELETE')
        <button class="btn danger" type="submit" @disabled($category->products_count > 0)>Delete category</button>
        @if ($category->products_count)<small class="muted">It has {{ $category->products_count }} product(s); move them or hide the category instead.</small>@endif
    </form>
@endif
@endsection
