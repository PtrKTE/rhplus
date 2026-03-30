<?php

namespace App\Filament\Espace\Resources;

use App\Filament\Espace\Resources\MesContratsResource\Pages;
use App\Models\Contrat;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MesContratsResource extends Resource
{
    protected static ?string $model = Contrat::class;

    protected static ?string $slug = 'mes-contrats';

    protected static ?string $label = 'Mon contrat';

    protected static ?string $pluralLabel = 'Mes contrats';

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('employe_id', auth()->user()?->employe_id);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('numero_contrat')
                    ->label('N° Contrat')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type_contrat')
                    ->label('Type')
                    ->badge(),
                Tables\Columns\TextColumn::make('date_debut')
                    ->label('Date début')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_fin')
                    ->label('Date fin')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('statut')
                    ->label('Statut')
                    ->badge(),
                Tables\Columns\TextColumn::make('salaire_net')
                    ->label('Salaire net')
                    ->money('XOF')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMesContrats::route('/'),
        ];
    }
}
