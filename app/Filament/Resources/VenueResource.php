<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VenueResource\Pages;
use App\Filament\Resources\VenueResource\RelationManagers;
use App\Filament\Resources\VenueResource\RelationManagers\ConferencesRelationManager;
use App\Models\Venue;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

use Illuminate\Support\Facades\Storage;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VenueResource extends Resource
{
    protected static ?string $model = Venue::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Conferences & Venues';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')

                    ->required(),
                Forms\Components\TextInput::make('city')
                    ->required(),
                Forms\Components\TextInput::make('country')
                    ->required(),
                Forms\Components\TextInput::make('postal_code')
                    ->required(),

                Forms\Components\FileUpload::make('map_image')
                    ->image()
                    ->imageEditor()
                    ->directory('Venue')
                    ->disk('public')
                    ->visibility('public')
                    ->imagePreviewHeight('100')

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('city')
                    ->searchable(),
                Tables\Columns\TextColumn::make('country')
                    ->searchable(),
                Tables\Columns\TextColumn::make('postal_code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('conferences_count')
                    ->label('Conferences')
                    ->counts('conferences')
                    ->badge()
                    ->color('info'),

                Tables\Columns\ImageColumn::make('map_image')
                    ->disk('public')
                    ->label('Map')
                    ->size(50),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('view_map')
                    ->label('View Map')
                    ->icon('heroicon-o-map')
                    ->modalHeading('Map Preview')
                    ->modalContent(
                        fn($record) => $record->map_image
                            ? new HtmlString('
            <div style="overflow: auto; text-align: center;">
                <img src="' . Storage::disk('public')->url($record->map_image) . '" 
                     alt="Map Image" 
                     style="max-width: 100%; height: auto; cursor: zoom-in;" 
                     onclick="this.style.transform = this.style.transform === \'scale(2)\' ? \'scale(1)\' : \'scale(2)\'; this.style.transition = \'transform 0.25s ease\'" />
            </div>
        ')
                            : new HtmlString('<p>No map image available.</p>')
                    )
                    ->modalButton('Close')
                    ->color(fn($record) => $record->map_image ? 'success' : 'gray')
                    // ->visible(fn($record) => true)
                    ->size('sm')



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
            // ConferencesRelationManager::class,nmd
            RelationManagers\ConferencesRelationManager::class,

        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVenues::route('/'),
            'create' => Pages\CreateVenue::route('/create'),
            'edit' => Pages\EditVenue::route('/{record}/edit'),
        ];
    }
    public static function canEdit(Model $record): bool
    {
        return Auth::user()->hasRole('admin') || Auth::user()->hasRole('event_organizer');
    }

    public static function canViewAny(): bool
    {
        return Auth::user()->hasRole('admin') || Auth::user()->hasRole('event_organizer');
    }

    public static function canCreate(): bool
    {
        return Auth::user()->hasRole('admin') || Auth::user()->hasRole('event_organizer');
    }
    public static function canDelete(Model $record): bool
    {
        return Auth::user()->hasRole('admin'); // Only admin can delete
    }
}
