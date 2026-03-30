<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ObjectifCommercialResource\Pages;
use App\Models\Employe;
use App\Models\ObjectifCommercial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ObjectifCommercialResource extends Resource
{
    protected static ?string $model = ObjectifCommercial::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationGroup = 'Commercial';

    protected static ?string $label = 'Objectif commercial';

    protected static ?string $pluralLabel = 'Objectifs commerciaux';

    public static function form(Form $form): Form
    {
        return $form
            ->columns(2)
            ->schema([
                Forms\Components\Select::make('employe_id')
                    ->label('Employé')
                    ->options(fn () => Employe::query()->get()->pluck('nom_complet', 'id'))
                    ->searchable()
                    ->required(),
                Forms\Components\TextInput::make('periode')
                    ->label('Période')
                    ->maxLength(100),
                Forms\Components\Select::make('mois')
                    ->label('Mois')
                    ->options([
                        1 => 'Janvier', 2 => 'Février', 3 => 'Mars',
                        4 => 'Avril', 5 => 'Mai', 6 => 'Juin',
                        7 => 'Juillet', 8 => 'Août', 9 => 'Septembre',
                        10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre',
                    ]),
                Forms\Components\TextInput::make('annee')
                    ->label('Année')
                    ->numeric()
                    ->default(now()->year),
                Forms\Components\TextInput::make('produit')
                    ->label('Produit')
                    ->maxLength(255),
                Forms\Components\TextInput::make('zone')
                    ->label('Zone')
                    ->maxLength(255),
                Forms\Components\TextInput::make('objectif_fcfa')
                    ->label('Objectif')
                    ->numeric()
                    ->prefix('FCFA'),
                Forms\Components\TextInput::make('realise_fcfa')
                    ->label('Réalisé')
                    ->numeric()
                    ->prefix('FCFA'),
                Forms\Components\TextInput::make('taux_realisation')
                    ->label('Taux de réalisation')
                    ->numeric()
                    ->suffix('%')
                    ->disabled()
                    ->dehydrated(false),
                Forms\Components\Toggle::make('alerte_faute')
                    ->label('Alerte faute'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('annee', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('employe.nom_complet')
                    ->label('Employé')
                    ->searchable(),
                Tables\Columns\TextColumn::make('periode')
                    ->label('Période')
                    ->sortable(),
                Tables\Columns\TextColumn::make('produit')
                    ->label('Produit'),
                Tables\Columns\TextColumn::make('zone')
                    ->label('Zone'),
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
                    ->sortable()
                    ->color(fn ($state): string => match (true) {
                        $state >= 100 => 'success',
                        $state >= 75 => 'info',
                        $state >= 50 => 'warning',
                        default => 'danger',
                    }),
                Tables\Columns\IconColumn::make('alerte_faute')
                    ->label('Alerte')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('annee')
                    ->label('Année')
                    ->options(fn () => ObjectifCommercial::query()
                        ->distinct()
                        ->pluck('annee', 'annee')
                        ->toArray()
                    ),
                Tables\Filters\SelectFilter::make('employe_id')
                    ->label('Employé')
                    ->options(fn () => Employe::orderBy('nom')->get()->pluck('nom_complet', 'id'))
                    ->searchable(),
                Tables\Filters\TernaryFilter::make('alerte_faute')
                    ->label('Alerte faute'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListObjectifsCommerciaux::route('/'),
            'create' => Pages\CreateObjectifCommercial::route('/create'),
            'edit' => Pages\EditObjectifCommercial::route('/{record}/edit'),
        ];
    }
}
