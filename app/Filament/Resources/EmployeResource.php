<?php

namespace App\Filament\Resources;

use App\Enums\Genre;
use App\Enums\StatutEmploye;
use App\Exports\EmployesPdfExport;
use App\Filament\Resources\EmployeResource\Pages;
use App\Imports\EmployesImport;
use App\Models\Employe;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Maatwebsite\Excel\Facades\Excel;

class EmployeResource extends Resource
{
    protected static ?string $model = Employe::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationGroup = 'Ressources Humaines';

    protected static ?string $label = 'Employé';

    protected static ?string $pluralLabel = 'Employés';

    protected static ?string $recordTitleAttribute = 'nom';

    public static function getGloballySearchableAttributes(): array
    {
        return ['matricule', 'nom', 'prenoms'];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Employé')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Identité')
                            ->schema([
                                Forms\Components\Section::make('Informations personnelles')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('matricule')
                                            ->label('Matricule')
                                            ->required()
                                            ->disabled(fn (string $operation): bool => $operation === 'edit')
                                            ->dehydrated()
                                            ->maxLength(50),
                                        Forms\Components\TextInput::make('nom')
                                            ->label('Nom')
                                            ->required()
                                            ->maxLength(255),
                                        Forms\Components\TextInput::make('prenoms')
                                            ->label('Prénoms')
                                            ->required()
                                            ->maxLength(255),
                                        Forms\Components\Select::make('genre')
                                            ->label('Genre')
                                            ->options(Genre::class),
                                        Forms\Components\DatePicker::make('date_naissance')
                                            ->label('Date de naissance'),
                                        Forms\Components\TextInput::make('lieu_naissance')
                                            ->label('Lieu de naissance')
                                            ->maxLength(255),
                                        Forms\Components\TextInput::make('nationalite')
                                            ->label('Nationalité')
                                            ->default('Ivoirienne')
                                            ->maxLength(100),
                                        Forms\Components\Select::make('situation_familiale')
                                            ->label('Situation familiale')
                                            ->options([
                                                'Célibataire' => 'Célibataire',
                                                'Marié(e)' => 'Marié(e)',
                                                'Divorcé(e)' => 'Divorcé(e)',
                                                'Veuf/Veuve' => 'Veuf/Veuve',
                                            ]),
                                        Forms\Components\TextInput::make('nb_enfants')
                                            ->label('Nombre d\'enfants')
                                            ->numeric(),
                                        Forms\Components\FileUpload::make('photo_path')
                                            ->label('Photo')
                                            ->image()
                                            ->avatar()
                                            ->directory('photos')
                                            ->imageEditor()
                                            ->circleCropper(),
                                    ]),
                                Forms\Components\Section::make('Pièces d\'identité')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('cni_numero')
                                            ->label('Numéro CNI')
                                            ->maxLength(100),
                                        Forms\Components\DatePicker::make('cni_date')
                                            ->label('Date CNI'),
                                    ]),
                                Forms\Components\Section::make('Filiation')
                                    ->schema([
                                        Forms\Components\TextInput::make('filiation_pere')
                                            ->label('Père')
                                            ->maxLength(255),
                                        Forms\Components\TextInput::make('filiation_mere')
                                            ->label('Mère')
                                            ->maxLength(255),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Contact')
                            ->schema([
                                Forms\Components\Section::make()
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('telephone')
                                            ->label('Téléphone')
                                            ->tel()
                                            ->minLength(10)
                                            ->maxLength(10)
                                            ->placeholder('0712345678')
                                            ->extraInputAttributes([
                                                'maxlength'   => '10',
                                                'inputmode'   => 'numeric',
                                                'pattern'     => '[0-9]*',
                                                'oninput'     => "this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)",
                                            ])
                                            ->rule('regex:/^[0-9]{10}$/')
                                            ->validationMessages([
                                                'regex'      => 'Le numéro doit contenir exactement 10 chiffres.',
                                                'min_length' => 'Le numéro doit contenir exactement 10 chiffres.',
                                                'max_length' => 'Le numéro ne doit pas dépasser 10 chiffres.',
                                            ]),
                                        Forms\Components\TextInput::make('telephone2')
                                            ->label('Téléphone 2')
                                            ->tel()
                                            ->minLength(10)
                                            ->maxLength(10)
                                            ->placeholder('0712345678')
                                            ->extraInputAttributes([
                                                'maxlength'   => '10',
                                                'inputmode'   => 'numeric',
                                                'pattern'     => '[0-9]*',
                                                'oninput'     => "this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)",
                                            ])
                                            ->rule('regex:/^[0-9]{10}$/')
                                            ->validationMessages([
                                                'regex' => 'Le numéro doit contenir exactement 10 chiffres.',
                                            ]),
                                        Forms\Components\TextInput::make('email_perso')
                                            ->label('Email personnel')
                                            ->email()
                                            ->maxLength(255),
                                        Forms\Components\TextInput::make('email_pro')
                                            ->label('Email professionnel')
                                            ->email()
                                            ->maxLength(255),
                                        Forms\Components\Textarea::make('adresse')
                                            ->label('Adresse')
                                            ->columnSpanFull(),
                                    ]),
                                Forms\Components\Section::make('Contact d\'urgence')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('contact_urgence_nom')
                                            ->label('Nom complet')
                                            ->maxLength(255),
                                        Forms\Components\TextInput::make('contact_urgence_tel')
                                            ->label('Téléphone')
                                            ->tel()
                                            ->minLength(10)
                                            ->maxLength(10)
                                            ->placeholder('0712345678')
                                            ->extraInputAttributes([
                                                'maxlength' => '10',
                                                'inputmode' => 'numeric',
                                                'pattern'   => '[0-9]*',
                                                'oninput'   => "this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)",
                                            ])
                                            ->rule('regex:/^[0-9]{10}$/')
                                            ->validationMessages([
                                                'regex' => 'Le numéro doit contenir exactement 10 chiffres.',
                                            ]),
                                        Forms\Components\Select::make('contact_urgence_lien')
                                            ->label('Lien de parenté')
                                            ->options([
                                                'Père'          => 'Père',
                                                'Mère'          => 'Mère',
                                                'Époux/Épouse'  => 'Époux / Épouse',
                                                'Frère'         => 'Frère',
                                                'Sœur'          => 'Sœur',
                                                'Fils'          => 'Fils',
                                                'Fille'         => 'Fille',
                                                'Grand-père'    => 'Grand-père',
                                                'Grand-mère'    => 'Grand-mère',
                                                'Oncle'         => 'Oncle',
                                                'Tante'         => 'Tante',
                                                'Cousin(e)'     => 'Cousin / Cousine',
                                                'Beau-père'     => 'Beau-père',
                                                'Belle-mère'    => 'Belle-mère',
                                                'Ami(e) proche' => 'Ami(e) proche',
                                                'Tuteur/Tutrice' => 'Tuteur / Tutrice',
                                                'Autre'         => 'Autre',
                                            ])
                                            ->searchable()
                                            ->native(false),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Emploi')
                            ->schema([
                                Forms\Components\Section::make()
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\Select::make('poste_id')
                                            ->label('Poste')
                                            ->relationship('poste', 'intitule')
                                            ->searchable()
                                            ->preload(),
                                        Forms\Components\Select::make('direction_id')
                                            ->label('Direction')
                                            ->relationship('direction', 'libelle')
                                            ->searchable()
                                            ->preload()
                                            ->live(),
                                        Forms\Components\Select::make('service_id')
                                            ->label('Service')
                                            ->relationship(
                                                'service',
                                                'libelle',
                                                fn (Forms\Get $get, $query) => $get('direction_id')
                                                    ? $query->where('direction_id', $get('direction_id'))
                                                    : $query
                                            )
                                            ->searchable()
                                            ->preload(),
                                        Forms\Components\Select::make('equipe_id')
                                            ->label('Équipe')
                                            ->relationship('equipe', 'nom')
                                            ->searchable()
                                            ->preload(),
                                        Forms\Components\Select::make('superviseur_id')
                                            ->label('Superviseur')
                                            ->options(fn () => Employe::query()->get()->pluck('nom_complet', 'id'))
                                            ->searchable()
                                            ->nullable(),
                                        Forms\Components\TextInput::make('site_travail')
                                            ->label('Site de travail')
                                            ->maxLength(255),
                                        Forms\Components\TextInput::make('laboratoire')
                                            ->label('Unité / Laboratoire')
                                            ->maxLength(50),
                                        Forms\Components\Select::make('qualification')
                                            ->label('Qualification')
                                            ->options([
                                                'AM' => 'AM — Agent de Maîtrise',
                                                'CM' => 'CM — Cadre Moyen',
                                                'CS' => 'CS — Cadre Supérieur',
                                                'C'  => 'C — Cadre',
                                                'O'  => 'O — Ouvrier',
                                                'T'  => 'T — Stagiaire',
                                            ])
                                            ->nullable(),
                                        Forms\Components\Select::make('categorie_professionnelle')
                                            ->label('Catégorie professionnelle')
                                            ->options([
                                                'OUVRIER'           => 'Ouvrier',
                                                'EMPLOYE'           => 'Employé',
                                                'AGENT DE MAITRISE' => 'Agent de maîtrise',
                                                'CADRE'             => 'Cadre',
                                                'CADRE MOYEN'       => 'Cadre moyen',
                                                'CADRE SUPERIEUR'   => 'Cadre supérieur',
                                                'CADRE DIRIGEANT'   => 'Cadre dirigeant',
                                                'STAGIAIRE'         => 'Stagiaire',
                                            ])
                                            ->nullable(),
                                        Forms\Components\Select::make('statut')
                                            ->label('Statut')
                                            ->options(StatutEmploye::class)
                                            ->required()
                                            ->default('actif')
                                            ->live(),
                                        Forms\Components\DatePicker::make('date_embauche')
                                            ->label('Date d\'embauche')
                                            ->required(),
                                        Forms\Components\DatePicker::make('date_sortie')
                                            ->label('Date de sortie')
                                            ->visible(fn (Forms\Get $get): bool => $get('statut') === 'sorti'),
                                        Forms\Components\TextInput::make('motif_sortie')
                                            ->label('Motif de sortie')
                                            ->visible(fn (Forms\Get $get): bool => $get('statut') === 'sorti')
                                            ->maxLength(255),
                                        Forms\Components\TextInput::make('solde_tout_compte')
                                            ->label('Solde de tout compte')
                                            ->numeric()
                                            ->visible(fn (Forms\Get $get): bool => $get('statut') === 'sorti'),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Social')
                            ->schema([
                                Forms\Components\Section::make('CNPS / CMU')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('num_cnps')
                                            ->label('Numéro CNPS')
                                            ->maxLength(50),
                                        Forms\Components\TextInput::make('num_cmu')
                                            ->label('Numéro CMU')
                                            ->maxLength(50),
                                        Forms\Components\TextInput::make('nb_personnes_cmu')
                                            ->label('Nombre de personnes CMU')
                                            ->numeric(),
                                        Forms\Components\TextInput::make('couverture_maladie')
                                            ->label('Couverture maladie')
                                            ->maxLength(255),
                                        Forms\Components\TextInput::make('nb_parts_igr')
                                            ->label('Nombre de parts IGR')
                                            ->numeric()
                                            ->step(0.5),
                                    ]),
                                Forms\Components\Section::make('Coordonnées bancaires')
                                    ->columns(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('banque_nom')
                                            ->label('Nom de la banque')
                                            ->maxLength(255),
                                        Forms\Components\TextInput::make('banque_code')
                                            ->label('Code banque')
                                            ->maxLength(20),
                                        Forms\Components\TextInput::make('banque_guichet')
                                            ->label('Code guichet')
                                            ->maxLength(20),
                                        Forms\Components\TextInput::make('banque_compte')
                                            ->label('Numéro de compte')
                                            ->maxLength(50),
                                        Forms\Components\TextInput::make('banque_cle')
                                            ->label('Clé RIB')
                                            ->maxLength(10),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('nom', 'asc')
            ->columns([
                Tables\Columns\TextColumn::make('matricule')
                    ->label('Matricule')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nom')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('prenoms')
                    ->label('Prénoms')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('poste.intitule')
                    ->label('Poste'),
                Tables\Columns\TextColumn::make('direction.libelle')
                    ->label('Direction'),
                Tables\Columns\TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->color(fn ($state): string => match (is_string($state) ? $state : $state->value) {
                        'actif' => 'success',
                        'essai' => 'info',
                        'suspendu' => 'warning',
                        'sorti' => 'danger',
                        'stage_ecole', 'stage_pro' => 'gray',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('date_embauche')
                    ->label('Date d\'embauche')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('telephone')
                    ->label('Téléphone'),
                Tables\Columns\TextColumn::make('categorie_professionnelle')
                    ->label('Catégorie')
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('qualification')
                    ->label('Qualification')
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('laboratoire')
                    ->label('Unité')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->label('Statut')
                    ->options(StatutEmploye::class),
                Tables\Filters\SelectFilter::make('direction')
                    ->relationship('direction', 'libelle')
                    ->label('Direction')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('poste')
                    ->relationship('poste', 'intitule')
                    ->label('Poste')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('equipe')
                    ->relationship('equipe', 'nom')
                    ->label('Équipe')
                    ->searchable()
                    ->preload(),
            ])
            ->headerActions([
                Tables\Actions\Action::make('exporter_pdf')
                    ->label('Exporter PDF')
                    ->icon('heroicon-m-document-text')
                    ->color('danger')
                    ->action(function () {
                        return (new EmployesPdfExport())->download();
                    }),
                Tables\Actions\Action::make('exporter')
                    ->label('Exporter Excel')
                    ->icon('heroicon-m-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        return Excel::download(
                            new \App\Exports\EmployesExport(),
                            'employes_' . now()->format('Y-m-d') . '.xlsx'
                        );
                    }),
                Tables\Actions\Action::make('template_import')
                    ->label('Template Import')
                    ->icon('heroicon-m-document-arrow-down')
                    ->color('gray')
                    ->action(function () {
                        $path = \Illuminate\Support\Facades\Storage::disk('public')->path('templates/template_import_employes.xlsx');
                        return response()->download($path, 'template_import_employes.xlsx');
                    }),
                Tables\Actions\Action::make('importer')
                    ->label('Importer Excel')
                    ->icon('heroicon-m-arrow-up-tray')
                    ->color('info')
                    ->form([
                        Forms\Components\FileUpload::make('fichier')
                            ->label('Fichier Excel (.xlsx / .csv)')
                            ->acceptedFileTypes([
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'text/csv',
                                'application/csv',
                            ])
                            ->disk('local')
                            ->directory('imports/employes')
                            ->required(),
                    ])
                    ->action(function (array $data): void {
                        $companyId = session('company_id', 1);
                        Excel::import(
                            new EmployesImport($companyId),
                            \Illuminate\Support\Facades\Storage::disk('local')->path($data['fichier'])
                        );
                        FilamentNotification::make()
                            ->title('Import terminé')
                            ->body('Les employés ont été importés avec succès.')
                            ->success()
                            ->send();
                    }),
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
            'index' => Pages\ListEmployes::route('/'),
            'create' => Pages\CreateEmploye::route('/create'),
            'edit' => Pages\EditEmploye::route('/{record}/edit'),
        ];
    }
}
