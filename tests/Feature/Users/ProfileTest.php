<?php

namespace Tests\Feature\Users;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_visiting_profile(): void
    {
        $this->get(route('account.edit'))->assertRedirect(route('login'));
        $this->put(route('account.update'), ['name' => 'Test', 'email' => 'test@shop.test'])->assertRedirect(route('login'));
    }

    public function test_user_can_view_profile_page(): void
    {
        $user = User::factory()->create([
            'name' => 'Maria Clara',
            'email' => 'maria@shop.test',
        ]);

        $this->actingAs($user)
            ->get(route('account.edit'))
            ->assertOk()
            ->assertSee('Maria Clara')
            ->assertSee('maria@shop.test');
    }

    public function test_user_can_update_name_and_email(): void
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@shop.test',
        ]);

        $this->actingAs($user)
            ->put(route('account.update'), [
                'name' => 'New Name',
                'email' => 'new@shop.test',
            ])
            ->assertRedirect(route('account.edit'))
            ->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('New Name', $user->name);
        $this->assertSame('new@shop.test', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_user_can_update_name_while_keeping_same_email(): void
    {
        $user = User::factory()->create([
            'name' => 'Juan',
            'email' => 'juan@shop.test',
        ]);

        $this->actingAs($user)
            ->put(route('account.update'), [
                'name' => 'Juan Updated',
                'email' => 'juan@shop.test',
            ])
            ->assertRedirect(route('account.edit'))
            ->assertSessionHasNoErrors();

        $this->assertSame('Juan Updated', $user->fresh()->name);
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_user_cannot_use_another_users_email(): void
    {
        User::factory()->create(['email' => 'taken@shop.test']);
        $user = User::factory()->create(['email' => 'mine@shop.test']);

        $this->actingAs($user)
            ->from(route('account.edit'))
            ->put(route('account.update'), [
                'name' => $user->name,
                'email' => 'taken@shop.test',
            ])
            ->assertRedirect(route('account.edit'))
            ->assertSessionHasErrors('email');

        $this->assertSame('mine@shop.test', $user->fresh()->email);
    }

    public function test_user_can_update_password_with_correct_current_password(): void
    {
        $user = User::factory()->create(['password' => 'oldpassword']);

        $this->actingAs($user)
            ->put(route('account.password'), [
                'current_password' => 'oldpassword',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('account.edit'))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('newpassword123', $user->fresh()->password));
    }

    public function test_password_update_fails_with_wrong_current_password(): void
    {
        $user = User::factory()->create(['password' => 'oldpassword']);

        $this->actingAs($user)
            ->from(route('account.edit'))
            ->put(route('account.password'), [
                'current_password' => 'wrongpassword',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('account.edit'))
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('oldpassword', $user->fresh()->password));
    }
}
