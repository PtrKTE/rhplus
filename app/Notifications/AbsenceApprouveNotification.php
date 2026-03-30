<?php

namespace App\Notifications;

use App\Models\Absence;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AbsenceApprouveNotification extends Notification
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
        $jours   = $this->absence->nb_jours;
        $type    = $this->absence->typeAbsence?->libelle ?? 'Absence';

        return (new MailMessage)
            ->subject('Votre absence a été approuvée')
            ->greeting("Bonjour {$employe->prenoms} {$employe->nom},")
            ->line("Votre absence ({$type}) a été approuvée par le service RH.")
            ->line("**Période :** du {$debut} au {$fin} ({$jours} jour(s))")
            ->action('Consulter mes absences', url('/espace'))
            ->salutation('Cordialement, Le service RH — RHPLUS');
    }
}
