<?php
$pageTitle = 'Apple Bath Tub | Acrylic Bathtubs, Spas, Steam and Sauna | Apple Thermo Sanitation Pvt Ltd';
$pageDescription = 'Apple Thermo Sanitation Pvt Ltd, Mumbai: acrylic bathtubs, whirlpool systems, massage spas, steam rooms, sauna and steam generators.';
include __DIR__ . '/includes/header.php';
?>
<div class="hero">
    <div class="slide on"><img src="images/banners/hero-1.webp" alt="The Purest Form of Bathing Luxury">
        <div class="wrap"><span>Cascade Series</span>
            <h1>The Purest Form of Bathing Luxury</h1>
            <p>Sunken and panelled hydrotherapy bathtubs with waterfall, chroma and air massage.</p><a class="btn light"
                href="products.php?cat=bathtubs&sub=cascade-series">Shop Now</a>
        </div>
    </div>
    <div class="slide"><img src="images/banners/hero-4.webp" alt="Waterfall Whirlpool Bathtubs" loading="lazy">
        <div class="wrap"><span>JX Series</span>
            <h2>Waterfall Whirlpool Bathtubs</h2>
            <p>Five massage packages, from JX1 Basic to JX5 Diamond.</p><a class="btn light"
                href="products.php?cat=bathtubs&sub=jx-series">Shop Now</a>
        </div>
    </div>
    <div class="slide"><img src="images/banners/hero-3.webp" alt="A Spa Experience at Home" loading="lazy">
        <div class="wrap"><span>Hydrotherapy</span>
            <h2>A Spa Experience at Home</h2>
            <p>Whirlpool systems designed to relax your body and mind.</p><a class="btn light"
                href="products.php?cat=bathtubs">Shop Now</a>
        </div>
    </div>
    <div class="slide"><img src="images/banners/hero-2.webp" alt="Sunken Bathtubs for Signature Spaces" loading="lazy">
        <div class="wrap"><span>Made to Measure</span>
            <h2>Sunken Bathtubs for Signature Spaces</h2>
            <p>Design your own personalised hydromassage.</p><a class="btn light"
                href="products.php?cat=bathtubs&sub=cascade-series">Shop Now</a>
        </div>
    </div>
    <div class="dots" id="dots"></div>
</div>
<div class="trust">
    <div><b>3 Decades</b>of bathing solutions</div>
    <div><b>15 Years</b>frame warranty</div>
    <div><b>5 Years</b>acrylic body warranty</div>
    <div><b>2 Years</b>component warranty</div>
</div>

<section class="block">
    <div class="wrap split">
        <img src="images/banners/about.webp" alt="Enjoying a relaxing bath" loading="lazy">
        <div>
            <h2>Apple: Acrylic Bathtub Manufacturer in India</h2>
            <p>Apple Thermo was established three decades ago, specialising in manufacturing and designing bathroom
                products to suit Indian conditions and habits, committed to bringing beautiful bathing experiences which
                relax both your mind and body.</p>
            <p>Based in Mumbai, Apple has carved a niche as one of India's promising and dynamic companies for bathroom
                luxury products: acrylic bathtubs, steam multi-function rooms, shower panels, steam and sauna bath
                systems, whirlpool bath systems, customised swimming pools and health clubs.</p>
            <a class="btn" href="about.php">Read More</a>
        </div>
    </div>
</section>

<section class="block soft">
    <div class="wrap">
        <div class="title">
            <h2>Shop by Category</h2>
        </div>
        <div class="tiles" id="tiles"></div>
    </div>
</section>

<section class="block">
    <div class="wrap">
        <div class="title">
            <h2>Featured Products</h2>
            <p>A selection from our catalogue. Open any product to see its photos, sizes and options.</p>
        </div>
        <div class="tabs" id="tabs"></div>
        <div class="grid" id="featured"></div>
        <div class="center"><a class="btn ghost" id="more" href="products.php">View All Products</a></div>
    </div>
</section>

<section class="cta" style="background-image:url('images/banners/custom.webp')">
    <div class="wrap">
        <h2>Customize Your Own Bathtub</h2>
        <p>Choose the size, series and massage features that suit your space.</p><a class="btn light"
            href="customize.php">Customize Now</a>
    </div>
</section>

<section class="block soft">
    <div class="wrap">
        <div class="title">
            <h2>Hydrotherapy Features</h2>
        </div>
        <div class="features">
            <div>
                <h3>Whirlpool Massage</h3>
                <p>Pressurised water and air delivered through positioned jets to relieve muscle tension and enhance
                    circulation.</p>
            </div>
            <div>
                <h3>Airpool Massage</h3>
                <p>A bubble massage that produces calm, relieves stress and helps hydrate and soften the skin.</p>
            </div>
            <div>
                <h3>Chroma Massage</h3>
                <p>Coloured light mingles with thousands of bubbles to help restore balance and well-being.</p>
            </div>
            <div>
                <h3>Heat Massage</h3>
                <p>Water, air and heat combine for deep relaxation of muscles and joints.</p>
            </div>
        </div>
    </div>
</section>

<section class="block">
    <div class="wrap split">
        <div>
            <h2>For Bulk and Project Orders</h2>
            <p>Builders, architects, hotels, resorts and health clubs: share your requirement and quantities with our
                sales team.</p><a class="btn" href="contact.php">Contact Sales</a>
        </div>
        <img src="images/banners/wellness.webp" alt="Relaxing at a spa pool" loading="lazy">
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script>
var slides = document.querySelectorAll('.slide'),
    dots = document.getElementById('dots'),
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
show(0);
document.getElementById('tiles').innerHTML = CATEGORIES.map(function(c) {
    var n = PRODUCTS.filter(function(p) {
        return p.category === c.id;
    }).length;
    return '<a class="tile" href="products.php?cat=' + c.id + '"><img src="' + c.image + '" alt="' + c.name +
        '" loading="lazy"><div><h3>' + c.name + '</h3>' + n + ' products</div></a>';
}).join('');
var picks = {
    'bathtubs': ['merritta-ii', 'joy-iii', 'aston', 'belmonte', 'anya', 'vella', 'tero-i', 'zenith'],
    'spas': ['asbt-6001', 'asbt-6003-g', 'asbt-6009', 'asbt-6016', 'nano', 'morena', 'asbt-6005', 'asbt-6021'],
    'steam-rooms': ['allegra', 'ameo-iii', 'arcelor', 'ovino', 'allura', 'silo', 'mellisa', 'glassia'],
    'sauna': ['kilo-sauna-cabin', 'milo-steam-and-sauna-cabin', 'vello-sauna-heater', 'vello-nx-tower-heater']
};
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
feature('bathtubs');
</script>
</body>

</html>