<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Events\OrderPlaced;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function placeOrder()
    {
        // Order placement logic
        $order = Order::create([
            'order_no' => 123,
            'order_date' => '2024-08-20 06:01:42',
            'amount' => 24000,
        ]);

        // Trigger the event
        event(new OrderPlaced($order));

        return response()->json(['message' => 'Order placed successfully!']);
    }
}
