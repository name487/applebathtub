<?php
$pageTitle = 'Checkout | Apple Bath Tub';
$pageDescription = 'Enter your details to place an order request.';
$pageStyles = ['shop'];
$pageScripts = ['shop'];
include __DIR__ . '/includes/header.php';
?>
<div class="banner shop-banner">
    <div class="wrap">
        <nav class="steps" aria-label="Order progress"><a href="cart.php" class="done"><i>1</i>Shopping
                Cart</a><em>→</em><span class="on"><i>2</i>Checkout</span><em>→</em><span class=""><i>3</i>Order
                Complete</span></nav>
        <div class="crumbs"><a href="index.php">Home</a> / Checkout</div>
    </div>
</div>
<section class="block">
    <div class="wrap" id="area">
        <form id="form" class="checkout">
            <div>
                <h2>Billing &amp; Delivery Details</h2>
                <div class="row2">
                    <div class="field"><label for="f-name">Full name <b>*</b></label><input id="f-name" name="name"
                            type="text" required autocomplete="name" maxlength="80"></div>
                    <div class="field"><label for="f-company">Company name <span>(optional)</span></label><input
                            id="f-company" name="company" type="text" autocomplete="organization" maxlength="100"></div>
                    <div class="field"><label for="f-phone">Phone <b>*</b></label><input id="f-phone" name="phone"
                            type="tel" required autocomplete="tel" pattern="\+?[0-9 \-]{10,16}"
                            title="Enter a valid phone number"></div>
                    <div class="field"><label for="f-email">Email address <b>*</b></label><input id="f-email"
                            name="email" type="email" required autocomplete="email" maxlength="100"></div>
                    <div class="field full"><label for="f-address">Street address <b>*</b></label><input id="f-address"
                            name="address" type="text" required autocomplete="street-address" maxlength="200"></div>
                    <div class="field"><label for="f-city">Town / City <b>*</b></label><input id="f-city" name="city"
                            type="text" required autocomplete="address-level2" maxlength="60"></div>
                    <div class="field"><label for="f-state">State <b>*</b></label><select id="f-state" name="state"
                            required autocomplete="address-level1">
                            <option value="">Select a state</option>
                            <option>Andhra Pradesh</option>
                            <option>Arunachal Pradesh</option>
                            <option>Assam</option>
                            <option>Bihar</option>
                            <option>Chhattisgarh</option>
                            <option>Goa</option>
                            <option>Gujarat</option>
                            <option>Haryana</option>
                            <option>Himachal Pradesh</option>
                            <option>Jharkhand</option>
                            <option>Karnataka</option>
                            <option>Kerala</option>
                            <option>Madhya Pradesh</option>
                            <option>Maharashtra</option>
                            <option>Manipur</option>
                            <option>Meghalaya</option>
                            <option>Mizoram</option>
                            <option>Nagaland</option>
                            <option>Odisha</option>
                            <option>Punjab</option>
                            <option>Rajasthan</option>
                            <option>Sikkim</option>
                            <option>Tamil Nadu</option>
                            <option>Telangana</option>
                            <option>Tripura</option>
                            <option>Uttar Pradesh</option>
                            <option>Uttarakhand</option>
                            <option>West Bengal</option>
                            <option>Andaman and Nicobar Islands</option>
                            <option>Chandigarh</option>
                            <option>Dadra and Nagar Haveli and Daman and Diu</option>
                            <option>Delhi</option>
                            <option>Jammu and Kashmir</option>
                            <option>Ladakh</option>
                            <option>Lakshadweep</option>
                            <option>Puducherry</option>
                            <option>Outside India</option>
                        </select></div>
                    <div class="field"><label for="f-pin">PIN / Postal code <b>*</b></label><input id="f-pin" name="pin"
                            type="text" required autocomplete="postal-code" inputmode="numeric"
                            pattern="[A-Za-z0-9 \-]{4,10}" title="Enter a valid PIN or postal code"></div>
                    <div class="field"><label for="f-gstin">GSTIN <span>(optional)</span></label><input id="f-gstin"
                            name="gstin" type="text" maxlength="15" pattern="[0-9A-Za-z]{15}"
                            title="GSTIN has 15 letters and digits"></div>
                    <div class="field full"><label class="check"><input type="checkbox" name="install" value="Yes"> I
                            need installation assistance</label></div>
                    <div class="field full"><label for="f-notes">Order notes <span>(optional)</span></label><textarea
                            id="f-notes" name="notes" rows="4" maxlength="600"
                            placeholder="Colour preference, site details, preferred delivery time"></textarea></div>
                </div>
            </div>
            <aside class="totals">
                <h2>Your Order</h2>
                <div id="summary"></div>
                <div class="pay"><b>Payment</b>
                    <p>No payment is taken online. Our team will send a written quotation with prices, taxes, delivery
                        charges and payment terms.</p>
                </div><label class="check"><input type="checkbox" required> <span>I have read and agree to the <a
                            href="terms-and-conditions.php" target="_blank">terms and conditions</a> and <a
                            href="privacy-policy.php" target="_blank">privacy policy</a> <b>*</b></span></label><button
                    class="gold wide" type="submit">Place Order Request</button>
            </aside>
        </form>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script>
var form = document.getElementById('form'),
    esc = APP.esc,
    KEY = 'checkoutDetails';

function render() {
    var c = SHOP.items();
    if (!c.length) {
        document.getElementById('area').innerHTML = SHOP.empty('Your cart is empty, so there is nothing to check out.');
        return false;
    }
    document.getElementById('summary').innerHTML = '<ul class="summary-list">' + c.map(function(i) {
            var p = APP.byId(i.id);
            return '<li><img src="' + p.images[0] + '" alt=""><div>' + esc(p.name) + ' <b>× ' + i.qty +
                '</b><small>' + esc(i.options || APP.subName(p.sub)) + '</small></div><strong class="line-price">' +
                APP.money(APP.price(p, i.sel) * i.qty) + '</strong></li>';
        }).join('') + '</ul><dl><dt>Total quantity</dt><dd>' + SHOP.quantity(c) +
        '</dd><dt class="grand">Total</dt><dd class="grand">' + APP.money(APP.total(c)) +
        '</dd></dl><p><a href="cart.php">Edit cart</a></p>';
    return true;
}
if (render()) {
    var saved = SHOP.load(KEY) || {};
    Object.keys(saved).forEach(function(k) {
        var n = form.elements[k];
        if (n) {
            if (n.type === 'checkbox') n.checked = true;
            else n.value = saved[k];
        }
    });
    form.onsubmit = function(e) {
        e.preventDefault();
        var details = {};
        new FormData(form).forEach(function(v, k) {
            if (String(v).trim()) details[k] = String(v).trim();
        });
        if (!details.name || !details.address || !details.city) {
            alert('Please fill in your name, address and city.');
            return;
        }
        var items = SHOP.items();
        if (!items.length) {
            render();
            return;
        }
        var order = {
            ref: SHOP.reference(),
            date: new Date().toISOString(),
            details: details,
            sent: false,
            items: items.map(function(i) {
                var p = APP.byId(i.id);
                return {
                    id: i.id,
                    name: p.name,
                    options: i.options,
                    qty: i.qty,
                    price: APP.price(p, i.sel),
                    image: p.images[0]
                };
            })
        };
        if (!SHOP.save('lastOrder', order)) {
            alert('Your browser is blocking storage. Please email your order to ' + SITE.email + '.');
            return;
        }
        SHOP.save(KEY, details);
        APP.write('enquiry', []);
        location.href = 'thank-you.php';
    };
    window.addEventListener('storage', render);
    window.addEventListener('pageshow', function(e) {
        if (e.persisted) render();
    });
}
</script>
</body>

</html>