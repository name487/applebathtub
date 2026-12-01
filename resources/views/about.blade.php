<?php
$pageTitle = $page->meta_title;
$pageDescription = $page->meta_description;
?>
@include('includes.header')
<div class="banner">
    <div class="wrap">
        <h1>{{ $page->title }}</h1>
        <div class="crumbs"><a href="index.php">Home</a> / {{ $page->title }}</div>
    </div>
</div>
<section class="block">
    <div class="wrap split">
        <div>
            {!! $page->body !!}
        </div>
        <img src="images/banners/hydro.webp" alt="Bathing naturally">
    </div>
</section>
<section class="block soft">
    <div class="wrap">
        <div class="title">
            <h2>Why Apple</h2>
        </div>
        <div class="features">
            <div>
                <h3>Quality</h3>
                <p>Our quality policy covers the final product and every element in design, production, distribution and
                    after-sales.</p>
            </div>
            <div>
                <h3>Innovation</h3>
                <p>Our R&D team constantly improves the range with innovations aimed at better design and functionality.
                </p>
            </div>
            <div>
                <h3>Design</h3>
                <p>The blend of art and engineering, with user experience as the goal and top-quality materials.</p>
            </div>
            <div>
                <h3>Empathy</h3>
                <p>Putting ourselves in the place of the people who use our products drives constant improvement.</p>
            </div>
            <div>
                <h3>Exclusivity</h3>
                <p>Flexible design and production let us tailor products to each customer.</p>
            </div>
            <div>
                <h3>Raw Material</h3>
                <p>Acrylic sheet, resin and fibre, stainless steel frame, braided pipe, brass faucets, pumps and
                    blowers.</p>
            </div>
            <div>
                <h3>LX Pump</h3>
                <p>A low noise (56 dB), high speed (2800 r/m) pump known for long, stable life.</p>
            </div>
            <div>
                <h3>Warranty</h3>
                <p>15 years for frame, 5 years for acrylic body and 2 years for components. Consumables are chargeable.
                </p>
            </div>
        </div>
    </div>
</section>
<section class="block">
    <div class="wrap split"><img src="images/banners/pool.webp" alt="Relaxing in water" loading="lazy">
        <div>
            <h2>Our Work Flow</h2>
            <p>Outdoor spas, bathtubs and swim spas pass through these stages:</p>
            <ul class="checks">
                <li>Moulding</li>
                <li>Reinforcing</li>
                <li>Cropping</li>
                <li>Drilling</li>
                <li>Assembling</li>
                <li>Water testing</li>
                <li>Water draining</li>
                <li>Packing</li>
            </ul>
        </div>
    </div>
</section>
@include('includes.footer')
</body>

</html>