<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VerificationEmailNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $verifyUrl,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('RPLibrary - Verification Email')
            ->view('emails.verify-email', [
                'email' => $notifiable->email,
                'verifyUrl' => $this->verifyUrl,
            ]);
    }
}