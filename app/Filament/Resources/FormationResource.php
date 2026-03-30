<?php

namespace App\Filament\Resources;

use App\Enums\StatutFormation;
use App\Enums\TypeFormation;
use App\Filament\Resources\FormationResource\Pages;
use App\Filament\Resources\FormationResource\RelationManagers\ParticipantsRelationManager;
use App\Models\Employe;
use App\Models\Formation;
use App\Models\FormationEmploye;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FormationResource extends Resource
{
    protected static ?string $model = Formation::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationGroup = 'Développement RH';

    protected static ?string $label = 'Formation';

    protected static ?string $pluralLabel = 'Formations';

    protected static ?string $recordTitleAttribute = 'titre';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations générales')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('titre')
                            ->label('Titre')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Forms\Components\Select::make('type')
                            ->label('Type')
                            ->options(TypeFormation::class)
                            ->required(),
                        Forms\Components\TextInput::make('organisme')
                            ->label('Organisme de formation')
                            ->maxLength(255)
                            ->nullable(),
                        Forms\Components\DatePicker::make('date_debut')
                            ->label('Date de début')
                            ->required(),
                        Forms\Components\DatePicker::make('date_fin')
                            ->label('Date de fin')
                            ->required()
                            ->afterOrEqual('date_debut'),
                        Forms\Components\TextInput::make('lieu')
                            ->label('Lieu')
                            ->maxLength(255)
                            ->nullable(),
                        Forms\Components\TextInput::make('cout')
                            ->label('Coût (FCFA)')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                        Forms\Components\TextInput::make('nb_places')
                            ->label('Nombre de places')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                        Forms\Components\Select::make('statut')
                            ->label('Statut')
                            ->options(StatutFormation::class)
                            ->default(StatutFormation::PLANIFIE->value)
                            ->required(),
                    ]),
                Forms\Components\Section::make('Description')
                    ->schema([
                        Forms\Components\Textarea::make('description')
                            ->label('Description')
                            ->rows(4)
                            ->nullable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('date_debut', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('titre')
                    ->label('Titre')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge(),
                Tables\Columns\TextColumn::make('organisme')
                    ->label('Organisme')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('date_debut')
                    ->label('Début')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_fin')
                    ->label('Fin')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('nb_places')
                    ->label('Places')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('cout')
                    ->label('Coût')
                    ->numeric(0)
                    ->suffix(' FCFA')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('statut')
                    ->label('Statut')
                    ->badge(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('Type')
                    ->options(TypeFormation::class),
                Tables\Filters\SelectFilter::make('statut')
                    ->label('Statut')
                    ->options(StatutFormation::class),
            ])
            ->actions([
                Tables\Actions\Action::make('inscrire_employes')
                    ->label('Inscrire employés')
                    ->icon('heroicon-o-user-plus')
                    ->color('info')
                    ->form([
                        Forms\Components\Select::make('employe_ids')
                            ->label('Employés')
                            ->options(fn () => Employe::query()->get()->pluck('nom_complet', 'id'))
                            ->multiple()
                            ->searchable()
                            ->required(),
                    ])
                    ->action(function (Formation $record, array $data): void {
                        $companyId = session('company_id', $record->company_id);
                        $inscrits  = 0;

                        foreach ($data['employe_ids'] as $employeId) {
                            $exists = FormationEmploye::where('formation_id', $record->id)
                                ->where('employe_id', $employeId)
                                ->exists();

                            if (! $exists) {
                                FormationEmploye::create([
                                    'company_id'           => $companyId,
                                    'formation_id'         => $record->id,
                                    'employe_id'           => $employeId,
                                    'statut_participation' => 'inscrit',
                                ]);
                                $inscrits++;
                            }
                        }

                        Notification::make()
                            ->title("{$inscrits} employé(s) inscrit(s) avec succès.")
                            ->success()
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ParticipantsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListFormations::route('/'),
            'create' => Pages\CreateFormation::route('/create'),
            'edit'   => Pages\EditFormation::route('/{record}/edit'),
        ];
    }
}
