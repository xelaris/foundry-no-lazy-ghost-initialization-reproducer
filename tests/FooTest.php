<?php

namespace App\Tests;

use App\Entity\Foo;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use function Zenstruck\Foundry\Persistence\repository;

class FooTest extends WebTestCase
{
    public static function testSomething(): void
    {
        $client = self::createClient();

        // object gets added to PersistedObjectsTracker without proxify
        $foo = repository(Foo::class)->first();

        // HttpKernel::terminate() triggers PersistedObjectsTracker::refresh() making $foo a lazy ghost
        // dispatching the kernal.terminate event would probably be sufficient to reproduce
        $client->request('GET', '/');

        // this would avoid the issue, by triggering the initialization of  the lazy ghost object
        // before the flush/compute
        // $foo->getId();

        // the actual use case is calling a setter on a $bar entity that just holds a reference to the $foo entity
        // which isn't touched itself after the refresh() and hence not initialized
        // then the changes to the $bar entity are persisted via Zenstruck\Foundry\Persistence\save($bar)
        // which triggers the flush

        self::getContainer()->get('doctrine.orm.default_entity_manager')->flush();

        self::assertTrue(true);
    }
}
