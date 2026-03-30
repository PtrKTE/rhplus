<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UtilisateurResource\Pages;
use App\Models\Employe;
use App\Models\Utilisateur;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UtilisateurResource extends Resource
{
    protected static ?string $model = Utilisateur::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Administration';

    protected static ?string $label = 'Utilisateur';

    protected static ?string $pluralLabel = 'Utilisateurs';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nom')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->unique(table: 'utilisateurs', column: 'email', ignoreRecord: true)
                    ->maxLength(255),
                Forms\Components\TextInput::make('password')
                    ->label('Mot de passe')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                    ->maxLength(255),
                Forms\Components\Select::make('company_id')
                    ->label('Entreprise')
                    ->relationship('entreprise', 'raison_sociale')
                    ->required(),
                Forms\Components\Select::make('employe_id')
                    ->label('Employé')
                    ->getSearchResultsUsing(fn (string $search): array =>
                        Employe::where('nom', 'like', "%{$search}%")
                            ->orWhere('prenoms', 'like', "%{$search}%")
                            ->orWhere('matricule', 'like', "%{$search}%")
                            ->limit(50)
                            ->get()
                            ->pluck('nom_complet', 'id')
                            ->toArray()
                    )
                    ->getOptionLabelUsing(fn ($value): ?string =>
                        Employe::find($value)?->nom_complet
                    )
                    ->searchable()
                    ->nullable(),
                Forms\Components\Toggle::make('is_active')
                    ->label('Actif')
                    ->default(true),

                // Rôles : gestion manuelle via afterSave/afterCreate pour respecter le team_id Spatie
                Forms\Components\Select::make('roles')
                    ->label('Rôles')
                    ->multiple()
                    ->options(fn () => Role::orderBy('name')->pluck('name', 'id'))
                    ->afterStateHydrated(function (Forms\Components\Select $component, $record): void {
                        $component->state($record?->roles->pluck('id')->toArray() ?? []);
                    })
                    ->dehydrated(false) // Sauvegarde gérée manuellement dans les Pages
                    ->helperText('Les rôles sont sauvegardés avec le contexte multi-entreprise.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nom')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('entreprise.raison_sociale')
                    ->label('Entreprise'),
                Tables\Columns\TextColumn::make('roles.name')
                    ->label('Rôles')
                    ->badge(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean(),
                Tables\Columns\TextColumn::make('last_login_at')
                    ->label('Dernière connexion')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Actif'),
                Tables\Filters\SelectFilter::make('role')
                    ->label('Rôle')
                    ->relationship('roles', 'name'),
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
            'index'  => Pages\ListUtilisateurs::route('/'),
            'create' => Pages\CreateUtilisateur::route('/create'),
            'edit'   => Pages\EditUtilisateur::route('/{record}/edit'),
        ];
    }
}
