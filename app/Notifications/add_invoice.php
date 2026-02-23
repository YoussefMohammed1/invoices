<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class add_invoice extends Notification
{
    use Queueable;
    private $invoice_id;
    public $name;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($invoice_id, $name)
    {
        $this->invoice_id = $invoice_id;
        $this->name = $name;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }


    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            "invoice_id" => $this->invoice_id,
            "name" => $this->name
        ];
    }
}
