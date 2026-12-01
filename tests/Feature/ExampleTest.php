<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_with_products_from_the_database(): void
    {
        Product::factory()->create(['name' => 'Aurora Tub', 'price' => 123500]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('"name":"Aurora Tub"', false);
        $response->assertSee('123500', false);
    }

    public function test_hidden_products_are_not_sent_to_the_storefront(): void
    {
        Product::factory()->inactive()->create(['name' => 'Retired Tub']);

        $this->get('/')->assertOk()->assertDontSee('Retired Tub');
    }

    public function test_legacy_php_links_redirect_permanently_keeping_the_query_string(): void
    {
        $this->get('/products.php?cat=bathtubs&sub=jx-series')
            ->assertStatus(301)
            ->assertRedirect('/products?cat=bathtubs&sub=jx-series');
    }
}
