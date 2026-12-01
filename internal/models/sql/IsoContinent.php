<?php
/**
 * internal/models/sql/IsoContinent.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\sql;

use Yii;

/**
 * This is the model class for table "p2_iso_continent".
 *
 * @property string $continent_code
 * @property string $continent_en
 * @property string $continent_fr
 * @property string $continent_es
 * @property string $continent_ru
 * @property string $continent_zh
 * @property string $continent_ar
 *
 * @property IsoCountry[] $isoCountries
 */
class IsoContinent extends \yii\db\ActiveRecord
{
	use \p2m\iso\internal\models\PrimaryKeyAlias;

	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%iso_continent}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['continent_code', 'continent_en', 'continent_fr', 'continent_es', 'continent_ru', 'continent_zh', 'continent_ar'], 'required'],
			[['continent_code'], 'string', 'max' => 2],
			[['continent_en', 'continent_fr', 'continent_es', 'continent_ru', 'continent_zh', 'continent_ar'], 'string', 'max' => 255],
			[['continent_code'], 'unique'],
		];
	}

	/**
	 * {@inheritdoc}
	 */
	public function attributeLabels()
	{
		return [
			'continent_code' => Yii::t('p2m/iso', 'Continent Code'),
			'continent_en' => Yii::t('p2m/iso', 'Continent En'),
			'continent_fr' => Yii::t('p2m/iso', 'Continent Fr'),
			'continent_es' => Yii::t('p2m/iso', 'Continent Es'),
			'continent_ru' => Yii::t('p2m/iso', 'Continent Ru'),
			'continent_zh' => Yii::t('p2m/iso', 'Continent Zh'),
			'continent_ar' => Yii::t('p2m/iso', 'Continent Ar'),
		];
	}

	/**
	 * Gets query for [[IsoCountries]].
	 *
	 * @return \yii\db\ActiveQuery|IsoCountryQuery
	 */
	public function getIsoCountries()
	{
		return $this->hasMany(IsoCountry::class, ['continent_code' => 'continent_code']);
	}

	/**
	 * {@inheritdoc}
	 * @return IsoContinentQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new IsoContinentQuery(get_called_class());
	}

}
