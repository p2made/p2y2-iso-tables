<?php
/**
 * internal/models/sql/IsoRegion.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\sql;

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
class IsoRegion extends \yii\db\ActiveRecord
{
	use \p2m\iso\internal\models\PrimaryKeyAlias;

	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%iso_region}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['parent_region'], 'default', 'value' => null],
			[['region_code', 'region_name_en', 'region_name_fr', 'region_name_es', 'region_name_ru', 'region_name_zh', 'region_name_ar'], 'required'],
			[['region_code', 'parent_region'], 'string', 'max' => 3],
			[['region_name_en', 'region_name_fr', 'region_name_es', 'region_name_ru', 'region_name_zh', 'region_name_ar'], 'string', 'max' => 255],
			[['region_code'], 'unique'],
			[['parent_region'], 'exist', 'skipOnError' => true, 'targetClass' => IsoRegion::class, 'targetAttribute' => ['parent_region' => 'region_code']],
		];
	}

	/**
	 * {@inheritdoc}
	 */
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

	/**
	 * Gets query for [[IsoCountries]].
	 *
	 * @return \yii\db\ActiveQuery|IsoCountryQuery
	 */
	public function getIsoCountries()
	{
		return $this->hasMany(IsoCountry::class, ['intermediate_region_code' => 'region_code']);
	}

	/**
	 * Gets query for [[IsoCountries0]].
	 *
	 * @return \yii\db\ActiveQuery|IsoCountryQuery
	 */
	public function getIsoCountries0()
	{
		return $this->hasMany(IsoCountry::class, ['region_code' => 'region_code']);
	}

	/**
	 * Gets query for [[IsoCountries1]].
	 *
	 * @return \yii\db\ActiveQuery|IsoCountryQuery
	 */
	public function getIsoCountries1()
	{
		return $this->hasMany(IsoCountry::class, ['sub_region_code' => 'region_code']);
	}

	/**
	 * Gets query for [[IsoRegions]].
	 *
	 * @return \yii\db\ActiveQuery|IsoRegionQuery
	 */
	public function getIsoRegions()
	{
		return $this->hasMany(IsoRegion::class, ['parent_region' => 'region_code']);
	}

	/**
	 * Gets query for [[ParentRegion]].
	 *
	 * @return \yii\db\ActiveQuery|IsoRegionQuery
	 */
	public function getParentRegion()
	{
		return $this->hasOne(IsoRegion::class, ['region_code' => 'parent_region']);
	}

	/**
	 * {@inheritdoc}
	 * @return IsoRegionQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new IsoRegionQuery(get_called_class());
	}

}
