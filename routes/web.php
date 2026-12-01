<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\OrderCancellationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Webhooks\RazorpayWebhookController;
use App\Http\Controllers\Webhooks\ShiprocketWebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
| Storefront pages. Each URL maps to the view of the same name in
| resources/views (e.g. /products -> products.blade.php).
*/
$pages = [
    'about',
    'cart',
    'contact',
    'customize',
    'privacy-policy',
    'product',
    'product-care',
    'products',
    'terms-and-conditions',
    'warranty',
    'wishlist',
];

Route::view('/', 'index')->name('home');

foreach ($pages as $page) {
    Route::view($page, $page)->name($page);
}

Route::post('enquiries', [EnquiryController::class, 'store'])->middleware('throttle:10,1')->name('enquiries.store');

/*
| Customer accounts
*/
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->middleware('throttle:6,1');
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store'])->middleware('throttle:6,1');
    Route::get('forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetController::class, 'store'])->middleware('throttle:6,1')->name('password.email');
    Route::get('reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('checkout', [CheckoutController::class, 'create'])->name('checkout');
    Route::post('checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');

    Route::get('orders/{order}/pay', [PaymentController::class, 'show'])->name('orders.pay');
    Route::post('orders/{order}/pay', [PaymentController::class, 'verify'])->name('orders.pay.verify');
    Route::post('orders/{order}/pay/failed', [PaymentController::class, 'failed'])->name('orders.pay.failed');
    Route::get('orders/{order}/complete', [PaymentController::class, 'complete'])->name('orders.complete');

    Route::get('account', [AccountController::class, 'index'])->name('account');
    Route::put('account', [AccountController::class, 'update'])->name('account.update');
    Route::get('account/orders/{order}', [AccountController::class, 'show'])->name('account.orders.show');
    Route::post('account/orders/{order}/cancellation', [OrderCancellationController::class, 'store'])->name('account.orders.cancel');
});

/*
| Admin panel (users with is_admin). Create the first admin with:
| php artisan shop:create-admin you@example.com
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::get('orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::put('orders/{order}', [Admin\OrderController::class, 'update'])->name('orders.update');

    Route::post('orders/{order}/shipment', [Admin\OrderShipmentController::class, 'store'])->name('orders.shipment.store');
    Route::post('orders/{order}/shipment/courier', [Admin\OrderShipmentController::class, 'assignCourier'])->name('orders.shipment.courier');
    Route::post('orders/{order}/shipment/pickup', [Admin\OrderShipmentController::class, 'schedulePickup'])->name('orders.shipment.pickup');
    Route::post('orders/{order}/shipment/label', [Admin\OrderShipmentController::class, 'label'])->name('orders.shipment.label');
    Route::post('orders/{order}/shipment/track', [Admin\OrderShipmentController::class, 'track'])->name('orders.shipment.track');
    Route::delete('orders/{order}/shipment', [Admin\OrderShipmentController::class, 'destroy'])->name('orders.shipment.destroy');

    Route::post('orders/{order}/refunds', [Admin\RefundController::class, 'store'])->name('orders.refunds.store');
    Route::get('refunds', [Admin\RefundController::class, 'index'])->name('refunds.index');
    Route::put('refunds/{refund}', [Admin\RefundController::class, 'update'])->name('refunds.update');

    Route::resource('products', Admin\ProductController::class)->except('show');
    Route::resource('banners', Admin\BannerController::class)->except('show');
    Route::resource('pages', Admin\PageController::class)->only(['index', 'edit', 'update']);
    Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    Route::resource('categories', Admin\CategoryController::class)->except('show');
    Route::resource('categories.subcategories', Admin\SubcategoryController::class)->only(['store', 'update', 'destroy'])->shallow();

    Route::get('customers', [Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::get('customers/{customer}', [Admin\CustomerController::class, 'show'])->name('customers.show');
    Route::put('customers/{customer}', [Admin\CustomerController::class, 'update'])->name('customers.update');

    Route::resource('enquiries', Admin\EnquiryController::class)->only(['index', 'show', 'update', 'destroy']);
});

/*
| Webhooks. Shiprocket rejects webhook URLs that contain "shiprocket", so that one is /webhooks/delivery.
*/
Route::post('webhooks/razorpay', RazorpayWebhookController::class)->name('webhooks.razorpay');
Route::post('webhooks/delivery', ShiprocketWebhookController::class)->name('webhooks.shiprocket');

/*
| The pages still link to the old static-site URLs (products.php?cat=...).
| Redirect them permanently to the clean URLs, keeping the query string.
*/
Route::get('{page}.php', function (Request $request, string $page) {
    $target = match ($page) {
        'index' => '/',
        'thank-you' => '/account',
        default => '/'.$page,
    };
    $query = $request->getQueryString();

    return redirect($target.($query ? '?'.$query : ''), 301);
})->whereIn('page', array_merge(['index', 'checkout', 'thank-you'], $pages));
