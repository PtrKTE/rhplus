<?php
namespace App\Filament\Pages;

use App\Exports\ListingStaffExport;
use App\Models\Employe;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;

class ListingStaffPage extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-table-cells';

    protected static ?string $navigationGroup = 'Ressources Humaines';

    protected static ?string $navigationLabel = 'Listing Staff';

    protected static ?string $title = 'Listing du Personnel';

    protected static ?int $navigationSort = 99;

    protected static string $view = 'filament.pages.listing-staff';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Employe::query()
                    ->where('company_id', auth()->user()->company_id)
                    ->with(['poste', 'direction', 'service', 'equipe',
                            'contrats' => fn ($q) => $q->where('statut', 'actif')->latest('date_debut')])
                    ->orderBy('nom')
            )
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
                    ->searchable(),
                Tables\Columns\TextColumn::make('categorie_professionnelle')
                    ->label('Catégorie')
                    ->badge()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('qualification')
                    ->label('Qual.')
                    ->badge()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('poste.intitule')
                    ->label('Fonction')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('direction.libelle')
                    ->label('Département')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('equipe.nom')
                    ->label('Équipe')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('laboratoire')
                    ->label('Unité')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('contrats.0.type_contrat')
                    ->label('Contrat')
                    ->badge()
                    ->getStateUsing(fn (Employe $record) => $record->contrats->first()?->type_contrat?->value ?? '—')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('date_embauche')
                    ->label("Date d'entrée")
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('contrats_fin')
                    ->label('Fin contrat')
                    ->getStateUsing(fn (Employe $record) => $record->contrats->first()?->date_fin?->format('d/m/Y') ?? '—')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('site_travail')
                    ->label('Site')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('num_cnps')
                    ->label('N° CNPS')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('telephone')
                    ->label('Contact')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->color(fn ($state): string => match (is_string($state) ? $state : $state->value) {
                        'actif'      => 'success',
                        'essai'      => 'info',
                        'suspendu'   => 'warning',
                        'sorti'      => 'danger',
                        default      => 'gray',
                    }),
                Tables\Columns\TextColumn::make('anciennete_ans')
                    ->label('Anc. (ans)')
                    ->sortable(false)
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->label('Statut')
                    ->options(\App\Enums\StatutEmploye::class),
                Tables\Filters\SelectFilter::make('direction')
                    ->label('Direction')
                    ->relationship('direction', 'libelle')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('categorie_professionnelle')
                    ->label('Catégorie pro')
                    ->options([
                        'OUVRIER'           => 'Ouvrier',
                        'EMPLOYE'           => 'Employé',
                        'AGENT DE MAITRISE' => 'Agent de maîtrise',
                        'CADRE'             => 'Cadre',
                        'CADRE MOYEN'       => 'Cadre moyen',
                        'CADRE SUPERIEUR'   => 'Cadre supérieur',
                        'CADRE DIRIGEANT'   => 'Cadre dirigeant',
                        'STAGIAIRE'         => 'Stagiaire',
                    ]),
                Tables\Filters\SelectFilter::make('laboratoire')
                    ->label('Unité')
                    ->options(fn () => Employe::whereNotNull('laboratoire')
                        ->distinct()->pluck('laboratoire', 'laboratoire')->toArray()),
            ])
            ->headerActions([
                Tables\Actions\Action::make('exporter')
                    ->label('Exporter Excel')
                    ->icon('heroicon-m-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        $companyId = auth()->user()->company_id;
                        return Excel::download(
                            new ListingStaffExport($companyId),
                            'listing_staff_' . now()->format('Y-m-d') . '.xlsx'
                        );
                    }),
            ])
            ->defaultSort('nom');
    }
}
