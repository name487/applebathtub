<?php
$pageTitle = 'Wishlist | Apple Bath Tub';
$pageDescription = 'Products you have saved.';
$pageStyles = ['shop'];
$pageScripts = ['shop'];
include __DIR__ . '/includes/header.php';
?>
<div class="banner shop-banner">
    <div class="wrap">
        <h1>Wishlist</h1>
        <div class="crumbs"><a href="index.php">Home</a> / Wishlist</div>
    </div>
</div>
<section class="block">
    <div class="wrap" id="wish"></div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script>
var box = document.getElementById('wish'),
    esc = APP.esc;

function list() {
    return APP.read('wishlist').map(APP.byId).filter(Boolean);
}

function render() {
    var items = list();
    if (!items.length) {
        box.innerHTML = SHOP.empty('Your wishlist is empty. Tap the heart on any product to save it here.');
        return;
    }
    box.innerHTML =
        '<table class="shop-table"><thead><tr><th></th><th></th><th>Product</th><th>Size</th><th>Price</th><th></th></tr></thead><tbody>' +
        items.map(function(p) {
            return '<tr><td class="t-remove"><button type="button" data-wish="' + p.id + '" aria-label="Remove ' +
                esc(p.name) + '">' + APP.icon('close') + '</button></td>' +
                '<td class="t-img"><a href="' + APP.url(p) + '"><img src="' + p.images[0] + '" alt=""></a></td>' +
                '<td class="t-name"><a href="' + APP.url(p) + '">' + esc(p.name) + '</a><small>' + esc(APP.subName(p
                    .sub)) + '</small></td>' +
                '<td data-label="Size">' + (p.sizes.length ? esc(APP.sizeText(p.sizes[0])) + (p.sizes.length > 1 ?
                    ' + ' + (p.sizes.length - 1) + ' more' : '') : '-') + '</td>' +
                '<td data-label="Price" class="amount">' + APP.money(APP.price(p)) +
                '</td><td class="t-act"><a class="btn view" href="' + APP.url(p) + '">View Details</a>' + APP
                .contactButtons(p) + '</td></tr>';
        }).join('') +
        '</tbody></table><div class="under"><a class="btn ghost" href="products.php">‹ Continue Shopping</a><button type="button" class="link" id="clear">Clear wishlist</button></div>';
}
box.addEventListener('click', function(e) {
    if (e.target.id === 'clear' && confirm('Remove all products from your wishlist?')) {
        APP.write('wishlist', []);
        render();
    }
});
document.addEventListener('wishlist', render);
window.addEventListener('storage', render);
render();
</script>
</body>

</html>