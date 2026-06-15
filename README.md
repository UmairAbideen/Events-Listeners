# ⚡ Laravel 10 Events & Listeners

This project demonstrates how to implement **Events and Listeners** in Laravel 10. Events allow you to separate business logic from your controllers by triggering actions when something happens in your application.

Instead of placing all logic inside a controller, Laravel Events make your code cleaner, more organized, and easier to maintain.

---

## ❓ Why Use Events & Listeners?

Events and Listeners are useful when:

* You want to keep controllers clean and lightweight.
* Multiple actions need to happen after a single event.
* You want to decouple application logic.
* You need to send emails, notifications, or update data after an action.
* You plan to move tasks to queues for better performance.

For example:

When an order is placed:

* Send confirmation email
* Update inventory
* Generate invoice
* Notify admin

Instead of writing everything in the controller, you trigger an event and let listeners handle the rest.

---

## 🧩 What This Project Contains

✅ Order creation functionality

✅ Custom Event (`OrderPlaced`)

✅ Custom Listener (`SendOrderConfirmation`)

✅ Event registration in EventServiceProvider

✅ Event dispatching from controller

✅ Example order placement route

✅ Clean separation of business logic

---

## 🛠️ Tech Stack

| Tool         | Purpose                    |
| ------------ | -------------------------- |
| Laravel 10   | PHP Framework              |
| Eloquent ORM | Database Operations        |
| Events       | Application Event Handling |
| Listeners    | Event Response Logic       |
| MySQL        | Database                   |

---

# 🚀 Important Steps

## 1️⃣ Create Event

Generate an event:

```bash
php artisan make:event OrderPlaced
```

This creates:

```text
app/Events/OrderPlaced.php
```

Update the event:

```php
namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderPlaced
{
    use Dispatchable, SerializesModels;

    public $order;

    public function __construct($order)
    {
        $this->order = $order;
    }
}
```

---

## 2️⃣ Create Listener

Generate a listener:

```bash
php artisan make:listener SendOrderConfirmation --event=OrderPlaced
```

This creates:

```text
app/Listeners/SendOrderConfirmation.php
```

Example:

```php
namespace App\Listeners;

use App\Events\OrderPlaced;

class SendOrderConfirmation
{
    public function handle(OrderPlaced $event): void
    {
        $order = $event->order;

        // Example:
        // Send email
        // Update inventory
        // Notify admin
    }
}
```

---

## 3️⃣ Register Event & Listener

Open:

```text
app/Providers/EventServiceProvider.php
```

Add:

```php
protected $listen = [
    \App\Events\OrderPlaced::class => [
        \App\Listeners\SendOrderConfirmation::class,
    ],
];
```

---

## 4️⃣ Create Order Route

```php
use App\Http\Controllers\OrderController;

Route::get('/order', [OrderController::class, 'placeOrder']);
```

---

## 5️⃣ Dispatch Event from Controller

```php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Events\OrderPlaced;

class OrderController extends Controller
{
    public function placeOrder()
    {
        $order = Order::create([
            'order_no' => 123,
            'order_date' => now(),
            'amount' => 24000,
        ]);

        event(new OrderPlaced($order));

        return response()->json([
            'message' => 'Order placed successfully!'
        ]);
    }
}
```

---

## 6️⃣ Verify Listener Execution

Inside Listener:

```php
public function handle(OrderPlaced $event): void
{
    logger('Order confirmation listener executed.');
}
```

Check:

```text
storage/logs/laravel.log
```

You should see:

```text
Order confirmation listener executed.
```

---

## 7️⃣ Multiple Listeners for One Event

Laravel allows multiple listeners for a single event.

Example:

```php
protected $listen = [
    OrderPlaced::class => [
        SendOrderConfirmation::class,
        UpdateInventory::class,
        GenerateInvoice::class,
        NotifyAdmin::class,
    ],
];
```

When the event fires, all listeners execute automatically.

---

## 8️⃣ Queue Listeners (Recommended)

For tasks like sending emails:

```php
use Illuminate\Contracts\Queue\ShouldQueue;

class SendOrderConfirmation implements ShouldQueue
{
    public function handle(OrderPlaced $event)
    {
        //
    }
}
```

Run queue worker:

```bash
php artisan queue:work
```

This improves application performance by processing tasks in the background.

---

## 📋 Event Flow

```text
User Visits /order
        │
        ▼
OrderController
        │
        ▼
Order Created
        │
        ▼
OrderPlaced Event Fired
        │
        ▼
SendOrderConfirmation Listener
        │
        ▼
Email / Notification / Other Tasks
```

---

## 📌 Useful Commands

```bash
# Create Event
php artisan make:event OrderPlaced

# Create Listener
php artisan make:listener SendOrderConfirmation --event=OrderPlaced

# View Registered Events
php artisan event:list

# Clear Cache
php artisan optimize:clear

# Start Queue Worker
php artisan queue:work

# Start Development Server
php artisan serve
```

---

## 🎯 Key Takeaway

Events and Listeners help keep your Laravel applications clean, scalable, and maintainable by separating business logic from controllers. They are especially useful when multiple actions need to occur after a single event, such as order processing, notifications, and background jobs.
