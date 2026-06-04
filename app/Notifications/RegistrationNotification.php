<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistrationNotification extends Notification
{
    use Queueable;

    public function __construct(private bool $createdByAdmin = false)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject('Your Task Manager account is ready')
            ->greeting("Hello {$notifiable->name},")
            ->line('Your Task Manager account has been registered successfully.');

        if ($this->createdByAdmin) {
            $message->line('An administrator created this account for you. Please contact your administrator if you need your login password.');
        }

        return $message
            ->action('Login to Task Manager', url('/login'))
            ->line('Thank you for using Task Manager.');
    }
}
