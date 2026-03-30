<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PosteResource\Pages;
use App\Models\Poste;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PosteResource extends Resource
{
    protected static ?string $model = Poste::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationGroup = 'Organisation';

    protected static ?string $label = 'Poste';

    protected static ?string $pluralLabel = 'Postes';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('intitule')
                    ->label('Intitulé')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('categorie')
                    ->label('Catégorie')
                    ->options(
                        collect(range(1, 10))->mapWithKeys(fn ($i) => [$i => (string) $i])->toArray()
                    ),
                Forms\Components\TextInput::make('niveau')
                    ->label('Niveau')
                    ->maxLength(255),
                Forms\Components\TextInput::make('salaire_base')
                    ->label('Salaire de base')
                    ->numeric()
                    ->prefix('FCFA'),
                Forms\Components\Toggle::make('is_active')
                    ->label('Actif')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('intitule')
                    ->label('Intitulé')
                    ->searchable(),
                Tables\Columns\TextColumn::make('categorie')
                    ->label('Catégorie'),
                Tables\Columns\TextColumn::make('salaire_base')
                    ->label('Salaire de base')
                    ->money('XOF'),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean(),
                Tables\Columns\TextColumn::make('employes_count')
                    ->label('Employés')
                    ->counts('employes'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Actif'),
                Tables\Filters\SelectFilter::make('categorie')
                    ->label('Catégorie')
                    ->options(
                        collect(range(1, 10))->mapWithKeys(fn ($i) => [$i => (string) $i])->toArray()
                    ),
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
            'index' => Pages\ListPostes::route('/'),
            'create' => Pages\CreatePoste::route('/create'),
            'edit' => Pages\EditPoste::route('/{record}/edit'),
        ];
    }
}
