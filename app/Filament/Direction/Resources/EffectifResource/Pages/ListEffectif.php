<?php
namespace App\Filament\Direction\Resources\EffectifResource\Pages;

use App\Filament\Direction\Resources\EffectifResource;
use Filament\Resources\Pages\ListRecords;

class ListEffectif extends ListRecords
{
    protected static string $resource = EffectifResource::class;

    protected function getHeaderActions(): array { return []; }
}
