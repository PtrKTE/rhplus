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
        $this->info('Vérification des échéances de contrats...');

        $service->verifier();

        $this->info('Vérification terminée.');

        return Command::SUCCESS;
    }
}
