<?php

namespace App\Modules\Shipping\Http\Controllers;

use App\Events\OrderShipped;
use App\Http\Controllers\Controller;
use App\Modules\Shipping\Models\Shipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminShipmentController extends Controller
{
    public function index(): View
    {
        $shipments = Shipment::with('order.user')->latest()->paginate(15);

        return view('shipping::admin.shipments', compact('shipments'));
    }

    public function ship(Request $request, Shipment $shipment): RedirectResponse
    {
        $validated = $request->validate([
            'courier' => ['required', 'string', 'max:100'],
            'tracking_number' => ['required', 'string', 'max:120'],
        ]);

        if ($shipment->status !== 'preparing') {
            return back()->with('error', 'Only shipments that are still preparing can be marked as shipped.');
        }

        $shipment->update([
            ...$validated,
            'status' => 'shipped',
            'shipped_at' => now(),
        ]);

        OrderShipped::dispatch($shipment->fresh('order.user'));

        return back()->with('success', 'Shipment marked as shipped. The customer has been notified.');
    }

    public function deliver(Shipment $shipment): RedirectResponse
    {
        if ($shipment->status !== 'shipped') {
            return back()->with('error', 'Only shipped orders can be marked as delivered.');
        }

        $shipment->update(['status' => 'delivered', 'delivered_at' => now()]);
        $order = $shipment->order;
        if ($order && $order->canTransitionTo(\App\Modules\Orders\Models\Order::COMPLETED)) {
            $order->update(['status' => \App\Modules\Orders\Models\Order::COMPLETED]);
        }

        return back()->with('success', 'Shipment marked as delivered.');
    }
}
