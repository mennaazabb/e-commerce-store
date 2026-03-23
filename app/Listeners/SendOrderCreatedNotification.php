<?php

namespace App\Listeners;

use App\Events\OrderCreated;
use App\Notifications\CustomerOrderNotification;
use App\Notifications\VendorOrderNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendOrderCreatedNotification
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
    public function handle(OrderCreated $event): void
    {
        // $order = $event->order;
        // $vendor = $order->store->user; // من صاحب المتجر؟

        // if ($vendor) {
        //     $vendor->notify(new CustomerOrderNotification($order)); // أرسل له الرسالة
        // }
        $order = $event->order;
        if ($order->user_id) {
            $order->user->notify(new CustomerOrderNotification($order));
        } else {
            $email = $order->addresses()->where('type', 'billing')->value('email');
            if ($email) {
                Notification::route('mail', $email)
                    ->notify(new CustomerOrderNotification($order));
            }
        }

        $vendor = $order->store->user;
        if ($vendor) {
            $vendor->notify(new VendorOrderNotification($order));
        }
    }
}
