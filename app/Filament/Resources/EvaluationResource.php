<?php

namespace App\Filament\Resources;

use App\Enums\StatutEvaluation;
use App\Filament\Resources\EvaluationResource\Pages;
use App\Models\Employe;
use App\Models\Evaluation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EvaluationResource extends Resource
{
    protected static ?string $model = Evaluation::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';

    protected static ?string $navigationGroup = 'Développement RH';

    protected static ?string $label = 'Évaluation';

    protected static ?string $pluralLabel = 'Évaluations';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations générales')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('employe_id')
                            ->label('Employé évalué')
                            ->options(fn () => Employe::query()->get()->pluck('nom_complet', 'id'))
                            ->searchable()
                            ->required(),
                        Forms\Components\Select::make('evaluateur_id')
                            ->label('Évaluateur (manager)')
                            ->options(fn () => Employe::query()->get()->pluck('nom_complet', 'id'))
                            ->searchable()
                            ->required(),
                        Forms\Components\TextInput::make('periode')
                            ->label('Période')
                            ->placeholder('ex: 2026-S1')
                            ->required()
                            ->maxLength(20),
                        Forms\Components\DatePicker::make('date_evaluation')
                            ->label("Date d'évaluation")
                            ->required(),
                        Forms\Components\Select::make('statut')
                            ->label('Statut')
                            ->options(StatutEvaluation::class)
                            ->default(StatutEvaluation::BROUILLON->value)
                            ->required(),
                    ]),

                Forms\Components\Section::make('Critères de notation (note /5)')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('competences_techniques')
                            ->label('Compétences techniques')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(5)
                            ->nullable(),
                        Forms\Components\TextInput::make('competences_comportementales')
                            ->label('Compétences comportementales')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(5)
                            ->nullable(),
                        Forms\Components\TextInput::make('ponctualite')
                            ->label('Ponctualité')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(5)
                            ->nullable(),
                        Forms\Components\TextInput::make('objectifs_atteints')
                            ->label('Objectifs atteints (%)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->default(0),
                        Forms\Components\TextInput::make('note_globale')
                            ->label('Note globale (/20)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(20)
                            ->step(0.01)
                            ->nullable(),
                    ]),

                Forms\Components\Section::make('Commentaires')
                    ->schema([
                        Forms\Components\Textarea::make('commentaire_evaluateur')
                            ->label("Commentaire de l'évaluateur")
                            ->rows(4)
                            ->nullable(),
                        Forms\Components\Textarea::make('commentaire_employe')
                            ->label("Commentaire de l'employé")
                            ->rows(4)
                            ->nullable(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('date_evaluation', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('employe.nom_complet')
                    ->label('Employé')
                    ->searchable(['employe.nom', 'employe.prenoms'])
                    ->sortable(),
                Tables\Columns\TextColumn::make('evaluateur.nom_complet')
                    ->label('Évaluateur')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('periode')
                    ->label('Période')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_evaluation')
                    ->label("Date d'évaluation")
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('note_globale')
                    ->label('Note')
                    ->numeric(2)
                    ->suffix('/20')
                    ->sortable(),
                Tables\Columns\TextColumn::make('objectifs_atteints')
                    ->label('Objectifs')
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('statut')
                    ->label('Statut')
                    ->badge(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->label('Statut')
                    ->options(StatutEvaluation::class),
                Tables\Filters\SelectFilter::make('employe')
                    ->relationship('employe', 'nom')
                    ->label('Employé')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\Action::make('soumettre')
                    ->label('Soumettre')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('warning')
                    ->visible(fn (Evaluation $record): bool => $record->statut === StatutEvaluation::BROUILLON)
                    ->requiresConfirmation()
                    ->action(function (Evaluation $record): void {
                        $record->update(['statut' => StatutEvaluation::SOUMIS]);
                        Notification::make()
                            ->title('Évaluation soumise avec succès.')
                            ->success()
                            ->send();
                    }),
                Tables\Actions\Action::make('valider')
                    ->label('Valider')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->visible(fn (Evaluation $record): bool => $record->statut === StatutEvaluation::SOUMIS)
                    ->requiresConfirmation()
                    ->action(function (Evaluation $record): void {
                        $record->update(['statut' => StatutEvaluation::VALIDE]);
                        Notification::make()
                            ->title('Évaluation validée avec succès.')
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListEvaluations::route('/'),
            'create' => Pages\CreateEvaluation::route('/create'),
            'edit'   => Pages\EditEvaluation::route('/{record}/edit'),
        ];
    }
}
