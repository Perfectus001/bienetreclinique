<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConsultationStatusChanged extends Notification
{
    use Queueable;

    public $consultation;
    public $status;

    /**
     * Create a new notification instance.
     */
    public function __construct($consultation, $status)
    {
        //
        $this->consultation = $consultation;
        $this->status = $status;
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
            'title' => 'Changement de statut',
            'message' => "La consultation de l’enfant {$this->consultation->child->first_name} {$this->consultation->child->last_name}, 
                            En date du {$this->consultation->appointment_date}, a été " .
                ($this->status === 'done'
                    ? 'approuvée. Vous pouvez consulter les détails dans votre espace.'
                    : 'annulée.'),
            'consultation_id' => $this->consultation->id,
        ];
    }
}
