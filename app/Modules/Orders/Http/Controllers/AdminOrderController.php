<?php

namespace App\Modules\Orders\Http\Controllers;

use App\Contracts\OrderServiceInterface;
use App\Http\Controllers\Controller;
use App\Modules\Orders\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

/** Admin order management (Must 3). Routes use the auth + admin middleware. */
class AdminOrderController extends Controller
{
    /** Every order, newest first, with the customer's name. */
    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(20);

        return view('orders::admin.index', compact('orders'));
    }

    /** Changes an order's status through updateStatus(), so the allowed changes and events apply. */
    public function updateStatus(Request $request, Order $order, OrderServiceInterface $orders)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ]);

        try {
            $orders->updateStatus($order->id, $data['status']);
        } catch (InvalidArgumentException $e) {
            // e.g. shipped -> pending: show the reason instead of an error page
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Order '.$order->number().' is now '.$data['status'].'.');
    }
}
