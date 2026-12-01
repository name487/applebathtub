<?php

namespace Tests\Feature\Services;

use App\Models\Product;
use App\Services\PriceCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Expected prices were produced by APP.price() in public/js/app.js, so these tests keep
 * the price charged in line with the price shown in the browser.
 */
class PriceCalculatorTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{array<string, mixed>, array<string, mixed>, int}>
     */
    public static function browserPrices(): array
    {
        $delux = ['id' => 'delux', 'category' => 'bathtubs', 'price' => 176500, 'series' => ['j-series', 'star-series'],
            'sizes' => [['mm' => '1525 x 770'], ['mm' => '1680 x 770']]];
        $arion = ['id' => 'arion-i', 'category' => 'bathtubs', 'price' => 70000, 'series' => ['j-series', 'jx-series'],
            'sizes' => [['mm' => '1350 x 800']]];
        $alphine = ['id' => 'alphine', 'category' => 'bathtubs', 'price' => 120500, 'series' => ['j-series', 'star-series'],
            'sizes' => [['mm' => '1830 x 765']]];
        $vella = ['id' => 'vella', 'category' => 'bathtubs', 'price' => 107500, 'series' => ['classic-series'],
            'sizes' => [['mm' => '1730 x 780 x 570']]];

        return [
            'larger size, ivory, star series, platinum pack' => [$delux, ['color' => 'Ivory', 'size' => 1, 'series' => 'star-series', 'pack' => 3], 225500],
            'jx series diamond pack' => [$arion, ['color' => 'White', 'size' => 0, 'series' => 'jx-series', 'pack' => 4], 132000],
            'cheaper series' => [$alphine, ['color' => null, 'size' => 0, 'series' => 'star-series', 'pack' => 2], 128000],
            'product-specific colour' => [$vella, ['color' => 'Matt Black', 'size' => 0, 'series' => null, 'pack' => 0], 118500],
            'defaults keep the list price' => [$arion, ['color' => 'White', 'size' => 0, 'series' => null, 'pack' => 0], 70000],
        ];
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @param  array<string, mixed>  $selection
     */
    #[DataProvider('browserPrices')]
    public function test_matches_the_price_shown_in_the_browser(array $attributes, array $selection, int $expected): void
    {
        $product = Product::factory()->create($attributes);
        $calculator = new PriceCalculator;

        $this->assertSame($expected, $calculator->unitPrice($product, $calculator->normalize($product, $selection)));
    }

    public function test_ignores_options_the_product_does_not_offer(): void
    {
        $product = Product::factory()->create(['price' => 100000, 'series' => ['j-series'], 'sizes' => [['mm' => '1500 x 800']]]);
        $calculator = new PriceCalculator;

        $selection = $calculator->normalize($product, ['color' => 'Gold', 'size' => 7, 'series' => 'star-series', 'pack' => 99]);

        $this->assertSame(['color' => null, 'size' => 0, 'series' => null, 'pack' => 0], $selection);
        $this->assertSame(100000, $calculator->unitPrice($product, $selection));
    }
}
