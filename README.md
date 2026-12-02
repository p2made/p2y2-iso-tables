# 🌐 p2y2-iso-tables

ISO code tables for Yii2 developers whose work has international scope.

* 🗺️ ISO 3166 — country codes
* 💬 ISO 639 — language codes
* 💱 ISO 4217 — currency codes
* 🔗 Continents, regions, and country–language and currency–country associations

See [the data dictionary 📓](data/README.md) for full details of the data.

Use these reference records for consistent entered data, validation and menu lists. Public models provide read-only access. Application-specific settings, such as which languages a site supports, belong in the application's own tables and can reference the ISO codes. Because this is a reference data set, developers wanting to create a customised version of the data should do so in their own tables.

The public models support SQL and PHP-backed access. The resolver selects SQL when all seven reference tables exist and contain data; otherwise, it uses the bundled PHP data. Migrations are optional when using PHP-backed access.

## 📦 Installation

Like most p2y2 packages, `p2y2-iso-tables` depends on [p2y2-things](https://github.com/p2made/p2y2-things). Composer installs this dependency automatically.

From the Yii application directory, run:

```sh
composer require p2made/p2y2-iso-tables dev-main
```

Alternatively, add the package to the `require` section of `composer.json`:

```json
        "p2made/p2y2-iso-tables": "dev-main"
```

Then run:

```sh
composer update
```

The package includes schema and data-import migrations. To apply them to the application's configured database:

```sh
php yii migrate --migrationPath=@vendor/p2made/p2y2-iso-tables/migrations
```

If these migrations have already been copied into the application's migration directory and applied, do not install them a second time. Table names respect the connection's `tablePrefix` setting, such as `p2_` (for my local test db).

## 🧩 Public models

Use classes in `p2m\iso\models`. Classes under `internal/` are implementation
details and may change.

Model          | Primary key
-------------- | -----------
`IsoContinent` | `continent_code`
`IsoCountry`   | `alpha_2`
`IsoCurrency`  | `iso4217`
`IsoLanguage`  | `iso639_3`
`IsoRegion`    | `region_code`

Each record exposes its primary-key value through the read-only `$id` alias. Codes are strings; preserve leading zeros in region and numeric codes.

```php
use p2m\iso\models\IsoCountry;
use p2m\iso\models\IsoLanguage;

$country = IsoCountry::findOne('AU');
$country->id;       // 'AU'
$country->name_en;  // 'Australia'

$language = IsoLanguage::findOne('eng');
$missing = IsoCountry::findOne('ZZ'); // null

$languages = $country->languages;
$currencies = $country->currencies;
```

A lookup can check whether an entered code exists:

```php
$isValidCountry = IsoCountry::findOne($enteredCountryCode) !== null;
```

Construct a menu list using a code as the stored value:

```php
$countries = IsoCountry::find()
    ->select(['alpha_2', 'name_en'])
    ->orderBy(['name_en' => SORT_ASC])
    ->asArray()
    ->all();

$items = \yii\helpers\ArrayHelper::map($countries, 'alpha_2', 'name_en');
```

Record attributes cannot be assigned through the public models, and those models do not expose ActiveRecord persistence methods such as `save()` or `delete()`. Database permissions remain the application's responsibility.

## 🌍 Internationalisation

Register the package's message category in the application configuration:

```php
    'components' => [
        'i18n' => [
            'translations' => [
                'p2m/iso' => [
                    'class' => \yii\i18n\PhpMessageSource::class,
                    'basePath' => '@vendor/p2made/p2y2-iso-tables/i18n',
                    'sourceLanguage' => 'en',
                    'fileMap' => ['p2m/iso' => 'iso.php'],
                ],
            ],
        ],
    ],
```

The category is used for attribute labels and browser interface messages. Message catalogues can be supplied for the application's target languages. Registering a message source does not itself supply translations.

Reference names are stored as data in the available language-specific columns; choose the appropriate column when constructing a list. ISO language records identify languages; selecting one does not install application translations or choose a region/script-specific locale for that language.

## 🔎 Developer browser

An optional configuration provides an index, searchable lists and record details for all five record types. Merge it into the web application configuration when selecting the ISO preview:

```php
$config = \yii\helpers\ArrayHelper::merge(
    $config,
    require dirname(__DIR__, 2) . '/vendor/p2made/p2y2-iso-tables/config/iso.php'
);
```

This path suits `frontend/config/main.php` in the Yii advanced template. Adjust it for another application layout. With the existing theme-selection pattern, load this configuration when `$themeName === 'iso'`.

The preview replaces the `site` controller and maps application views to the package views, so enable it only when browsing the reference data. Open `/iso`, `/iso/country` or `/iso/country/AU`. Pretty URLs require the application's usual web-server rewrite configuration.

## 🧪 Tests

The suite lives entirely inside the extension. From the Yii application directory:

```sh
ISO_TEST_VENDOR=./vendor \
php ./vendor/bin/phpunit \
-c ./vendor/p2made/p2y2-iso-tables/tests/phpunit.xml
```

Use the PHP executable appropriate to your installation, for example `/opt/homebrew/bin/php`. PHPUnit must be installed in that application's vendor directory, and PHP needs PDO SQLite.

SQL tests use a fresh in-memory SQLite database; PHP tests run without a database component. The suite currently passes 20 tests with 527 assertions. See [the testing guide](tests/README.md) for coverage, limitations and individual test commands. MySQL foreign-key enforcement requires separate verification.

## ☕️ Buy me a coffee

If my work helps you earn a living, saves you time on a paid project, or becomes part of something you sell, please consider [💛 buying me a coffee](https://buymeacoffee.com/p_squared).

It’s a small way to give something back and help me keep useful bits coming. No obligation — I’m glad the work is useful to you.

Over the years, I’ve had lovely messages from people using my work in projects far bigger than my own. It’s a pleasure to know these useful bits find a life beyond what I built them for.

## 📜 Version history

* **2026-12-02** - 0.1-dev
	- SQL read access through public models, primary-key aliases, relations, developer browser and tests.
* **2026-12-02** - 0.2-dev
	- PHP read access through public models, improvements to developer browser.

