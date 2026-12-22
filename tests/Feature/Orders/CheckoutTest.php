<?php

namespace Tests\Feature\Orders;

use App\Contracts\OrderServiceInterface;
use App\Models\User;
use App\Modules\Catalog\Models\Product;
use App\Modules\Orders\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

/** Orders team (Group 6) - Must 4: stock re-check at checkout, totals and empty cart */
class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function customer(): User
    {
        return User::where('email', 'customer@shop.test')->first();
    }

    /** Subtotal, voucher discount, shipping fee and total are saved on the order, with one row per item. */
    public function test_order_totals_are_correct(): void
    {
        $customer = $this->customer();
        [$first, $second] = Product::where('stock', '>=', 10)->take(2)->get();

        $this->actingAs($customer)->post(route('cart.add', $first), ['quantity' => 2]);
        $this->actingAs($customer)->post(route('cart.add', $second), ['quantity' => 1]);
        $this->actingAs($customer)->post(route('checkout.store'), ['payment_method' => 'cod', 'voucher_code' => 'WELCOME10']);

        $order = Order::where('user_id', $customer->id)->with('items')->first();
        $subtotal = $first->price * 2 + $second->price;
        $discount = round($subtotal * 0.10, 2); // WELCOME10 = 10% off (Vouchers starter)

        $this->assertEquals($subtotal, (float) $order->subtotal);
        $this->assertEquals($discount, (float) $order->discount);
        $this->assertEquals(150, (float) $order->shipping_fee); // Shipping team default fee
        $this->assertEquals($subtotal - $discount + 150, (float) $order->total);
        $this->assertSame('WELCOME10', $order->voucher_code);
        $this->assertCount(2, $order->items);
        $this->assertEquals($first->price, (float) $order->items->firstWhere('product_id', $first->id)->unit_price);
    }

    /** Checking out with an empty cart goes back to the cart with a message and makes no order. */
    public function test_empty_cart_cannot_be_checked_out(): void
    {
        $customer = $this->customer();

        $this->actingAs($customer)->get(route('checkout.show'))->assertRedirect(route('cart.index'));
        $this->actingAs($customer)->post(route('checkout.store'), ['payment_method' => 'cod'])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', 'Your cart is empty.');

        $this->assertDatabaseCount('orders', 0);
    }

    /** createFromCart() itself also refuses an empty cart. */
    public function test_create_from_cart_throws_for_an_empty_cart(): void
    {
        $this->expectException(RuntimeException::class);

        app(OrderServiceInterface::class)->createFromCart($this->customer()->id, ['payment_method' => 'cod']);
    }

    /** A cart asking for more than the stock blocks the order, keeps the cart and leaves the stock alone. */
    public function test_order_is_blocked_when_stock_ran_out(): void
    {
        $customer = $this->customer();
        $product = Product::where('name', 'Sagada Coffee 500g')->first(); // seeded with 3

        // add all 3 (the Cart team refuses more than the stock), then the stock drops to 2
        $this->actingAs($customer)->post(route('cart.add', $product), ['quantity' => 3]);
        $product->update(['stock' => 2]); // someone else bought 1 meanwhile

        $this->actingAs($customer)->post(route('checkout.store'), ['payment_method' => 'cod'])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', fn ($message) => str_contains($message, 'Sagada Coffee 500g'));

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('cart_items', 1);
        $this->assertSame(2, $product->fresh()->stock);
    }

    /** Stock that drops after the item went into the cart is caught at checkout. */
    public function test_stock_is_checked_again_right_before_placing_the_order(): void
    {
        $customer = $this->customer();
        $product = Product::where('stock', '>=', 10)->first();

        $this->actingAs($customer)->post(route('cart.add', $product), ['quantity' => 2]);
        $this->actingAs($customer)->get(route('checkout.show'))->assertOk();

        $product->update(['stock' => 1]); // another customer bought the rest meanwhile

        $this->actingAs($customer)->post(route('checkout.store'), ['payment_method' => 'cod'])
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseCount('orders', 0);
    }

    /** A product that was deactivated after it went into the cart cannot be ordered. */
    public function test_deactivated_product_blocks_the_order(): void
    {
        $customer = $this->customer();
        $product = Product::where('stock', '>=', 10)->first();

        $this->actingAs($customer)->post(route('cart.add', $product), ['quantity' => 1]);
        $product->update(['is_active' => false]);

        $this->actingAs($customer)->post(route('checkout.store'), ['payment_method' => 'cod'])
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseCount('orders', 0);
    }

    /** Exactly the stock that is left can still be ordered. */
    public function test_ordering_exactly_the_remaining_stock_works(): void
    {
        $customer = $this->customer();
        $product = Product::where('name', 'Sagada Coffee 500g')->first(); // seeded with 3

        $this->actingAs($customer)->post(route('cart.add', $product), ['quantity' => 3]);
        $this->actingAs($customer)->post(route('checkout.store'), ['payment_method' => 'cod'])
            ->assertRedirect(route('orders.index'));

        $this->assertDatabaseCount('orders', 1);
        $this->assertSame(0, $product->fresh()->stock);
    }
}
