<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(public Booking $booking) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $status = ucfirst($this->booking->status);

        return (new MailMessage)
            ->subject("Booking {$status}")
            ->greeting("Hello {$notifiable->name}!")
            ->line("Your booking with {$this->booking->technician->name} has been {$this->booking->status}.")
            ->line("Job: {$this->booking->description}")
            ->action('View Booking', url('/bookings'))
            ->line('Thank you for using KitweFixFinder.');
    }

    public function toArray($notifiable): array
    {
        return [
            'message'    => "Your booking has been {$this->booking->status} by {$this->booking->technician->name}.",
            'booking_id' => $this->booking->id,
            'url'        => '/bookings',
        ];
    }
}
