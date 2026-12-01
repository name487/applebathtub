<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_grants_admin_access(): void
    {
        $customer = User::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.customers.update', $customer), ['is_admin' => 1]);

        $this->assertTrue($customer->refresh()->is_admin);
    }

    public function test_admin_cannot_remove_their_own_access(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put(route('admin.customers.update', $admin), ['is_admin' => 0])->assertSessionHas('error');

        $this->assertTrue($admin->refresh()->is_admin);
    }
}
