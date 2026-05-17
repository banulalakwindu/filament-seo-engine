<?php

declare(strict_types=1);

namespace Banulakwin\FilamentSeoEngine\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;

final class SeoContentForm
{
    /**
     * Image upload (no helper line under the field).
     *
     * @param  array{
     *     aspectRatio?: string,
     *     aspectRatioOptions?: list<string>,
     *     maxSize?: int,
     * }  $options
     */
    private static function imageUpload(string $name, string $directory, string $label, array $options = []): FileUpload
    {
        $aspectRatio = $options['aspectRatio'] ?? '1.91:1';
        $aspectRatioOptions = $options['aspectRatioOptions'] ?? [$aspectRatio, '1:1', '16:9'];

        return CommonImageUpload::make($name, $directory, [
            'label' => $label,
            'aspectRatio' => $aspectRatio,
            'aspectRatioOptions' => $aspectRatioOptions,
            'columnSpanFull' => true,
            'maxSize' => $options['maxSize'] ?? 2048,
        ])->helperText(null);
    }

    /**
     * @return array<int, Section>
     */
    public static function schema(): array
    {
        return [
            Section::make('SEO Information')
                ->description('Search engine optimization settings.')
                ->columns(2)
                ->schema([
                    TextInput::make('title')
                        ->label('Meta Title')
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Textarea::make('description')
                        ->label('Meta Description')
                        ->rows(3)
                        ->columnSpanFull(),
                    TagsInput::make('keywords')
                        ->label('Keywords')
                        ->separator(',')
                        ->columnSpanFull(),
                    TextInput::make('canonical_url')
                        ->label('Canonical URL')
                        ->url()
                        ->columnSpanFull(),
                    self::imageUpload('image', 'seo/main', 'Image', [
                        'aspectRatio' => '1.91:1',
                    ]),
                    Toggle::make('is_index')
                        ->label('Allow Indexing')
                        ->default(true),
                    Toggle::make('is_follow')
                        ->label('Allow Following')
                        ->default(true),
                    Select::make('og_type')
                        ->label('Open Graph Type')
                        ->options([
                            'website' => 'Website',
                            'article' => 'Article',
                            'product' => 'Product',
                        ])
                        ->default('website'),
                    Select::make('twitter_card')
                        ->label('Twitter Card')
                        ->options([
                            'summary' => 'Summary',
                            'summary_large_image' => 'Summary Large Image',
                        ])
                        ->default('summary_large_image'),
                    TextInput::make('og_title')
                        ->label('OG Title')
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Textarea::make('og_description')
                        ->label('OG Description')
                        ->rows(3)
                        ->columnSpanFull(),
                    self::imageUpload('og_image', 'seo/open-graph', 'OG Image', [
                        'aspectRatio' => '1.91:1',
                    ]),
                    TextInput::make('twitter_title')
                        ->label('Twitter Title')
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Textarea::make('twitter_description')
                        ->label('Twitter Description')
                        ->rows(3)
                        ->columnSpanFull(),
                    self::imageUpload('twitter_image', 'seo/twitter', 'Twitter Image', [
                        'aspectRatio' => '1.91:1',
                    ]),
                    TextInput::make('author')
                        ->label('Author')
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Textarea::make('custom_head_html')
                        ->label('Custom head HTML')
                        ->rows(6)
                        ->columnSpanFull()
                        ->helperText(
                            'Optional: scripts, meta, or link tags for this page only (e.g. gtag). Trusted admins only; renders in the storefront document head.'
                        ),
                    Textarea::make('json_ld_template')
                        ->label('JSON-LD template')
                        ->rows(10)
                        ->columnSpanFull()
                        ->extraAttributes(['class' => 'font-mono text-sm'])
                        ->helperText(
                            'Optional schema.org JSON-LD. Recommended: one document with "@context": "https://schema.org" and "@graph": [ … ] — put each entity (e.g. BreadcrumbList, Product) as its own object inside @graph. You may wrap the JSON in <script type="application/ld+json">…</script> or paste raw JSON; the storefront renders one script tag. Placeholders: {{attribute}} or {{relation.field}} from the model; prefer "name": {{name}}. Multiple <script> blocks are still supported if you prefer. Image paths resolve to absolute URLs. Trailing commas before } or ] are tolerated.'
                        ),
                ]),
        ];
    }

    /**
     * @return array<int, Group>
     */
    public static function relationshipSchema(string $relationship = 'seo'): array
    {
        return [
            Group::make()
                ->relationship($relationship)
                ->schema(self::schema())
                ->columnSpanFull(),
        ];
    }
}
