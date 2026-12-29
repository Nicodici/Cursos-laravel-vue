<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Laravel\Fortify\Features;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();
        $database = $app['config']->get('database');

        if ($database['default'] !== 'mysql'
            || $database['connections']['mysql']['driver'] !== 'mysql'
            || $database['connections']['mysql']['database'] !== 'cursos_laravel_testing'
            || ! empty($database['connections']['mysql']['url'])) {
            throw new \RuntimeException('Las pruebas requieren la base MySQL exclusiva cursos_laravel_testing.');
        }

        return $app;
    }

    protected function skipUnlessFortifyHas(string $feature, ?string $message = null): void
    {
        if (! Features::enabled($feature)) {
            $this->markTestSkipped($message ?? "Fortify feature [{$feature}] is not enabled.");
        }
    }
}
