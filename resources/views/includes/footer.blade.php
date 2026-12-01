<?php
require resource_path('views/includes/config.blade.php');
/* Common footer for every page, followed by the shared scripts.
   Each page closes </body></html> after its own script. */
$social = [];
foreach (array_filter($site['social']) as $name => $link) {
    $social[] = '<a href="' . e($link) . '" target="_blank" rel="noopener">' . e($name) . '</a>';
}
$jsCategories = [];
foreach ($categories as $id => $c) {
    $subs = [];
    foreach ($c['subs'] as $subId => $subName) $subs[] = [$subId, $subName];
    $jsCategories[] = ['id' => $id, 'name' => $c['name'], 'image' => $c['image'], 'subs' => $subs];
}
$jsonFlags = JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
?>
</main>
<footer id="site-footer">
  <div class="wrap cols">
    <div>
      <h4><?= e($site['brand']) ?></h4>
      <p>Acrylic bathtubs, whirlpool systems, spas, steam rooms and sauna solutions by <?= e($site['company']) ?>.</p>
      <p><?= implode(' · ', $social) ?></p>
    </div>
    <div>
      <h4>Products</h4>
      <ul>
<?php foreach ($categories as $id => $c): ?>
        <li><a href="products.php?cat=<?= $id ?>"><?= e($c['name']) ?></a></li>
<?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h4>Useful Links</h4>
      <ul>
        <li><a href="about.php">About Company</a></li>
        <li><a href="customize.php">Customize Your Bathtub</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        <li><a href="warranty.php">Warranty</a></li>
        <li><a href="product-care.php">Product Care</a></li>
        <li><a href="privacy-policy.php">Privacy Policy</a></li>
        <li><a href="terms-and-conditions.php">Terms &amp; Conditions</a></li>
      </ul>
    </div>
    <div>
      <h4>Contact Info</h4>
      <p><b>Sales Office</b><br><?= e($site['salesOffice']) ?></p>
      <p><b>Registered Office</b><br><?= e($site['regdOffice']) ?></p>
      <p><?= phone_link($site['phone']) ?><br><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></p>
    </div>
  </div>
  <div class="copy">© <?= date('Y') ?> <?= e($site['company']) ?>. All rights reserved.</div>
</footer>
<div>
  <div id="toast" role="status"></div>
  <div class="modal" id="modal"><div class="modal-box"><button class="icon-btn modal-x" data-close aria-label="Close"><?= icon('close') ?></button><div id="modalBody"></div></div></div>
<?php if ($site['whatsapp']): ?>
  <a class="float" href="https://wa.me/<?= e($site['whatsapp']) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= icon('chat') ?></a>
<?php else: ?>
  <a class="float" href="contact.php" aria-label="Enquiry"><?= icon('chat') ?></a>
<?php endif; ?>
</div>
<script>
window.SITE = <?= json_encode($site, $jsonFlags) ?>;
window.CATEGORIES = <?= json_encode($jsCategories, $jsonFlags) ?>;
window.PRODUCTS = <?= json_encode($catalog['products'], $jsonFlags) ?>;
window.PRICES = <?= json_encode($catalog['prices'], $jsonFlags) ?>;
window.PRICE_RULES = <?= json_encode(config('shop.price_rules'), $jsonFlags) ?>;
window.COLORS = <?= json_encode(config('shop.colors'), $jsonFlags) ?>;
window.ROUTES = <?= json_encode(['enquiries' => route('enquiries.store'), 'checkout' => route('checkout')], $jsonFlags) ?>;
</script>
<?php foreach (array_merge(['config', 'app'], $pageScripts ?? []) as $script): ?>
<script src="<?= asset('js/'.$script.'.js') ?>"></script>
<?php endforeach; ?>
