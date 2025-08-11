<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TalkResource\Pages;
use App\Filament\Resources\TalkResource\RelationManagers;
use App\Filament\Resources\VenueResource\RelationManagers\ConferencesRelationManager;
use App\Models\Talk;
use Illuminate\Support\Facades\Storage;
use Filament\Tables\Columns\BadgeColumn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;



use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TalkResource extends Resource
{
    protected static ?string $model = Talk::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Speakers & Talks';
    protected static ?int $navigationSort = 2;



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required(),
                Forms\Components\Textarea::make('abstract')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\Select::make('speaker_id')
                    ->relationship('speaker', 'name')
                    ->required(),
                Forms\Components\FileUpload::make('document')
                    ->label('Upload pdf, ppt, or pptx file')
                    ->disk('public')
                    ->directory('documents')
                    ->acceptedFileTypes([
                        'application/pdf',
                        'application/vnd.ms-powerpoint',
                        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                        'application/mspowerpoint',
                    ])
                    ->visibility('public')
                    ->downloadable()
                    ->preserveFilenames()
                    ->enableOpen()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('speaker.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'proposal' => 'primary',
                        'approved' => 'info',
                        'scheduled' => 'warning',
                        'delivered' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => ucfirst($state)),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable(),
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
                Tables\Actions\Action::make('download')
                    ->label('Download')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(fn($record) => Storage::disk('public')->url($record->document))
                    ->openUrlInNewTab()
                    ->visible(fn($record) => !empty($record->document))
                    ->color('info')
                    ->size('sm'),
                Tables\Actions\Action::make('mark_delivered')
                    ->label('Mark as Delivered')
                    ->visible(fn($record) => $record->status !== 'delivered')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(fn($record) => $record->update(['status' => 'delivered'])),
                Tables\Actions\Action::make('preview')
                    ->label('Preview')
                    ->icon('heroicon-o-eye')
                    ->url(fn($record) => url("/talks/{$record->slug}"))
                    ->openUrlInNewTab()
                    ->visible(fn($record) => filled($record->slug))
                    ->color('gray')
                    ->size('sm'),
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('approve_selected')
                        ->label('Approve Selected Talks')
                        ->icon('heroicon-o-check')
                        ->color('info')
                        ->requiresConfirmation()
                        ->action(fn($records) => $records->each->update(['status' => 'approved'])),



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
            'index' => Pages\ListTalks::route('/'),
            'create' => Pages\CreateTalk::route('/create'),
            'edit' => Pages\EditTalk::route('/{record}/edit'),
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
