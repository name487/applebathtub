<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubcategoryControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_adds_a_sub_category_that_appears_in_the_dropdown(): void
    {
        $spas = Category::where('slug', 'spas')->sole();

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.categories.subcategories.store', $spas), ['name' => 'Plunge Pools']);

        $this->assertDatabaseHas('subcategories', ['category_id' => $spas->id, 'slug' => 'plunge-pools', 'sort_order' => 3]);
        $this->get('/')->assertSee('products.php?cat=spas&amp;sub=plunge-pools', false);
    }

    public function test_rejects_a_web_address_already_used(): void
    {
        $spas = Category::where('slug', 'spas')->sole();

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.categories.subcategories.store', $spas), ['name' => 'J Series'], ['referer' => '/admin'])
            ->assertSessionHasErrorsIn('subcategory', 'slug');
    }

    public function test_renames_and_reorders_without_changing_the_web_address(): void
    {
        $subcategory = Subcategory::where('slug', 'hot-tubs')->sole();

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.subcategories.update', $subcategory), ['name' => 'Hot Tubs', 'sort_order' => 9, 'slug' => 'x']);

        $subcategory->refresh();
        $this->assertSame('Hot Tubs', $subcategory->name);
        $this->assertSame(9, $subcategory->sort_order);
        $this->assertSame('hot-tubs', $subcategory->slug);
    }

    public function test_a_sub_category_with_products_cannot_be_deleted(): void
    {
        $subcategory = Subcategory::where('slug', 'hot-tubs')->sole();
        Product::factory()->create(['category' => 'spas', 'sub' => 'hot-tubs']);

        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('admin.subcategories.destroy', $subcategory))
            ->assertSessionHas('error');

        $this->assertModelExists($subcategory);
    }

    public function test_product_sub_category_must_belong_to_its_category(): void
    {
        $product = Product::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.products.update', $product), [
                'name' => $product->name, 'category' => 'bathtubs', 'sub' => 'hot-tubs', 'is_active' => '1',
                'weight_kg' => 10, 'length_cm' => 10, 'breadth_cm' => 10, 'height_cm' => 10, 'drawing_count' => 0,
            ])
            ->assertSessionHasErrors('sub');
    }
}
