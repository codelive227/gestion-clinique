<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class UserCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $password;

    public function __construct($password)
    {
        $this->password = $password;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Votre compte MediCare Pro')
                    ->greeting('Bonjour ' . $notifiable->name . ' !')
                    ->line('Votre compte utilisateur a été créé avec succès.')
                    ->line('Voici vos identifiants :')
                    ->line('Email : ' . $notifiable->email)
                    ->line('Mot de passe : ' . $this->password)
                    ->action('Se connecter', url('/login'))
                    ->line('Merci d’utiliser MediCare Pro !');
    }
}
