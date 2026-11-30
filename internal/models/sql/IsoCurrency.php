<?php
/**
 * IsoCurrency.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\sql;

use Yii;

/**
 * This is the model class for table "p2_iso_currency".
 *
 * @property string $iso4217
 * @property string $numeric
 * @property string $name_en
 * @property string|null $name_es
 * @property string|null $name_fr
 * @property string $symbol
 * @property int $suffix
 * @property int|null $minor_unit
 * @property int $marked_as_fund
 *
 * @property IsoCountry[] $countries
 * @property IsoCurrencyCountry[] $isoCurrencyCountries
 */
class IsoCurrency extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%iso_currency}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['name_es', 'name_fr', 'minor_unit'], 'default', 'value' => null],
			[['iso4217', 'numeric', 'name_en', 'symbol', 'suffix', 'marked_as_fund'], 'required'],
			[['suffix', 'minor_unit', 'marked_as_fund'], 'integer'],
			[['iso4217', 'numeric'], 'string', 'max' => 3],
			[['name_en', 'name_es', 'name_fr', 'symbol'], 'string', 'max' => 255],
			[['numeric'], 'unique'],
			[['iso4217'], 'unique'],
		];
	}

	/**
	 * {@inheritdoc}
	 */
	public function attributeLabels()
	{
		return [
			'iso4217' => Yii::t('app', 'Iso4217'),
			'numeric' => Yii::t('app', 'Numeric'),
			'name_en' => Yii::t('app', 'Name En'),
			'name_es' => Yii::t('app', 'Name Es'),
			'name_fr' => Yii::t('app', 'Name Fr'),
			'symbol' => Yii::t('app', 'Symbol'),
			'suffix' => Yii::t('app', 'Suffix'),
			'minor_unit' => Yii::t('app', 'Minor Unit'),
			'marked_as_fund' => Yii::t('app', 'Marked As Fund'),
		];
	}

	/**
	 * Gets query for [[Countries]].
	 *
	 * @return \yii\db\ActiveQuery|IsoCountryQuery
	 */
	public function getCountries()
	{
		return $this->hasMany(IsoCountry::class, ['alpha_2' => 'country_id'])->viaTable('p2_iso_currency_country', ['iso4217' => 'iso4217']);
	}

	/**
	 * Gets query for [[IsoCurrencyCountries]].
	 *
	 * @return \yii\db\ActiveQuery|IsoCurrencyCountryQuery
	 */
	public function getIsoCurrencyCountries()
	{
		return $this->hasMany(IsoCurrencyCountry::class, ['iso4217' => 'iso4217']);
	}

	/**
	 * {@inheritdoc}
	 * @return IsoCurrencyQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new IsoCurrencyQuery(get_called_class());
	}

}
