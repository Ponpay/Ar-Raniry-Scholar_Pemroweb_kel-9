<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{

    protected function seedSiprak(): void
    {
        $this->seed();
    }
    //
}
