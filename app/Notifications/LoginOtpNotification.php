<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class LoginOtpNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $code
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('BiblioSchool Login Verification Code')
            ->greeting('Hello!')
            ->line('A login attempt was made on your BiblioSchool account.')
            ->line('Your six-digit verification code is:')
            ->line($this->code)
            ->line('This code expires in 5 minutes.')
            ->line('If you did not attempt to log in, you can ignore this email.');
    }
}