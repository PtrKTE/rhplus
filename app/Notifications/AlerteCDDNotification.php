<?php
namespace App\Notifications;

use App\Models\Contrat;
use App\Enums\TypeAlerte;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AlerteCDDNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Contrat $contrat,
        protected TypeAlerte $typeAlerte
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $employe = $this->contrat->employe;
        $dateFin = $this->contrat->date_fin?->format('d/m/Y') ?? 'N/A';

        $subject = match($this->typeAlerte) {
            TypeAlerte::J15 => "Alerte : Votre contrat expire dans 15 jours",
            TypeAlerte::J10 => "Alerte : Votre contrat expire dans 10 jours",
            TypeAlerte::EXPIRE => "Notification : Votre contrat est arrivé à échéance",
        };

        $message = match($this->typeAlerte) {
            TypeAlerte::J15 => "Votre contrat N° {$this->contrat->numero_contrat} arrive à échéance le {$dateFin}. Veuillez vous rapprocher du service RH.",
            TypeAlerte::J10 => "Rappel urgent : Votre contrat N° {$this->contrat->numero_contrat} expire le {$dateFin}. Merci de contacter le service RH dans les meilleurs délais.",
            TypeAlerte::EXPIRE => "Votre contrat N° {$this->contrat->numero_contrat} est arrivé à échéance le {$dateFin}.",
        };

        return (new MailMessage)
            ->subject($subject)
            ->greeting("Bonjour {$employe->prenoms} {$employe->nom},")
            ->line($message)
            ->line("Type de contrat : {$this->contrat->type_contrat->value}")
            ->line("Poste : " . ($employe->poste->intitule ?? 'N/A'))
            ->action('Accéder à RHPLUS', url('/admin'))
            ->salutation('Cordialement, Le service RH');
    }
}
