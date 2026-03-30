<?php

namespace App\Filament\Superviseur\Resources;

use App\Enums\StatutConge;
use App\Filament\Superviseur\Resources\CongeEquipeResource\Pages;
use App\Models\Conge;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CongeEquipeResource extends Resource
{
    protected static ?string $model = Conge::class;

    protected static ?string $slug = 'conges-equipe';

    protected static ?string $navigationIcon = 'heroicon-o-sun';

    protected static ?string $label = 'Congé équipe';

    protected static ?string $pluralLabel = 'Congés équipe';

    protected static ?string $navigationLabel = 'Congés équipe';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $employeId = auth()->user()?->employe_id;

        return parent::getEloquentQuery()
            ->whereHas('employe', fn ($q) => $q->where('superviseur_id', $employeId));
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('date_debut', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('employe.nom_complet')
                    ->label('Employé')
                    ->searchable(['nom', 'prenoms']),
                Tables\Columns\TextColumn::make('date_debut')
                    ->label('Date début')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_fin')
                    ->label('Date fin')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('nb_jours')
                    ->label('Nb jours')
                    ->sortable(),
                Tables\Columns\TextColumn::make('motif')
                    ->label('Motif')
                    ->limit(40),
                Tables\Columns\TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->color(fn ($state): string => match (is_string($state) ? $state : $state->value) {
                        'en_attente' => 'warning',
                        'approuve_manager' => 'info',
                        'approuve_rh' => 'success',
                        'refuse' => 'danger',
                        'annule' => 'gray',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->label('Statut')
                    ->options(StatutConge::class),
            ])
            ->actions([
                Tables\Actions\Action::make('approuver')
                    ->label('Approuver')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Approuver la demande de congé')
                    ->modalDescription('Confirmez-vous l\'approbation de cette demande de congé ?')
                    ->visible(fn (Conge $record): bool => $record->statut === StatutConge::EN_ATTENTE)
                    ->action(function (Conge $record): void {
                        $record->update([
                            'statut' => StatutConge::APPROUVE_MANAGER,
                            'valide_manager_id' => auth()->id(),
                            'valide_manager_le' => now(),
                        ]);

                        Notification::make()
                            ->title('Congé approuvé')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('refuser')
                    ->label('Refuser')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Refuser la demande de congé')
                    ->form([
                        Forms\Components\Textarea::make('commentaire_refus')
                            ->label('Motif du refus')
                            ->required()
                            ->maxLength(500),
                    ])
                    ->visible(fn (Conge $record): bool => $record->statut === StatutConge::EN_ATTENTE)
                    ->action(function (Conge $record, array $data): void {
                        $record->update([
                            'statut' => StatutConge::REFUSE,
                            'commentaire_refus' => $data['commentaire_refus'],
                        ]);

                        Notification::make()
                            ->title('Congé refusé')
                            ->success()
                            ->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCongeEquipe::route('/'),
        ];
    }
}
