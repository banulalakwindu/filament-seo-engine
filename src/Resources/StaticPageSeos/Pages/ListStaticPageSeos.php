<?php

declare(strict_types=1);

namespace Banulakwin\FilamentSeoEngine\Resources\StaticPageSeos\Pages;

use Banulakwin\FilamentSeoEngine\Resources\StaticPageSeos\StaticPageSeoResource;
use Filament\Resources\Pages\ListRecords;

final class ListStaticPageSeos extends ListRecords
{
    protected static string $resource = StaticPageSeoResource::class;
}
