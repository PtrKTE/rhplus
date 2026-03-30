<?php

namespace App\Filament\Superviseur\Resources;

use App\Enums\StatutAbsence;
use App\Filament\Superviseur\Resources\AbsenceEquipeResource\Pages;
use App\Models\Absence;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AbsenceEquipeResource extends Resource
{
    protected static ?string $model = Absence::class;

    protected static ?string $slug = 'absences-equipe';

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    protected static ?string $label = 'Absence équipe';

    protected static ?string $pluralLabel = 'Absences équipe';

    protected static ?string $navigationLabel = 'Absences équipe';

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
                Tables\Columns\TextColumn::make('typeAbsence.libelle')
                    ->label('Type d\'absence'),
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
                Tables\Columns\TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->color(fn ($state): string => match (is_string($state) ? $state : $state->value) {
                        'valide' => 'success',
                        'injustifie' => 'danger',
                        'en_attente' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->label('Statut')
                    ->options(StatutAbsence::class),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAbsenceEquipe::route('/'),
        ];
    }
}
