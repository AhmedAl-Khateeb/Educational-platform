<?php

namespace App\Notifications;

use App\Enums\UserStatusEnum;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class UserStatusChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $status;

    public function __construct($status)
    {
        $this->status = $status;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toDatabase($notifiable)
    {
        $statusLabel = UserStatusEnum::from($this->status)->label();
        return [
            'title' => 'تم تحديث الحالة',
            'body'  => "تم تحديث حالتك إلى: {$statusLabel}",
            'message' => "تم تحديث حالتك إلى: {$statusLabel}", // لو حابب تحافظ على message كمان
        ];
    }


    public function toMail($notifiable)
    {
        $statusLabel = UserStatusEnum::from($this->status)->label();

        return (new MailMessage)
            ->subject('تم تحديث الحالة')
            ->greeting("مرحباً {$notifiable->name}")
            ->line("تم تحديث حالتك إلى: {$statusLabel}")
            ->line('يمكنك متابعة حالة حسابك من خلال التطبيق.');
    }
}
