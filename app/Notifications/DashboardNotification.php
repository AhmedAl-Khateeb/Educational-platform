<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Helpers\SendNotificationHelper;
use Illuminate\Notifications\Messages\MailMessage;

class DashboardNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $message;

    public function __construct($message)
    {
        $this->message = $message;
    }

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase($notifiable): array
    {
        // جرب تجيب التوكن من أي موديل عنده fcm_token
        if (isset($notifiable->fcm_token) && $notifiable->fcm_token) {
            $data = [
                'title_ar' => 'إشعار جديد',
                'body_ar' => $this->message,
                'title_en' => 'New Notification',
                'body_en' => $this->message,
                'title' => 'إشعار جديد',
                'body' => $this->message,
            ];

            try {
                (new SendNotificationHelper())->sendNotification($data, [$notifiable->fcm_token]);
            } catch (\Exception $e) {
                \Log::error('FCM Error in DashboardNotification: ' . $e->getMessage());
            }
        }

        return [
            'message'   => $this->message,
            'title_ar'  => 'إشعار جديد',
            'body_ar'   => $this->message,
            'title_en'  => 'New Notification',
            'body_en'   => $this->message,
        ];
    }

    public function toMail($notifiable)
    {
        \Log::info("Sending DashboardNotification mail to: " . $notifiable->email);

        return (new MailMessage)
            ->subject('إشعار جديد من النظام')
            ->greeting('مرحبًا ' . ($notifiable->name ?? 'مسؤول'))
            ->line($this->message)
            ->line('شكرًا لاستخدامك منصتنا!');
    }
}
