<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TypeAbsenceResource\Pages;
use App\Models\TypeAbsence;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TypeAbsenceResource extends Resource
{
    protected static ?string $model = TypeAbsence::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationGroup = 'Configuration';

    protected static ?string $label = 'Type d\'absence';

    protected static ?string $pluralLabel = 'Types d\'absence';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('code')
                    ->label('Code')
                    ->required()
                    ->maxLength(5),
                Forms\Components\TextInput::make('libelle')
                    ->label('Libellé')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Toggle::make('est_remunere')
                    ->label('Rémunéré'),
                Forms\Components\Toggle::make('justificatif_requis')
                    ->label('Justificatif requis'),
                Forms\Components\Toggle::make('is_active')
                    ->label('Actif')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('libelle')
                    ->label('Libellé')
                    ->searchable(),
                Tables\Columns\IconColumn::make('est_remunere')
                    ->label('Rémunéré')
                    ->boolean(),
                Tables\Columns\IconColumn::make('justificatif_requis')
                    ->label('Justificatif requis')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Actif'),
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
            'index' => Pages\ListTypesAbsence::route('/'),
            'create' => Pages\CreateTypeAbsence::route('/create'),
            'edit' => Pages\EditTypeAbsence::route('/{record}/edit'),
        ];
    }
}
