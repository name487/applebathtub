<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
| Storefront pages. Each URL maps to the view of the same name in
| resources/views (e.g. /products -> products.blade.php).
*/
$pages = [
    'about',
    'cart',
    'checkout',
    'contact',
    'customize',
    'privacy-policy',
    'product',
    'product-care',
    'products',
    'terms-and-conditions',
    'thank-you',
    'warranty',
    'wishlist',
];

Route::view('/', 'index')->name('home');

foreach ($pages as $page) {
    Route::view($page, $page)->name($page);
}

/*
| The pages still link to the old static-site URLs (products.php?cat=...).
| Redirect them permanently to the clean URLs, keeping the query string.
*/
Route::get('{page}.php', function (Request $request, string $page) {
    $target = $page === 'index' ? '/' : '/'.$page;
    $query = $request->getQueryString();

    return redirect($target.($query ? '?'.$query : ''), 301);
})->whereIn('page', array_merge(['index'], $pages));
