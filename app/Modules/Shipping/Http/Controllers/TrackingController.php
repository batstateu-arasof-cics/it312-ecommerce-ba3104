<?php

namespace App\Modules\Shipping\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Orders\Models\Order;
use App\Modules\Shipping\Models\Shipment;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function show(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 403, 'You can only view tracking for your own orders.');

        $shipment = Shipment::where('order_id', $order->id)->firstOrFail();

        return view('shipping::tracking', compact('order', 'shipment'));
    }
}
