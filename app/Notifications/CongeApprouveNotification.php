<?php
namespace App\Notifications;

use App\Models\Conge;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CongeApprouveNotification extends Notification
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
        $jours = $this->conge->nb_jours;

        return (new MailMessage)
            ->subject('Votre demande de congé a été approuvée')
            ->greeting("Bonjour {$employe->prenoms} {$employe->nom},")
            ->line("Nous avons le plaisir de vous informer que votre demande de congé a été approuvée par le service RH.")
            ->line("**Période :** du {$debut} au {$fin} ({$jours} jour(s))")
            ->line("**Motif :** " . ($this->conge->motif ?: 'Non précisé'))
            ->action('Consulter mes congés', url('/espace'))
            ->salutation('Cordialement, Le service RH — RHPLUS');
    }
}
