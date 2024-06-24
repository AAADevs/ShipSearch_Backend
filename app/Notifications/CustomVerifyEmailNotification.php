<?php

namespace App\Notifications;

use Carbon\Carbon;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;

class CustomVerifyEmailNotification extends VerifyEmail
{
    use Queueable;
    public $name;
    /**
     * Create a new notification instance.
     */
    public function __construct($name)
    {
        $this->name = $name;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $frontendURL = 'https://staging.shipsearch.com';
        $domains = [
            'http://localhost:3000',
            'http://localhost:8000',
            'http://www.next.shipsearch.com',
            'https://www.next.shipsearch.com',
            'http://next.shipsearch.com',
            'https://next.shipsearch.com',
            'http://shipsearch.com',
            'https://shipsearch.com',
            'http://www.shipsearch.com',
            'https://www.shipsearch.com',
            'http://www.staging.shipsearch.com',
            'https://www.staging.shipsearch.com',
            'http://staging.shipsearch.com',
            'https://staging.shipsearch.com',
        ];

        $url = request()->headers->get('origin');
        foreach ($domains as $d) {
            if (strpos($url, $d) !== false) {
                $frontendURL = $d;
            }
        }
        $url = $frontendURL . "/verify-email?endpoint=" . urlencode($this->verificationUrl($notifiable));
        // $url = URL::temporarySignedRoute(
        //     'verification.verify',
        //     Carbon::now()->addMinutes(Config::get('auth.verification.expire', 60)),
        //     [
        //         'id' => $notifiable->getKey(),//custom User model field
        //         'hash' => sha1($notifiable->getEmailForVerification())
        //     ]
        // );
        $mailData = [
            'brand_name' => 'Ship Search',
            'reset_link' => $url,
            'first_name' => $this->name
        ];
        return (new MailMessage)
            ->markdown('mails.verify-email', $mailData)
            ->subject('Ship Search Email Verification');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray($notifiable): array
    {
        return [
            //
        ];
    }
}
