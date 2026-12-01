<?php
$pageTitle = 'Customize Your Bathtub | Apple Bath Tub';
$pageDescription = 'Tell us the size, series and features you want and request a quotation.';
include __DIR__ . '/includes/header.php';
?>
<div class="banner">
    <div class="wrap">
        <h1>Customize Your Bathtub</h1>
        <div class="crumbs"><a href="index.php">Home</a> / Customize</div>
    </div>
</div>
<section class="block">
    <div class="wrap two">
        <div>
            <form id="form" class="box">
                <div class="row2">
                    <div class="field"><label for="n">Your Name *</label><input id="n" name="Name" required></div>
                    <div class="field"><label for="ph">Phone Number *</label><input id="ph" name="Phone" type="tel"
                            required></div>
                    <div class="field"><label for="em">Email</label><input id="em" name="Email" type="email"></div>
                    <div class="field"><label for="ct">City *</label><input id="ct" name="City" required></div>
                </div>
                <div class="row2">
                    <div class="field"><label for="s1">Series</label><select id="s1" name="Series">
                            <option>J Series</option>
                            <option>JX Series</option>
                            <option>Classic Series</option>
                            <option>Cascade Series</option>
                            <option>Star Series</option>
                            <option>Not sure</option>
                        </select></div>
                    <div class="field"><label for="s2">Shape</label><select id="s2" name="Shape">
                            <option>Rectangle</option>
                            <option>Square</option>
                            <option>Corner</option>
                            <option>Round</option>
                            <option>Oval / Freestanding</option>
                            <option>Sunken</option>
                        </select></div>
                    <div class="field"><label for="s3">Length x Width (mm or ft)</label><input id="s3" name="Size">
                    </div>
                    <div class="field"><label for="s4">Package level</label><select id="s4" name="Package">
                            <option>1 Basic</option>
                            <option>2 Silver</option>
                            <option>3 Gold</option>
                            <option>4 Platinum</option>
                            <option>5 Diamond</option>
                            <option>Not sure</option>
                        </select></div>
                </div>
                <fieldset class="field" style="border:0">
                    <legend><b>Features you want</b></legend><label
                        style="display:inline-block;margin-right:18px;font-weight:400"><input type="checkbox"
                            name="Feature" value="Whirlpool" style="width:auto"> Whirlpool</label><label
                        style="display:inline-block;margin-right:18px;font-weight:400"><input type="checkbox"
                            name="Feature" value="Airpool" style="width:auto"> Airpool</label><label
                        style="display:inline-block;margin-right:18px;font-weight:400"><input type="checkbox"
                            name="Feature" value="Chromotherapy lights" style="width:auto"> Chromotherapy
                        lights</label><label style="display:inline-block;margin-right:18px;font-weight:400"><input
                            type="checkbox" name="Feature" value="Waterfall" style="width:auto"> Waterfall</label><label
                        style="display:inline-block;margin-right:18px;font-weight:400"><input type="checkbox"
                            name="Feature" value="Spinal massage" style="width:auto"> Spinal massage</label><label
                        style="display:inline-block;margin-right:18px;font-weight:400"><input type="checkbox"
                            name="Feature" value="Foot massage" style="width:auto"> Foot massage</label><label
                        style="display:inline-block;margin-right:18px;font-weight:400"><input type="checkbox"
                            name="Feature" value="Heater" style="width:auto"> Heater</label><label
                        style="display:inline-block;margin-right:18px;font-weight:400"><input type="checkbox"
                            name="Feature" value="Ozoniser" style="width:auto"> Ozoniser</label><label
                        style="display:inline-block;margin-right:18px;font-weight:400"><input type="checkbox"
                            name="Feature" value="FM radio / music" style="width:auto"> FM radio / music</label>
                </fieldset>
                <div class="field"><label for="ms">Message</label><textarea id="ms" name="Message" rows="4"></textarea>
                </div>
                <button class="btn" type="submit">Request Quotation</button>
                <p class="form-note" role="status"></p>
            </form>
        </div>
        <div><img src="images/banners/custom.webp" alt="Custom sunken bathtub" style="border-radius:10px">
            <h2 style="margin:20px 0 8px">Design Your Own Hydromassage</h2>
            <p>Select the series, shape, size and massage features. Our team will check what is possible for your space
                and share a quotation.</p>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script>
APP.bindForm(document.getElementById('form'), 'Custom bathtub request');
</script>
</body>

</html>