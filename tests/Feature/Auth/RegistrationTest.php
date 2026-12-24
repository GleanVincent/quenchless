<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_attempt_redirects_to_login_with_notice(): void
    {
        $this->get('/register')
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Pendaftaran akun hanya dapat dilakukan oleh admin.');
    }

    public function test_registration_submission_does_not_create_an_account(): void
    {
        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertStatus(405);

        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
    }
}
