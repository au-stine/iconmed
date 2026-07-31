<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'personal',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_registration_rejects_the_admin_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Escalation Attempt',
            'email' => 'attacker@example.com',
            'role' => 'admin',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'attacker@example.com']);
    }

    public function test_registration_requires_a_known_role(): void
    {
        foreach (['', 'superuser', 'ADMIN', 'Admin '] as $role) {
            $this->post('/register', [
                'name' => 'Test User',
                'email' => "user{$role}@example.com",
                'role' => $role,
                'password' => 'password',
                'password_confirmation' => 'password',
            ])->assertSessionHasErrors('role');
        }

        $this->assertGuest();
    }

    public function test_retailer_and_hospital_roles_are_still_accepted(): void
    {
        foreach (['retailer', 'hospital'] as $role) {
            $this->post('/register', [
                'name' => 'Org User',
                'email' => "{$role}@example.com",
                'role' => $role,
                'organization' => 'Nairobi General',
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

            $this->assertDatabaseHas('users', ['email' => "{$role}@example.com", 'role' => $role]);
            $this->post('/logout');
        }
    }
}
