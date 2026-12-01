# ISO extension tests

The suite belongs to this extension. It uses the development site's installed
PHPUnit and Yii dependencies, but never loads that site's configuration or database
credentials. Each test creates and discards a fresh SQLite database in memory.
There is no need to migrate the development site down or up to run these tests.

## Run the suite

In Terminal, run:

```sh
ISO_TEST_VENDOR=./vendor \
/opt/homebrew/bin/php ./vendor/bin/phpunit \
-c ./vendor/p2made/p2y2-iso-tables/tests/phpunit.xml
```

For another developer's installation, substitute their vendor and extension paths.
The PHP executable needs PDO SQLite. This suite has been verified with PHP 8.5.12
and PHPUnit 12.5.45. Codeception is not required for this suite.

A successful run reports `OK (8 tests, 50 assertions)` and exits with status 0.
A failure means an assertion did not match; an error means setup or execution
failed. Read the named test and diagnostic before changing implementation or
expectations. Warnings and risky tests also cause an unsuccessful exit.

To run one test, append, for example:

```sh
--filter testRelationsReturnPublicRecords
```

## What these tests protect

- Public lookups for all five record types, missing records, primary keys and `id` aliases.
- Relations returning public records and using a non-default table prefix.
- Array results, multiple-key lookups and independent cloned queries.
- Rejection of record assignment and absence of public save/delete methods.
- Search result keys and rejection of array-shaped filter input.
- Attribute-label translation through the configured message source.
- SQL selection with populated tables and PHP selection with missing/empty tables or no application.

The French message file is a test fixture, not a production translation catalogue.

## Scope and next steps

These are automated integration tests of SQL-backed public models, with a few
resolver checks. They load the package schema and full bundled data for each test.
SQLite cannot add foreign keys after table creation, so the fixture deliberately
skips the migration's `addForeignKey()` calls. This suite does not verify MySQL
foreign-key enforcement, production migration DDL, browser rendering, every
read-only entry point, or PHP-backed lookups.

When implementing the PHP backend, reuse these public-behavior expectations for
both backends and add equivalence checks for returned values and relations. Keep
MySQL migration verification separate, using a dedicated disposable test database.
Do not point this suite at the site's database.

ISO_TEST_VENDOR=./vendor \
/opt/homebrew/bin/php ./vendor/bin/phpunit \
-c /Users/pedro/Developer/Web/p2made/p2y2-iso-tables/tests/phpunit.xml
