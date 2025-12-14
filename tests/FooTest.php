<?php

namespace App\Tests;

use App\Entity\Foo;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Zenstruck\Foundry\Test\Factories;
use function Zenstruck\Foundry\Persistence\repository;

class FooTest extends KernelTestCase
{
    use Factories;

    public static function testSomething(): void
    {
        // object gets added to PersistedObjectsTracker without proxify (not making it a lazy ghost)
        // e.g. it's loaded in factory defaults (as part of a collection)
        repository(Foo::class)->first();

        // object gets added to PersistedObjectsTracker with proxify (making it a lazy ghost)
        // e.g. it's loaded in the test as an explicit value for an attribute
        $foo = repository(Foo::class)->first();

        // this would avoid the issue, by triggering the initialization of  the lazy ghost object
        // before the flush/compute
        // $foo->getId();

        // triggers flush
        // e.g. by persisting a new entity via a Factory
        self::getContainer()->get('doctrine.orm.default_entity_manager')->flush();

        self::assertTrue(true);
    }
}
