<?php

declare(strict_types=1);

namespace Banulakwin\FilamentSeoEngine\Tests;

use Banulakwin\FilamentSeoEngine\FilamentSeoEngineServiceProvider;
use Banulakwin\SeoEngine\SeoEngineServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app): array
    {
        return [
            SeoEngineServiceProvider::class,
            FilamentSeoEngineServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }
}
