<?php
namespace App\Notifications;

use App\Models\Contrat;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AlerteCDDNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Contrat $contrat
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Alerte : Échéance de contrat CDD')
            ->greeting('Bonjour,')
            ->line("Le contrat {$this->contrat->numero_contrat} arrive à échéance le {$this->contrat->date_fin->format('d/m/Y')}.")
            ->line('Veuillez prendre les dispositions nécessaires.')
            ->action('Voir le contrat', url('/'))
            ->salutation('Cordialement, L\'équipe RH');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'contrat_id' => $this->contrat->id,
            'numero_contrat' => $this->contrat->numero_contrat,
            'date_fin' => $this->contrat->date_fin,
        ];
    }
}
