<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
| Każdy test z katalogu tests/Feature:
| - dziedziczy po Tests\TestCase (ma dostęp do $this->getJson() itd.),
| - startuje z pustą bazą (RefreshDatabase + SQLite w pamięci z phpunit.xml).
*/
pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');
