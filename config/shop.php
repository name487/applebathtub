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
