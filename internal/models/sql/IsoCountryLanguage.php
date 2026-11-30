<?php
/**
 * IsoCountryLanguage.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\sql;

use Yii;

/**
 * This is the model class for table "p2_iso_country_language".
 *
 * @property string $country_id
 * @property string $iso639_3
 *
 * @property IsoCountry $country
 * @property IsoLanguage $iso6393
 */
class IsoCountryLanguage extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%iso_country_language}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['country_id', 'iso639_3'], 'required'],
			[['country_id'], 'string', 'max' => 2],
			[['iso639_3'], 'string', 'max' => 3],
			[['country_id', 'iso639_3'], 'unique', 'targetAttribute' => ['country_id', 'iso639_3']],
			[['country_id'], 'exist', 'skipOnError' => true, 'targetClass' => IsoCountry::class, 'targetAttribute' => ['country_id' => 'alpha_2']],
			[['iso639_3'], 'exist', 'skipOnError' => true, 'targetClass' => IsoLanguage::class, 'targetAttribute' => ['iso639_3' => 'iso639_3']],
		];
	}

	/**
	 * {@inheritdoc}
	 */
	public function attributeLabels()
	{
		return [
			'country_id' => Yii::t('app', 'Country ID'),
			'iso639_3' => Yii::t('app', 'Iso639 3'),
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
	 * Gets query for [[Iso6393]].
	 *
	 * @return \yii\db\ActiveQuery|IsoLanguageQuery
	 */
	public function getIso6393()
	{
		return $this->hasOne(IsoLanguage::class, ['iso639_3' => 'iso639_3']);
	}

	/**
	 * {@inheritdoc}
	 * @return IsoCountryLanguageQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new IsoCountryLanguageQuery(get_called_class());
	}

}
