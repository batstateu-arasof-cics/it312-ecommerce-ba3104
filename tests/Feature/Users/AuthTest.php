<?php

namespace Tests\Feature\Users;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_register_a_customer_account(): void
    {
        $this->get(route('register'))->assertOk()->assertSee('Create an account');

        $this->post(route('register'), [
            'name' => 'Jose Rizal',
            'email' => 'jose@shop.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('catalog.index'))
            ->assertSessionHas('success');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Jose Rizal',
            'email' => 'jose@shop.test',
            'role' => 'customer',
        ]);
    }

    public function test_registration_validates_duplicate_email_and_password_rules(): void
    {
        User::factory()->create(['email' => 'taken@shop.test']);

        $this->from(route('register'))
            ->post(route('register'), [
                'name' => 'Duplicate User',
                'email' => 'taken@shop.test',
                'password' => 'short',
                'password_confirmation' => 'mismatch',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_user_can_login_with_valid_credentials_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'login-user@shop.test',
            'password' => 'password',
        ]);

        $this->get(route('login'))->assertOk()->assertSee('Login');

        $this->post(route('login'), [
            'email' => 'login-user@shop.test',
            'password' => 'password',
        ])->assertRedirect(route('catalog.index'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))
            ->assertRedirect(route('catalog.index'));

        $this->assertGuest();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'wrong-pass-user@shop.test',
            'password' => 'password',
        ]);

        $this->from(route('login'))
            ->post(route('login'), [
                'email' => 'wrong-pass-user@shop.test',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_middleware_blocks_guests_and_customers_but_allows_admins(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }
}
