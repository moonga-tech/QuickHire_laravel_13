<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewMessage extends Notification
{
    use Queueable;

    public function __construct(public Message $message) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Message from ' . $this->message->sender->name)
            ->greeting("Hello {$notifiable->name}!")
            ->line("{$this->message->sender->name} sent you a message:")
            ->line("\"{$this->message->body}\"")
            ->action('Reply', url("/bookings/{$this->message->booking_id}/messages"))
            ->line('Thank you for using KitweFixFinder.');
    }

    public function toArray($notifiable): array
    {
        return [
            'message' => "{$this->message->sender->name}: {$this->message->body}",
            'url'     => "/bookings/{$this->message->booking_id}/messages",
        ];
    }
}
