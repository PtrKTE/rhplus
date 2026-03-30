<?php

namespace App\Filament\Espace\Resources;

use App\Filament\Espace\Resources\MesAbsencesResource\Pages;
use App\Models\Absence;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MesAbsencesResource extends Resource
{
    protected static ?string $model = Absence::class;

    protected static ?string $slug = 'mes-absences';

    protected static ?string $label = 'Mon absence';

    protected static ?string $pluralLabel = 'Mes absences';

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    protected static ?int $navigationSort = 5;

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
            ->defaultSort('date_debut', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('typeAbsence.libelle')
                    ->label('Type')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_debut')
                    ->label('Date début')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_fin')
                    ->label('Date fin')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('nb_jours')
                    ->label('Jours')
                    ->sortable(),
                Tables\Columns\TextColumn::make('statut')
                    ->label('Statut')
                    ->badge(),
            ])
            ->actions([])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMesAbsences::route('/'),
        ];
    }
}
