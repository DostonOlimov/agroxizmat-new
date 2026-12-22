<?php

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /** `config:cache` qilingan bo'lsa phpunit.xml sozlamalari ishlamaydi va RefreshDatabase haqiqiy bazani o'chirib yuboradi. */
    public function createApplication(): Application
    {
        $app = parent::createApplication();
        $connection = $app['config']->get('database.default');

        if (! $app->environment('testing') || $app['config']->get("database.connections.{$connection}.database") !== ':memory:') {
            throw new RuntimeException("Testlar to'xtatildi: haqiqiy bazaga ulangan. Avval `php artisan config:clear` ni bajaring.");
        }

        return $app;
    }
}
