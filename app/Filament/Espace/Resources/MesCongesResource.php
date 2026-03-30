<?php
namespace App\Filament\Espace\Resources;

use App\Enums\StatutConge;
use App\Filament\Espace\Resources\MesCongesResource\Pages;
use App\Models\Conge;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MesCongesResource extends Resource
{
    protected static ?string $model = Conge::class;
    protected static ?string $navigationIcon = 'heroicon-o-sun';
    protected static ?string $navigationLabel = 'Mes congés';
    protected static ?string $label = 'Congé';
    protected static ?string $pluralLabel = 'Mes congés';
    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $user = auth()->user();
        return parent::getEloquentQuery()
            ->where('employe_id', $user?->employe_id)
            ->latest();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\DatePicker::make('date_debut')
                ->label('Date de début')
                ->required()
                ->minDate(now()->addDay()),
            Forms\Components\DatePicker::make('date_fin')
                ->label('Date de fin')
                ->required()
                ->afterOrEqual('date_debut'),
            Forms\Components\TextInput::make('nb_jours')
                ->label('Nombre de jours')
                ->numeric()
                ->minValue(0.5)
                ->step(0.5),
            Forms\Components\Textarea::make('motif')
                ->label('Motif')
                ->maxLength(500)
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date_debut')->label('Du')->date('d/m/Y'),
                Tables\Columns\TextColumn::make('date_fin')->label('Au')->date('d/m/Y'),
                Tables\Columns\TextColumn::make('nb_jours')->label('Jours'),
                Tables\Columns\TextColumn::make('motif')->label('Motif')->limit(30),
                Tables\Columns\BadgeColumn::make('statut')
                    ->label('Statut')
                    ->colors([
                        'gray' => StatutConge::EN_ATTENTE->value,
                        'warning' => StatutConge::APPROUVE_MANAGER->value,
                        'success' => StatutConge::APPROUVE_RH->value,
                        'danger' => StatutConge::REFUSE->value,
                        'gray' => StatutConge::ANNULE->value,
                    ]),
                Tables\Columns\TextColumn::make('created_at')->label('Demandé le')->dateTime('d/m/Y'),
            ])
            ->emptyStateHeading('Aucun congé')
            ->emptyStateDescription('Cliquez sur "Nouvelle demande" pour soumettre une demande de congé.')
            ->emptyStateIcon('heroicon-o-sun');
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool { return false; }
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool { return false; }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMesConges::route('/'),
            'create' => Pages\CreateMesConge::route('/create'),
        ];
    }
}
