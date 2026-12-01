<?php
$pageTitle = 'Products | Apple Bath Tub';
$pageDescription = 'Browse Apple bathtubs, spas, steam rooms, sauna, steam generators and chilled showers.';
include __DIR__ . '/includes/header.php';
?>
<div class="banner">
    <div class="wrap">
        <h1 id="heading">All Products</h1>
        <div class="crumbs" id="crumbs"></div>
    </div>
</div>
<div class="wrap shop">
    <aside class="side">
        <h4>Categories</h4>
        <div id="side"></div>
    </aside>
    <div>
        <div class="toolbar"><span id="total"></span>
            <div><input id="filter" type="search" placeholder="Filter by name" aria-label="Filter by name">
                <select id="sort" aria-label="Sort">
                    <option value="">Catalogue order</option>
                    <option value="az">Name: A to Z</option>
                    <option value="za">Name: Z to A</option>
                    <option value="small">Size: small to large</option>
                    <option value="large">Size: large to small</option>
                </select>
            </div>
        </div>
        <div class="grid" id="list"></div>
        <div class="center"><button class="btn ghost" id="load">Load More</button></div>
        <div class="info" id="info" hidden></div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script>
var q = new URLSearchParams(location.search),
    cat = q.get('cat'),
    sub = q.get('sub'),
    tag = q.get('tag'),
    term = (q.get('q') || '').toLowerCase(),
    limit = 24;
var C = APP.catOf(cat);
var ABOUT = {
    'bathtubs': 'A bathtub is no longer a luxury item. Apple offers a wide range of ergonomically designed bathtubs with hydrotherapy, chromotherapy and air bubble options.',
    'j-series': 'J Series whirlpool systems come in five packages: J1 Basic, J2 Silver, J3 Gold, J4 Platinum and J5 Diamond.',
    'jx-series': 'JX Series adds small and big waterfall sheets to the whirlpool system, in packages JX1 to JX5.',
    'classic-series': 'Freestanding baths that can be placed anywhere in the room and entered from all sides.',
    'cascade-series': 'The power of a waterfall in your bathtub, with sunken and panelled designs.',
    'star-series': 'Star Series offers five packages, Star 1 to Star 5, across straight, corner and round tubs.',
    'spas': 'Soaking in a hot tub can help relax muscles, relieve stress and improve sleep. Apple spas offer a 15 year frame, 5 year acrylic body and 2 year component warranty (consumables are chargeable).',
    'steam-rooms': 'A steam bath is an ancient ritual of wellness. Apple brings it to you in a modern range of multi-function steam rooms and shower enclosures.',
    'sauna': 'Sauna cabins and heaters for residential and commercial use.',
    'steam-generators': 'Apple steam generators for homes, salons, spas, hotels and health clubs.',
    'chilled-showers': 'A chilled shower after sauna or steam rejuvenates the body. Water temperature is maintained by an insulated chilling plant.'
};
var base = PRODUCTS.filter(function(p) {
    return (!cat || p.category === cat) && (!sub || p.sub === sub || p.series.indexOf(sub) > -1) && (!tag || p
        .tags.indexOf(tag) > -1) && (!term || APP.matches(p, term));
});
var title = sub ? APP.subName(sub) : tag ? tag.charAt(0).toUpperCase() + tag.slice(1) + ' Bathtubs' : C ? C.name :
    term ? 'Search: ' + term : 'All Products';
document.getElementById('heading').textContent = title;
document.title = title + ' | Apple Bath Tub';
document.getElementById('crumbs').innerHTML = '<a href="index.php">Home</a> / ' + (C && (sub || tag) ?
    '<a href="products.php?cat=' + C.id + '">' + C.name + '</a> / ' : '') + APP.esc(title);

function count(f) {
    return '<span>' + PRODUCTS.filter(f).length + '</span>';
}
document.getElementById('side').innerHTML = '<a href="products.php" class="' + (!cat && !term ? 'on' : '') +
    '">All Products' + count(function() {
        return true;
    }) + '</a>' + CATEGORIES.map(function(c) {
        var h = '<a href="products.php?cat=' + c.id + '" class="' + (cat === c.id && !sub && !tag ? 'on' : '') +
            '">' + c.name + count(function(p) {
                return p.category === c.id;
            }) + '</a>';
        if (cat === c.id && c.subs.length) h += '<div class="sub">' + c.subs.map(function(s) {
            return '<a href="products.php?cat=' + c.id + '&sub=' + s[0] + '" class="' + (sub === s[0] ?
                'on' : '') + '">' + s[1] + count(function(p) {
                return p.sub === s[0] || p.series.indexOf(s[0]) > -1;
            }) + '</a>';
        }).join('') + (c.id === 'bathtubs' ? ['corner', 'round'].map(function(g) {
            return '<a href="products.php?cat=bathtubs&tag=' + g + '" class="' + (tag === g ? 'on' :
                '') + '">' + g.charAt(0).toUpperCase() + g.slice(1) + count(function(p) {
                    return p.tags.indexOf(g) > -1;
                }) + '</a>';
        }).join('') : '') + '</div>';
        return h;
    }).join('');

function area(p) {
    var m = p.sizes[0] && p.sizes[0].mm.match(/\d+/g);
    return m ? m[0] * (m[1] || 1) : 0;
}

function render() {
    var f = document.getElementById('filter').value.trim().toLowerCase(),
        s = document.getElementById('sort').value;
    var list = base.filter(function(p) {
        return p.name.toLowerCase().indexOf(f) > -1;
    });
    if (s === 'az' || s === 'za') list.sort(function(a, b) {
        return a.name.localeCompare(b.name, undefined, {
            numeric: true
        }) * (s === 'az' ? 1 : -1);
    });
    if (s === 'small' || s === 'large') list.sort(function(a, b) {
        var x = area(a),
            y = area(b);
        if (!x || !y) return y - x;
        return s === 'small' ? x - y : y - x;
    });
    document.getElementById('total').textContent = 'Showing ' + Math.min(limit, list.length) + ' of ' + list.length +
        ' products';
    document.getElementById('list').innerHTML = list.length ? list.slice(0, limit).map(APP.card).join('') :
        '<div class="empty">No products match your search.<br><a class="btn" href="products.php">View all products</a></div>';
    document.getElementById('load').hidden = list.length <= limit;
}
document.getElementById('filter').oninput = document.getElementById('sort').onchange = function() {
    limit = 24;
    render();
};
document.getElementById('load').onclick = function() {
    limit += 24;
    render();
};
var note = ABOUT[sub] || ABOUT[cat];
if (note) {
    var i = document.getElementById('info');
    i.hidden = false;
    i.innerHTML = '<h2>About ' + APP.esc(title) + '</h2><p>' + note + '</p>';
}
render();
</script>
</body>

</html>