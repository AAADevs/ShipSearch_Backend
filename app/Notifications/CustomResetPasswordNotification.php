<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomResetPasswordNotification extends Notification
{
    use Queueable;
    public $token;
    public $name;
    /**
     * Create a new notification instance.
     */
    public function __construct($token, $name)
    {
        $this->token = $token;
        $this->name = $name;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $frontendURL = 'https://portal.shipsearch.com';
        $domains = [
            'http://192.168.100.41:3000',
            'http://10.94.0.59:3000',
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
            'http://portal.shipsearch.com',
            'https://portal.shipsearch.com',
            'http://dev-web.shipsearch.com',
            'https://dev-web.shipsearch.com',
        ];

        $url = request()->headers->get('origin');
        foreach ($domains as $d) {
            if (strpos($url, $d) !== false) {
                $frontendURL = $d;
            }
        }

        $mailData = [
            'brand_name' => 'Ship Search',
            'reset_link' => $frontendURL . "/password-reset?email={$notifiable->getEmailForPasswordReset()}&rc={$this->token}",
            'first_name' => $this->name
        ];
        return (new MailMessage)
            ->markdown('mails.password-reset', $mailData)
            ->subject('Ship Search Password Reset Request');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
