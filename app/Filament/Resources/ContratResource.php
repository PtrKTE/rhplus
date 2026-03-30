<?php

namespace App\Filament\Resources;

use App\Enums\StatutContrat;
use App\Enums\TypeContrat;
use App\Filament\Resources\ContratResource\Pages;
use App\Models\Contrat;
use App\Models\Employe;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContratResource extends Resource
{
    protected static ?string $model = Contrat::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Ressources Humaines';

    protected static ?string $label = 'Contrat';

    protected static ?string $pluralLabel = 'Contrats';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Contrat')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Général')
                            ->schema([
                                Forms\Components\Select::make('employe_id')
                                    ->label('Employé')
                                    ->options(fn () => Employe::query()->get()->pluck('nom_complet', 'id'))
                                    ->searchable()
                                    ->required(),
                                Forms\Components\Select::make('type_contrat')
                                    ->label('Type de contrat')
                                    ->options(TypeContrat::class)
                                    ->required()
                                    ->live(),
                                Forms\Components\TextInput::make('numero_contrat')
                                    ->label('Numéro de contrat')
                                    ->disabled()
                                    ->dehydrated(false),
                                Forms\Components\Select::make('partner_id')
                                    ->label('Partenaire')
                                    ->relationship('partenaire', 'raison_sociale')
                                    ->searchable()
                                    ->preload()
                                    ->nullable(),
                                Forms\Components\DatePicker::make('date_debut')
                                    ->label('Date de début')
                                    ->required(),
                                Forms\Components\DatePicker::make('date_fin')
                                    ->label('Date de fin')
                                    ->nullable()
                                    ->hidden(fn (Forms\Get $get): bool => $get('type_contrat') === 'CDI'),
                                Forms\Components\TextInput::make('num_renouvellement')
                                    ->label('Nombre de renouvellements')
                                    ->numeric()
                                    ->default(0),
                                Forms\Components\Select::make('statut')
                                    ->label('Statut')
                                    ->options(StatutContrat::class)
                                    ->default('actif')
                                    ->live(),
                                Forms\Components\TextInput::make('motif_fin')
                                    ->label('Motif de fin')
                                    ->maxLength(255)
                                    ->visible(fn (Forms\Get $get): bool => in_array($get('statut'), ['termine', 'resilie'])),
                                Forms\Components\Select::make('superviseur_id')
                                    ->label('Superviseur')
                                    ->options(fn () => Employe::query()->get()->pluck('nom_complet', 'id'))
                                    ->searchable()
                                    ->nullable(),
                                Forms\Components\Select::make('categorie')
                                    ->label('Catégorie')
                                    ->options(array_combine(range(1, 10), range(1, 10))),
                            ]),

                        Forms\Components\Tabs\Tab::make('Rémunération')
                            ->schema([
                                Forms\Components\Section::make()
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('salaire_base')
                                            ->label('Salaire de base')
                                            ->numeric()
                                            ->prefix('FCFA'),
                                        Forms\Components\TextInput::make('anciennete')
                                            ->label('Ancienneté')
                                            ->numeric()
                                            ->prefix('FCFA'),
                                        Forms\Components\TextInput::make('sursalaire')
                                            ->label('Sursalaire')
                                            ->numeric()
                                            ->prefix('FCFA'),
                                        Forms\Components\TextInput::make('prime_responsabilite')
                                            ->label('Prime de responsabilité')
                                            ->numeric()
                                            ->prefix('FCFA')
                                            ->default(0),
                                        Forms\Components\TextInput::make('prime_logement')
                                            ->label('Prime de logement')
                                            ->numeric()
                                            ->prefix('FCFA')
                                            ->default(0),
                                        Forms\Components\TextInput::make('prime_fonction')
                                            ->label('Prime de fonction')
                                            ->numeric()
                                            ->prefix('FCFA')
                                            ->default(0),
                                        Forms\Components\TextInput::make('autres_primes')
                                            ->label('Autres primes')
                                            ->numeric()
                                            ->prefix('FCFA'),
                                        Forms\Components\TextInput::make('total_brut')
                                            ->label('Total brut')
                                            ->numeric()
                                            ->prefix('FCFA'),
                                        Forms\Components\TextInput::make('nb_parts_igr')
                                            ->label('Nombre de parts IGR')
                                            ->numeric(),
                                        Forms\Components\TextInput::make('retenue_its')
                                            ->label('Retenue ITS')
                                            ->numeric()
                                            ->prefix('FCFA'),
                                        Forms\Components\TextInput::make('retenue_ricf')
                                            ->label('Retenue RICF')
                                            ->numeric()
                                            ->prefix('FCFA'),
                                        Forms\Components\TextInput::make('retenue_cr')
                                            ->label('Retenue CR')
                                            ->numeric()
                                            ->prefix('FCFA'),
                                        Forms\Components\TextInput::make('total_retenues')
                                            ->label('Total retenues')
                                            ->numeric()
                                            ->prefix('FCFA'),
                                        Forms\Components\TextInput::make('premier_net')
                                            ->label('Premier net')
                                            ->numeric()
                                            ->prefix('FCFA'),
                                        Forms\Components\TextInput::make('indemnite_transport')
                                            ->label('Indemnité de transport')
                                            ->numeric()
                                            ->prefix('FCFA')
                                            ->default(30000),
                                        Forms\Components\TextInput::make('salaire_net')
                                            ->label('Salaire net')
                                            ->numeric()
                                            ->prefix('FCFA'),
                                        Forms\Components\TextInput::make('objectif_mensuel')
                                            ->label('Objectif mensuel')
                                            ->numeric()
                                            ->prefix('FCFA'),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Stage')
                            ->visible(fn (Forms\Get $get): bool => in_array($get('type_contrat'), ['STAGE_PRO', 'STAGE_ECOLE']))
                            ->schema([
                                Forms\Components\TextInput::make('indemnite_stage')
                                    ->label('Indemnité de stage')
                                    ->numeric()
                                    ->prefix('FCFA'),
                                Forms\Components\TextInput::make('ecole_nom')
                                    ->label('Nom de l\'école')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('ecole_adresse')
                                    ->label('Adresse de l\'école')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('ecole_representant')
                                    ->label('Représentant de l\'école')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('encadrant_pedagogique')
                                    ->label('Encadrant pédagogique')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('encadrant_technique')
                                    ->label('Encadrant technique')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('contact_encadrant')
                                    ->label('Contact encadrant')
                                    ->maxLength(100),
                            ]),

                        Forms\Components\Tabs\Tab::make('Documents')
                            ->schema([
                                Forms\Components\FileUpload::make('docx_path')
                                    ->label('Document Word')
                                    ->directory('contrats'),
                                Forms\Components\FileUpload::make('pdf_path')
                                    ->label('Document PDF')
                                    ->directory('contrats'),
                                Forms\Components\DatePicker::make('signe_le')
                                    ->label('Signé le'),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('numero_contrat')
                    ->label('N° Contrat')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('employe.nom_complet')
                    ->label('Employé')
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
                    ->badge()
                    ->color(fn ($state): string => match (is_string($state) ? $state : $state->value) {
                        'actif' => 'success',
                        'termine' => 'gray',
                        'resilie' => 'danger',
                        'converti_cdi' => 'info',
                        default => 'gray',
                    }),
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
                    ->label('Statut')
                    ->options(StatutContrat::class),
                Tables\Filters\SelectFilter::make('employe_id')
                    ->label('Employé')
                    ->options(fn () => Employe::orderBy('nom')->get()->pluck('nom_complet', 'id'))
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('generer_docx')
                    ->label('DOCX')
                    ->icon('heroicon-m-document')
                    ->color('info')
                    ->action(function (Contrat $record) {
                        $generator = new \App\Services\ContratGenerator();
                        $path = $generator->generate($record);
                        return response()->download(storage_path('app/public/' . $path));
                    }),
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
            'index' => Pages\ListContrats::route('/'),
            'create' => Pages\CreateContrat::route('/create'),
            'edit' => Pages\EditContrat::route('/{record}/edit'),
        ];
    }
}
