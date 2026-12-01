<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

#[Fillable(['slug', 'name', 'image', 'menu_group', 'sort_order', 'is_active'])]
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    public const CACHE_KEY = 'shop.categories';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return HasMany<Subcategory, $this>
     */
    public function subcategories(): HasMany
    {
        return $this->hasMany(Subcategory::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category', 'slug');
    }

    /**
     * Visible categories keyed by slug, in the shape the header, footer and storefront use.
     *
     * @return array<string, array{name: string, image: ?string, menu_group: ?string, subs: array<string, string>}>
     */
    public static function catalogue(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn (): array => self::query()
            ->where('is_active', true)
            ->with('subcategories')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->mapWithKeys(fn (Category $category) => [$category->slug => [
                'name' => $category->name,
                'image' => $category->image,
                'menu_group' => $category->menu_group,
                'subs' => $category->subcategories->pluck('name', 'slug')->all(),
            ]])
            ->all());
    }

    /**
     * Header menu: a category without a menu group is its own item; categories sharing a
     * group are listed together under one item named after the group.
     *
     * @return list<array{label: string, slug: string, links: array<string, string>, isGroup: bool}>
     */
    public static function menu(): array
    {
        $items = [];

        foreach (self::catalogue() as $slug => $category) {
            $group = $category['menu_group'];

            if ($group === null || $group === '') {
                $items[] = ['label' => $category['name'], 'slug' => $slug, 'links' => $category['subs'], 'isGroup' => false];

                continue;
            }

            $key = 'group:'.$group;
            $items[$key] ??= ['label' => $group, 'slug' => $slug, 'links' => [], 'isGroup' => true];
            $items[$key]['links'][$slug] = $category['name'];
        }

        return array_values($items);
    }

    /**
     * Every category, hidden ones included, for admin forms and filters.
     *
     * @return array<string, array{name: string, subs: array<string, string>}>
     */
    public static function options(): array
    {
        return self::query()
            ->with('subcategories')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->mapWithKeys(fn (Category $category) => [$category->slug => [
                'name' => $category->name.($category->is_active ? '' : ' (hidden)'),
                'subs' => $category->subcategories->pluck('name', 'slug')->all(),
            ]])
            ->all();
    }
}
