<?php

namespace Tests\Feature\Cart;

use App\Models\User;
use App\Modules\Cart\Models\CartItem;
use App\Modules\Cart\Models\WishlistItem;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartWishlistTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(int $stock = 5): Product
    {
        $category = Category::create(['name' => 'Coffee', 'slug' => 'coffee']);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Test Product',
            'slug' => 'test-product-'.uniqid(),
            'description' => 'Test',
            'price' => 100,
            'stock' => $stock,
            'is_active' => true,
        ]);
    }

    public function test_cart_add_rejects_quantity_exceeding_stock(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct(2);

        $this->actingAs($user)
            ->from(route('catalog.index'))
            ->post(route('cart.add', $product), ['quantity' => 3])
            ->assertRedirect(route('catalog.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_cart_update_checks_stock_and_owner(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $product = $this->makeProduct(2);
        $item = CartItem::create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 1]);

        $this->actingAs($user)
            ->from(route('cart.index'))
            ->patch(route('cart.update', $item), ['quantity' => 5])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error');
        $this->assertSame(1, $item->fresh()->quantity);

        $this->actingAs($other)
            ->patch(route('cart.update', $item), ['quantity' => 1])
            ->assertForbidden();
    }

    public function test_cart_remove_deletes_item(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct(5);
        $item = CartItem::create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 1]);

        $this->actingAs($user)
            ->delete(route('cart.remove', $item))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('cart_items', ['id' => $item->id]);
    }

    public function test_wishlist_toggle_adds_and_removes_item(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct(5);

        $this->actingAs($user)
            ->from(route('catalog.show', $product))
            ->post(route('wishlist.toggle', $product))
            ->assertRedirect(route('catalog.show', $product))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('wishlist_items', ['user_id' => $user->id, 'product_id' => $product->id]);

        $this->actingAs($user)
            ->from(route('wishlist.index'))
            ->post(route('wishlist.toggle', $product))
            ->assertRedirect(route('wishlist.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('wishlist_items', ['user_id' => $user->id, 'product_id' => $product->id]);
    }

    public function test_wishlist_page_lists_items(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct(5);
        WishlistItem::create(['user_id' => $user->id, 'product_id' => $product->id]);

        $this->actingAs($user)
            ->get(route('wishlist.index'))
            ->assertOk()
            ->assertSee('Your wishlist')
            ->assertSee($product->name);
    }

    public function test_product_page_shows_wishlist_button_and_nav_link(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct(5);

        $this->actingAs($user)
            ->get(route('catalog.show', $product))
            ->assertOk()
            ->assertSee('Add to wishlist')
            ->assertSee(route('wishlist.toggle', $product))
            ->assertSee(route('wishlist.index'));

        $this->actingAs($user)
            ->post(route('wishlist.toggle', $product));

        $this->actingAs($user)
            ->get(route('catalog.show', $product))
            ->assertOk()
            ->assertSee('Remove from wishlist');
    }
}
