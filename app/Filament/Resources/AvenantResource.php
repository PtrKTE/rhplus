<?php

namespace App\Filament\Resources;

use App\Enums\StatutAvenant;
use App\Enums\TypeAvenant;
use App\Filament\Resources\AvenantResource\Pages;
use App\Models\Avenant;
use App\Models\Contrat;
use App\Models\Poste;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class AvenantResource extends Resource
{
    protected static ?string $model = Avenant::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';

    protected static ?string $navigationGroup = 'Gestion des contrats';

    protected static ?string $label = 'Avenant';

    protected static ?string $pluralLabel = 'Avenants';

    protected static ?int $navigationSort = 20;

    // ── Formulaire ───────────────────────────────────────────────────────────

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations générales')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('contrat_id')
                            ->label('Contrat')
                            ->required()
                            ->options(
                                fn () => Contrat::with('employe')
                                    ->get()
                                    ->mapWithKeys(fn ($c) => [
                                        $c->id => $c->numero_contrat
                                            . ' — '
                                            . ($c->employe?->prenoms . ' ' . $c->employe?->nom),
                                    ])
                            )
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(function (Forms\Set $set, ?int $state) {
                                if ($state) {
                                    $contrat = Contrat::with('employe')->find($state);
                                    $set('employe_id', $contrat?->employe_id);
                                }
                            }),

                        Forms\Components\Select::make('employe_id')
                            ->label('Employé')
                            ->relationship('employe', 'nom')
                            ->disabled()
                            ->dehydrated()
                            ->searchable()
                            ->preload(),

                        Forms\Components\Select::make('type_avenant')
                            ->label('Type d\'avenant')
                            ->required()
                            ->options(TypeAvenant::class)
                            ->live(),

                        Forms\Components\DatePicker::make('date_effet')
                            ->label('Date d\'effet')
                            ->required()
                            ->default(now()),
                    ]),

                // ── Champs conditionnels ──────────────────────────────────────
                Forms\Components\Section::make('Détails de la modification')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('nouveau_poste_id')
                            ->label('Nouveau poste')
                            ->options(fn () => Poste::all()->pluck('intitule', 'id'))
                            ->searchable()
                            ->preload()
                            ->visible(fn (Get $get): bool => $get('type_avenant') === TypeAvenant::CHANGEMENT_POSTE->value),

                        Forms\Components\TextInput::make('nouveau_salaire_base')
                            ->label('Nouveau salaire de base (FCFA)')
                            ->numeric()
                            ->minValue(0)
                            ->visible(fn (Get $get): bool => $get('type_avenant') === TypeAvenant::CHANGEMENT_SALAIRE->value),

                        Forms\Components\DatePicker::make('nouvelle_date_fin')
                            ->label('Nouvelle date de fin')
                            ->visible(fn (Get $get): bool => $get('type_avenant') === TypeAvenant::PROLONGATION->value),

                        Forms\Components\Textarea::make('motif')
                            ->label('Motif / Observations')
                            ->columnSpanFull()
                            ->rows(3),
                    ]),

                Forms\Components\Section::make('Document')
                    ->schema([
                        Forms\Components\FileUpload::make('document_path')
                            ->label('Document signé (PDF)')
                            ->acceptedFileTypes(['application/pdf'])
                            ->directory('avenants')
                            ->disk('public'),
                    ]),
            ]);
    }

    // ── Table ─────────────────────────────────────────────────────────────────

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('numero_avenant')
                    ->label('N° Avenant')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('employe.nom_complet')
                    ->label('Employé')
                    ->searchable(['employes.nom', 'employes.prenoms'])
                    ->sortable(query: fn ($query, $direction) => $query
                        ->join('employes', 'avenants.employe_id', '=', 'employes.id')
                        ->orderBy('employes.nom', $direction)),

                Tables\Columns\TextColumn::make('contrat.numero_contrat')
                    ->label('Contrat')
                    ->searchable(),

                Tables\Columns\TextColumn::make('type_avenant')
                    ->label('Type')
                    ->badge(),

                Tables\Columns\TextColumn::make('date_effet')
                    ->label('Date d\'effet')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type_avenant')
                    ->label('Type')
                    ->options(TypeAvenant::class),
                Tables\Filters\SelectFilter::make('statut')
                    ->label('Statut')
                    ->options(StatutAvenant::class),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

                // Action Valider
                Tables\Actions\Action::make('valider')
                    ->label('Valider')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Valider cet avenant ?')
                    ->modalDescription('Cette action met à jour le contrat et l\'employé si applicable.')
                    ->visible(fn (Avenant $record): bool => $record->statut === StatutAvenant::BROUILLON)
                    ->action(function (Avenant $record): void {
                        $record->update([
                            'statut'     => StatutAvenant::VALIDE,
                            'valide_par' => Auth::id(),
                            'valide_le'  => now(),
                        ]);

                        // Appliquer les changements de poste sur l'employé
                        if (
                            $record->type_avenant === TypeAvenant::CHANGEMENT_POSTE
                            && $record->nouveau_poste_id
                        ) {
                            $record->employe?->updateQuietly(['poste_id' => $record->nouveau_poste_id]);
                        }

                        // Appliquer les changements de salaire sur le contrat
                        if (
                            $record->type_avenant === TypeAvenant::CHANGEMENT_SALAIRE
                            && $record->nouveau_salaire_base !== null
                        ) {
                            $record->contrat?->updateQuietly(['salaire_base' => $record->nouveau_salaire_base]);
                        }

                        // Appliquer la prolongation
                        if (
                            $record->type_avenant === TypeAvenant::PROLONGATION
                            && $record->nouvelle_date_fin
                        ) {
                            $record->contrat?->updateQuietly(['date_fin' => $record->nouvelle_date_fin]);
                        }

                        FilamentNotification::make()
                            ->title('Avenant validé')
                            ->body('L\'avenant ' . $record->numero_avenant . ' a été validé.')
                            ->success()
                            ->send();
                    }),

                // Action Annuler
                Tables\Actions\Action::make('annuler')
                    ->label('Annuler')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Avenant $record): bool => $record->statut === StatutAvenant::BROUILLON)
                    ->action(function (Avenant $record): void {
                        $record->update(['statut' => StatutAvenant::ANNULE]);

                        FilamentNotification::make()
                            ->title('Avenant annulé')
                            ->body('L\'avenant ' . $record->numero_avenant . ' a été annulé.')
                            ->warning()
                            ->send();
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
            'index'  => Pages\ListAvenants::route('/'),
            'create' => Pages\CreateAvenant::route('/create'),
            'edit'   => Pages\EditAvenant::route('/{record}/edit'),
        ];
    }
}
