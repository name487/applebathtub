<?php

namespace Tests\Feature\Admin;

use App\Mail\NewOrderAlert;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use App\Services\CheckoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SettingControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * The settings form as the admin page submits it, with the current values.
     *
     * @param  array<string, mixed>  $overrides  Dotted paths to change, e.g. ['site.phone' => '...'].
     * @return array<string, mixed>
     */
    private function form(array $overrides = []): array
    {
        $data = ['site' => config('shop.site'), 'home' => config('shop.home'), 'admin_email' => config('shop.admin_email')];

        foreach ($overrides as $path => $value) {
            data_set($data, $path, $value);
        }

        return $data;
    }

    public function test_contact_details_appear_on_the_website(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.settings.update'), $this->form([
                'site.phone' => '+91 98200 11111',
                'site.whatsapp' => '919820011111',
                'site.email' => 'sales@applebath.com',
                'site.social.instagram' => 'https://instagram.com/applebath',
            ]))
            ->assertSessionHas('status');

        $this->get('/contact')
            ->assertSee('href="tel:+919820011111"', false)
            ->assertSee('sales@applebath.com')
            ->assertSee('https://wa.me/919820011111', false)
            ->assertSee('href="https://instagram.com/applebath"', false);
    }

    public function test_home_page_text_is_editable(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.settings.update'), $this->form([
                'home.about_title' => 'Three Decades of Luxury',
                'home.about_text' => "First paragraph.\n\nSecond paragraph.",
                'home.trust.0.value' => '30 Years',
                'home.trust.1.value' => '',
                'home.features.2.title' => 'Ozone Therapy',
            ]));

        $this->get('/')
            ->assertSee('Three Decades of Luxury')
            ->assertSee('<p>First paragraph.</p>', false)
            ->assertSee('<p>Second paragraph.</p>', false)
            ->assertSee('<b>30 Years</b>', false)
            ->assertDontSee('frame warranty')
            ->assertSee('Ozone Therapy');
    }

    public function test_order_alerts_go_to_the_saved_email(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.settings.update'), $this->form(['admin_email' => 'orders@applebath.com']));
        config(['shop.admin_email' => 'info@applebath.com']);
        Setting::applyToConfig();
        $order = Order::factory()->create();

        app(CheckoutService::class)->markPaid($order, 'pay_1');

        Mail::assertSent(NewOrderAlert::class, fn ($mail) => $mail->hasTo('orders@applebath.com'));
    }

    public function test_rejects_a_whatsapp_number_with_symbols_and_a_non_https_link(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.settings.update'), $this->form([
                'site.whatsapp' => '+91 98200',
                'site.social.facebook' => 'javascript:alert(1)',
            ]))
            ->assertSessionHasErrors(['site.whatsapp', 'site.social.facebook']);

        $this->assertDatabaseCount('settings', 0);
    }

    public function test_customers_cannot_change_settings(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.settings.update'), $this->form(['site.email' => 'evil@example.com']))
            ->assertForbidden();

        $this->assertSame([], Setting::overrides());
    }
}
