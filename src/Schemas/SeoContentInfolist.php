<?php

declare(strict_types=1);

namespace Banulakwin\FilamentSeoEngine\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;

final class SeoContentInfolist
{
    public static function section(string $relationship = 'seo'): Section
    {
        $prefix = $relationship . '.';

        return Section::make('SEO')
            ->schema([
                TextEntry::make($prefix . 'title')
                    ->label('Meta Title')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make($prefix . 'description')
                    ->label('Meta Description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make($prefix . 'keywords')
                    ->label('Keywords')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make($prefix . 'canonical_url')
                    ->label('Canonical URL')
                    ->placeholder('-')
                    ->url(fn (?string $state): ?string => filled($state) ? $state : null)
                    ->openUrlInNewTab()
                    ->columnSpanFull(),
                ImageEntry::make($prefix . 'image')
                    ->label('Image')
                    ->disk('public')
                    ->checkFileExistence(false)
                    ->columnSpanFull(),
                TextEntry::make($prefix . 'is_index')
                    ->label('Allow Indexing')
                    ->formatStateUsing(fn (?bool $state): string => $state ? 'Yes' : 'No'),
                TextEntry::make($prefix . 'is_follow')
                    ->label('Allow Following')
                    ->formatStateUsing(fn (?bool $state): string => $state ? 'Yes' : 'No'),
                TextEntry::make($prefix . 'og_type')
                    ->label('Open Graph Type')
                    ->placeholder('-'),
                TextEntry::make($prefix . 'twitter_card')
                    ->label('Twitter Card')
                    ->placeholder('-'),
                TextEntry::make($prefix . 'og_title')
                    ->label('OG Title')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make($prefix . 'og_description')
                    ->label('OG Description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                ImageEntry::make($prefix . 'og_image')
                    ->label('OG Image')
                    ->disk('public')
                    ->checkFileExistence(false)
                    ->columnSpanFull(),
                TextEntry::make($prefix . 'twitter_title')
                    ->label('Twitter Title')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make($prefix . 'twitter_description')
                    ->label('Twitter Description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                ImageEntry::make($prefix . 'twitter_image')
                    ->label('Twitter Image')
                    ->disk('public')
                    ->checkFileExistence(false)
                    ->columnSpanFull(),
                TextEntry::make($prefix . 'author')
                    ->label('Author')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make($prefix . 'custom_head_html')
                    ->label('Custom head HTML')
                    ->placeholder('-')
                    ->limit(400)
                    ->columnSpanFull(),
                TextEntry::make($prefix . 'json_ld_template')
                    ->label('JSON-LD template')
                    ->placeholder('-')
                    ->limit(800)
                    ->columnSpanFull(),
            ])
            ->columns(2)
            ->columnSpanFull();
    }
}
