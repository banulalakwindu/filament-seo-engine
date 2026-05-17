<?php

declare(strict_types=1);

namespace Banulakwin\FilamentSeoEngine\Resources\StaticPageSeos\Pages;

use Banulakwin\FilamentSeoEngine\Resources\StaticPageSeos\StaticPageSeoResource;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

final class ViewStaticPageSeo extends ViewRecord
{
    protected static string $resource = StaticPageSeoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ActionGroup::make([
                ActionGroup::make([
                    EditAction::make(),
                ])->dropdown(false),
            ])->label('Actions')
                ->button(),
        ];
    }
}
