<?php

namespace App\Filament\Direction\Resources;

use App\Enums\StatutContrat;
use App\Enums\TypeContrat;
use App\Filament\Direction\Resources\ContratDirectionResource\Pages;
use App\Models\Contrat;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContratDirectionResource extends Resource
{
    protected static ?string $model = Contrat::class;

    protected static ?string $slug = 'contrats';

    protected static ?string $label = 'Contrat';

    protected static ?string $pluralLabel = 'Contrats';

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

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
                Tables\Columns\TextColumn::make('numero_contrat')
                    ->label('N° Contrat')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('employe.nom_complet')
                    ->label('Employé')
                    ->searchable(['employes.nom', 'employes.prenoms']),
                Tables\Columns\BadgeColumn::make('type_contrat')
                    ->label('Type')
                    ->colors([
                        'success' => TypeContrat::CDI->value,
                        'warning' => TypeContrat::CDD->value,
                        'info' => TypeContrat::STAGE_PRO->value,
                        'gray' => TypeContrat::STAGE_ECOLE->value,
                    ]),
                Tables\Columns\TextColumn::make('date_debut')
                    ->label('Début')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_fin')
                    ->label('Fin')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('statut')
                    ->colors([
                        'success' => StatutContrat::ACTIF->value,
                        'gray' => StatutContrat::TERMINE->value,
                        'danger' => StatutContrat::RESILIE->value,
                        'info' => StatutContrat::CONVERTI_CDI->value,
                    ]),
                Tables\Columns\TextColumn::make('salaire_net')
                    ->label('Salaire net')
                    ->money('XOF')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type_contrat')
                    ->label('Type de contrat')
                    ->options(TypeContrat::class),
                Tables\Filters\SelectFilter::make('statut')
                    ->options(StatutContrat::class),
            ])
            ->defaultSort('date_debut', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContrats::route('/'),
        ];
    }
}
