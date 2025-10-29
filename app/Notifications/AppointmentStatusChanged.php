<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentStatusChanged extends Notification
{
    use Queueable;

    public $appointment;
    public $status;

    /**
     * Create a new notification instance.
     */
    public function __construct($appointment, $status)
    {
        //
        $this->appointment = $appointment;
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
            'message' => "Votre rendez-vous prévu pour la date **{$this->appointment->date_appointment}** a été " .
                        ($this->status === 'done' 
                            ? 'approuvé. Vous pouvez maintenant télécharger la fiche du rendez-vous.' 
                            : 'annulé. Veuillez contacter le centre pour plus d’informations.'),
            'appointment_id' => $this->appointment->id,
            'status' => $this->status,
        ];
    }
}
