<?php
namespace App\Filament\Direction\Resources;

use App\Enums\StatutConge;
use App\Filament\Direction\Resources\RapportCongesResource\Pages;
use App\Models\Conge;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;

class RapportCongesResource extends Resource
{
    protected static ?string $model = Conge::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Rapport congés';
    protected static ?string $label = 'Congé';
    protected static ?string $pluralLabel = 'Rapport des congés';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form { return $form->schema([]); }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('employe.nom')
                    ->label('Employé')
                    ->formatStateUsing(fn ($record) => $record->employe?->nom_complet ?? '-')
                    ->searchable(['employes.nom', 'employes.prenoms'])
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_debut')->label('Du')->date('d/m/Y')->sortable(),
                Tables\Columns\TextColumn::make('date_fin')->label('Au')->date('d/m/Y')->sortable(),
                Tables\Columns\TextColumn::make('nb_jours')->label('Jours'),
                Tables\Columns\BadgeColumn::make('statut')
                    ->colors([
                        'gray'    => StatutConge::EN_ATTENTE->value,
                        'warning' => StatutConge::APPROUVE_MANAGER->value,
                        'success' => StatutConge::APPROUVE_RH->value,
                        'danger'  => StatutConge::REFUSE->value,
                        'gray'    => StatutConge::ANNULE->value,
                    ]),
                Tables\Columns\TextColumn::make('valide_manager_le')
                    ->label('Validé manager le')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('valide_rh_le')
                    ->label('Validé RH le')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->options(collect(StatutConge::cases())->pluck('value', 'value')),
                Tables\Filters\SelectFilter::make('annee')
                    ->label('Année')
                    ->options(fn () => Conge::query()
                        ->selectRaw('YEAR(date_debut) as annee')
                        ->distinct()
                        ->orderByDesc('annee')
                        ->pluck('annee', 'annee')
                        ->toArray())
                    ->query(fn ($query, $data) => $data['value']
                        ? $query->whereYear('date_debut', $data['value'])
                        : $query),
            ])
            ->actions([
                Action::make('approuver_rh')
                    ->label('Approuver RH')
                    ->icon('heroicon-m-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Conge $r) => $r->statut === StatutConge::APPROUVE_MANAGER)
                    ->action(fn (Conge $r) => $r->update([
                        'statut' => StatutConge::APPROUVE_RH,
                        'valide_rh_id' => auth()->id(),
                        'valide_rh_le' => now(),
                    ])),
            ])
            ->defaultSort('date_debut', 'desc');
    }

    public static function canCreate(): bool { return false; }
    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool { return false; }
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool { return false; }

    public static function getPages(): array
    {
        return ['index' => Pages\ListRapportConges::route('/')];
    }
}
