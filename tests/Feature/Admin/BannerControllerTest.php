<?php

namespace Tests\Feature\Admin;

use App\Models\Banner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class BannerControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function form(array $overrides = []): array
    {
        return $overrides + [
            'label' => 'Monsoon Offer',
            'title' => 'Spa Season Savings',
            'text' => 'Free installation on all massage spas.',
            'button_text' => 'View Spas',
            'link' => 'products?cat=spas',
            'sort_order' => 1,
            'is_active' => '1',
        ];
    }

    public function test_admin_adds_a_banner_that_shows_on_the_home_page(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.banners.store'), $this->form(['upload' => UploadedFile::fake()->image('offer.jpg', 1920, 840)]))
            ->assertRedirect(route('admin.banners.index'));

        $banner = Banner::sole();
        $this->assertFileExists(public_path($banner->image));
        $this->get('/')
            ->assertOk()
            ->assertSee('Spa Season Savings')
            ->assertSee('Monsoon Offer')
            ->assertSee('href="products?cat=spas"', false);

        File::delete(public_path($banner->image));
    }

    public function test_a_new_banner_needs_an_image(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.banners.store'), $this->form())
            ->assertSessionHasErrors('upload');

        $this->assertDatabaseCount('banners', 0);
    }

    public function test_rejects_a_javascript_link(): void
    {
        $banner = Banner::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.banners.update', $banner), $this->form(['link' => 'javascript:alert(1)']))
            ->assertSessionHasErrors('link');
    }

    public function test_hidden_banners_are_not_shown_and_order_is_respected(): void
    {
        Banner::factory()->create(['title' => 'Second Slide', 'sort_order' => 2]);
        Banner::factory()->create(['title' => 'First Slide', 'sort_order' => 1]);
        Banner::factory()->hidden()->create(['title' => 'Hidden Slide']);

        $this->get('/')
            ->assertSeeInOrder(['<h1>First Slide</h1>', '<h2>Second Slide</h2>'], false)
            ->assertDontSee('Hidden Slide');
    }

    public function test_home_page_works_without_any_banners(): void
    {
        $this->get('/')->assertOk()->assertDontSee('class="hero"', false);
    }

    public function test_editing_keeps_the_image_when_none_is_uploaded(): void
    {
        $banner = Banner::factory()->create(['image' => 'images/banners/hero-3.webp']);

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.banners.update', $banner), $this->form(['title' => 'Renamed', 'is_active' => '0']));

        $banner->refresh();
        $this->assertSame('Renamed', $banner->title);
        $this->assertFalse($banner->is_active);
        $this->assertSame('images/banners/hero-3.webp', $banner->image);
    }

    public function test_deleting_keeps_the_original_site_photos(): void
    {
        $banner = Banner::factory()->create(['image' => 'images/banners/hero-1.webp']);

        $this->actingAs(User::factory()->admin()->create())->delete(route('admin.banners.destroy', $banner));

        $this->assertModelMissing($banner);
        $this->assertFileExists(public_path('images/banners/hero-1.webp'));
    }

    public function test_customers_cannot_manage_banners(): void
    {
        $banner = Banner::factory()->create(['title' => 'Original']);
        $customer = User::factory()->create();

        $this->actingAs($customer)->get(route('admin.banners.index'))->assertForbidden();
        $this->actingAs($customer)->put(route('admin.banners.update', $banner), $this->form(['title' => 'Hacked']))->assertForbidden();

        $this->assertSame('Original', $banner->refresh()->title);
    }
}
