<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;

class LowStockNotification extends Notification
{
    use Queueable;

    private $product;

    public function __construct($product)
    {
        $this->product = $product;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'remaining_amount' => $this->product->amount,
            'message' => 'The product "' . $this->product->name . '" is low on stock.'
        ];
    }

    // public function toBroadcast($notifiable)
    // {
    //     return new BroadcastMessage([
    //         'product_id' => $this->product->id,
    //         'product_name' => $this->product->name,
    //         'remaining_amount' => $this->product->amount,
    //         'message' => 'The product "' . $this->product->name . '" is low on stock.'
    //     ]);
    // }
}
