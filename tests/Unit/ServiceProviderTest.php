<?php

declare(strict_types=1);

namespace Banulakwin\FilamentSeoEngine\Tests\Unit;

use Banulakwin\FilamentSeoEngine\FilamentSeoEnginePlugin;
use Banulakwin\FilamentSeoEngine\FilamentSeoEngineServiceProvider;
use Banulakwin\FilamentSeoEngine\Resources\StaticPageSeos\StaticPageSeoResource;
use Banulakwin\FilamentSeoEngine\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ServiceProviderTest extends TestCase
{
    #[Test]
    public function it_publishes_config_files(): void
    {
        $this->assertTrue(class_exists(FilamentSeoEngineServiceProvider::class));
    }

    #[Test]
    public function it_has_plugin_class(): void
    {
        $this->assertTrue(class_exists(FilamentSeoEnginePlugin::class));
    }

    #[Test]
    public function it_has_resource_class(): void
    {
        $this->assertTrue(class_exists(StaticPageSeoResource::class));
    }

    #[Test]
    public function plugin_can_be_created(): void
    {
        $plugin = FilamentSeoEnginePlugin::make();

        $this->assertInstanceOf(FilamentSeoEnginePlugin::class, $plugin);
        $this->assertEquals('banulakwin-filament-seo-engine', $plugin->getId());
    }
}
