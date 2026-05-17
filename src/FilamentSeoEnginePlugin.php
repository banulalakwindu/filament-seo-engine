<?php

declare(strict_types=1);

namespace Banulakwin\FilamentSeoEngine;

use Banulakwin\FilamentSeoEngine\Resources\StaticPageSeos\StaticPageSeoResource;
use Filament\Contracts\Plugin;
use Filament\Panel;

final class FilamentSeoEnginePlugin implements Plugin
{
    public static function make(): self
    {
        return new self;
    }

    public function getId(): string
    {
        return 'banulakwin-filament-seo-engine';
    }

    public function register(Panel $panel): void
    {
        $panel->resources([
            StaticPageSeoResource::class,
        ]);
    }

    public function boot(Panel $panel): void {}
}
