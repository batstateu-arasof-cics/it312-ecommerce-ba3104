<?php

namespace Tests\Feature\Orders;

use App\Models\User;
use App\Modules\Catalog\Models\Product;
use App\Modules\Orders\Models\Order;
use App\Modules\Shipping\Models\Shipment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Orders team (Group 6) - Must 1: order detail page, owner only */
class OrderDetailTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function customer(): User
    {
        return User::where('email', 'customer@shop.test')->first();
    }

    /** The customer adds a product and checks out with COD; returns the new order. */
    private function placeOrder(User $customer, Product $product, int $quantity = 2): Order
    {
        $this->actingAs($customer)->post(route('cart.add', $product), ['quantity' => $quantity]);
        $this->actingAs($customer)->post(route('checkout.store'), ['payment_method' => 'cod']);

        return Order::where('user_id', $customer->id)->latest('id')->first();
    }

    /** The owner sees items, totals, address and payment status. */
    public function test_owner_sees_items_totals_address_and_payment(): void
    {
        $customer = $this->customer();
        $product = Product::first();
        $order = $this->placeOrder($customer, $product);

        $this->actingAs($customer)->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee($order->number())
            ->assertSee($product->name)
            ->assertSee(number_format($order->total, 2))
            ->assertSee(number_format($order->shipping_fee, 2))
            ->assertSee('Payment')
            ->assertSee('pending') // COD payment starts as pending (Payments team)
            ->assertSee('No tracking yet');
    }

    /** Tracking from the Shipping team shows once there is a shipment. */
    public function test_tracking_number_shows_when_the_order_has_a_shipment(): void
    {
        $customer = $this->customer();
        $order = $this->placeOrder($customer, Product::first());

        Shipment::create([
            'order_id' => $order->id,
            'courier' => 'J&T Express',
            'tracking_number' => 'JT123456789',
            'status' => 'shipped',
            'shipped_at' => now(),
        ]);

        $this->actingAs($customer)->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('JT123456789');
    }

    /** Another customer gets 403 and a guest is sent to login. */
    public function test_only_the_owner_can_open_the_order(): void
    {
        $order = $this->placeOrder($this->customer(), Product::first());
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get(route('orders.show', $order))->assertForbidden();

        auth()->logout();
        $this->get(route('orders.show', $order))->assertRedirect(route('login'));
    }

    /** The order list links each order to its detail page. */
    public function test_order_list_links_to_the_detail_page(): void
    {
        $customer = $this->customer();
        $order = $this->placeOrder($customer, Product::first());

        $this->actingAs($customer)->get(route('orders.index'))
            ->assertOk()
            ->assertSee(route('orders.show', $order), false);
    }
}
