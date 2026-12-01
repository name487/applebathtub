<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_logs_in_and_lands_on_their_account(): void
    {
        $user = User::factory()->create(['password' => 'pass-word-123']);

        $this->post('/login', ['email' => $user->email, 'password' => 'pass-word-123'])
            ->assertRedirect(route('account'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_logs_in_and_lands_on_the_dashboard(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'pass-word-123']);

        $this->post('/login', ['email' => $admin->email, 'password' => 'pass-word-123'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create(['password' => 'pass-word-123']);

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_ends_the_session(): void
    {
        $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
