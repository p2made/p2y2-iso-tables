<?php
/**
 * internal/models/php/IsoCountry.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\php;

use Yii;

/**
 * This is the model class for table "p2_iso_country".
 *
 * @property string $alpha_3
 * @property string $alpha_2
 * @property string|null $numeric
 * @property string $name_en
 * @property string $name_fr
 * @property string $name_es
 * @property string $name_ru
 * @property string $name_zh
 * @property string $name_ar
 * @property string $continent_code
 * @property string|null $region_code
 * @property string|null $sub_region_code
 * @property string|null $intermediate_region_code
 *
 * @property IsoContinent $continentCode
 * @property IsoRegion $intermediateRegionCode
 * @property IsoCurrency[] $currencies
 * @property IsoLanguage[] $languages
 * @property IsoRegion $regionCode
 * @property IsoRegion $subRegionCode
 */
class IsoCountry extends ReferenceRecord
{
	protected const DATASET = 'iso_country';
	protected const PRIMARY_KEY = 'alpha_2';

	public function attributeLabels()
	{
		return [
			'alpha_3' => Yii::t('p2m/iso', 'Alpha 3'),
			'alpha_2' => Yii::t('p2m/iso', 'Alpha 2'),
			'numeric' => Yii::t('p2m/iso', 'Numeric'),
			'name_en' => Yii::t('p2m/iso', 'Name En'),
			'name_fr' => Yii::t('p2m/iso', 'Name Fr'),
			'name_es' => Yii::t('p2m/iso', 'Name Es'),
			'name_ru' => Yii::t('p2m/iso', 'Name Ru'),
			'name_zh' => Yii::t('p2m/iso', 'Name Zh'),
			'name_ar' => Yii::t('p2m/iso', 'Name Ar'),
			'continent_code' => Yii::t('p2m/iso', 'Continent Code'),
			'region_code' => Yii::t('p2m/iso', 'Region Code'),
			'sub_region_code' => Yii::t('p2m/iso', 'Sub Region Code'),
			'intermediate_region_code' => Yii::t('p2m/iso', 'Intermediate Region Code'),
		];
	}

	public function getContinentCode()
	{
		return $this->hasOne(IsoContinent::class, ['continent_code' => 'continent_code']);
	}

	public function getRegionCode()
	{
		return $this->hasOne(IsoRegion::class, ['region_code' => 'region_code']);
	}

	public function getSubRegionCode()
	{
		return $this->hasOne(IsoRegion::class, ['region_code' => 'sub_region_code']);
	}

	public function getIntermediateRegionCode()
	{
		return $this->hasOne(IsoRegion::class, ['region_code' => 'intermediate_region_code']);
	}

	public function getLanguages()
	{
		return $this->viaDataset(IsoLanguage::class, 'iso_country_language', 'country_id', 'alpha_2', 'iso639_3', 'iso639_3');
	}

	public function getCurrencies()
	{
		return $this->viaDataset(IsoCurrency::class, 'iso_currency_country', 'country_id', 'alpha_2', 'iso4217', 'iso4217');
	}
}
