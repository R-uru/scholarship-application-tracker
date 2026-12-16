<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_when_accessing_scholarships(): void
    {
        $this->get(route('scholarships.index'))
            ->assertRedirect(route('login'));

        $this->get(route('scholarships.create'))
            ->assertRedirect(route('login'));

        $this->post(route('scholarships.store'), [])
            ->assertRedirect(route('login'));
    }

    public function test_user_can_login_with_valid_credentials_and_is_rejected_with_wrong_password(): void
    {
        $user = User::factory()->create([
            'email' => 'student@example.com',
            'password' => 'secret123',
        ]);

        $this->get(route('login'))
            ->assertStatus(200)
            ->assertSee('Sign In');

        $this->from(route('login'))
            ->post(route('login.attempt'), [
                'email' => 'student@example.com',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post(route('login.attempt'), [
            'email' => 'student@example.com',
            'password' => 'secret123',
        ])
            ->assertRedirect(route('scholarships.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_register_and_logout(): void
    {
        $this->get(route('register'))
            ->assertStatus(200)
            ->assertSee('Create Account');

        $this->post(route('register.store'), [
            'name' => 'Maria Clara',
            'email' => 'maria@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
            ->assertRedirect(route('scholarships.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'maria@example.com',
        ]);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
