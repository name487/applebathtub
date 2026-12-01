<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function form(array $overrides = []): array
    {
        return $overrides + [
            'name' => 'Arion IV',
            'category' => 'bathtubs',
            'sub' => 'j-series',
            'series' => ['j-series', 'jx-series'],
            'price' => 95000,
            'is_active' => '1',
            'weight_kg' => 55,
            'length_cm' => 170,
            'breadth_cm' => 80,
            'height_cm' => 60,
            'sizes' => '[{"mm": "1700 x 800", "ft": "5.5\' x 2.5\'"}]',
            'specs' => "Shell Material: Acrylic\nTotal Jets: 8",
            'tags' => 'corner, premium',
            'images' => "images/products/arion-i-p20.webp\n",
            'drawing_count' => 0,
        ];
    }

    public function test_admin_creates_a_product_that_appears_in_the_shop(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.products.store'), $this->form())
            ->assertRedirect(route('admin.products.edit', 'arion-iv'));

        $product = Product::findOrFail('arion-iv');
        $this->assertSame(['Shell Material' => 'Acrylic', 'Total Jets' => '8'], $product->specs);
        $this->assertSame(['corner', 'premium'], $product->tags);
        $this->assertSame('1700 x 800', $product->sizes[0]['mm']);
        $this->get('/')->assertSee('"id":"arion-iv"', false);
    }

    public function test_price_change_reaches_the_shop_immediately(): void
    {
        $product = Product::factory()->create(['price' => 100000]);
        $this->get('/')->assertSee('"'.$product->id.'":100000', false);

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.products.update', $product), $this->form(['name' => $product->name, 'price' => 123500]));

        $this->get('/')->assertSee('"'.$product->id.'":123500', false);
    }

    public function test_rejects_malformed_sizes(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.products.store'), $this->form(['sizes' => '[{"width": 5}]']))
            ->assertSessionHasErrors('sizes');

        $this->assertDatabaseCount('products', 0);
    }

    public function test_uploaded_photos_are_added_to_the_product(): void
    {
        $product = Product::factory()->create(['images' => ['images/products/arion-i-p20.webp']]);

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.products.update', $product), $this->form([
                'name' => $product->name,
                'uploads' => [UploadedFile::fake()->image('tub.png', 50, 50)],
            ]));

        $images = $product->refresh()->images;
        $this->assertCount(2, $images);
        $this->assertFileExists(public_path($images[1]));
        File::delete(public_path($images[1]));
    }

    public function test_ordered_products_are_hidden_instead_of_deleted(): void
    {
        $product = Product::factory()->create();
        Order::factory()->create()->items()->create(['product_id' => $product->id, 'name' => $product->name, 'unit_price' => 1, 'quantity' => 1, 'line_total' => 1]);

        $this->actingAs(User::factory()->admin()->create())->delete(route('admin.products.destroy', $product));

        $this->assertFalse($product->refresh()->is_active);
    }

    public function test_featured_products_fill_the_home_page_tabs(): void
    {
        $product = Product::factory()->create(['name' => 'Aurora Tub', 'is_featured' => false]);

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.products.update', $product), $this->form(['name' => 'Aurora Tub', 'is_featured' => '1']));

        $this->assertTrue($product->refresh()->is_featured);
        $this->get('/')->assertSee('"name":"Aurora Tub"', false)->assertSee('"featured":true', false);
    }

    public function test_customers_cannot_change_products(): void
    {
        $product = Product::factory()->create(['price' => 100000]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.products.update', $product), $this->form(['price' => 1]))
            ->assertForbidden();

        $this->assertSame(100000, $product->refresh()->price);
    }
}
