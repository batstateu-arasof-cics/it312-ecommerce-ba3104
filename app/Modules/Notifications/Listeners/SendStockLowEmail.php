<?php

namespace App\Modules\Notifications\Listeners;

use App\Contracts\NotificationServiceInterface;
use App\Events\StockLow;
use App\Models\User;

class SendStockLowEmail
{
    public function __construct(private NotificationServiceInterface $notifications) {}

    public function handle(StockLow $event): void
    {
        $product = $event->product;
        $data = ['product_id' => $product->id, 'product_name' => $product->name, 'stock' => $product->stock];

        User::where('role', 'admin')->each(fn (User $admin) =>
            $this->notifications->send($admin, 'stock_low', $data)
        );
    }
}
