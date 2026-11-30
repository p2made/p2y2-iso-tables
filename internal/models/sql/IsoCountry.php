<?php
/**
 * IsoCountry.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\sql;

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
 * @property IsoCurrency[] $iso4217s
 * @property IsoLanguage[] $iso6393s
 * @property IsoCountryLanguage[] $isoCountryLanguages
 * @property IsoCurrencyCountry[] $isoCurrencyCountries
 * @property IsoRegion $regionCode
 * @property IsoRegion $subRegionCode
 */
class IsoCountry extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%iso_country}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['numeric', 'region_code', 'sub_region_code', 'intermediate_region_code'], 'default', 'value' => null],
			[['alpha_3', 'alpha_2', 'name_en', 'name_fr', 'name_es', 'name_ru', 'name_zh', 'name_ar', 'continent_code'], 'required'],
			[['alpha_3', 'numeric', 'region_code', 'sub_region_code', 'intermediate_region_code'], 'string', 'max' => 3],
			[['alpha_2', 'continent_code'], 'string', 'max' => 2],
			[['name_en', 'name_fr', 'name_es', 'name_ru', 'name_zh', 'name_ar'], 'string', 'max' => 255],
			[['alpha_3'], 'unique'],
			[['numeric'], 'unique'],
			[['alpha_2'], 'unique'],
			[['continent_code'], 'exist', 'skipOnError' => true, 'targetClass' => IsoContinent::class, 'targetAttribute' => ['continent_code' => 'continent_code']],
			[['intermediate_region_code'], 'exist', 'skipOnError' => true, 'targetClass' => IsoRegion::class, 'targetAttribute' => ['intermediate_region_code' => 'region_code']],
			[['region_code'], 'exist', 'skipOnError' => true, 'targetClass' => IsoRegion::class, 'targetAttribute' => ['region_code' => 'region_code']],
			[['sub_region_code'], 'exist', 'skipOnError' => true, 'targetClass' => IsoRegion::class, 'targetAttribute' => ['sub_region_code' => 'region_code']],
		];
	}

	/**
	 * {@inheritdoc}
	 */
	public function attributeLabels()
	{
		return [
			'alpha_3' => Yii::t('app', 'Alpha 3'),
			'alpha_2' => Yii::t('app', 'Alpha 2'),
			'numeric' => Yii::t('app', 'Numeric'),
			'name_en' => Yii::t('app', 'Name En'),
			'name_fr' => Yii::t('app', 'Name Fr'),
			'name_es' => Yii::t('app', 'Name Es'),
			'name_ru' => Yii::t('app', 'Name Ru'),
			'name_zh' => Yii::t('app', 'Name Zh'),
			'name_ar' => Yii::t('app', 'Name Ar'),
			'continent_code' => Yii::t('app', 'Continent Code'),
			'region_code' => Yii::t('app', 'Region Code'),
			'sub_region_code' => Yii::t('app', 'Sub Region Code'),
			'intermediate_region_code' => Yii::t('app', 'Intermediate Region Code'),
		];
	}

	/**
	 * Gets query for [[ContinentCode]].
	 *
	 * @return \yii\db\ActiveQuery|IsoContinentQuery
	 */
	public function getContinentCode()
	{
		return $this->hasOne(IsoContinent::class, ['continent_code' => 'continent_code']);
	}

	/**
	 * Gets query for [[IntermediateRegionCode]].
	 *
	 * @return \yii\db\ActiveQuery|IsoRegionQuery
	 */
	public function getIntermediateRegionCode()
	{
		return $this->hasOne(IsoRegion::class, ['region_code' => 'intermediate_region_code']);
	}

	/**
	 * Gets query for [[Iso4217s]].
	 *
	 * @return \yii\db\ActiveQuery|IsoCurrencyQuery
	 */
	public function getIso4217s()
	{
		return $this->hasMany(IsoCurrency::class, ['iso4217' => 'iso4217'])->viaTable('p2_iso_currency_country', ['country_id' => 'alpha_2']);
	}

	/**
	 * Gets query for [[Iso6393s]].
	 *
	 * @return \yii\db\ActiveQuery|IsoLanguageQuery
	 */
	public function getIso6393s()
	{
		return $this->hasMany(IsoLanguage::class, ['iso639_3' => 'iso639_3'])->viaTable('p2_iso_country_language', ['country_id' => 'alpha_2']);
	}

	/**
	 * Gets query for [[IsoCountryLanguages]].
	 *
	 * @return \yii\db\ActiveQuery|IsoCountryLanguageQuery
	 */
	public function getIsoCountryLanguages()
	{
		return $this->hasMany(IsoCountryLanguage::class, ['country_id' => 'alpha_2']);
	}

	/**
	 * Gets query for [[IsoCurrencyCountries]].
	 *
	 * @return \yii\db\ActiveQuery|IsoCurrencyCountryQuery
	 */
	public function getIsoCurrencyCountries()
	{
		return $this->hasMany(IsoCurrencyCountry::class, ['country_id' => 'alpha_2']);
	}

	/**
	 * Gets query for [[RegionCode]].
	 *
	 * @return \yii\db\ActiveQuery|IsoRegionQuery
	 */
	public function getRegionCode()
	{
		return $this->hasOne(IsoRegion::class, ['region_code' => 'region_code']);
	}

	/**
	 * Gets query for [[SubRegionCode]].
	 *
	 * @return \yii\db\ActiveQuery|IsoRegionQuery
	 */
	public function getSubRegionCode()
	{
		return $this->hasOne(IsoRegion::class, ['region_code' => 'sub_region_code']);
	}

	/**
	 * {@inheritdoc}
	 * @return IsoCountryQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new IsoCountryQuery(get_called_class());
	}

}
