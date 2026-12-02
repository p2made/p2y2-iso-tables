# ISO extension tests

The suite belongs to this extension. It uses the development site's installed PHPUnit and Yii dependencies, but never loads that site's configuration or database credentials. SQL tests create and discard a fresh SQLite database in memory; PHP tests run without a database component. There is no need to migrate the development site down or up to run these tests.

## Run the suite

In Terminal, run:

```sh
ISO_TEST_VENDOR=./vendor \
php ./vendor/bin/phpunit \
-c ./vendor/p2made/p2y2-iso-tables/tests/phpunit.xml
```

The PHP executable needs PDO SQLite. This suite has been verified with PHP 8.5.12 and PHPUnit 12.5.45. Codeception is not required for this suite.

A successful run reports `OK (20 tests, 527 assertions)` and exits with status 0. A failure means an assertion did not match; an error means setup or execution failed. Read the named test and diagnostic before changing implementation or expectations. Warnings and risky tests also cause an unsuccessful exit.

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
- PHP continent and country lookups, translated labels, relations and immutable records without a database component.
- Identical country attributes and all six country relations across SQL and PHP for every bundled country.
- Country search sorting, pagination, relation scoping and reverse links.
- Country controller and developer-browser list/detail templates, view links and missing-record handling.

The French message file is a test fixture, not a production translation catalogue.

## Scope and next steps

These are automated integration tests of public models and resolver behavior. SQL tests load the package schema and full bundled data into a disposable database. PHP tests load the bundled arrays directly. Country parity checks compare both backends within the same isolated test application. SQLite cannot add foreign keys after table creation, so the fixture deliberately skips the migration's `addForeignKey()` calls. This suite does not verify MySQL foreign-key enforcement, production migration DDL, browser JavaScript or visual appearance, every read-only entry point, or complete PHP query parity for every record type. Country rendering tests exercise the existing PHP templates with asset publishing disabled.

Region, language and currency PHP records are available to support country relations. Extend their dedicated tests and backend equivalence checks as each set is reviewed. The PHP query adapter supports an explicit subset of Yii array conditions and rejects unsupported SQL expressions. Keep MySQL migration verification separate, using a dedicated disposable test database. Do not point this suite at the site's database.

