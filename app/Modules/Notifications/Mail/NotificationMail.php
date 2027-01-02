<?php

namespace App\Modules\Notifications\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/** Shared Blade-based email for all notification templates. */
class NotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $template,
        public array $data = [],
    ) {}

    public function build(): self
    {
        $subjects = [
            'order_placed' => 'We received your order',
            'payment_confirmed' => 'Payment receipt',
            'order_cancelled' => 'Your order has been cancelled',
            'order_shipped' => 'Your order is on its way',
            'stock_low' => 'Low stock alert',
        ];

        return $this->subject($subjects[$this->template] ?? 'Update from '.config('app.name'))
            ->view('notifications::emails.notification');
    }
}
