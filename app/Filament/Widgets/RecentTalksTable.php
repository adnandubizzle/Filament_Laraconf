<?php

namespace App\Filament\Widgets;

use App\Models\Talk;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;


class RecentTalksTable extends BaseWidget
{
    protected static ?string $heading = 'Recent 5 Talks';

    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Talk::with(['speaker', 'conferences'])
                    ->latest()
                    ->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->limit(40)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 40 ? $state : null;
                    })
                    // ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('speaker.name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('conferences_count')
                    ->label('Conferences')
                    ->counts('conferences')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('abstract')
                    ->limit(60)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 60 ? $state : null;
                    })
                    ->wrap(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime('M j, Y')
                    ->sortable(),
            ])
            ->actions([])
            ->paginated(false);
    }
    public static function canView(): bool
    {
        return Auth::user()?->hasRole('admin');
    }
}
