@extends('admin.layout')

@section('title', $banner->exists ? 'Edit banner' : 'Add banner')

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}">
    @csrf
    @if ($banner->exists) @method('PUT') @endif
    <div class="grid two">
        <div class="card">
            <h2>Text</h2>
            <div class="field"><label>Small heading above the title <small>(optional, e.g. Cascade Series)</small></label><input name="label" value="{{ old('label', $banner->label) }}" maxlength="60"></div>
            <div class="field"><label>Title</label><input name="title" value="{{ old('title', $banner->title) }}" required maxlength="120"></div>
            <div class="field"><label>Text <small>(optional, one sentence)</small></label><textarea name="text" rows="2" maxlength="255">{{ old('text', $banner->text) }}</textarea></div>
            <div class="row">
                <div class="field"><label>Button text <small>(optional)</small></label><input name="button_text" value="{{ old('button_text', $banner->button_text) }}" maxlength="40"></div>
                <div class="field"><label>Button link <small>(page on this site or https:// address)</small></label><input name="link" value="{{ old('link', $banner->link) }}" maxlength="255" placeholder="products?cat=bathtubs&sub=jx-series"></div>
            </div>
            <div class="row">
                <div class="field"><label>Order <small>(lower shows first)</small></label><input name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $banner->sort_order) }}" required></div>
                <div class="field"><label>&nbsp;</label><label style="font-weight:400"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->is_active))> Show on the home page</label></div>
            </div>
        </div>
        <div class="card">
            <h2>Image</h2>
            @if ($banner->image)
                <img src="{{ asset($banner->image) }}" alt="" style="width:100%;aspect-ratio:16/7;object-fit:cover;border-radius:8px;border:1px solid var(--line);margin-bottom:12px">
            @endif
            <div class="field"><label>{{ $banner->exists ? 'Replace image' : 'Upload image' }} <small>(WebP, JPG or PNG, up to 5 MB. Wide photos work best, about 1920 × 840 px; the text sits on the left.)</small></label>
                <input type="file" name="upload" accept=".webp,.jpg,.jpeg,.png" @required(! $banner->exists)></div>
        </div>
    </div>
    <div class="card actions">
        <button class="btn" type="submit">{{ $banner->exists ? 'Save banner' : 'Add banner' }}</button>
        <a class="btn light" href="{{ route('admin.banners.index') }}">Back</a>
    </div>
</form>
@if ($banner->exists)
    <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" data-confirm="Delete this banner?">
        @csrf
        @method('DELETE')
        <button class="btn danger" type="submit">Delete banner</button>
    </form>
@endif
@endsection
