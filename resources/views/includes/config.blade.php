<?php
/* Company details and product categories used across the whole website. Company details are in config/shop.php; categories are edited in the admin panel.
   The same values are passed to the JavaScript by includes/footer.php. */

$site = config('shop.site');

/* Visible categories (slug => name, image, menu_group, subs), managed in Admin > Categories */
$categories = \App\Models\Category::catalogue();

/* Escape text for HTML. Laravel already provides e(), so only define it outside Laravel. */
if (! function_exists('e')) {
    function e($text) {
        return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
    }
}

if (! function_exists('icon')) {
function icon($name) {
    static $icons = [
        'search' => '<path d="M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14Zm9 16-4-4"/>',
        'heart' => '<path d="M12 20s-8-4.6-8-10.5A4.5 4.5 0 0 1 12 6.6a4.5 4.5 0 0 1 8 2.9C20 15.4 12 20 12 20Z"/>',
        'bag' => '<path d="M5 8h14l-1 12H6L5 8Zm4 0V6a3 3 0 0 1 6 0v2"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
        'mail' => '<path d="M4 6h16v12H4V6Zm0 1 8 6 8-6"/>',
        'phone' => '<path d="M6 4h4l2 5-2.5 1.5a11 11 0 0 0 4 4L15 12l5 2v4a2 2 0 0 1-2 2A14 14 0 0 1 4 6a2 2 0 0 1 2-2Z"/>',
        'chat' => '<path d="M4 20l1.500-4.500A8 8 0 1 1 8.500 18.500L4 20Z"/>',
    ];
    return '<svg viewBox="0 0 24 24" aria-hidden="true">' . $icons[$name] . '</svg>';
}
}

/* Link to call the company, or an empty string when no number is set */
if (! function_exists('phone_link')) {
function phone_link($phone) {
    return $phone ? '<a href="tel:' . e(preg_replace('/\s/', '', $phone)) . '">' . icon('phone') . e($phone) . '</a>' : '';
}
}
