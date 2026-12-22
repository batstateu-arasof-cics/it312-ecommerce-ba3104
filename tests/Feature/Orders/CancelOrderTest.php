<?php

namespace Tests\Feature\Orders;

use App\Contracts\OrderServiceInterface;
use App\Events\OrderCancelled;
use App\Models\User;
use App\Modules\Catalog\Models\Product;
use App\Modules\Orders\Models\Order;
use Illuminate\Support\Facades\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

/** Orders team (Group 6) - Must 2: cancel a pending order, updateStatus() enforces the allowed changes */
class CancelOrderTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function customer(): User
    {
        return User::where('email', 'customer@shop.test')->first();
    }

    /** The customer adds a product and checks out with COD; returns the new order. */
    private function placeOrder(User $customer): Order
    {
        $this->actingAs($customer)->post(route('cart.add', Product::first()), ['quantity' => 1]);
        $this->actingAs($customer)->post(route('checkout.store'), ['payment_method' => 'cod']);

        return Order::where('user_id', $customer->id)->latest('id')->first();
    }

    /** Cancelling a pending order sets it to cancelled and fires OrderCancelled once. */
    public function test_customer_can_cancel_a_pending_order(): void
    {
        $customer = $this->customer();
        $order = $this->placeOrder($customer);
        Event::fake([OrderCancelled::class]);

        $this->actingAs($customer)->post(route('orders.cancel', $order))
            ->assertRedirect(route('orders.show', $order));

        $this->assertSame(Order::CANCELLED, $order->fresh()->status);
        Event::assertDispatchedTimes(OrderCancelled::class, 1);
    }

    /** A paid order cannot be cancelled by the customer and nothing is fired. */
    public function test_customer_cannot_cancel_a_paid_order(): void
    {
        $customer = $this->customer();
        $order = $this->placeOrder($customer);
        $order->update(['status' => Order::PAID]);
        Event::fake([OrderCancelled::class]);

        $this->actingAs($customer)->post(route('orders.cancel', $order))
            ->assertSessionHas('error');

        $this->assertSame(Order::PAID, $order->fresh()->status);
        Event::assertNotDispatched(OrderCancelled::class);
    }

    /** Another customer cannot cancel someone else's order. */
    public function test_other_customers_cannot_cancel_the_order(): void
    {
        $order = $this->placeOrder($this->customer());

        $this->actingAs(User::factory()->create())->post(route('orders.cancel', $order))->assertForbidden();

        $this->assertSame(Order::PENDING, $order->fresh()->status);
    }

    /** The detail page shows the cancel button only while the order is pending. */
    public function test_cancel_button_shows_only_for_pending_orders(): void
    {
        $customer = $this->customer();
        $order = $this->placeOrder($customer);

        $this->actingAs($customer)->get(route('orders.show', $order))->assertSee('Cancel order');

        $order->update(['status' => Order::SHIPPED]);
        $this->actingAs($customer)->get(route('orders.show', $order))->assertDontSee('Cancel order');
    }

    /** updateStatus() refuses a change that is not in Order::TRANSITIONS, e.g. shipped -> pending. */
    public function test_update_status_refuses_an_invalid_transition(): void
    {
        $order = $this->placeOrder($this->customer());
        $order->update(['status' => Order::SHIPPED]);

        $this->expectException(InvalidArgumentException::class);

        try {
            app(OrderServiceInterface::class)->updateStatus($order->id, Order::PENDING);
        } finally {
            $this->assertSame(Order::SHIPPED, $order->fresh()->status);
        }
    }

    /** updateStatus() allows a valid change and only fires OrderCancelled for cancel. */
    public function test_update_status_allows_valid_transitions(): void
    {
        $order = $this->placeOrder($this->customer());
        Event::fake([OrderCancelled::class]);
        $service = app(OrderServiceInterface::class);

        $service->updateStatus($order->id, Order::PAID);
        Event::assertNotDispatched(OrderCancelled::class);

        $service->updateStatus($order->id, Order::CANCELLED);
        Event::assertDispatched(OrderCancelled::class, fn ($e) => $e->order->id === $order->id);
        $this->assertSame(Order::CANCELLED, $order->fresh()->status);
    }
}
