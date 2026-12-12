<?php

namespace Tests\Feature\Users;

use App\Models\User;
use App\Modules\Users\Models\Address;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AddressTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, mixed> */
    private function sampleAddress(array $overrides = []): array
    {
        return array_merge([
            'recipient' => 'Juan Dela Cruz',
            'phone' => '09171234567',
            'street' => '123 Rizal St',
            'barangay' => 'Brgy. Uno',
            'city' => 'Nasugbu',
            'province' => 'Batangas',
            'region' => 'Region IV-A',
            'postal_code' => '4231',
        ], $overrides);
    }

    public function test_guest_cannot_access_address_book(): void
    {
        $this->get(route('addresses.index'))->assertRedirect(route('login'));
        $this->post(route('addresses.store'), $this->sampleAddress())->assertRedirect(route('login'));
    }

    public function test_user_can_list_only_their_own_addresses(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $user->addresses()->create($this->sampleAddress(['recipient' => 'My Address', 'is_default' => true]));
        $other->addresses()->create($this->sampleAddress(['recipient' => 'Other User Address', 'is_default' => true]));

        $this->actingAs($user)
            ->get(route('addresses.index'))
            ->assertOk()
            ->assertSee('My Address')
            ->assertDontSee('Other User Address');
    }

    public function test_user_can_create_address_and_first_address_becomes_default(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('addresses.create'))
            ->assertOk();

        $this->actingAs($user)
            ->post(route('addresses.store'), $this->sampleAddress())
            ->assertRedirect(route('addresses.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('addresses', [
            'user_id' => $user->id,
            'recipient' => 'Juan Dela Cruz',
            'city' => 'Nasugbu',
            'province' => 'Batangas',
            'is_default' => true,
        ]);
    }

    public function test_creating_a_new_default_address_unsets_previous_default(): void
    {
        $user = User::factory()->create();
        $first = $user->addresses()->create($this->sampleAddress(['recipient' => 'First', 'is_default' => true]));

        $this->actingAs($user)
            ->post(route('addresses.store'), $this->sampleAddress(['recipient' => 'Second', 'is_default' => true]))
            ->assertRedirect(route('addresses.index'));

        $this->assertFalse($first->fresh()->is_default);
        $this->assertSame(1, $user->addresses()->where('is_default', true)->count());
        $this->assertTrue($user->addresses()->where('recipient', 'Second')->first()->is_default);
    }

    public function test_user_can_edit_and_update_their_address(): void
    {
        $user = User::factory()->create();
        $address = $user->addresses()->create($this->sampleAddress(['is_default' => true]));

        $this->actingAs($user)
            ->get(route('addresses.edit', $address))
            ->assertOk()
            ->assertSee('123 Rizal St');

        $this->actingAs($user)
            ->put(route('addresses.update', $address), $this->sampleAddress([
                'recipient' => 'Updated Recipient',
                'city' => 'Lipa',
                'is_default' => true,
            ]))
            ->assertRedirect(route('addresses.index'))
            ->assertSessionHas('success');

        $address->refresh();
        $this->assertSame('Updated Recipient', $address->recipient);
        $this->assertSame('Lipa', $address->city);
        $this->assertTrue($address->is_default);
    }

    public function test_user_can_set_one_address_as_default(): void
    {
        $user = User::factory()->create();
        $first = $user->addresses()->create($this->sampleAddress(['recipient' => 'First', 'is_default' => true]));
        $second = $user->addresses()->create($this->sampleAddress(['recipient' => 'Second', 'is_default' => false]));

        $this->actingAs($user)
            ->post(route('addresses.default', $second))
            ->assertRedirect(route('addresses.index'))
            ->assertSessionHas('success');

        $this->assertFalse($first->fresh()->is_default);
        $this->assertTrue($second->fresh()->is_default);
    }

    public function test_deleting_default_address_promotes_another_remaining_address(): void
    {
        $user = User::factory()->create();
        $first = $user->addresses()->create($this->sampleAddress(['recipient' => 'First', 'is_default' => true]));
        $second = $user->addresses()->create($this->sampleAddress(['recipient' => 'Second', 'is_default' => false]));

        $this->actingAs($user)
            ->delete(route('addresses.destroy', $first))
            ->assertRedirect(route('addresses.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('addresses', ['id' => $first->id]);
        $this->assertTrue($second->fresh()->is_default);
    }

    public function test_user_cannot_modify_or_delete_another_users_address(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $address = $owner->addresses()->create($this->sampleAddress(['is_default' => true]));

        $this->actingAs($intruder)->get(route('addresses.edit', $address))->assertForbidden();
        $this->actingAs($intruder)->put(route('addresses.update', $address), $this->sampleAddress(['recipient' => 'Hacked']))->assertForbidden();
        $this->actingAs($intruder)->post(route('addresses.default', $address))->assertForbidden();
        $this->actingAs($intruder)->delete(route('addresses.destroy', $address))->assertForbidden();

        $this->assertSame('Juan Dela Cruz', $address->fresh()->recipient);
        $this->assertDatabaseHas('addresses', ['id' => $address->id]);
    }
}
