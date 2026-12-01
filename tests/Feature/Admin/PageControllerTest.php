<?php

namespace Tests\Feature\Admin;

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PageControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string, string}>
     */
    public static function launchPages(): array
    {
        return [
            'about' => ['about', 'Apple Thermo Sanitation Pvt Ltd'],
            'warranty' => ['warranty', 'Warranty Period'],
            'product care' => ['product-care', 'Regular, gentle care'],
            'privacy' => ['privacy-policy', 'Information You Give Us'],
            'terms' => ['terms-and-conditions', 'Governing Law'],
        ];
    }

    #[DataProvider('launchPages')]
    public function test_pages_show_the_text_they_launched_with(string $slug, string $text): void
    {
        $this->get('/'.$slug)->assertOk()->assertSee($text);
    }

    public function test_admin_edits_a_page_and_the_website_shows_it(): void
    {
        $page = Page::where('slug', 'warranty')->sole();
        $this->travelTo(now()->addDays(3));

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.pages.update', $page), [
                'title' => 'Warranty Cover',
                'meta_title' => 'Warranty Cover | Apple Bath Tub',
                'meta_description' => 'What is covered.',
                'body' => '<h2>New Terms</h2><p>Frame covered for <b>20 years</b>.</p>',
            ])
            ->assertSessionHas('status');

        $this->get('/warranty')
            ->assertSee('<h1>Warranty Cover</h1>', false)
            ->assertSee('<title>Warranty Cover | Apple Bath Tub</title>', false)
            ->assertSee('<p>Frame covered for <b>20 years</b>.</p>', false)
            ->assertSee('Last updated: '.now()->format('j F Y'));
    }

    public function test_scripts_and_event_handlers_are_removed_when_saving(): void
    {
        $page = Page::where('slug', 'about')->sole();

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.pages.update', $page), [
                'title' => 'About Us',
                'meta_title' => 'About Us',
                'body' => '<p onmouseover="steal()">Hello</p><script>steal()</script><a href="javascript:steal()">x</a>',
            ]);

        $body = $page->refresh()->body;
        $this->assertSame('<p>Hello</p><a>x</a>', $body);
    }

    public function test_customers_cannot_edit_pages(): void
    {
        $page = Page::where('slug', 'about')->sole();

        $this->actingAs(User::factory()->create())
            ->put(route('admin.pages.update', $page), ['title' => 'Hacked', 'meta_title' => 'x', 'body' => '<p>x</p>'])
            ->assertForbidden();

        $this->assertSame('About Us', $page->refresh()->title);
    }
}
