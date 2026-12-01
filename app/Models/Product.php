<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'id', 'name', 'category', 'sub', 'series', 'sizes', 'images', 'description', 'specs', 'tags',
    'drawing_count', 'price', 'is_active', 'is_featured', 'weight_kg', 'length_cm', 'breadth_cm', 'height_cm', 'sort_order',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'series' => 'array',
            'sizes' => 'array',
            'images' => 'array',
            'specs' => 'array',
            'tags' => 'array',
            'price' => 'integer',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'weight_kg' => 'float',
        ];
    }

    /**
     * @param  Builder<Product>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Colours the customer may choose for this product.
     *
     * @return list<string>
     */
    public function colors(): array
    {
        $colors = config('shop.colors');

        return $colors['products'][$this->id] ?? $colors['categories'][$this->category] ?? [];
    }

    /**
     * The product in the shape the storefront JavaScript expects (window.PRODUCTS).
     *
     * @return array<string, mixed>
     */
    public function toCatalog(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'category' => $this->category,
            'sub' => $this->sub,
            'series' => $this->series ?? [],
            'sizes' => $this->sizes ?? [],
            'images' => $this->images ?? [],
            'desc' => $this->description ?? '',
            'specs' => (object) ($this->specs ?? []),
            'tags' => $this->tags ?? [],
            'drawingCount' => $this->drawing_count,
            'featured' => $this->is_featured,
        ];
    }
}
