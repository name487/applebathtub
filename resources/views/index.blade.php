@php
    $home = config('shop.home');
    $paragraphs = fn (?string $text) => array_filter(preg_split('/\R\s*\R/', trim((string) $text)));
@endphp
<?php
$pageTitle = 'Apple Bath Tub | Acrylic Bathtubs, Spas, Steam and Sauna | Apple Thermo Sanitation Pvt Ltd';
$pageDescription = 'Apple Thermo Sanitation Pvt Ltd, Mumbai: acrylic bathtubs, whirlpool systems, massage spas, steam rooms, sauna and steam generators.';
?>
@include('includes.header')
@if ($banners->isNotEmpty())
<div class="hero">
    @foreach ($banners as $banner)
        <div @class(['slide', 'on' => $loop->first])><img src="{{ asset($banner->image) }}" alt="{{ $banner->title }}" @if (! $loop->first) loading="lazy" @endif>
            <div class="wrap">@if ($banner->label)<span>{{ $banner->label }}</span>@endif
                @if ($loop->first)<h1>{{ $banner->title }}</h1>@else<h2>{{ $banner->title }}</h2>@endif
                @if ($banner->text)<p>{{ $banner->text }}</p>@endif
                @if ($banner->button_text && $banner->link)<a class="btn light" href="{{ $banner->link }}">{{ $banner->button_text }}</a>@endif
            </div>
        </div>
    @endforeach
    <div class="dots" id="dots"></div>
</div>
@endif
@if (collect($home['trust'])->filter(fn ($item) => filled($item['value'] ?? null))->isNotEmpty())
<div class="trust">
    @foreach ($home['trust'] as $item)
        @if (filled($item['value'] ?? null))<div><b>{{ $item['value'] }}</b>{{ $item['label'] ?? '' }}</div>@endif
    @endforeach
</div>
@endif

<section class="block">
    <div class="wrap split">
        <img src="images/banners/about.webp" alt="Enjoying a relaxing bath" loading="lazy">
        <div>
            <h2>{{ $home['about_title'] }}</h2>
            @foreach ($paragraphs($home['about_text']) as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
            <a class="btn" href="about.php">Read More</a>
        </div>
    </div>
</section>

<section class="block soft">
    <div class="wrap">
        <div class="title">
            <h2>{{ $home['categories_title'] }}</h2>
        </div>
        <div class="tiles" id="tiles"></div>
    </div>
</section>

<section class="block">
    <div class="wrap">
        <div class="title">
            <h2>{{ $home['featured_title'] }}</h2>
            @if ($home['featured_text'])<p>{{ $home['featured_text'] }}</p>@endif
        </div>
        <div class="tabs" id="tabs"></div>
        <div class="grid" id="featured"></div>
        <div class="center"><a class="btn ghost" id="more" href="products.php">View All Products</a></div>
    </div>
</section>

<section class="cta" style="background-image:url('images/banners/custom.webp')">
    <div class="wrap">
        <h2>{{ $home['cta_title'] }}</h2>
        <p>{{ $home['cta_text'] }}</p><a class="btn light"
            href="customize.php">Customize Now</a>
    </div>
</section>

<section class="block soft">
    <div class="wrap">
        <div class="title">
            <h2>{{ $home['features_title'] }}</h2>
        </div>
        <div class="features">
            @foreach ($home['features'] as $feature)
                @if (filled($feature['title'] ?? null))
                    <div>
                        <h3>{{ $feature['title'] }}</h3>
                        <p>{{ $feature['text'] ?? '' }}</p>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

<section class="block">
    <div class="wrap split">
        <div>
            <h2>{{ $home['bulk_title'] }}</h2>
            <p>{{ $home['bulk_text'] }}</p><a class="btn" href="contact.php">Contact Sales</a>
        </div>
        <img src="images/banners/wellness.webp" alt="Relaxing at a spa pool" loading="lazy">
    </div>
</section>
@include('includes.footer')
<script>
var slides = document.querySelectorAll('.hero .slide'),
    dots = document.getElementById('dots') || document.createElement('div'),
    now = 0,
    t;
slides.forEach(function(_, i) {
    var b = document.createElement('button');
    b.setAttribute('aria-label', 'Slide ' + (i + 1));
    b.onclick = function() {
        show(i);
    };
    dots.appendChild(b);
});

function show(i) {
    now = i;
    slides.forEach(function(s, k) {
        s.classList.toggle('on', k === i);
        dots.children[k].classList.toggle('on', k === i);
    });
    clearInterval(t);
    t = setInterval(function() {
        show((now + 1) % slides.length);
    }, 5500);
}
if (slides.length) show(0);
document.getElementById('tiles').innerHTML = CATEGORIES.map(function(c) {
    var n = PRODUCTS.filter(function(p) {
        return p.category === c.id;
    }).length;
    return '<a class="tile" href="products.php?cat=' + c.id + '"><img src="' + c.image + '" alt="' + c.name +
        '" loading="lazy"><div><h3>' + c.name + '</h3>' + n + ' products</div></a>';
}).join('');
/* Featured products (ticked in Admin > Products), grouped by category in menu order */
var picks = {};
CATEGORIES.forEach(function(c) {
    var ids = PRODUCTS.filter(function(p) {
        return p.featured && p.category === c.id;
    }).map(function(p) {
        return p.id;
    });
    if (ids.length) picks[c.id] = ids.slice(0, 8);
});
var tabs = document.getElementById('tabs');

function feature(id) {
    document.getElementById('featured').innerHTML = picks[id].map(APP.byId).filter(Boolean).map(APP.card).join('');
    document.getElementById('more').href = 'products.php?cat=' + id;
    tabs.querySelectorAll('button').forEach(function(b) {
        b.classList.toggle('on', b.dataset.c === id);
    });
}
tabs.innerHTML = Object.keys(picks).map(function(k) {
    return '<button data-c="' + k + '">' + APP.catOf(k).name + '</button>';
}).join('');
tabs.onclick = function(e) {
    if (e.target.dataset.c) feature(e.target.dataset.c);
};
var firstPick = Object.keys(picks)[0];
if (firstPick) feature(firstPick);
else document.getElementById('tabs').parentNode.parentNode.hidden = true;
</script>
</body>

</html>