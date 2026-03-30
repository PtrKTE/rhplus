<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PartenaireResource\Pages;
use App\Models\Partenaire;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PartenaireResource extends Resource
{
    protected static ?string $model = Partenaire::class;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';

    protected static ?string $navigationGroup = 'Configuration';

    protected static ?string $label = 'Partenaire';

    protected static ?string $pluralLabel = 'Partenaires';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('raison_sociale')
                    ->label('Raison sociale')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('pays')
                    ->label('Pays')
                    ->maxLength(255),
                Forms\Components\Textarea::make('adresse')
                    ->label('Adresse')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('telephone')
                    ->label('Téléphone')
                    ->tel()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->maxLength(255),
                Forms\Components\DatePicker::make('date_debut_contrat')
                    ->label('Date début contrat'),
                Forms\Components\DatePicker::make('date_fin_contrat')
                    ->label('Date fin contrat'),
                Forms\Components\Textarea::make('perimetre')
                    ->label('Périmètre')
                    ->columnSpanFull(),
                Forms\Components\Toggle::make('is_active')
                    ->label('Actif')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('raison_sociale')
                    ->label('Raison sociale')
                    ->searchable(),
                Tables\Columns\TextColumn::make('pays')
                    ->label('Pays'),
                Tables\Columns\TextColumn::make('telephone')
                    ->label('Téléphone'),
                Tables\Columns\TextColumn::make('date_fin_contrat')
                    ->label('Fin contrat')
                    ->date(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Actif'),
                Tables\Filters\SelectFilter::make('pays')
                    ->label('Pays'),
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
            'index' => Pages\ListPartenaires::route('/'),
            'create' => Pages\CreatePartenaire::route('/create'),
            'edit' => Pages\EditPartenaire::route('/{record}/edit'),
        ];
    }
}
