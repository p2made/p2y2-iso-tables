<?php

use PHPUnit\Framework\TestCase;
use p2m\iso\internal\helpers\DataResolver;
use p2m\iso\models\IsoContinent;
use p2m\iso\models\IsoCountry;
use p2m\iso\models\IsoCountrySearch;
use p2m\iso\models\IsoCurrency;
use p2m\iso\models\IsoLanguage;
use p2m\iso\models\IsoRegion;

final class PhpCountryTest extends TestCase
{
	protected function setUp(): void
	{
		DataResolver::reset();
		new yii\web\Application([
			'id' => 'iso-country-tests', 'basePath' => __DIR__,
			'components' => [
				'request' => [
					'scriptFile' => __FILE__, 'scriptUrl' => '/index.php',
					'hostInfo' => 'https://iso.test', 'url' => '/iso/country',
					'cookieValidationKey' => 'test-only', 'enableCsrfValidation' => false,
				],
				'assetManager' => ['bundles' => false],
				'urlManager' => [
					'enablePrettyUrl' => true, 'showScriptName' => false,
					'rules' => [
						'iso/<table:country|continent>/<id:[A-Za-z0-9]{2,3}>' => 'site/view',
						'iso/<table:country|continent>' => 'site/table',
					],
				],
				'i18n' => ['translations' => ['p2m/iso' => [
					'class' => yii\i18n\PhpMessageSource::class,
					'basePath' => __DIR__ . '/fixtures/messages',
					'sourceLanguage' => 'en', 'fileMap' => ['p2m/iso' => 'iso.php'],
				]]],
			],
		]);
	}

	protected function tearDown(): void
	{
		DataResolver::reset();
		Yii::$app = null;
	}

	public function testCountryAttributesIdsAndLabelsWithoutDatabase(): void
	{
		self::assertFalse(Yii::$app->has('db'));
		self::assertSame(DataResolver::PHP, DataResolver::backend());
		$country = IsoCountry::findOne('AU');
		self::assertSame('AU', $country->id);
		self::assertSame('AUS', $country->alpha_3);
		self::assertSame('036', $country->numeric);
		self::assertTrue(isset($country->numeric));
		self::assertFalse(isset($country->intermediate_region_code));
		self::assertNull(IsoCountry::findOne('ZZ'));
		self::assertCount(2, IsoCountry::findAll(['AU', 'NZ']));
		Yii::$app->language = 'fr';
		self::assertSame('Code alpha-2', $country->getAttributeLabel('alpha_2'));
	}

	public function testCountryRelationsAndTheirReverseLinks(): void
	{
		$country = IsoCountry::findOne('AU');
		self::assertInstanceOf(IsoContinent::class, $country->continentCode);
		self::assertSame('OC', $country->continentCode->id);
		self::assertInstanceOf(IsoRegion::class, $country->regionCode);
		self::assertSame('009', $country->regionCode->id);
		self::assertSame('053', $country->subRegionCode->id);
		self::assertNull($country->intermediateRegionCode);
		self::assertSame('AU', $country->continentCode->getIsoCountries()->where(['alpha_2' => 'AU'])->one()->id);
		self::assertNull($country->continentCode->getIsoCountries()->where(['alpha_2' => 'FR'])->one());
		self::assertSame('AU', $country->regionCode->getIsoCountries0()->where(['alpha_2' => 'AU'])->one()->id);
		self::assertSame('AU', $country->subRegionCode->getIsoCountries1()->where(['alpha_2' => 'AU'])->one()->id);
		$region = IsoCountry::findOne('BR')->intermediateRegionCode;
		self::assertInstanceOf(IsoRegion::class, $region);
		self::assertSame('BR', $region->getIsoCountries()->where(['alpha_2' => 'BR'])->one()->id);
		self::assertSame('009', $country->subRegionCode->parentRegion->id);
		self::assertNull(IsoRegion::findOne('001')->parentRegion);
	}

	public function testCountryJunctionRelationsStayScoped(): void
	{
		$country = IsoCountry::findOne('AU');
		self::assertCount(1, $country->currencies);
		self::assertInstanceOf(IsoCurrency::class, $country->currencies[0]);
		self::assertSame('AUD', $country->currencies[0]->id);
		self::assertNull($country->getCurrencies()->where(['iso4217' => 'EUR'])->one());
		self::assertSame('AU', $country->currencies[0]->getCountries()->where(['alpha_2' => 'AU'])->one()->id);
		self::assertNotEmpty($country->languages);
		foreach ($country->languages as $language) {
			self::assertInstanceOf(IsoLanguage::class, $language);
		}
		$language = $country->getLanguages()->where(['iso639_3' => 'eng'])->one();
		self::assertSame('eng', $language->id);
		self::assertSame('AU', $language->getCountries()->where(['alpha_2' => 'AU'])->one()->id);
		// An unpopulated record must not link to other rows with NULL keys.
		self::assertSame([], (new IsoCountry())->languages);
		self::assertNull((new IsoCountry())->continentCode);
	}

	public function testSearchSortingAndPagination(): void
	{
		$search = new IsoCountrySearch();
		$provider = $search->search(['continent_code' => 'OC'], '');
		$provider->sort->setAttributeOrders(['alpha_2' => SORT_DESC]);
		$provider->pagination->setPageSize(3);
		$provider->pagination->setPage(1);
		$all = IsoCountry::find()->where(['continent_code' => 'OC'])->orderBy(['alpha_2' => SORT_DESC])->all();
		self::assertSame(count($all), $provider->getTotalCount());
		self::assertSame(array_map(fn($row) => $row->id, array_slice($all, 3, 3)), $provider->getKeys());
		self::assertCount(3, $provider->getModels());
		$badSearch = new IsoCountrySearch();
		self::assertSame([], $badSearch->search(['alpha_2' => ['AU']], '')->getModels());
		self::assertTrue($badSearch->hasErrors('alpha_2'));
	}

	public function testReadOnlyCountryAttributesAndIds(): void
	{
		$country = IsoCountry::findOne('AU');
		foreach ([fn() => $country->alpha_2 = 'ZZ', fn() => $country->id = 'ZZ',
			fn() => $country['name_en'] = 'Changed', function () use ($country) { unset($country->name_en); }] as $write) {
			try {
				$write();
				self::fail('Reference records must reject writes.');
			} catch (yii\base\InvalidCallException $exception) {
				self::assertNotEmpty($exception->getMessage());
			}
		}
		self::assertSame('Australia', IsoCountry::findOne('AU')->name_en);
		self::assertFalse($country->hasMethod('save'));
		self::assertFalse($country->hasMethod('delete'));
	}

	public function testCountryControllerListAndDetailViewsRender(): void
	{
		$controller = new p2m\iso\controllers\IsoCountryController('iso-country', Yii::$app, ['layout' => false]);
		Yii::$app->controller = $controller;
		Yii::$app->request->setQueryParams(['IsoCountrySearch' => ['alpha_2' => 'AU']]);
		$html = $controller->actionIndex();
		self::assertStringContainsString('Australia', $html);
		self::assertStringContainsString('id=AU', $html);
		self::assertStringNotContainsString('id=NZ', $html);
		self::assertStringContainsString('Australia', $controller->actionView('AU'));
		$this->expectException(yii\web\NotFoundHttpException::class);
		$controller->actionView('ZZ');
	}

	public function testDeveloperBrowserCountrySearchAndDetailRender(): void
	{
		$controller = new class('site', Yii::$app) extends p2m\iso\controllers\IsoBrowserController {
			public function render($view, $params = []) { return $this->renderPartial($view, $params); }
		};
		Yii::$app->controller = $controller;
		$html = $controller->actionTable('country', 'Australia');
		self::assertStringContainsString('Australia', $html);
		self::assertStringContainsString('/iso/country/AU', $html);
		self::assertStringContainsString('Australia', $controller->actionView('country', 'AU'));
		$this->expectException(yii\web\NotFoundHttpException::class);
		$controller->actionView('country', 'ZZ');
	}
}
