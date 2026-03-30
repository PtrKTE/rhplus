<?php

namespace App\Filament\Widgets;

use App\Models\Contrat;
use App\Enums\StatutContrat;
use App\Enums\TypeContrat;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Carbon\Carbon;

class ContratsExpirantsWidget extends BaseWidget
{
    protected static ?string $heading = 'Contrats expirant dans 30 jours';
    protected static ?int $sort = 5;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Contrat::query()
                    ->where('statut', StatutContrat::ACTIF)
                    ->where('type_contrat', TypeContrat::CDD)
                    ->whereNotNull('date_fin')
                    ->where('date_fin', '<=', Carbon::today()->addDays(30))
                    ->where('date_fin', '>=', Carbon::today())
                    ->with('employe')
                    ->orderBy('date_fin')
            )
            ->columns([
                Tables\Columns\TextColumn::make('employe.nom')
                    ->label('Employé')
                    ->formatStateUsing(fn ($record) => $record->employe?->nom_complet ?? '-'),

                Tables\Columns\TextColumn::make('numero_contrat')
                    ->label('N° Contrat'),

                Tables\Columns\TextColumn::make('date_fin')
                    ->label('Échéance')
                    ->date('d/m/Y'),

                Tables\Columns\TextColumn::make('jours_restants')
                    ->label('J restants')
                    ->getStateUsing(fn ($record) => Carbon::today()->diffInDays($record->date_fin, false))
                    ->badge()
                    ->color(fn ($state) => $state <= 10 ? 'danger' : 'warning'),
            ])
            ->emptyStateHeading('Aucun contrat expirant')
            ->emptyStateDescription('Aucun CDD n\'expire dans les 30 prochains jours.')
            ->emptyStateIcon('heroicon-o-check-circle')
            ->paginated(false);
    }
}
