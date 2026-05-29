<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WaitlistNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $bookTitle,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('RPLibrary - Slot Buku Waitlist Tersedia')
            ->view('emails.waitlist-notification', [
                'email' => $notifiable->email,
                'bookTitle' => $this->bookTitle,
            ]);
    }
}