<?php
/**
 * internal/models/php/IsoRegion.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\php;

use Yii;

/**
 * This is the model class for table "p2_iso_region".
 *
 * @property string $region_code
 * @property string|null $parent_region
 * @property string $region_name_en
 * @property string $region_name_fr
 * @property string $region_name_es
 * @property string $region_name_ru
 * @property string $region_name_zh
 * @property string $region_name_ar
 *
 * @property IsoCountry[] $isoCountries
 * @property IsoCountry[] $isoCountries0
 * @property IsoCountry[] $isoCountries1
 * @property IsoRegion[] $isoRegions
 * @property IsoRegion $parentRegion
 */
class IsoRegion extends ReferenceRecord
{
	protected const DATASET = 'iso_region';
	protected const PRIMARY_KEY = 'region_code';

	public function attributeLabels()
	{
		return [
			'region_code' => Yii::t('p2m/iso', 'Region Code'),
			'parent_region' => Yii::t('p2m/iso', 'Parent Region'),
			'region_name_en' => Yii::t('p2m/iso', 'Region Name En'),
			'region_name_fr' => Yii::t('p2m/iso', 'Region Name Fr'),
			'region_name_es' => Yii::t('p2m/iso', 'Region Name Es'),
			'region_name_ru' => Yii::t('p2m/iso', 'Region Name Ru'),
			'region_name_zh' => Yii::t('p2m/iso', 'Region Name Zh'),
			'region_name_ar' => Yii::t('p2m/iso', 'Region Name Ar'),
		];
	}

	public function getIsoCountries()
	{
		return $this->hasMany(IsoCountry::class, ['intermediate_region_code' => 'region_code']);
	}

	public function getIsoCountries0()
	{
		return $this->hasMany(IsoCountry::class, ['region_code' => 'region_code']);
	}

	public function getIsoCountries1()
	{
		return $this->hasMany(IsoCountry::class, ['sub_region_code' => 'region_code']);
	}

	public function getIsoRegions()
	{
		return $this->hasMany(self::class, ['parent_region' => 'region_code']);
	}

	public function getParentRegion()
	{
		return $this->hasOne(self::class, ['region_code' => 'parent_region']);
	}
}
