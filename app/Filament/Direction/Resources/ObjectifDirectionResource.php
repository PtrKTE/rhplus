<?php

namespace App\Filament\Direction\Resources;

use App\Filament\Direction\Resources\ObjectifDirectionResource\Pages;
use App\Models\ObjectifCommercial;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ObjectifDirectionResource extends Resource
{
    protected static ?string $model = ObjectifCommercial::class;

    protected static ?string $slug = 'objectifs';

    protected static ?string $label = 'Objectif commercial';

    protected static ?string $pluralLabel = 'Objectifs commerciaux';

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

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
                Tables\Columns\TextColumn::make('employe.nom_complet')
                    ->label('Employé')
                    ->searchable(['employes.nom', 'employes.prenoms']),
                Tables\Columns\TextColumn::make('periode')
                    ->sortable(),
                Tables\Columns\TextColumn::make('produit')
                    ->searchable(),
                Tables\Columns\TextColumn::make('zone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('objectif_fcfa')
                    ->label('Objectif')
                    ->money('XOF')
                    ->sortable(),
                Tables\Columns\TextColumn::make('realise_fcfa')
                    ->label('Réalisé')
                    ->money('XOF')
                    ->sortable(),
                Tables\Columns\TextColumn::make('taux_realisation')
                    ->label('Taux')
                    ->suffix(' %')
                    ->sortable(),
                Tables\Columns\IconColumn::make('alerte_faute')
                    ->label('Alerte')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('annee')
                    ->label('Année')
                    ->options(fn () => ObjectifCommercial::query()
                        ->distinct()
                        ->orderByDesc('annee')
                        ->pluck('annee', 'annee')
                        ->toArray()),
                Tables\Filters\SelectFilter::make('employe_id')
                    ->label('Employé')
                    ->relationship('employe', 'nom'),
            ])
            ->defaultSort('annee', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListObjectifs::route('/'),
        ];
    }
}
