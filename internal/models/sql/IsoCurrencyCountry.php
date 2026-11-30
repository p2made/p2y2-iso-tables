<?php
/**
 * IsoCurrencyCountry.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\sql;

use Yii;

/**
 * This is the model class for table "p2_iso_currency_country".
 *
 * @property string $iso4217
 * @property string $country_id
 *
 * @property IsoCountry $country
 * @property IsoCurrency $iso42170
 */
class IsoCurrencyCountry extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%iso_currency_country}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['iso4217', 'country_id'], 'required'],
			[['iso4217'], 'string', 'max' => 3],
			[['country_id'], 'string', 'max' => 2],
			[['iso4217', 'country_id'], 'unique', 'targetAttribute' => ['iso4217', 'country_id']],
			[['country_id'], 'exist', 'skipOnError' => true, 'targetClass' => IsoCountry::class, 'targetAttribute' => ['country_id' => 'alpha_2']],
			[['iso4217'], 'exist', 'skipOnError' => true, 'targetClass' => IsoCurrency::class, 'targetAttribute' => ['iso4217' => 'iso4217']],
		];
	}

	/**
	 * {@inheritdoc}
	 */
	public function attributeLabels()
	{
		return [
			'iso4217' => Yii::t('app', 'Iso4217'),
			'country_id' => Yii::t('app', 'Country ID'),
		];
	}

	/**
	 * Gets query for [[Country]].
	 *
	 * @return \yii\db\ActiveQuery|IsoCountryQuery
	 */
	public function getCountry()
	{
		return $this->hasOne(IsoCountry::class, ['alpha_2' => 'country_id']);
	}

	/**
	 * Gets query for [[Iso42170]].
	 *
	 * @return \yii\db\ActiveQuery|IsoCurrencyQuery
	 */
	public function getIso42170()
	{
		return $this->hasOne(IsoCurrency::class, ['iso4217' => 'iso4217']);
	}

	/**
	 * {@inheritdoc}
	 * @return IsoCurrencyCountryQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new IsoCurrencyCountryQuery(get_called_class());
	}

}
