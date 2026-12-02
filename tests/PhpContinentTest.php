<?php

use PHPUnit\Framework\TestCase;
use p2m\iso\internal\helpers\DataResolver;
use p2m\iso\models\IsoContinent;
use p2m\iso\models\IsoContinentSearch;

final class PhpContinentTest extends TestCase
{
	protected function setUp(): void
	{
		DataResolver::reset();
		new yii\console\Application([
			'id' => 'iso-php-tests', 'basePath' => __DIR__,
			'components' => ['i18n' => ['translations' => ['p2m/iso' => [
				'class' => yii\i18n\PhpMessageSource::class,
				'basePath' => __DIR__ . '/fixtures/messages',
				'sourceLanguage' => 'en', 'fileMap' => ['p2m/iso' => 'iso.php'],
			]]]],
		]);
	}

	protected function tearDown(): void
	{
		DataResolver::reset();
		Yii::$app = null;
	}

	public function testLookupWithoutDatabase(): void
	{
		self::assertSame(DataResolver::PHP, DataResolver::backend());
		$record = IsoContinent::findOne('OC');
		self::assertInstanceOf(IsoContinent::class, $record);
		self::assertSame('OC', $record->id);
		self::assertSame('Oceania', $record->continent_en);
		self::assertSame(['continent_code' => 'OC'], $record->getPrimaryKey(true));
		self::assertNull(IsoContinent::findOne('ZZ'));
		self::assertCount(2, IsoContinent::findAll(['OC', 'AF']));
		Yii::$app->language = 'fr';
		self::assertSame('Code du continent', $record->getAttributeLabel('continent_code'));
	}

	public function testFilteringProjectionAndPagination(): void
	{
		$query = IsoContinent::find()->orderBy('continent_code');
		$copy = clone $query;
		self::assertCount(2, $copy->offset(1)->limit(2)->all());
		self::assertSame(7, $query->count());
		self::assertCount(7, $query->all());
		self::assertSame(['OC' => ['continent_en' => 'Oceania', 'continent_code' => 'OC']],
			IsoContinent::find()->where(['like', 'continent_en', 'ceania'])
				->select(['continent_en', 'continent_code'])->indexBy('continent_code')->asArray()->all());
		self::assertSame('Oceania', IsoContinent::find()->where(['continent_code' => 'OC'])->select('continent_en')->scalar());
		self::assertFalse(IsoContinent::find()->where(['continent_code' => 'ZZ'])->exists());
	}

	public function testProviderAndReadOnlyBoundary(): void
	{
		$search = new IsoContinentSearch();
		$provider = $search->search(['continent_en' => 'Oceania'], '');
		self::assertSame(1, $provider->getTotalCount());
		self::assertSame(['OC'], $provider->getKeys());
		self::assertInstanceOf(IsoContinent::class, $provider->getModels()[0]);
		$this->expectException(yii\base\InvalidCallException::class);
		$provider->getModels()[0]->continent_en = 'Changed';
	}

	public function testUnsupportedSqlFailsClearly(): void
	{
		$this->expectException(yii\base\NotSupportedException::class);
		IsoContinent::find()->where('continent_code = "OC"')->all();
	}
}
