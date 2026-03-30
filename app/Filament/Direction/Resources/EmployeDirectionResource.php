<?php

namespace App\Filament\Direction\Resources;

use App\Enums\StatutEmploye;
use App\Filament\Direction\Resources\EmployeDirectionResource\Pages;
use App\Models\Direction;
use App\Models\Employe;
use App\Models\Poste;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EmployeDirectionResource extends Resource
{
    protected static ?string $model = Employe::class;

    protected static ?string $slug = 'employes';

    protected static ?string $label = 'Employé';

    protected static ?string $pluralLabel = 'Employés';

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('matricule')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nom')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('prenoms')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('poste.intitule')
                    ->label('Poste')
                    ->sortable(),
                Tables\Columns\TextColumn::make('direction.libelle')
                    ->label('Direction')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('statut')
                    ->colors([
                        'success' => StatutEmploye::ACTIF->value,
                        'warning' => StatutEmploye::ESSAI->value,
                        'info' => StatutEmploye::STAGE_PRO->value,
                        'gray' => StatutEmploye::STAGE_ECOLE->value,
                        'danger' => StatutEmploye::SORTI->value,
                        'primary' => StatutEmploye::SUSPENDU->value,
                    ]),
                Tables\Columns\TextColumn::make('date_embauche')
                    ->label("Date d'embauche")
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->options(StatutEmploye::class),
                Tables\Filters\SelectFilter::make('direction_id')
                    ->label('Direction')
                    ->relationship('direction', 'libelle'),
                Tables\Filters\SelectFilter::make('poste_id')
                    ->label('Poste')
                    ->relationship('poste', 'intitule'),
            ])
            ->defaultSort('nom');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEmployes::route('/'),
        ];
    }
}
