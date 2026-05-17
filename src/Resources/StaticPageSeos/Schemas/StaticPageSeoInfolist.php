<?php

declare(strict_types=1);

namespace Banulakwin\FilamentSeoEngine\Resources\StaticPageSeos\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

final class StaticPageSeoInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Static page')
                ->icon(Heroicon::DocumentText)
                ->schema([
                    TextEntry::make('model_id')
                        ->label('Page key')
                        ->placeholder('-'),
                ])
                ->columns(2)
                ->columnSpanFull(),
            Section::make('SEO information')
                ->icon(Heroicon::DocumentMagnifyingGlass)
                ->schema([
                    TextEntry::make('title')
                        ->label('Meta title')
                        ->placeholder('-')
                        ->columnSpanFull(),
                    TextEntry::make('description')
                        ->label('Meta description')
                        ->placeholder('-')
                        ->columnSpanFull(),
                    TextEntry::make('keywords')
                        ->label('Keywords')
                        ->placeholder('-')
                        ->columnSpanFull(),
                    TextEntry::make('canonical_url')
                        ->label('Canonical URL')
                        ->placeholder('-')
                        ->url(fn (?string $state): ?string => filled($state) ? $state : null)
                        ->openUrlInNewTab()
                        ->columnSpanFull(),
                    ImageEntry::make('image')
                        ->label('Image')
                        ->disk('public')
                        ->checkFileExistence(false)
                        ->columnSpanFull(),
                    TextEntry::make('is_index')
                        ->label('Allow indexing')
                        ->formatStateUsing(fn (?bool $state): string => $state ? 'Yes' : 'No'),
                    TextEntry::make('is_follow')
                        ->label('Allow following')
                        ->formatStateUsing(fn (?bool $state): string => $state ? 'Yes' : 'No'),
                    TextEntry::make('og_type')
                        ->label('Open Graph type')
                        ->placeholder('-'),
                    TextEntry::make('twitter_card')
                        ->label('Twitter card')
                        ->placeholder('-'),
                    TextEntry::make('og_title')
                        ->label('OG title')
                        ->placeholder('-')
                        ->columnSpanFull(),
                    TextEntry::make('og_description')
                        ->label('OG description')
                        ->placeholder('-')
                        ->columnSpanFull(),
                    ImageEntry::make('og_image')
                        ->label('OG Image')
                        ->disk('public')
                        ->checkFileExistence(false)
                        ->columnSpanFull(),
                    TextEntry::make('twitter_title')
                        ->label('Twitter title')
                        ->placeholder('-')
                        ->columnSpanFull(),
                    TextEntry::make('twitter_description')
                        ->label('Twitter description')
                        ->placeholder('-')
                        ->columnSpanFull(),
                    ImageEntry::make('twitter_image')
                        ->label('Twitter Image')
                        ->disk('public')
                        ->checkFileExistence(false)
                        ->columnSpanFull(),
                    TextEntry::make('author')
                        ->label('Author')
                        ->placeholder('-')
                        ->columnSpanFull(),
                    TextEntry::make('custom_head_html')
                        ->label('Custom head HTML')
                        ->placeholder('-')
                        ->limit(400)
                        ->columnSpanFull(),
                    TextEntry::make('json_ld_template')
                        ->label('JSON-LD template')
                        ->placeholder('-')
                        ->limit(800)
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->columnSpanFull(),
            Section::make('Record')
                ->icon(Heroicon::Clock)
                ->schema([
                    TextEntry::make('updated_at')
                        ->label('Last updated')
                        ->dateTime('M d, Y H:i')
                        ->placeholder('-')
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->columnSpanFull(),
        ]);
    }
}
