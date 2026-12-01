@php
    $states = ['Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand', 'West Bengal', 'Andaman and Nicobar Islands', 'Chandigarh', 'Dadra and Nagar Haveli and Daman and Diu', 'Delhi', 'Jammu and Kashmir', 'Ladakh', 'Lakshadweep', 'Puducherry'];
    $value = fn (string $field, ?string $fallback = null) => old($field, $lastOrder?->{$field} ?? $fallback);
@endphp
@include('includes.header', ['pageTitle' => 'Checkout | Apple Bath Tub', 'pageDescription' => 'Enter your delivery details and pay securely.', 'pageStyles' => ['shop', 'account']])
<div class="banner shop-banner">
    <div class="wrap">
        <nav class="steps" aria-label="Order progress"><a href="cart.php" class="done"><i>1</i>Shopping
                Cart</a><em>→</em><span class="on"><i>2</i>Checkout</span><em>→</em><span><i>3</i>Payment</span></nav>
        <div class="crumbs"><a href="index.php">Home</a> / Checkout</div>
    </div>
</div>
<section class="block">
    <div class="wrap" id="area">
        @include('includes.flash')
        <form id="form" class="checkout" method="POST" action="{{ route('checkout.store') }}">
            @csrf
            <input type="hidden" name="cart" id="cart">
            <div>
                <h2>Billing &amp; Delivery Details</h2>
                <div class="row2">
                    <div class="field"><label for="f-name">Full name <b>*</b></label><input id="f-name" name="name"
                            type="text" required autocomplete="name" maxlength="80" value="{{ $value('name', $user->name) }}"></div>
                    <div class="field"><label for="f-company">Company name <span>(optional)</span></label><input
                            id="f-company" name="company" type="text" autocomplete="organization" maxlength="100" value="{{ $value('company') }}"></div>
                    <div class="field"><label for="f-phone">Phone <b>*</b></label><input id="f-phone" name="phone"
                            type="tel" required autocomplete="tel" pattern="\+?[0-9 \-]{10,16}"
                            title="Enter a valid phone number" value="{{ $value('phone', $user->phone) }}"></div>
                    <div class="field"><label for="f-email">Email address <b>*</b></label><input id="f-email"
                            name="email" type="email" required autocomplete="email" maxlength="100" value="{{ $value('email', $user->email) }}"></div>
                    <div class="field full"><label for="f-address">Street address <b>*</b></label><input id="f-address"
                            name="address" type="text" required autocomplete="street-address" maxlength="200" value="{{ $value('address') }}"></div>
                    <div class="field"><label for="f-city">Town / City <b>*</b></label><input id="f-city" name="city"
                            type="text" required autocomplete="address-level2" maxlength="60" value="{{ $value('city') }}"></div>
                    <div class="field"><label for="f-state">State <b>*</b></label><select id="f-state" name="state"
                            required autocomplete="address-level1">
                            <option value="">Select a state</option>
                            @foreach ($states as $state)
                                <option @selected($value('state') === $state)>{{ $state }}</option>
                            @endforeach
                        </select></div>
                    <div class="field"><label for="f-pin">PIN code <b>*</b></label><input id="f-pin" name="pincode"
                            type="text" required autocomplete="postal-code" inputmode="numeric"
                            pattern="[0-9]{6}" maxlength="6" title="Enter your 6-digit PIN code" value="{{ $value('pincode') }}"></div>
                    <div class="field"><label for="f-gstin">GSTIN <span>(optional)</span></label><input id="f-gstin"
                            name="gstin" type="text" maxlength="15" pattern="[0-9A-Za-z]{15}"
                            title="GSTIN has 15 letters and digits" value="{{ $value('gstin') }}"></div>
                    <div class="field full"><label class="check"><input type="checkbox" name="needs_installation" value="1" @checked(old('needs_installation'))> I
                            need installation assistance</label></div>
                    <div class="field full"><label for="f-notes">Order notes <span>(optional)</span></label><textarea
                            id="f-notes" name="notes" rows="4" maxlength="600"
                            placeholder="Colour preference, site details, preferred delivery time">{{ old('notes') }}</textarea></div>
                </div>
            </div>
            <aside class="totals">
                <h2>Your Order</h2>
                <div id="summary"></div>
                <div class="pay"><b>Payment</b>
                    <p>Pay securely online with UPI, cards, net banking or wallets through Razorpay. Delivery is
                        arranged by our courier partners and you can track it from your account.</p>
                </div><label class="check"><input type="checkbox" name="terms" value="1" required> <span>I have read and agree to the <a
                            href="terms-and-conditions.php" target="_blank">terms and conditions</a> and <a
                            href="privacy-policy.php" target="_blank">privacy policy</a> <b>*</b></span></label><button
                    class="gold wide" type="submit">Continue to Payment</button>
            </aside>
        </form>
    </div>
</section>
@include('includes.footer', ['pageScripts' => ['shop']])
<script>
var form = document.getElementById('form'),
    esc = APP.esc;

function render() {
    var c = SHOP.items();
    if (!c.length) {
        document.getElementById('area').innerHTML = SHOP.empty('Your cart is empty, so there is nothing to check out.');
        return false;
    }
    var priced = c.every(function(i) { return APP.price(APP.byId(i.id), i.sel) > 0; });
    document.getElementById('summary').innerHTML = '<ul class="summary-list">' + c.map(function(i) {
            var p = APP.byId(i.id);
            return '<li><img src="' + p.images[0] + '" alt=""><div>' + esc(p.name) + ' <b>× ' + i.qty +
                '</b><small>' + esc(i.options || APP.subName(p.sub)) + '</small></div><strong class="line-price">' +
                APP.money(APP.price(p, i.sel) * i.qty) + '</strong></li>';
        }).join('') + '</ul><dl><dt>Total quantity</dt><dd>' + SHOP.quantity(c) +
        '</dd><dt class="grand">Total</dt><dd class="grand">' + APP.money(APP.total(c)) +
        '</dd></dl>' + (priced ? '' : '<p class="alert bad">Some items are priced on request. Remove them to pay online, or <a href="contact.php">contact us</a> for a quotation.</p>') +
        '<p><a href="cart.php">Edit cart</a></p>';
    return true;
}
if (render()) {
    form.onsubmit = function(e) {
        var items = SHOP.items();
        if (!items.length) {
            e.preventDefault();
            render();
            return;
        }
        document.getElementById('cart').value = JSON.stringify(items.map(function(i) {
            return { id: i.id, qty: i.qty, options: i.options || '', sel: i.sel || null };
        }));
        form.querySelector('[type=submit]').disabled = true;
    };
    window.addEventListener('storage', render);
    window.addEventListener('pageshow', function(e) {
        if (e.persisted) {
            form.querySelector('[type=submit]').disabled = false;
            render();
        }
    });
}
</script>
</body>

</html>
