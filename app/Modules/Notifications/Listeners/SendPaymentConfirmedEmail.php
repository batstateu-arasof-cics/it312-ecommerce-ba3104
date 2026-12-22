<?php

namespace App\Modules\Notifications\Listeners;

use App\Contracts\NotificationServiceInterface;
use App\Events\PaymentConfirmed;

class SendPaymentConfirmedEmail
{
    public function __construct(private NotificationServiceInterface $notifications) {}

    public function handle(PaymentConfirmed $event): void
    {
        $payment = $event->payment->loadMissing('order.items', 'order.user');
        $order = $payment->order;
        $this->notifications->send($order->user, 'payment_confirmed', [
            'order_number' => $order->number(), 'payment_method' => $payment->method,
            'reference' => $payment->gateway_reference, 'amount' => (float) $payment->amount,
            'paid_at' => optional($payment->paid_at)->toDateTimeString(),
        ]);
    }
}
