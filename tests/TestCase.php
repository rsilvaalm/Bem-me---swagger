<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // No container, as variáveis DB_* do compose vencem o phpunit.xml: sem esta trava, os testes apagariam o site_bemme.
        if (config('database.default') !== 'sqlite') {
            throw new RuntimeException('Rode os testes com DB_CONNECTION=sqlite DB_DATABASE=:memory: (veja o README).');
        }
    }
}
