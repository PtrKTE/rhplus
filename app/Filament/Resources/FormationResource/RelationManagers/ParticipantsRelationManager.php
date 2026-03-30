<?php

namespace App\Filament\Resources\FormationResource\RelationManagers;

use App\Enums\StatutParticipation;
use App\Models\Employe;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ParticipantsRelationManager extends RelationManager
{
    protected static string $relationship = 'employes';

    protected static ?string $title = 'Participants';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('employe_id')
                    ->label('Employé')
                    ->options(fn () => Employe::query()->get()->pluck('nom_complet', 'id'))
                    ->searchable()
                    ->required(),
                Forms\Components\Select::make('statut_participation')
                    ->label('Statut de participation')
                    ->options(StatutParticipation::class)
                    ->default(StatutParticipation::INSCRIT->value)
                    ->required(),
                Forms\Components\TextInput::make('note')
                    ->label('Note obtenue')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(20)
                    ->step(0.01)
                    ->nullable(),
                Forms\Components\FileUpload::make('certificat_path')
                    ->label('Certificat')
                    ->directory('formations/certificats')
                    ->nullable(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nom_complet')
            ->columns([
                Tables\Columns\TextColumn::make('nom_complet')
                    ->label('Employé')
                    ->searchable(['nom', 'prenoms']),
                Tables\Columns\TextColumn::make('pivot.statut_participation')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn ($state) => StatutParticipation::from($state)->getLabel())
                    ->color(fn ($state) => StatutParticipation::from($state)->getColor()),
                Tables\Columns\TextColumn::make('pivot.note')
                    ->label('Note')
                    ->numeric(2),
            ])
            ->headerActions([
                Tables\Actions\AttachAction::make()
                    ->preloadRecordSelect()
                    ->form(fn (Tables\Actions\AttachAction $action): array => [
                        $action->getRecordSelect()
                            ->label('Employé')
                            ->searchable(),
                        Forms\Components\Select::make('statut_participation')
                            ->label('Statut de participation')
                            ->options(StatutParticipation::class)
                            ->default(StatutParticipation::INSCRIT->value)
                            ->required(),
                        Forms\Components\TextInput::make('note')
                            ->label('Note obtenue')
                            ->numeric()
                            ->nullable(),
                        Forms\Components\FileUpload::make('certificat_path')
                            ->label('Certificat')
                            ->directory('formations/certificats')
                            ->nullable(),
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DetachAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DetachBulkAction::make(),
            ]);
    }
}
