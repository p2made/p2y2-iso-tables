<?php

use PHPUnit\Framework\TestCase;
use p2m\iso\internal\helpers\DataResolver;
use p2m\iso\models\IsoContinent;
use p2m\iso\models\IsoCountry;
use p2m\iso\models\IsoCurrency;
use p2m\iso\models\IsoLanguage;
use p2m\iso\models\IsoRegion;
use p2m\iso\models\IsoCountrySearch;
use yii\console\Application;
use yii\db\Connection;

require_once dirname(__DIR__) . '/migrations/m261129_162514_create_iso_tables.php';
require_once dirname(__DIR__) . '/migrations/m261129_162542_import_iso_data.php';

final class IsoTest extends TestCase
{
    private Connection $db;

    protected function setUp(): void
    {
        DataResolver::reset();
        $this->db = new Connection(['dsn' => 'sqlite::memory:', 'tablePrefix' => 'test_']);
        new Application([
            'id' => 'iso-tests', 'basePath' => __DIR__,
            'components' => [
                'db' => $this->db,
                'i18n' => ['translations' => ['p2m/iso' => [
                    'class' => yii\i18n\PhpMessageSource::class,
                    'basePath' => __DIR__ . '/fixtures/messages',
                    'sourceLanguage' => 'en',
                    'fileMap' => ['p2m/iso' => 'iso.php'],
                ]]],
            ],
        ]);
        // SQLite cannot add foreign keys after CREATE TABLE. These tests exercise
        // lookups and delegation; production MySQL DDL needs separate verification.
        $schema = new class(['db' => $this->db]) extends m261129_162514_create_iso_tables {
            public function addForeignKey($name, $table, $columns, $refTable, $refColumns, $delete = null, $update = null) {}
        };
        ob_start();
        try {
            $schema->safeUp();
            (new m261129_162542_import_iso_data(['db' => $this->db]))->safeUp();
        } finally {
            ob_end_clean();
        }
    }

    protected function tearDown(): void
    {
        $this->db->close();
        DataResolver::reset();
        Yii::$app = null;
    }

    public function testPublicLookupsAndPrimaryKeyAliases(): void
    {
        foreach ([IsoContinent::class => 'OC', IsoCountry::class => 'AU',
            IsoCurrency::class => 'AUD', IsoLanguage::class => 'eng', IsoRegion::class => '001'] as $class => $id) {
            $record = $class::findOne($id);
            self::assertInstanceOf($class, $record);
            self::assertSame($id, $record->id);
            self::assertSame($id, $record['id']);
            self::assertSame([$class::primaryKey()[0] => $id], $record->getPrimaryKey(true));
            self::assertNull($class::findOne('nonexistent'));
        }
    }

    public function testRelationsReturnPublicRecords(): void
    {
        $country = IsoCountry::findOne('AU');
        self::assertInstanceOf(IsoContinent::class, $country->continentCode);
        self::assertSame('OC', $country->continentCode->id);
        self::assertInstanceOf(IsoCurrency::class, $country->getCurrencies()->one());
        self::assertInstanceOf(IsoLanguage::class, $country->getLanguages()->one());
        self::assertNotEmpty($country->currencies);
        foreach ($country->currencies as $currency) {
            self::assertInstanceOf(IsoCurrency::class, $currency);
        }
        self::assertNotNull(IsoCurrency::findOne('AUD')->getCountries()->where(['alpha_2' => 'AU'])->one());
    }

    public function testQueriesSupportArraysAndIndependentClones(): void
    {
        $query = IsoCountry::find()->orderBy('alpha_2');
        $copy = clone $query;
        self::assertCount(1, $copy->limit(1)->all());
        self::assertGreaterThan(1, count($query->all()));
        self::assertSame('AU', IsoCountry::find()->where(['alpha_2' => 'AU'])->asArray()->one()['alpha_2']);
        self::assertCount(2, IsoCountry::findAll(['AU', 'NZ']));
    }

    public function testRecordsRejectAssignmentAndPersistence(): void
    {
        $country = IsoCountry::findOne('AU');
        foreach (['alpha_2', 'id'] as $attribute) {
            try {
                $country->$attribute = 'ZZ';
                self::fail('Assignment must be rejected.');
            } catch (yii\base\InvalidCallException $exception) {
                self::assertNotEmpty($exception->getMessage());
            }
        }
        self::assertFalse($country->hasMethod('save'));
        self::assertFalse($country->hasMethod('delete'));
        self::assertSame('AU', IsoCountry::findOne('AU')->id);
    }

    public function testSearchProvidesKeysAndRejectsArrayInput(): void
    {
        $search = new IsoCountrySearch();
        $provider = $search->search(['alpha_2' => 'AU'], '');
        self::assertCount(1, $provider->getModels());
        self::assertSame(['AU'], $provider->getKeys());
        $search = new IsoCountrySearch();
        $provider = $search->search(['alpha_2' => ['AU']], '');
        self::assertSame([], $provider->getModels());
        self::assertTrue($search->hasErrors('alpha_2'));
    }

    public function testLabelsUseConfiguredMessageSource(): void
    {
        Yii::$app->language = 'fr';
        self::assertSame('Code alpha-2', IsoCountry::findOne('AU')->getAttributeLabel('alpha_2'));
    }

    public function testResolverFallsBackForMissingOrEmptyTables(): void
    {
        self::assertSame(DataResolver::SQL, DataResolver::backend());
        $this->db->createCommand()->delete('{{%iso_country_language}}')->execute();
        DataResolver::reset();
        self::assertSame(DataResolver::PHP, DataResolver::backend());
        $this->db->createCommand()->dropTable('{{%iso_country_language}}')->execute();
        DataResolver::reset();
        self::assertSame(DataResolver::PHP, DataResolver::backend());
    }

	public function testCountryDataAndRelationsMatchBetweenSqlAndPhp(): void
	{
		$snapshot = static function (): array {
			$result = [
				'rows' => IsoCountry::find()->orderBy('alpha_2')->asArray()->all(),
				'labels' => (new IsoCountry())->attributeLabels(),
				'relations' => [],
			];
			foreach (IsoCountry::find()->orderBy('alpha_2')->all() as $country) {
				$result['relations'][$country->id] = [
					'continent' => $country->continentCode?->id,
					'region' => $country->regionCode?->id,
					'subRegion' => $country->subRegionCode?->id,
					'intermediateRegion' => $country->intermediateRegionCode?->id,
					'languages' => $country->getLanguages()->select('iso639_3')->orderBy('iso639_3')->column(),
					'currencies' => $country->getCurrencies()->select('iso4217')->orderBy('iso4217')->column(),
				];
			}
			return $result;
		};
		self::assertSame(DataResolver::SQL, DataResolver::backend());
		$sql = $snapshot();
		// Remove only this disposable test app's component; no site config is loaded.
		Yii::$app->clear('db');
		DataResolver::reset();
		self::assertSame(DataResolver::PHP, DataResolver::backend());
		self::assertSame($sql, $snapshot());
	}

    public function testResolverWorksWithoutApplication(): void
    {
        Yii::$app = null;
        DataResolver::reset();
        self::assertSame(DataResolver::PHP, DataResolver::backend());
    }
}
