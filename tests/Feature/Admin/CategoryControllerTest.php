<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class CategoryControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function form(array $overrides = []): array
    {
        return $overrides + ['name' => 'Shower Panels', 'menu_group' => '', 'sort_order' => 10, 'is_active' => '1'];
    }

    public function test_the_launch_categories_are_in_the_menu(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['>Bathtubs</a>', 'J Series Whirlpool', 'Corner Bathtubs', '>Spas</a>', 'Steam &amp; Sauna', '>Chilled Showers</a>'], false);
    }

    public function test_admin_creates_a_category_that_appears_in_the_menu_and_footer(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.categories.store'), $this->form(['upload' => UploadedFile::fake()->image('panel.jpg', 800, 600)]))
            ->assertRedirect(route('admin.categories.edit', 'shower-panels'));

        $category = Category::where('slug', 'shower-panels')->sole();
        $this->assertFileExists(public_path($category->image));
        $this->get('/')
            ->assertSee('<a href="products.php?cat=shower-panels">Shower Panels</a>', false)
            ->assertSee('"id":"shower-panels"', false);

        File::delete(public_path($category->image));
    }

    public function test_menu_group_puts_the_category_in_a_shared_dropdown(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.categories.store'), $this->form(['menu_group' => 'Steam & Sauna']));

        $this->get('/')->assertSeeInOrder(['Steam &amp; Sauna', '>Chilled Showers</a>', '>Shower Panels</a>'], false);
    }

    public function test_hiding_a_category_hides_it_and_its_products_from_the_shop(): void
    {
        $category = Category::where('slug', 'spas')->sole();
        Product::factory()->create(['category' => 'spas', 'sub' => 'hot-tubs', 'name' => 'Lagoon Spa']);

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.categories.update', $category), $this->form(['name' => 'Spas', 'is_active' => '0']));

        $this->get('/')
            ->assertDontSee('products.php?cat=spas', false)
            ->assertDontSee('Lagoon Spa');
    }

    public function test_renaming_keeps_the_web_address(): void
    {
        $category = Category::where('slug', 'sauna')->sole();

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.categories.update', $category), $this->form(['name' => 'Sauna Rooms', 'slug' => 'hacked']));

        $category->refresh();
        $this->assertSame('Sauna Rooms', $category->name);
        $this->assertSame('sauna', $category->slug);
    }

    public function test_rejects_a_duplicate_web_address(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.categories.store'), $this->form(['name' => 'Bathtubs']))
            ->assertSessionHasErrors('slug');

        $this->assertSame(1, Category::where('slug', 'bathtubs')->count());
    }

    public function test_a_category_with_products_cannot_be_deleted(): void
    {
        $category = Category::factory()->create();
        Product::factory()->create(['category' => $category->slug, 'sub' => null]);

        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('admin.categories.destroy', $category))
            ->assertSessionHas('error');

        $this->assertModelExists($category);
    }

    public function test_an_empty_category_is_deleted_with_its_sub_categories(): void
    {
        $category = Category::factory()->hasSubcategories(2)->create();

        $this->actingAs(User::factory()->admin()->create())->delete(route('admin.categories.destroy', $category));

        $this->assertModelMissing($category);
        $this->assertDatabaseMissing('subcategories', ['category_id' => $category->id]);
    }

    public function test_customers_cannot_manage_categories(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->get(route('admin.categories.index'))->assertForbidden();
        $this->actingAs($customer)->post(route('admin.categories.store'), $this->form())->assertForbidden();

        $this->assertDatabaseMissing('categories', ['slug' => 'shower-panels']);
    }
}
