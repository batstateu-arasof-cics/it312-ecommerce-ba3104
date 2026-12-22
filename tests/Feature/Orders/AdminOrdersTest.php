<?php

namespace Tests\Feature\Orders;

use App\Events\OrderCancelled;
use App\Models\User;
use App\Modules\Catalog\Models\Product;
use App\Modules\Orders\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

/** Orders team (Group 6) - Must 3: admin order list with a status dropdown */
class AdminOrdersTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function admin(): User
    {
        return User::where('email', 'admin@shop.test')->first();
    }

    private function customer(): User
    {
        return User::where('email', 'customer@shop.test')->first();
    }

    /** The customer adds a product and checks out with COD; returns the new order. */
    private function placeOrder(): Order
    {
        $customer = $this->customer();
        $this->actingAs($customer)->post(route('cart.add', Product::first()), ['quantity' => 1]);
        $this->actingAs($customer)->post(route('checkout.store'), ['payment_method' => 'cod']);

        return Order::where('user_id', $customer->id)->latest('id')->first();
    }

    /** The admin sees every order with its customer and only the allowed next statuses. */
    public function test_admin_sees_orders_with_allowed_statuses(): void
    {
        $order = $this->placeOrder();

        $this->actingAs($this->admin())->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($order->number())
            ->assertSee('Juan Dela Cruz')
            ->assertSee('value="paid"', false)
            ->assertSee('value="cancelled"', false)
            ->assertDontSee('value="shipped"', false); // pending cannot jump to shipped
    }

    /** Picking a status in the dropdown saves it through updateStatus(). */
    public function test_admin_can_move_an_order_to_an_allowed_status(): void
    {
        $order = $this->placeOrder();

        $this->actingAs($this->admin())
            ->patch(route('admin.orders.status', $order), ['status' => Order::PAID])
            ->assertSessionHas('success');

        $this->assertSame(Order::PAID, $order->fresh()->status);
    }

    /** An invalid change is refused with a message and the status stays the same. */
    public function test_admin_cannot_make_an_invalid_change(): void
    {
        $order = $this->placeOrder();

        $this->actingAs($this->admin())
            ->patch(route('admin.orders.status', $order), ['status' => Order::COMPLETED])
            ->assertSessionHas('error');

        $this->assertSame(Order::PENDING, $order->fresh()->status);
    }

    /** Cancelling from the admin page fires OrderCancelled, like a customer cancel. */
    public function test_admin_cancel_fires_order_cancelled(): void
    {
        $order = $this->placeOrder();
        Event::fake([OrderCancelled::class]);

        $this->actingAs($this->admin())
            ->patch(route('admin.orders.status', $order), ['status' => Order::CANCELLED]);

        Event::assertDispatched(OrderCancelled::class);
    }

    /** Customers get 403 on the page and the dropdown; guests go to login. */
    public function test_only_admins_can_manage_orders(): void
    {
        $order = $this->placeOrder();

        $this->actingAs($this->customer())->get(route('admin.orders.index'))->assertForbidden();
        $this->actingAs($this->customer())
            ->patch(route('admin.orders.status', $order), ['status' => Order::PAID])
            ->assertForbidden();
        $this->assertSame(Order::PENDING, $order->fresh()->status);

        auth()->logout();
        $this->get(route('admin.orders.index'))->assertRedirect(route('login'));
    }
}
