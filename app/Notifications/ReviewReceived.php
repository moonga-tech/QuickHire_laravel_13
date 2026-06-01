<?php

namespace App\Notifications;

use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReviewReceived extends Notification
{
    use Queueable;

    public function __construct(public Review $review) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('You received a new review!')
            ->greeting("Hello {$notifiable->name}!")
            ->line("{$this->review->client->name} left you a {$this->review->rating}-star review.")
            ->when($this->review->comment, fn($m) =>
                $m->line("Comment: \"{$this->review->comment}\"")
            )
            ->action('View Profile', url('/profile'))
            ->line('Keep up the great work!');
    }

    public function toArray($notifiable): array
    {
        return [
            'message' => "{$this->review->client->name} left you a {$this->review->rating}-star review.",
            'url'     => '/profile',
        ];
    }
}
