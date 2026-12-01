<?php
$pageTitle = 'Shopping Cart | Apple Bath Tub';
$pageDescription = 'Products in your cart.';
$pageStyles = ['shop'];
$pageScripts = ['shop'];
include __DIR__ . '/includes/header.php';
?>
<div class="banner shop-banner">
    <div class="wrap">
        <nav class="steps" aria-label="Order progress"><span class="on"><i>1</i>Shopping Cart</span><em>→</em><span
                class=""><i>2</i>Checkout</span><em>→</em><span class=""><i>3</i>Order Complete</span></nav>
        <div class="crumbs"><a href="index.php">Home</a> / Shopping Cart</div>
    </div>
</div>
<section class="block">
    <div class="wrap" id="cart"></div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script>
var box = document.getElementById('cart'),
    esc = APP.esc;

function render() {
    var c = SHOP.items();
    if (!c.length) {
        box.innerHTML = SHOP.empty('Your cart is currently empty.');
        return;
    }
    box.innerHTML =
        '<div class="checkout"><div><table class="shop-table"><thead><tr><th></th><th></th><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr></thead><tbody>' +
        c.map(function(i, k) {
            var p = APP.byId(i.id);
            return '<tr><td class="t-remove"><button type="button" data-remove="' + k + '" aria-label="Remove ' +
                esc(p.name) + '">' + APP.icon('close') + '</button></td>' +
                '<td class="t-img"><a href="' + APP.url(p) + '"><img src="' + p.images[0] + '" alt=""></a></td>' +
                '<td class="t-name"><a href="' + APP.url(p) + '">' + esc(p.name) + '</a><small>' + esc(i.options ||
                    APP.subName(p.sub)) + '</small></td>' +
                '<td data-label="Price">' + APP.money(APP.price(p, i.sel)) +
                '</td><td data-label="Quantity"><div class="stepper"><button type="button" data-step="-1" data-k="' +
                k + '" aria-label="Decrease">-</button><input type="number" min="1" max="999" value="' + i.qty +
                '" data-k="' + k + '" aria-label="Quantity"><button type="button" data-step="1" data-k="' + k +
                '" aria-label="Increase">+</button></div></td>' +
                '<td data-label="Subtotal" class="amount">' + APP.money(APP.price(p, i.sel) * i.qty) + '</td></tr>';
        }).join('') +
        '</tbody></table><div class="under"><a class="btn ghost" href="products.php">‹ Continue Shopping</a><button type="button" class="link" id="clear">Clear cart</button></div></div>' +
        '<aside class="totals"><h2>Cart Totals</h2><dl><dt>Products</dt><dd>' + c.length +
        '</dd><dt>Total quantity</dt><dd>' + SHOP.quantity(c) +
        '</dd><dt>Delivery &amp; installation</dt><dd>Quoted separately</dd><dt class="grand">Total</dt><dd class="grand">' +
        APP.money(APP.total(c)) + '</dd></dl>' +
        '<a class="gold wide" href="checkout.php">Proceed to Checkout</a><p class="hint">No payment is taken online. Final prices are confirmed in a written quotation.</p></aside></div>';
}

function setQty(k, v) {
    var c = SHOP.items();
    c[k].qty = SHOP.clamp(v);
    APP.write('enquiry', c);
    render();
}
box.onclick = function(e) {
    var t = e.target.closest('button');
    if (!t) return;
    if (t.dataset.remove) {
        var c = SHOP.items();
        c.splice(+t.dataset.remove, 1);
        APP.write('enquiry', c);
        render();
    }
    if (t.dataset.step) setQty(+t.dataset.k, SHOP.items()[t.dataset.k].qty + +t.dataset.step);
    if (t.id === 'clear' && confirm('Remove all products from your cart?')) {
        APP.write('enquiry', []);
        render();
    }
};
box.onchange = function(e) {
    if (e.target.dataset.k) setQty(+e.target.dataset.k, e.target.value);
};
window.addEventListener('storage', render);
window.addEventListener('pageshow', function(e) {
    if (e.persisted) render();
});
render();
</script>
</body>

</html>