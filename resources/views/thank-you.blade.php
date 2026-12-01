<?php
$pageTitle = 'Order Complete | Apple Bath Tub';
$pageDescription = 'Your order request.';
$pageStyles = ['shop'];
$pageScripts = ['shop'];
include __DIR__ . '/includes/header.php';
?>
<div class="banner shop-banner">
    <div class="wrap">
        <nav class="steps" aria-label="Order progress"><span class="done"><i>1</i>Shopping Cart</span><em>→</em><span
                class="done"><i>2</i>Checkout</span><em>→</em><span class="on"><i>3</i>Order Complete</span></nav>
        <div class="crumbs"><a href="index.php">Home</a> / Order Complete</div>
    </div>
</div>
<section class="block">
    <div class="wrap thanks" id="thanks"></div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script>
var box = document.getElementById('thanks'),
    esc = APP.esc,
    order = SHOP.load('lastOrder');
var LABELS = {
    name: 'Name',
    company: 'Company',
    phone: 'Phone',
    email: 'Email',
    address: 'Address',
    city: 'City',
    state: 'State',
    pin: 'PIN code',
    gstin: 'GSTIN',
    install: 'Installation assistance',
    notes: 'Order notes'
};

function text() {
    return 'Order request ' + order.ref + '\n\n' + order.items.map(function(i, k) {
            return (k + 1) + '. ' + i.name + (i.options ? ' (' + i.options + ')' : '') + ' x ' + i.qty + (i.price ?
                ' = ' + APP.money(i.price * i.qty) : '');
        }).join('\n') +
        '\nTotal: ' + APP.money(APP.total(order.items)) +
        '\n\n' + Object.keys(LABELS).filter(function(k) {
            return order.details[k];
        }).map(function(k) {
            return LABELS[k] + ': ' + order.details[k];
        }).join('\n');
}

function render() {
    if (!order || !order.items || !order.details) {
        box.innerHTML = SHOP.empty('There is no recent order to show.');
        return;
    }
    var first = order.details.name.split(' ')[0];
    box.innerHTML = '<div class="done-box' + (order.sent ? ' sent' : '') + '"><div class="tick">' + (order.sent ? '✓' :
            '!') + '</div>' +
        '<h1>' + (order.sent ? 'Thank you, ' + esc(first) + '!' : 'One last step, ' + esc(first)) + '</h1>' +
        '<p>' + (order.sent ? 'Press send in your ' + (order.sent === 'whatsapp' ? 'WhatsApp' : 'email app') +
            ' if you have not already. Once we receive your request, our team will contact you with a quotation.' :
            'Your order request is ready but <b>has not been sent yet</b>. Send it to us using a button below.') +
        '</p>' +
        '<div class="send">' + (SITE.whatsapp ?
            '<button type="button" class="gold" data-send="whatsapp">Send on WhatsApp</button>' : '') +
        '<button type="button" class="gold" data-send="email">Send by Email</button><button type="button" class="btn ghost" id="copy">Copy Order Details</button><button type="button" class="btn ghost" id="print">Print</button></div>' +
        '<p class="hint">If nothing opens, copy the details and email them to <a href="mailto:' + SITE.email + '">' +
        SITE.email + '</a>.</p></div>' +
        '<ul class="order-facts"><li>Reference<b>' + esc(order.ref) + '</b></li><li>Date<b>' + new Date(order.date)
        .toLocaleDateString('en-IN', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }) + '</b></li><li>Email<b>' + esc(order.details.email) + '</b></li><li>Total<b>' + APP.money(APP.total(order
            .items)) + '</b></li></ul>' +
        '<div class="two"><div><h2>Order Details</h2><ul class="summary-list">' + order.items.map(function(i) {
            return '<li><img src="' + esc(i.image) + '" alt=""><div><a href="product.php?id=' + encodeURIComponent(i
                    .id) + '">' + esc(i.name) + '</a> <b>× ' + (+i.qty) + '</b><small>' + esc(i.options) +
                '</small></div><strong class="line-price">' + APP.money((i.price != null ? i.price : APP.price(APP
                    .byId(i.id) || {})) * i.qty) + '</strong></li>';
        }).join('') + '</ul></div><div><h2>Customer Details</h2><table>' + Object.keys(LABELS).filter(function(k) {
            return order.details[k];
        }).map(function(k) {
            return '<tr><th>' + LABELS[k] + '</th><td>' + esc(order.details[k]) + '</td></tr>';
        }).join('') + '</table></div></div>' +
        '<div class="center"><a class="btn" href="products.php">Continue Shopping</a></div>';
}
box.onclick = function(e) {
    var t = e.target.closest('button');
    if (!t) return;
    if (t.id === 'print') window.print();
    if (t.id === 'copy') {
        var done = function() {
                t.textContent = 'Copied';
            },
            manual = function() {
                prompt('Copy your order details:', text());
            };
        if (navigator.clipboard) navigator.clipboard.writeText(text()).then(done, manual);
        else manual();
    }
    if (t.dataset.send) {
        var way = t.dataset.send,
            subject = 'Order request ' + order.ref;
        if (way === 'whatsapp') window.open('https://wa.me/' + SITE.whatsapp + '?text=' + encodeURIComponent(
        text()), '_blank', 'noopener');
        else location.href = 'mailto:' + SITE.email + '?subject=' + encodeURIComponent(subject) + '&body=' +
            encodeURIComponent(text());
        order.sent = way;
        SHOP.save('lastOrder', order);
        render();
    }
};
render();
</script>
</body>

</html>