<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VendorOrderNotification extends Notification
{
    use Queueable;

    protected $order;

    /**
     * Create a new notification instance.
     */
    public function __construct($order)
    {
        $this->order = $order;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    // public function toMail(object $notifiable): MailMessage
    // {
    //     $trackingUrl = config('app.frontend_url') . "/api/orders/{$this->order->number}?token={$this->order->access_token}";
    //     return (new MailMessage)
    //         ->subject('Order Confirmation - #' . $this->order->number)
    //         ->greeting('Hello ' . ($this->order->shippingAddress->first_name ?? 'Customer') . '!')
    //         ->line('Your order has been successfully placed and is now being processed.')
    //         ->line('Order Number: **' . $this->order->number . '**')
    //         ->action('Track Your Order', $trackingUrl)
    //         ->line('Thank you for shopping with us!');
    // }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title'    => 'New Sale Received!',
            'body'     => "You have a new order #{$this->order->number}",
            'order_id' => $this->order->id,
            'amount'   => $this->order->total, // التاجر يهتم بالمبلغ
            'action'   => 'DASHBOARD_VIEW',
            'url'      => "/orders/{$this->order->number}",
        ];
    }
}
