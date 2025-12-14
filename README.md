# Foundry bug reproducer

Doctrine ORM 2.x doesn't always trigger initialization of lazy ghost and might
compute the changeset based on an uninitialized ("empty") object.

```
git clone git@github.com:xelaris/foundry-no-lazy-ghost-initialization-reproducer.git
cd foundry-no-lazy-ghost-initialization-reproducer
composer install
php vendor/bin/phpunit
```

The test is expected to fail with the following error:

```
Doctrine\DBAL\Exception\NotNullConstraintViolationException: An exception occurred while executing a query: SQLSTATE[23000]: Integrity constraint violation: 19 NOT NULL constraint failed: Foo.code
```
