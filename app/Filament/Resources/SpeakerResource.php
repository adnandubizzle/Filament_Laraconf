<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SpeakerResource\Pages;
use App\Filament\Resources\SpeakerResource\RelationManagers;
use App\Models\Speaker;
use Filament\Forms;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Forms\Form;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Filament\Tables\Actions\ExportBulkAction;
use Filament\Support\Enums\MaxWidth;

use Filament\Resources\Resource;
use App\Filament\Exports\SpeakerExporter;
use App\Filament\Resources\SpeakerResource\RelationManagers\TalksRelationManager;
use Filament\Tables;
use Filament\Notifications\Notification;




use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SpeakerResource extends Resource
{
    protected static ?string $model = Speaker::class; // tells fillament which model is this class mapping

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Speakers & Talks';
    protected static ?int $navigationSort = 1;


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(4)
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->hiddenOn('edit')
                            ->label('Name')
                            ->placeholder('please enter the full name...')
                            ->helperText('Format: [Firstname] [Lastname]')
                            ->required()
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $username = explode('@', $state)[0] ?? '';
                                $set('twitter_handle', '@' . $username);
                            })
                            ->required()
                            ->columnSpan(1),

                        Forms\Components\Select::make('bio')
                            ->options([
                                'happy' => 'Happy',
                                'sad' => 'Sad',
                                'danger' => 'Danger',
                            ])
                            ->required()
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('twitter_handle')
                            ->required()
                            ->columnSpan(1),
                        Forms\Components\FileUpload::make('image')
                            ->image()
                            ->directory('speakers')
                            ->disk('public')
                            ->visibility('public')
                            ->imagePreviewHeight('100')

                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    // ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('bio')
                    ->searchable()
                    ->limit(50)
                    ->wrap(),

                Tables\Columns\TextColumn::make('twitter_handle')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),

                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger' => 'rejected',
                    ]),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\ImageColumn::make('image')
                    ->label('DP')
                    ->circular()
                    ->placeholder('No DP'),



            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
                Tables\Filters\Filter::make('is_active')
                    ->label('Only Active')->toggle()
                    ->query(fn($query, $state) => $state ? $query->where('is_active', true) : $query),

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),

                Tables\Filters\Filter::make('created_recently')
                    ->label('Created in last 12 Hours')
                    ->query(fn(Builder $query) => $query->where('created_at', '>=', now()->subDays(0.7)))
                // Tables\Filters\SelectFilter::make()

            ], layout: FiltersLayout::AboveContentCollapsible)
            // ->hiddenFilterIndicators()






            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ForceDeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
                Tables\Actions\Action::make('sendInvite')
                    ->action(function (Speaker $record) {
                        Notification::make()
                            ->title('Email Sent!')
                            ->body("Email rolled out at {$record->email} to {$record->name}.")
                            ->success()
                            ->send();
                    })
                    ->icon('heroicon-o-envelope')
                    ->color('info')


            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                    ExportBulkAction::make()
                        ->exporter(SpeakerExporter::class)

                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            TalksRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSpeakers::route('/'),
            'create' => Pages\CreateSpeaker::route('/create'),
            'edit' => Pages\EditSpeaker::route('/{record}/edit'),
        ];
    }


    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return static::getModel()::count() > 1 ? 'success' : 'primary';
    }

    //event orgnizer can only view.
    public static function canViewAny(): bool
    {
        return Auth::user()->hasRole('admin') || Auth::user()->hasRole('event_organizer');
    }

    // Admin Access
    public static function canEdit(Model $record): bool
    {
        return Auth::user()->hasRole('admin');
    }

    public static function canCreate(): bool
    {
        return Auth::user()->hasRole('admin');
    }
    public static function canDelete(Model $record): bool
    {
        return Auth::user()->hasRole('admin');
    }
}
