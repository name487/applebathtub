<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Import the catalogue from database/data/products.json. Existing products are updated,
     * except for prices and settings already edited in the admin panel.
     */
    public function run(): void
    {
        $catalogue = json_decode(file_get_contents(database_path('data/products.json')), true);
        $weights = config('shop.default_weight_kg');

        foreach ($catalogue as $item) {
            $product = Product::firstOrNew(['id' => $item['id']]);
            $isNew = ! $product->exists;

            $product->fill([
                'name' => $item['name'],
                'category' => $item['category'],
                'sub' => $item['sub'],
                'series' => $item['series'],
                'sizes' => $item['sizes'],
                'images' => $item['images'],
                'description' => $item['desc'] ?: null,
                'specs' => $item['specs'],
                'tags' => $item['tags'],
                'drawing_count' => $item['drawingCount'],
                'sort_order' => $item['sort'],
            ]);

            if ($isNew) {
                $product->fill([
                    'price' => $item['price'],
                    'is_active' => true,
                    'is_featured' => $item['featured'] ?? false,
                    'weight_kg' => $weights[$item['category']] ?? 10,
                    ...$this->boxSize($item['sizes'][0] ?? null),
                ]);
            }

            $product->save();
        }
    }

    /**
     * Box size in cm from a catalogue size such as {"mm": "1350 x 800", "h": "450 / 600 mm"}.
     *
     * @param  array<string, string>|null  $size
     * @return array{length_cm: int, breadth_cm: int, height_cm: int}
     */
    private function boxSize(?array $size): array
    {
        preg_match_all('/\d+/', $size['mm'] ?? '', $plan);
        preg_match_all('/\d+/', $size['h'] ?? '', $heights);
        $toCm = fn (?string $mm, int $default): int => $mm ? max(1, (int) ceil(((int) $mm) / 10)) : $default;

        return [
            'length_cm' => $toCm($plan[0][0] ?? null, 50),
            'breadth_cm' => $toCm($plan[0][1] ?? null, 50),
            'height_cm' => $toCm(isset($heights[0]) && $heights[0] !== [] ? (string) max($heights[0]) : null, 50),
        ];
    }
}
