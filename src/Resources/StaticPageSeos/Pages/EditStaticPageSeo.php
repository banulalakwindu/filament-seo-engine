<?php

declare(strict_types=1);

namespace Banulakwin\FilamentSeoEngine\Resources\StaticPageSeos\Pages;

use Banulakwin\FilamentSeoEngine\Resources\StaticPageSeos\StaticPageSeoResource;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Enums\Alignment;

final class EditStaticPageSeo extends EditRecord
{
    protected static string $resource = StaticPageSeoResource::class;

    public static bool $formActionsAreSticky = true;

    public static string|Alignment $formActionsAlignment = Alignment::Center;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->record]);
    }

    protected function getHeaderActions(): array
    {
        return [
            ActionGroup::make([
                ActionGroup::make([
                    ViewAction::make(),
                ])->dropdown(false),
            ])->label('Actions')
                ->button(),
        ];
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('SEO updated')
            ->body('The static page SEO has been updated successfully.');
    }
}
