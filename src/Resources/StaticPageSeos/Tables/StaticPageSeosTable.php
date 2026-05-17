<?php

declare(strict_types=1);

namespace Banulakwin\FilamentSeoEngine\Resources\StaticPageSeos\Tables;

use Banulakwin\SeoEngine\Models\SeoMeta;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

final class StaticPageSeosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('model_id')
                    ->label('Page key')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('title')
                    ->searchable()
                    ->limit(50)
                    ->tooltip(fn (SeoMeta $record): ?string => filled($record->title) ? (string) $record->title : null),
                TextColumn::make('description')
                    ->searchable()
                    ->formatStateUsing(fn (?string $state): string => (string) ($state ?? ''))
                    ->limit(60)
                    ->tooltip(fn (SeoMeta $record): ?string => filled($record->description) ? (string) $record->description : null),
                TextColumn::make('updated_at')
                    ->label('Last updated')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                ActionGroup::make([
                    ActionGroup::make([
                        ViewAction::make(),
                        EditAction::make(),
                    ])->dropdown(false),
                ]),
            ])
            ->defaultSort('updated_at', 'desc')
            ->paginated([10, 25, 50, 100])
            ->searchOnBlur()
            ->striped();
    }
}
