@extends('admin.layout')

@section('title', $product->exists ? 'Edit '.$product->name : 'Add product')

@section('actions')
    @if ($product->exists)
        <a class="btn light" href="{{ url('product?id='.$product->id) }}" target="_blank">View in shop ↗</a>
    @endif
@endsection

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf
    @if ($product->exists) @method('PUT') @endif
    <div class="grid two">
        <div>
            <div class="card">
                <h2>Details</h2>
                <div class="field"><label>Name</label><input name="name" value="{{ old('name', $product->name) }}" required maxlength="120"></div>
                @unless ($product->exists)
                    <div class="field"><label>Code / URL id <small>(optional, made from the name)</small></label><input name="id" value="{{ old('id') }}" maxlength="80" placeholder="e.g. arion-iv"></div>
                @endunless
                <div class="row">
                    <div class="field"><label>Category</label>
                        <select name="category" required>
                            @foreach ($categories as $id => $category)
                                <option value="{{ $id }}" @selected(old('category', $product->category) === $id)>{{ $category['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field"><label>Sub-category <small>(must belong to the category)</small></label>
                        <select name="sub">
                            <option value="">—</option>
                            @foreach ($categories as $id => $category)
                                <optgroup label="{{ $category['name'] }}" data-category="{{ $id }}">
                                    @forelse ($category['subs'] as $subId => $subName)
                                        <option value="{{ $subId }}" @selected(old('sub', $product->sub) === $subId)>{{ $subName }}</option>
                                    @empty
                                        <option value="{{ $id }}" @selected(old('sub', $product->sub) === $id)>{{ $category['name'] }}</option>
                                    @endforelse
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="field"><label>Massage series offered <small>(bathtubs; the first ticked is the main series)</small></label>
                    <div class="actions">
                        @foreach ($categories['bathtubs']['subs'] ?? [] as $id => $name)
                            <label style="font-weight:400"><input type="checkbox" name="series[]" value="{{ $id }}" @checked(in_array($id, old('series', $product->series ?? []), true))> {{ $name }}</label>
                        @endforeach
                    </div>
                </div>
                <div class="field"><label>Description</label><textarea name="description" rows="5">{{ old('description', $product->description) }}</textarea></div>
                <div class="field"><label>Specifications <small>(one per line: Name: value)</small></label><textarea name="specs" rows="6" placeholder="Shell Material: Acrylic">{{ old('specs', collect($product->specs ?? [])->map(fn ($value, $key) => $key.': '.$value)->implode("\n")) }}</textarea></div>
                <div class="field"><label>Sizes <small>(JSON list; each needs "mm", optional "ft", "h", "label")</small></label><textarea name="sizes" rows="4" style="font-family:monospace">{{ old('sizes', json_encode($product->sizes ?? [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) }}</textarea></div>
                <div class="field"><label>Tags <small>(comma separated, e.g. corner, round)</small></label><input name="tags" value="{{ old('tags', implode(', ', $product->tags ?? [])) }}"></div>
            </div>
            <div class="card">
                <h2>Photos</h2>
                @if ($product->images)
                    <div class="actions" style="margin-bottom:12px">
                        @foreach ($product->images as $image)
                            <img class="thumb" src="{{ asset($image) }}" alt="" title="{{ $image }}">
                        @endforeach
                    </div>
                @endif
                <div class="field"><label>Image paths <small>(one per line, in display order; remove a line to remove the photo)</small></label><textarea name="images" rows="5" style="font-family:monospace">{{ old('images', implode("\n", $product->images ?? [])) }}</textarea></div>
                <div class="field"><label>Upload photos <small>(WebP, JPG or PNG, up to 4 MB each; added at the end)</small></label><input type="file" name="uploads[]" accept=".webp,.jpg,.jpeg,.png" multiple></div>
                <div class="field"><label>Drawings at the end of the list <small>(size drawings are not used as the hover photo)</small></label><input type="number" name="drawing_count" min="0" max="20" value="{{ old('drawing_count', $product->drawing_count) }}" style="width:100px"></div>
            </div>
        </div>
        <div>
            <div class="card">
                <h2>Price &amp; visibility</h2>
                <div class="field"><label>Price (₹) <small>leave empty for "Price on Request"</small></label><input name="price" type="number" min="0" value="{{ old('price', $product->price) }}"></div>
                <div class="field"><label style="font-weight:400"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> Show in the shop</label></div>
                <div class="field"><label style="font-weight:400"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Featured on the home page <small>(up to 8 per category are shown)</small></label></div>
                <p class="muted"><small>Option prices (colour, size, massage package) are worked out from this price with the rules in <code>config/shop.php</code>.</small></p>
            </div>
            <div class="card">
                <h2>Parcel for Shiprocket</h2>
                <div class="field"><label>Weight (kg)</label><input name="weight_kg" type="number" step="0.01" min="0.1" value="{{ old('weight_kg', $product->weight_kg) }}" required></div>
                <div class="row">
                    <div class="field"><label>Length (cm)</label><input name="length_cm" type="number" min="1" value="{{ old('length_cm', $product->length_cm) }}" required></div>
                    <div class="field"><label>Breadth (cm)</label><input name="breadth_cm" type="number" min="1" value="{{ old('breadth_cm', $product->breadth_cm) }}" required></div>
                    <div class="field"><label>Height (cm)</label><input name="height_cm" type="number" min="1" value="{{ old('height_cm', $product->height_cm) }}" required></div>
                </div>
            </div>
            <div class="card actions">
                <button class="btn" type="submit">{{ $product->exists ? 'Save product' : 'Create product' }}</button>
                <a class="btn light" href="{{ route('admin.products.index') }}">Back</a>
            </div>
        </div>
    </div>
</form>
@if ($product->exists)
    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="Delete this product? Products with orders are hidden instead.">
        @csrf
        @method('DELETE')
        <button class="btn danger" type="submit">Delete product</button>
    </form>
@endif
@endsection
