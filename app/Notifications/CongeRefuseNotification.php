<?php
namespace App\Notifications;

use App\Models\Conge;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CongeRefuseNotification extends Notification
{
    use Queueable;

    public function __construct(protected Conge $conge) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $employe = $this->conge->employe;
        $debut = $this->conge->date_debut->format('d/m/Y');
        $fin   = $this->conge->date_fin->format('d/m/Y');

        return (new MailMessage)
            ->subject('Votre demande de congé a été refusée')
            ->greeting("Bonjour {$employe->prenoms} {$employe->nom},")
            ->line("Nous vous informons que votre demande de congé du {$debut} au {$fin} a été refusée.")
            ->line("**Motif du refus :** " . ($this->conge->commentaire_refus ?: 'Non précisé'))
            ->line("Pour toute question, veuillez contacter le service RH.")
            ->action('Consulter mes congés', url('/espace'))
            ->salutation('Cordialement, Le service RH — RHPLUS');
    }
}
