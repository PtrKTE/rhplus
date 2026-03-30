<?php
namespace App\Filament\Superviseur\Resources\MonEquipeResource\Pages;

use App\Filament\Superviseur\Resources\MonEquipeResource;
use Filament\Resources\Pages\ListRecords;

class ListMonEquipe extends ListRecords
{
    protected static string $resource = MonEquipeResource::class;

    protected function getHeaderActions(): array { return []; }
}
