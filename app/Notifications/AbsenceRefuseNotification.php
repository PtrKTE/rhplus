<?php

namespace App\Notifications;

use App\Models\Absence;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AbsenceRefuseNotification extends Notification
{
    use Queueable;

    public function __construct(protected Absence $absence) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $employe = $this->absence->employe;
        $debut   = $this->absence->date_debut->format('d/m/Y');
        $fin     = $this->absence->date_fin->format('d/m/Y');
        $type    = $this->absence->typeAbsence?->libelle ?? 'Absence';
        $commentaire = $this->absence->commentaire_refus ?? 'Aucun commentaire';

        return (new MailMessage)
            ->subject('Votre absence a été refusée')
            ->greeting("Bonjour {$employe->prenoms} {$employe->nom},")
            ->line("Votre absence ({$type}) du {$debut} au {$fin} a été refusée.")
            ->line("**Motif du refus :** {$commentaire}")
            ->action('Consulter mes absences', url('/espace'))
            ->salutation('Cordialement, Le service RH — RHPLUS');
    }
}
