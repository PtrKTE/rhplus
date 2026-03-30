<?php
namespace App\Filament\Espace\Resources\MesCongesResource\Pages;
use App\Filament\Espace\Resources\MesCongesResource;
use App\Enums\StatutConge;
use Filament\Resources\Pages\CreateRecord;
class CreateMesConge extends CreateRecord {
    protected static string $resource = MesCongesResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array {
        $data['employe_id'] = auth()->user()?->employe_id;
        $data['statut'] = StatutConge::EN_ATTENTE;
        $data['company_id'] = auth()->user()?->company_id;
        return $data;
    }
    protected function getRedirectUrl(): string { return $this->getResource()::getUrl('index'); }
}
