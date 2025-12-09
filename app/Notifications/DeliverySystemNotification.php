<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

abstract class DeliverySystemNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $title;
    protected $message;
    protected $category;
    protected $data;

    public function __construct(string $title, string $message, string $category, array $data = [])
    {
        $this->title = $title;
        $this->message = $message;
        $this->category = $category;
        $this->data = $data;
    }

    public function via($notifiable): array
    {
        $channels = ['database'];

        if ($notifiable->wantsEmailNotifications() && $this->shouldSendEmail($notifiable)) {
            $channels[] = 'mail';
        }

        if ($notifiable->wantsPushNotifications() && $this->shouldSendPush($notifiable)) {
            $channels[] = 'broadcast';
        }

        if ($notifiable->wantsSmsNotifications() && $this->shouldSendSms($notifiable)) {
            $channels[] = 'vonage';
        }

        return $channels;
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->title)
            ->line($this->message)
            ->when(isset($this->data['action_url']), function ($mail) {
                return $mail->action($this->data['action_text'] ?? 'View Details', $this->data['action_url']);
            });
    }

    public function toArray($notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'category' => $this->category,
            'data' => $this->data,
        ];
    }

    public function toBroadcast($notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'category' => $this->category,
            'data' => $this->data,
        ];
    }

    public function toVonage($notifiable): array
    {
        return [
            'type' => 'text',
            'from' => config('services.vonage.sms_from'),
            'text' => $this->message,
        ];
    }

    protected function shouldSendEmail($notifiable): bool
    {
        return true;
    }

    protected function shouldSendPush($notifiable): bool
    {
        return true;
    }

    protected function shouldSendSms($notifiable): bool
    {
        return false; // SMS is opt-in by default
    }
}
