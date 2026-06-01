<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingReceived extends Notification
{
    use Queueable;

    public function __construct(public Booking $booking) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Booking Request')
            ->greeting("Hello {$notifiable->name}!")
            ->line("{$this->booking->client->name} has sent you a booking request.")
            ->line("Job: {$this->booking->description}")
            ->when($this->booking->scheduled_at, fn($m) =>
                $m->line("Scheduled: {$this->booking->scheduled_at->format('D, d M Y \a\t H:i')}")
            )
            ->action('View Booking', url('/bookings'))
            ->line('Please accept or decline the request.');
    }

    public function toArray($notifiable): array
    {
        return [
            'message'    => "{$this->booking->client->name} sent you a booking request.",
            'booking_id' => $this->booking->id,
            'url'        => '/bookings',
        ];
    }
}
