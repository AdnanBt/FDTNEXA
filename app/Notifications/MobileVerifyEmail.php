<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class MobileVerifyEmail extends Notification
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $verificationUrl = URL::temporarySignedRoute(
            'api.auth.email.verify',
            now()->addMinutes(
                (int) config('auth.verification.expire', 60)
            ),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );

        return (new MailMessage)
            ->subject('Verify your FDTNexa email address')
            ->greeting('Welcome to FDTNexa!')
            ->line('Thank you for creating your FDTNexa account.')
            ->line('Please verify your email address to complete your registration.')
            ->action('Verify Email Address', $verificationUrl)
            ->line(
    'This verification link expires in '
    . config('auth.verification.expire', 60)
    . ' minutes.'
)
            ->line('If you did not create this account, you can ignore this email.');
    }
}
