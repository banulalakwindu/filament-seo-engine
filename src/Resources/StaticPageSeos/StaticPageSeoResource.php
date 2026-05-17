<?php

declare(strict_types=1);

namespace Banulakwin\FilamentSeoEngine\Resources\StaticPageSeos;

use BackedEnum;
use Banulakwin\FilamentSeoEngine\Resources\StaticPageSeos\Pages\EditStaticPageSeo;
use Banulakwin\FilamentSeoEngine\Resources\StaticPageSeos\Pages\ListStaticPageSeos;
use Banulakwin\FilamentSeoEngine\Resources\StaticPageSeos\Pages\ViewStaticPageSeo;
use Banulakwin\FilamentSeoEngine\Resources\StaticPageSeos\Schemas\StaticPageSeoInfolist;
use Banulakwin\FilamentSeoEngine\Resources\StaticPageSeos\Tables\StaticPageSeosTable;
use Banulakwin\FilamentSeoEngine\Schemas\SeoContentForm;
use Banulakwin\SeoEngine\Models\SeoMeta;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;
use UnitEnum;

final class StaticPageSeoResource extends Resource
{
    protected static ?string $model = SeoMeta::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentMagnifyingGlass;

    protected static string|UnitEnum|null $navigationGroup = 'Content Management';

    protected static ?string $navigationLabel = 'Static Page SEO';

    protected static ?string $recordTitleAttribute = 'model_id';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('model_type', (string) config('seo.static_page_model_type', 'static_page'));
    }

    public static function form(Schema $schema): Schema
    {
        // Filament EditRecord defaults the root schema to 2 columns; a single Section
        // would only occupy one column (half the page). Relationship SEO tabs are nested
        // inside wider parents, so they look full width without this.
        return $schema
            ->columns(1)
            ->components(SeoContentForm::schema());
    }

    public static function infolist(Schema $schema): Schema
    {
        return StaticPageSeoInfolist::configure($schema->columns(1));
    }

    public static function table(Table $table): Table
    {
        return StaticPageSeosTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStaticPageSeos::route('/'),
            'view' => ViewStaticPageSeo::route('/{record}'),
            'edit' => EditStaticPageSeo::route('/{record}/edit'),
        ];
    }

    public static function getGlobalSearchResultTitle(Model $model): string|Htmlable
    {
        /** @var SeoMeta $model */
        return filled($model->title)
            ? (string) $model->title
            : (string) $model->model_id;
    }

    /**
     * @return list<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return [
            'model_id',
            'title',
            'description',
            'keywords',
            'canonical_url',
            'author',
            'og_title',
            'og_description',
            'twitter_title',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function getGlobalSearchResultDetails(Model $model): array
    {
        /** @var SeoMeta $model */
        $details = [
            'Page key' => (string) $model->model_id,
        ];

        if (filled($model->title)) {
            $details['Meta title'] = Str::limit((string) $model->title, 80);
        }

        if (filled($model->description)) {
            $details['Description'] = Str::limit(strip_tags((string) $model->description), 120);
        }

        return $details;
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
