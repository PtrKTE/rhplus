<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EntrepriseResource\Pages;
use App\Models\Entreprise;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EntrepriseResource extends Resource
{
    protected static ?string $model = Entreprise::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationGroup = 'Configuration';

    protected static ?string $label = 'Entreprise';

    protected static ?string $pluralLabel = 'Entreprises';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Entreprise')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Informations générales')
                            ->schema([
                                Forms\Components\TextInput::make('raison_sociale')
                                    ->label('Raison sociale')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('sigle')
                                    ->label('Sigle')
                                    ->maxLength(50),
                                Forms\Components\Select::make('forme_juridique')
                                    ->label('Forme juridique')
                                    ->options([
                                        'SA' => 'SA',
                                        'SARL' => 'SARL',
                                        'SAS' => 'SAS',
                                        'SCI' => 'SCI',
                                        'EI' => 'EI',
                                    ]),
                                Forms\Components\TextInput::make('capital_social')
                                    ->label('Capital social')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('rccm')
                                    ->label('RCCM')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('num_contribuable')
                                    ->label('N° Contribuable')
                                    ->maxLength(255),
                            ]),
                        Forms\Components\Tabs\Tab::make('Coordonnées')
                            ->schema([
                                Forms\Components\TextInput::make('siege_social')
                                    ->label('Siège social')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('adresse_postale')
                                    ->label('Adresse postale')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('telephone')
                                    ->label('Téléphone')
                                    ->tel()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('email')
                                    ->label('Email')
                                    ->email()
                                    ->maxLength(255),
                            ]),
                        Forms\Components\Tabs\Tab::make('Direction')
                            ->schema([
                                Forms\Components\TextInput::make('representant_legal')
                                    ->label('Représentant légal')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('qualite_representant')
                                    ->label('Qualité du représentant')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('convention_collective')
                                    ->label('Convention collective')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('secteur_activite')
                                    ->label("Secteur d'activité")
                                    ->maxLength(255),
                            ]),
                        Forms\Components\Tabs\Tab::make('Paramètres')
                            ->schema([
                                Forms\Components\FileUpload::make('logo_path')
                                    ->label('Logo')
                                    ->image()
                                    ->directory('logos'),
                                Forms\Components\Toggle::make('is_active')
                                    ->label('Actif')
                                    ->default(true),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sigle')
                    ->label('Sigle')
                    ->searchable(),
                Tables\Columns\TextColumn::make('raison_sociale')
                    ->label('Raison sociale')
                    ->searchable(),
                Tables\Columns\TextColumn::make('telephone')
                    ->label('Téléphone'),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email'),
                Tables\Columns\TextColumn::make('representant_legal')
                    ->label('Représentant légal'),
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
            'index' => Pages\ListEntreprises::route('/'),
            'create' => Pages\CreateEntreprise::route('/create'),
            'edit' => Pages\EditEntreprise::route('/{record}/edit'),
        ];
    }
}
