<?php

namespace App\Providers;

use App\Enums\OrderStatus;
use App\Enums\RefundStatus;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Order;
use App\Models\Page;
use App\Models\Product;
use App\Models\Refund;
use App\Models\Setting;
use App\Models\Subcategory;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public const CATALOG_CACHE_KEY = 'shop.catalog';

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /* Company details and home page text saved in Admin > Settings replace the defaults in config/shop.php. */
        Setting::applyToConfig();

        /* The site does not use Tailwind; the Bootstrap 4 markup is styled in account.css and admin.css. */
        Paginator::useBootstrapFour();

        /* The storefront JavaScript reads products and prices from the footer. */
        View::composer('includes.footer', function ($view): void {
            $view->with('catalog', Cache::rememberForever(self::CATALOG_CACHE_KEY, function (): array {
                $products = Product::active()
                    ->whereIn('category', array_keys(Category::catalogue()))
                    ->orderBy('sort_order')
                    ->get();

                return [
                    'products' => $products->map->toCatalog()->values()->all(),
                    'prices' => (object) $products->whereNotNull('price')->pluck('price', 'id')->all(),
                ];
            }));
        });

        View::composer(Page::EDITABLE, function ($view): void {
            $view->with('page', Page::where('slug', $view->name())->firstOrFail());
        });

        View::composer('index', function ($view): void {
            $view->with('banners', Banner::forHomePage()->get());
        });

        /* Badges in the admin sidebar. */
        View::composer('admin.layout', function ($view): void {
            $view->with('adminCounts', [
                'toShip' => Order::whereIn('status', [OrderStatus::Confirmed, OrderStatus::Processing])->count(),
                'refunds' => Refund::where('status', RefundStatus::Requested)->count(),
                'enquiries' => Enquiry::where('status', 'new')->count(),
            ]);
        });

        $forgetCatalog = fn () => Cache::forget(self::CATALOG_CACHE_KEY);
        Product::saved($forgetCatalog);
        Product::deleted($forgetCatalog);

        $forgetCategories = function (): void {
            Cache::forget(Category::CACHE_KEY);
            Cache::forget(self::CATALOG_CACHE_KEY);
        };
        Category::saved($forgetCategories);
        Category::deleted($forgetCategories);
        Subcategory::saved($forgetCategories);
        Subcategory::deleted($forgetCategories);
    }
}
