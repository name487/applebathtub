<?php
$pageTitle = 'Contact Us | Apple Bath Tub';
$pageDescription = 'Contact Apple Thermo Sanitation Pvt Ltd, Andheri West, Mumbai.';
include __DIR__ . '/includes/header.php';
?>
<div class="banner">
    <div class="wrap">
        <h1>Contact Us</h1>
        <div class="crumbs"><a href="index.php">Home</a> / Contact Us</div>
    </div>
</div>
<section class="block">
    <div class="wrap two">
        <div>
            <h2 style="margin-bottom:14px">Contact Us for Any Questions</h2>
            <form id="form" class="box">
                <div class="row2">
                    <div class="field"><label for="n">Your Name *</label><input id="n" name="Name" required></div>
                    <div class="field"><label for="ph">Phone Number *</label><input id="ph" name="Phone" type="tel"
                            required></div>
                    <div class="field"><label for="em">Email</label><input id="em" name="Email" type="email"></div>
                    <div class="field"><label for="ct">City *</label><input id="ct" name="City" required></div>
                </div>
                <div class="field"><label for="co">Company</label><input id="co" name="Company"></div>
                <div class="field"><label for="ms">Message</label><textarea id="ms" name="Message" rows="4"></textarea>
                </div>
                <button class="btn" type="submit">Send Message</button>
                <p class="form-note" role="status"></p>
            </form>
        </div>
        <div class="box prose" id="details"></div>
    </div>
</section>
<iframe class="map" loading="lazy" title="Location map"
    src="https://www.google.com/maps?q=C.D.+Barfiwala+Road,+Juhu+Lane,+Andheri+West,+Mumbai+400058&output=embed"></iframe>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script>
APP.bindForm(document.getElementById('form'), 'Website enquiry');
document.getElementById('details').innerHTML = '<h2 style="margin-top:0">' + SITE.company +
    '</h2><p><b>Sales Office</b><br>' + SITE.salesOffice + '</p><p><b>Registered Office</b><br>' + SITE.regdOffice +
    '</p>' +
    (SITE.phone ? '<p><b>Phone</b><br><a href="tel:' + SITE.phone.replace(/\s/g, '') + '">' + SITE.phone + '</a></p>' :
        '') +
    '<p><b>Email</b><br><a href="mailto:' + SITE.email + '">' + SITE.email + '</a></p>';
</script>
</body>

</html>