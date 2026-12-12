<?php

namespace Tests\Feature\Users;

use App\Contracts\UserServiceInterface;
use App\Models\User;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Product;
use App\Modules\Orders\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserServiceTest extends TestCase
{
    use RefreshDatabase;

    private function createAddress(User $user, array $overrides = [])
    {
        return $user->addresses()->create(array_merge([
            'recipient' => 'Juan Dela Cruz',
            'phone' => '09171234567',
            'street' => '123 Rizal St',
            'barangay' => 'Brgy. Uno',
            'city' => 'Nasugbu',
            'province' => 'Batangas',
            'region' => 'Region IV-A',
            'postal_code' => '4231',
            'is_default' => false,
        ], $overrides));
    }

    public function test_find_and_current_user(): void
    {
        $service = app(UserServiceInterface::class);
        $user = User::factory()->create();

        $this->assertNull($service->currentUser());
        $this->assertNull($service->find(999999));
        $this->assertSame($user->id, $service->find($user->id)?->id);

        $this->actingAs($user);
        $this->assertSame($user->id, $service->currentUser()?->id);
    }

    public function test_get_default_address_returns_null_when_user_has_no_addresses(): void
    {
        $service = app(UserServiceInterface::class);
        $user = User::factory()->create();

        $this->assertNull($service->getDefaultAddress($user->id));
    }

    public function test_get_default_address_returns_address_marked_default(): void
    {
        $service = app(UserServiceInterface::class);
        $user = User::factory()->create();

        $default = $this->createAddress($user, ['recipient' => 'Default Home', 'is_default' => true]);
        $this->createAddress($user, ['recipient' => 'Newer Non-Default', 'is_default' => false]);

        $resolved = $service->getDefaultAddress($user->id);

        $this->assertNotNull($resolved);
        $this->assertSame($default->id, $resolved->id);
    }

    public function test_get_default_address_falls_back_to_most_recent_when_none_is_default(): void
    {
        $service = app(UserServiceInterface::class);
        $user = User::factory()->create();

        $this->createAddress($user, ['recipient' => 'Older Address', 'is_default' => false]);
        $latest = $this->createAddress($user, ['recipient' => 'Latest Address', 'is_default' => false]);

        $resolved = $service->getDefaultAddress($user->id);

        $this->assertNotNull($resolved);
        $this->assertSame($latest->id, $resolved->id);
    }

    public function test_checkout_uses_users_default_address(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $category = Category::create(['name' => 'Test Coffee', 'slug' => 'test-coffee']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Test Barako',
            'slug' => 'test-barako',
            'description' => 'Test product',
            'price' => 250,
            'stock' => 10,
            'is_active' => true,
        ]);
        $address = $this->createAddress($customer, [
            'recipient' => 'Juan Shipping',
            'street' => '45 Mabini St',
            'city' => 'Nasugbu',
            'province' => 'Batangas',
            'is_default' => true,
        ]);

        $this->actingAs($customer)
            ->post(route('cart.add', $product), ['quantity' => 1])
            ->assertRedirect(route('cart.index'));

        $this->actingAs($customer)
            ->get(route('checkout.show'))
            ->assertOk()
            ->assertSee('Juan Shipping')
            ->assertSee($address->fullAddress());

        $this->actingAs($customer)
            ->post(route('checkout.store'), ['payment_method' => 'cod'])
            ->assertRedirect(route('orders.index'));

        $order = Order::where('user_id', $customer->id)->latest('id')->firstOrFail();
        $this->assertSame($address->id, $order->address_id);
        $this->assertSame($address->fullAddress(), $order->shipping_address);
    }
}
