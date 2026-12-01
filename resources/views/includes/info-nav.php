<?php
/* Sidebar shared by the information pages */
$infoPages = [
    'warranty.php' => 'Warranty',
    'product-care.php' => 'Product Care',
    'privacy-policy.php' => 'Privacy Policy',
    'terms-and-conditions.php' => 'Terms & Conditions',
];
$current = function_exists('request') ? request()->path() . '.php' : basename($_SERVER['SCRIPT_NAME']);
?>
<aside class="side"><h4>Information</h4><?php foreach ($infoPages as $file => $label): ?><a href="<?= $file ?>"<?= $file === $current ? ' class="on" aria-current="page"' : '' ?>><?= htmlspecialchars($label) ?></a><?php endforeach; ?></aside>
