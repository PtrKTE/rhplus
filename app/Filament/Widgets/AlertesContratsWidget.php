<?php

namespace App\Filament\Widgets;

use App\Models\AlerteContrat;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class AlertesContratsWidget extends BaseWidget
{
    protected static ?string $heading = 'Alertes contrats récentes';
    protected static ?int $sort = 4;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                AlerteContrat::query()
                    ->where('is_traitee', false)
                    ->with(['contrat.employe'])
                    ->latest('created_at')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('contrat.employe.nom')
                    ->label('Employé')
                    ->formatStateUsing(fn ($record) => $record->contrat?->employe?->nom_complet ?? '-')
                    ->searchable(),

                Tables\Columns\TextColumn::make('contrat.numero_contrat')
                    ->label('N° Contrat'),

                Tables\Columns\TextColumn::make('contrat.date_fin')
                    ->label('Échéance')
                    ->date('d/m/Y')
                    ->color(fn ($state) => $state && $state->isPast() ? 'danger' : 'warning'),

                Tables\Columns\BadgeColumn::make('type_alerte')
                    ->label('Type')
                    ->colors([
                        'warning' => 'J15',
                        'danger' => fn ($state) => in_array($state, ['J10', 'EXPIRE']),
                    ]),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date alerte')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->actions([
                Tables\Actions\Action::make('traiter')
                    ->label('Marquer traitée')
                    ->icon('heroicon-m-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(fn (AlerteContrat $record) => $record->update(['is_traitee' => true])),
            ])
            ->emptyStateHeading('Aucune alerte en cours')
            ->emptyStateDescription('Tous les contrats sont à jour.')
            ->emptyStateIcon('heroicon-o-check-circle')
            ->paginated(false);
    }
}
