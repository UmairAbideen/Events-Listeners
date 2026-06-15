<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendOrderConfirmation
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderPlaced $event): void
    {
        // Logic to send an order confirmation email
        $order = $event->order;
        logger('Order Number: '.$order->order_no);
        // Example: Mail::to($order->user->email)->send(new OrderConfirmationMail($order));
    }
}
