<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_customer_registers_and_is_logged_in(): void
    {
        $response = $this->post('/register', [
            'name' => 'Asha Mehta',
            'email' => 'asha@example.com',
            'phone' => '98765 43210',
            'password' => 'pass-word-123',
            'password_confirmation' => 'pass-word-123',
        ]);

        $response->assertRedirect(route('account'));
        $user = User::where('email', 'asha@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertFalse($user->is_admin);
    }

    public function test_registration_cannot_make_an_admin(): void
    {
        $this->post('/register', [
            'name' => 'Sneaky',
            'email' => 'sneaky@example.com',
            'password' => 'pass-word-123',
            'password_confirmation' => 'pass-word-123',
            'is_admin' => 1,
        ]);

        $this->assertFalse(User::where('email', 'sneaky@example.com')->firstOrFail()->is_admin);
    }

    public function test_rejects_an_email_that_is_already_registered(): void
    {
        User::factory()->create(['email' => 'asha@example.com']);

        $this->post('/register', [
            'name' => 'Asha',
            'email' => 'asha@example.com',
            'password' => 'pass-word-123',
            'password_confirmation' => 'pass-word-123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
