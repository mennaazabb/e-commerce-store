<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use function PHPUnit\Framework\isInstanceOf;

class CustomerOrderNotification extends Notification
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
        if ($notifiable instanceof User) {
            return ['database', 'mail'];
        } else {
            return ['mail'];
        }
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $trackingUrl = config('app.frontend_url') . "/orders/{$this->order->number}?token={$this->order->access_token}";
        return (new MailMessage)
            ->subject('Order Confirmation - #' . $this->order->number)
            ->from('no-reply@wesal-store.ps', 'WESAL Store')
            ->greeting("Hello " . ($notifiable->name ?? $this->order->billingAddress->first_name ?? 'Customer'))->line('Your order has been successfully placed and is now being processed.')
            ->line('Order Number: **' . $this->order->number . '**')
            ->action('Track Your Order', $trackingUrl)
            ->line('Thank you for shopping with us!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title'    => 'New Order Created',
            'body'     => "Your order #{$this->order->number} has been placed successfully.",
            'order_id' => $this->order->id,
            'order_number'   => $this->order->number,
            'url'      => "/orders/{$this->order->number}",
            'action'   => 'ORDER_VIEW'
        ];
    }
}
