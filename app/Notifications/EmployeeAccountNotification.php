<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class EmployeeAccountNotification extends Notification
{
    protected $user;
    protected $password;

    public function __construct($user,$password)
    {
        $this->user = $user;
        $this->password = $password;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Employee Account Created')
            ->greeting('Hello '.$this->user->name)
            ->line('Your employee account has been created.')
            ->line('Username: '.$this->user->email)
            ->line('Password: '.$this->password)
            ->action('Login Here', url('/login'))
            ->line('Thank you.');
    }
}