<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DocumentResource\Pages;
use App\Models\Document;
use App\Models\Employe;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DocumentResource extends Resource
{
    protected static ?string $model = Document::class;

    protected static ?string $navigationIcon = 'heroicon-o-paper-clip';

    protected static ?string $navigationGroup = 'Ressources Humaines';

    protected static ?string $label = 'Document';

    protected static ?string $pluralLabel = 'Documents';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('employe_id')
                    ->label('Employé')
                    ->options(fn () => Employe::query()->get()->pluck('nom_complet', 'id'))
                    ->searchable()
                    ->required(),
                Forms\Components\Select::make('type_doc')
                    ->label('Type de document')
                    ->options([
                        'contrat' => 'Contrat',
                        'avenant' => 'Avenant',
                        'attestation' => 'Attestation',
                        'bulletin' => 'Bulletin',
                        'piece_identite' => 'Pièce d\'identité',
                        'diplome' => 'Diplôme',
                        'autre' => 'Autre',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('nom_fichier')
                    ->label('Nom du fichier')
                    ->required()
                    ->maxLength(255),
                Forms\Components\FileUpload::make('path')
                    ->label('Fichier')
                    ->directory('documents')
                    ->required(),
                Forms\Components\TextInput::make('taille_ko')
                    ->label('Taille (Ko)')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(false),
                Forms\Components\TextInput::make('version')
                    ->label('Version')
                    ->numeric()
                    ->default(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('employe.nom_complet')
                    ->label('Employé')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type_doc')
                    ->label('Type')
                    ->badge(),
                Tables\Columns\TextColumn::make('nom_fichier')
                    ->label('Nom du fichier')
                    ->searchable(),
                Tables\Columns\TextColumn::make('version')
                    ->label('Version')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date de création')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type_doc')
                    ->label('Type de document')
                    ->options([
                        'contrat' => 'Contrat',
                        'avenant' => 'Avenant',
                        'attestation' => 'Attestation',
                        'bulletin' => 'Bulletin',
                        'piece_identite' => 'Pièce d\'identité',
                        'diplome' => 'Diplôme',
                        'autre' => 'Autre',
                    ]),
                Tables\Filters\SelectFilter::make('employe_id')
                    ->label('Employé')
                    ->options(fn () => Employe::orderBy('nom')->get()->pluck('nom_complet', 'id'))
                    ->searchable(),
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
            'index' => Pages\ListDocuments::route('/'),
            'create' => Pages\CreateDocument::route('/create'),
            'edit' => Pages\EditDocument::route('/{record}/edit'),
        ];
    }
}
