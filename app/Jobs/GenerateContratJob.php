<?php
namespace App\Jobs;

use App\Models\Contrat;
use App\Services\ContratGenerator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateContratJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Contrat $contrat
    ) {}

    public function handle(ContratGenerator $generator): void
    {
        $generator->generate($this->contrat);
    }
}
