<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Company details
    |--------------------------------------------------------------------------
    |
    | Used by the header, footer, admin panel and storefront JavaScript.
    | Product categories are managed in the admin panel (Categories).
    | Add phone and whatsapp to show call and WhatsApp buttons, e.g.
    | 'phone' => '+91 98XXXXXXXX', 'whatsapp' => '9198XXXXXXXX'.
    |
    */

    'site' => [
        'brand' => 'Apple Bath Tub',
        'company' => 'Apple Thermo Sanitation Pvt Ltd',
        'email' => env('SHOP_PUBLIC_EMAIL', 'info@applebath.com'),
        'phone' => env('SHOP_PHONE', ''),
        'whatsapp' => env('SHOP_WHATSAPP', ''),
        'salesOffice' => 'Jamuna Vihar, Ground Floor, C.D. Barfiwala Road, Juhu Lane, Andheri (W), Mumbai - 400 058',
        'regdOffice' => 'Shop No. 6-7, Green Court, C.D. Barfiwala Road, Juhu Lane, Andheri (W), Mumbai - 400 058',
        'social' => ['facebook' => '', 'instagram' => '', 'youtube' => ''],
    ],

    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    |
    | Order alerts are sent to admin_email. Order numbers start with the prefix.
    |
    */

    'admin_email' => env('SHOP_ADMIN_EMAIL', 'info@applebath.com'),

    'order_prefix' => env('SHOP_ORDER_PREFIX', 'ABT'),

    'shipping_fee' => (int) env('SHOP_SHIPPING_FEE', 0),

    'unpaid_order_expiry_hours' => (int) env('SHOP_UNPAID_ORDER_EXPIRY_HOURS', 24),

    /*
    |--------------------------------------------------------------------------
    | Home page text
    |--------------------------------------------------------------------------
    |
    | Defaults for the home page sections. Edit them in Admin > Settings;
    | saved values override these. Paragraphs are separated by a blank line.
    |
    */

    'home' => [
        'trust' => [
            ['value' => '3 Decades', 'label' => 'of bathing solutions'],
            ['value' => '15 Years', 'label' => 'frame warranty'],
            ['value' => '5 Years', 'label' => 'acrylic body warranty'],
            ['value' => '2 Years', 'label' => 'component warranty'],
        ],
        'about_title' => 'Apple: Acrylic Bathtub Manufacturer in India',
        'about_text' => "Apple Thermo was established three decades ago, specialising in manufacturing and designing bathroom products to suit Indian conditions and habits, committed to bringing beautiful bathing experiences which relax both your mind and body.\n\nBased in Mumbai, Apple has carved a niche as one of India's promising and dynamic companies for bathroom luxury products: acrylic bathtubs, steam multi-function rooms, shower panels, steam and sauna bath systems, whirlpool bath systems, customised swimming pools and health clubs.",
        'categories_title' => 'Shop by Category',
        'featured_title' => 'Featured Products',
        'featured_text' => 'A selection from our catalogue. Open any product to see its photos, sizes and options.',
        'cta_title' => 'Customize Your Own Bathtub',
        'cta_text' => 'Choose the size, series and massage features that suit your space.',
        'features_title' => 'Hydrotherapy Features',
        'features' => [
            ['title' => 'Whirlpool Massage', 'text' => 'Pressurised water and air delivered through positioned jets to relieve muscle tension and enhance circulation.'],
            ['title' => 'Airpool Massage', 'text' => 'A bubble massage that produces calm, relieves stress and helps hydrate and soften the skin.'],
            ['title' => 'Chroma Massage', 'text' => 'Coloured light mingles with thousands of bubbles to help restore balance and well-being.'],
            ['title' => 'Heat Massage', 'text' => 'Water, air and heat combine for deep relaxation of muscles and joints.'],
        ],
        'bulk_title' => 'For Bulk and Project Orders',
        'bulk_text' => 'Builders, architects, hotels, resorts and health clubs: share your requirement and quantities with our sales team.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Price rules
    |--------------------------------------------------------------------------
    |
    | Percentages added to a product's price for the options chosen on the
    | product page. The same rules are sent to the browser so the price shown
    | always matches the price charged. Series rates are compared with the
    | product's main series. A size with 10% more area costs size_weight * 10%
    | more. Prices are rounded to the nearest round_to rupees.
    |
    */

    'price_rules' => [
        'color' => ['White' => 0, 'Ivory' => 3, 'Matt Black' => 10],
        'series' => ['j-series' => 0, 'jx-series' => 30, 'star-series' => -10],
        'pack' => [0, 8, 18, 30, 45],
        'sizeWeight' => 0.6,
    ],

    'round_to' => 500,

    /*
    |--------------------------------------------------------------------------
    | Colours
    |--------------------------------------------------------------------------
    */

    'colors' => [
        'categories' => ['bathtubs' => ['White', 'Ivory'], 'spas' => ['White', 'Ivory']],
        'products' => ['vella' => ['White', 'Matt Black']],
        'swatch' => ['White' => '#ffffff', 'Ivory' => '#fff4d8', 'Matt Black' => '#222222'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Default parcel weight (kg) per category
    |--------------------------------------------------------------------------
    |
    | Used when products are first imported. Edit each product's weight and
    | box size in the admin panel; Shiprocket charges by these values.
    |
    */

    'default_weight_kg' => [
        'bathtubs' => 60,
        'spas' => 400,
        'steam-rooms' => 150,
        'sauna' => 200,
        'steam-generators' => 15,
        'chilled-showers' => 40,
    ],

];
