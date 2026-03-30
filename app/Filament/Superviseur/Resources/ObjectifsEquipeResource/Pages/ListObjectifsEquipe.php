<?php
namespace App\Filament\Superviseur\Resources\ObjectifsEquipeResource\Pages;

use App\Filament\Superviseur\Resources\ObjectifsEquipeResource;
use Filament\Resources\Pages\ListRecords;

class ListObjectifsEquipe extends ListRecords
{
    protected static string $resource = ObjectifsEquipeResource::class;

    protected function getHeaderActions(): array { return []; }
}
