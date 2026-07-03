<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use App\Services\EmailProducer;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->interceptVerifyEmail();
        $this->interceptResetPassword();
    }

    protected function interceptVerifyEmail(): void
    {
        VerifyEmail::toMailUsing(function ($notifiable, string $verificationUrl) {

            $mail = (new MailMessage)
                ->subject('Verify Email Address')
                ->line('Please click the button below to verify your email address.')
                ->action('Verify Email Address', $verificationUrl)
                ->line('If you did not create an account, no further action is required.');

            $html = view(
                'vendor.notifications.email',
                $mail->toArray()
            )->render();

            EmailProducer::critical([
                'to_email'  => $notifiable->email,
                'to_name'   => $notifiable->name ?? null,
                'subject'   => 'Verify Email Address',
                'body_html' => $html,
            ]);

            // Stop Laravel SMTP
            return null;
        });
    }

    protected function interceptResetPassword(): void
    {
        ResetPassword::toMailUsing(function ($notifiable, string $token) {

            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            $mail = (new MailMessage)
                ->subject('Reset Password Notification')
                ->line('You are receiving this email because we received a password reset request for your account.')
                ->action('Reset Password', $url)
                ->line('If you did not request a password reset, no further action is required.');

            $html = view(
                'vendor.notifications.email',
                $mail->toArray()
            )->render();

            EmailProducer::critical([
                'to_email'  => $notifiable->email,
                'to_name'   => $notifiable->name ?? null,
                'subject'   => 'Reset Password Notification',
                'body_html' => $html,
            ]);

            return null;
        });
    }
}
