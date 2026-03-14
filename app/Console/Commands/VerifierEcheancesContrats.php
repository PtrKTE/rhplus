<?php
namespace App\Console\Commands;

use App\Services\AlerteCDDService;
use Illuminate\Console\Command;

class VerifierEcheancesContrats extends Command
{
    protected $signature = 'contrats:verifier-echeances';

    protected $description = 'Vérifie les échéances des contrats CDD et envoie des alertes';

    public function handle(AlerteCDDService $service): int
    {
        $service->verifier();

        $this->info('Vérification des échéances terminée.');

        return Command::SUCCESS;
    }
}
