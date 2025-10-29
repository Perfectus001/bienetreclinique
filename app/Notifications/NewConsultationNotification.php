<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewConsultationNotification extends Notification
{
    use Queueable;

    protected $consultation;

    /**
     * Create a new notification instance.
     */
    public function __construct($consultation)
    {
        //
        $this->consultation = $consultation;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');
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
            'title' => 'Nouvelle consultation enregistrée',
            'message' => "Une nouvelle consultation a été créée pour l’enfant **{$this->consultation->child->first_name} {$this->consultation->child->last_name}**. 
                            Sous la responsabilité du tuteur **{$this->consultation->child->guardian->full_name}**, 
                            ayant pour numéro identifiant **#{$this->consultation->child->guardian->identification_number}**.",
            'consultation_id' => $this->consultation->id,
        ];
    }
}
