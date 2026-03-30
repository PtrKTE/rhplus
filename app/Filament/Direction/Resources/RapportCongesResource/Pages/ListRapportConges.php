<?php
namespace App\Filament\Direction\Resources\RapportCongesResource\Pages;

use App\Filament\Direction\Resources\RapportCongesResource;
use Filament\Resources\Pages\ListRecords;

class ListRapportConges extends ListRecords
{
    protected static string $resource = RapportCongesResource::class;

    protected function getHeaderActions(): array { return []; }
}
