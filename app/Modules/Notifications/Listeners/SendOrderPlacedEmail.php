<?php

namespace App\Modules\Notifications\Listeners;

use App\Contracts\NotificationServiceInterface;
use App\Events\OrderPlaced;

class SendOrderPlacedEmail
{
    public function __construct(private NotificationServiceInterface $notifications) {}

    public function handle(OrderPlaced $event): void
    {
        $order = $event->order->loadMissing('items');
        $this->notifications->send($order->user, 'order_placed', [
            'order_id' => $order->id,
            'order_number' => $order->number(),
            'items' => $order->items->map(fn ($item) => [
                'name' => $item->product_name, 'quantity' => $item->quantity, 'unit_price' => (float) $item->unit_price,
                'line_total' => (float) $item->unit_price * $item->quantity,
            ])->all(),
            'total' => (float) $order->total,
        ]);
    }
}
