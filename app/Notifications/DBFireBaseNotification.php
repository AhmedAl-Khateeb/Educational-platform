<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DBFireBaseNotification extends Notification
{
    use Queueable;


    public $title_ar;
    public $title_en;
    public $body_ar;
    public $body_en;

    public $auction_id;
    public $price;
    public $name;
    public $type;


    public function __construct($title_ar = null, $body_ar = null, $title_en = null, $body_en = null, $auction_id = null, $name = null, $price = null, $type = null)
    {
        $this->title_ar = $title_ar;
        $this->title_en = $title_en;
        $this->body_ar = $body_ar;
        $this->body_en = $body_en;
        $this->auction_id = $auction_id;
        $this->name = $name;
        $this->price = $price;
        $this->type = $type;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title_ar' => $this->title_ar,
            'title_en' => $this->title_en,
            'body_ar' => $this->body_ar,
            'body_en' => $this->body_en,
            'name' => $this->name,
            'price' => $this->price,
            'message'  => $this->body_en,
        ];
    }


    public function toMail($notifiable)
    {
        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject($this->title_en ?? $this->title_ar ?? 'Notification')
            ->line($this->body_en ?? $this->body_ar ?? '');
    }

    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
