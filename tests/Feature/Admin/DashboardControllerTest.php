<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string}>
     */
    public static function adminPages(): array
    {
        return [
            'dashboard' => ['/admin'],
            'orders' => ['/admin/orders'],
            'refunds' => ['/admin/refunds'],
            'products' => ['/admin/products'],
            'new product' => ['/admin/products/create'],
            'banners' => ['/admin/banners'],
            'new banner' => ['/admin/banners/create'],
            'customers' => ['/admin/customers'],
            'enquiries' => ['/admin/enquiries'],
        ];
    }

    #[DataProvider('adminPages')]
    public function test_customers_are_forbidden_from_admin_pages(string $url): void
    {
        $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
    }

    #[DataProvider('adminPages')]
    public function test_guests_are_sent_to_login(string $url): void
    {
        $this->get($url)->assertRedirect(route('login'));
    }

    #[DataProvider('adminPages')]
    public function test_admins_can_open_every_admin_page(string $url): void
    {
        Order::factory()->paid()->create();

        $this->actingAs(User::factory()->admin()->create())->get($url)->assertOk();
    }

    public function test_dashboard_shows_net_revenue_after_refunds(): void
    {
        Order::factory()->paid()->create(['total' => 100000, 'refunded_amount' => 25000]);
        Order::factory()->create(['total' => 999999]);

        $this->actingAs(User::factory()->admin()->create())->get('/admin')->assertSee('₹75,000');
    }
}
