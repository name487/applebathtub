@extends('admin.layout')

@section('title', 'Settings')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    @method('PUT')
    <div class="grid two">
        <div class="card">
            <h2>Company &amp; contact details</h2>
            <p class="muted">Shown in the header, footer, contact page and emails. Adding a phone or WhatsApp number shows the call and WhatsApp buttons on every product.</p>
            <div class="row">
                <div class="field"><label>Brand name</label><input name="site[brand]" value="{{ old('site.brand', $site['brand']) }}" required maxlength="60"></div>
                <div class="field"><label>Company name</label><input name="site[company]" value="{{ old('site.company', $site['company']) }}" required maxlength="120"></div>
            </div>
            <div class="row">
                <div class="field"><label>Public email</label><input name="site[email]" type="email" value="{{ old('site.email', $site['email']) }}" required></div>
                <div class="field"><label>Phone <small>(e.g. +91 98200 00000)</small></label><input name="site[phone]" value="{{ old('site.phone', $site['phone']) }}"></div>
                <div class="field"><label>WhatsApp <small>(digits with country code, e.g. 919820000000)</small></label><input name="site[whatsapp]" value="{{ old('site.whatsapp', $site['whatsapp']) }}" inputmode="numeric"></div>
            </div>
            <div class="field"><label>Sales office address</label><textarea name="site[salesOffice]" rows="2" maxlength="300">{{ old('site.salesOffice', $site['salesOffice']) }}</textarea></div>
            <div class="field"><label>Registered office address</label><textarea name="site[regdOffice]" rows="2" maxlength="300">{{ old('site.regdOffice', $site['regdOffice']) }}</textarea></div>
            <div class="row">
                @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube'] as $network => $label)
                    <div class="field"><label>{{ $label }} page <small>(https:// link)</small></label><input name="site[social][{{ $network }}]" type="url" value="{{ old('site.social.'.$network, $site['social'][$network] ?? '') }}"></div>
                @endforeach
            </div>
            <div class="field"><label>Email for new order alerts <small>(not shown on the website)</small></label><input name="admin_email" type="email" value="{{ old('admin_email', $adminEmail) }}" required></div>
        </div>

        <div class="card">
            <h2>Home page: trust strip</h2>
            <p class="muted">The four figures under the banner. Leave a figure empty to hide it.</p>
            @foreach ($home['trust'] as $index => $item)
                <div class="row">
                    <div class="field"><label>Figure {{ $index + 1 }}</label><input name="home[trust][{{ $index }}][value]" value="{{ old("home.trust.$index.value", $item['value']) }}" maxlength="30"></div>
                    <div class="field"><label>Caption</label><input name="home[trust][{{ $index }}][label]" value="{{ old("home.trust.$index.label", $item['label']) }}" maxlength="60"></div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <h2>Home page: sections</h2>
        <div class="grid two">
            <div>
                <div class="field"><label>About section title</label><input name="home[about_title]" value="{{ old('home.about_title', $home['about_title']) }}" required maxlength="120"></div>
                <div class="field"><label>About section text <small>(leave a blank line between paragraphs)</small></label><textarea name="home[about_text]" rows="8" required maxlength="3000">{{ old('home.about_text', $home['about_text']) }}</textarea></div>
                <div class="field"><label>Categories heading</label><input name="home[categories_title]" value="{{ old('home.categories_title', $home['categories_title']) }}" required maxlength="80"></div>
                <div class="field"><label>Featured products heading</label><input name="home[featured_title]" value="{{ old('home.featured_title', $home['featured_title']) }}" required maxlength="80"></div>
                <div class="field"><label>Featured products intro <small>(choose the products with "Featured" in Products)</small></label><input name="home[featured_text]" value="{{ old('home.featured_text', $home['featured_text']) }}" maxlength="300"></div>
            </div>
            <div>
                <div class="field"><label>"Customize" banner title</label><input name="home[cta_title]" value="{{ old('home.cta_title', $home['cta_title']) }}" required maxlength="120"></div>
                <div class="field"><label>"Customize" banner text</label><input name="home[cta_text]" value="{{ old('home.cta_text', $home['cta_text']) }}" maxlength="300"></div>
                <div class="field"><label>Bulk orders title</label><input name="home[bulk_title]" value="{{ old('home.bulk_title', $home['bulk_title']) }}" required maxlength="120"></div>
                <div class="field"><label>Bulk orders text</label><textarea name="home[bulk_text]" rows="3" maxlength="500">{{ old('home.bulk_text', $home['bulk_text']) }}</textarea></div>
            </div>
        </div>
        <h2 style="margin-top:10px">Features</h2>
        <div class="field"><label>Features heading</label><input name="home[features_title]" value="{{ old('home.features_title', $home['features_title']) }}" required maxlength="80"></div>
        <div class="row">
            @foreach ($home['features'] as $index => $feature)
                <div>
                    <div class="field"><label>Feature {{ $index + 1 }} title <small>(empty hides it)</small></label><input name="home[features][{{ $index }}][title]" value="{{ old("home.features.$index.title", $feature['title']) }}" maxlength="60"></div>
                    <div class="field"><label>Text</label><textarea name="home[features][{{ $index }}][text]" rows="3" maxlength="300">{{ old("home.features.$index.text", $feature['text']) }}</textarea></div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card actions">
        <button class="btn" type="submit">Save settings</button>
        <a class="btn light" href="{{ route('home') }}" target="_blank">View website ↗</a>
    </div>
</form>
@endsection
