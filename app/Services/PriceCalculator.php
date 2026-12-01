<?php

namespace App\Services;

use App\Models\Product;

/**
 * Server-side copy of APP.price() in public/js/app.js. Both use config('shop.price_rules'),
 * so the price a customer sees on the product page is the price they are charged.
 */
class PriceCalculator
{
    /**
     * Keep only option values that are valid for the product; anything else falls back to the default.
     *
     * @param  array<string, mixed>|null  $selection
     * @return array{color: ?string, size: int, series: ?string, pack: int}
     */
    public function normalize(Product $product, ?array $selection): array
    {
        $rules = config('shop.price_rules');
        $selection ??= [];

        $color = $selection['color'] ?? null;
        $color = is_string($color) && in_array($color, $product->colors(), true) ? $color : null;

        $size = filter_var($selection['size'] ?? 0, FILTER_VALIDATE_INT);
        $size = $size !== false && $size >= 0 && $size < count($product->sizes ?? []) ? $size : 0;

        $series = $selection['series'] ?? null;
        $series = is_string($series)
            && in_array($series, $product->series ?? [], true)
            && array_key_exists($series, $rules['series']) ? $series : null;

        $pack = filter_var($selection['pack'] ?? 0, FILTER_VALIDATE_INT);
        $pack = $series !== null && $pack !== false && $pack >= 0 && $pack < count($rules['pack']) ? $pack : 0;

        return ['color' => $color, 'size' => $size, 'series' => $series, 'pack' => $pack];
    }

    /**
     * Unit price in rupees for the chosen options, or 0 when the product has no price.
     *
     * @param  array{color: ?string, size: int, series: ?string, pack: int}|null  $selection
     */
    public function unitPrice(Product $product, ?array $selection = null): int
    {
        $base = (int) $product->price;

        if ($base === 0 || $selection === null) {
            return $base;
        }

        $rules = config('shop.price_rules');
        $sizes = $product->sizes ?? [];
        $factor = 1 + ($rules['color'][$selection['color'] ?? ''] ?? 0) / 100;

        $chosenArea = $this->area($sizes[$selection['size']] ?? null);
        $baseArea = $this->area($sizes[0] ?? null);

        if ($chosenArea > 0 && $baseArea > 0) {
            $factor *= 1 + ($chosenArea / $baseArea - 1) * $rules['sizeWeight'];
        }

        if ($selection['series'] !== null) {
            $mainSeries = $product->series[0] ?? '';
            $factor *= (100 + ($rules['series'][$selection['series']] ?? 0)) / (100 + ($rules['series'][$mainSeries] ?? 0));
            $factor *= 1 + ($rules['pack'][$selection['pack']] ?? 0) / 100;
        }

        if ($factor == 1) {
            return $base;
        }

        $roundTo = config('shop.round_to');

        return (int) (round($base * $factor / $roundTo) * $roundTo);
    }

    /**
     * Area in mm² from a size such as {"mm": "1350 x 800"}.
     *
     * @param  array<string, string>|null  $size
     */
    private function area(?array $size): int
    {
        if (! isset($size['mm']) || preg_match_all('/\d+/', $size['mm'], $matches) < 2) {
            return 0;
        }

        return (int) $matches[0][0] * (int) $matches[0][1];
    }
}
