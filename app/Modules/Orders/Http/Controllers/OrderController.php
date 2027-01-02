<?php

namespace App\Modules\Orders\Http\Controllers;

use App\Contracts\OrderServiceInterface;
use App\Contracts\ShippingServiceInterface;
use App\Http\Controllers\Controller;
use App\Modules\Orders\Models\Order;
use App\Modules\Payments\Models\Payment;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)->latest()->paginate(10);

        return view('orders::index', compact('orders'));
    }

    /** Order detail page (Must 1): items, totals, address, payment status and tracking. Owner only. */
    public function show(Request $request, Order $order, ShippingServiceInterface $shipping)
    {
        // another customer's order is hidden behind a 403
        abort_unless((int) $order->user_id === $request->user()->id, 403);

        $order->load('items');

        // the latest payment row for this order (Payments team's table, read only for display)
        $payment = Payment::where('order_id', $order->id)->latest('id')->first();

        // tracking comes from the Shipping team through their interface (null until shipped)
        $shipment = $shipping->getTracking($order->id);

        return view('orders::show', compact('order', 'payment', 'shipment'));
    }

    /** Customer cancels their own order while it is still pending (Must 2). */
    public function cancel(Request $request, Order $order, OrderServiceInterface $orders)
    {
        abort_unless((int) $order->user_id === $request->user()->id, 403);

        // customers may only cancel before payment; paid orders go through the admin
        if ($order->status !== Order::PENDING) {
            return back()->with('error', 'Only pending orders can be cancelled.');
        }

        // updateStatus() checks the transition and fires OrderCancelled
        $orders->updateStatus($order->id, Order::CANCELLED);

        return redirect()->route('orders.show', $order)->with('success', 'Order '.$order->number().' cancelled.');
    }
}
