<?php
/**
 * IsoLanguage.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\sql;

use Yii;

/**
 * This is the model class for table "p2_iso_language".
 *
 * @property string $iso639_3
 * @property string|null $part2b
 * @property string|null $part2t
 * @property string|null $part1
 * @property string $ref_name
 * @property string $scope
 * @property string $language_type
 * @property string $level
 *
 * @property IsoCountry[] $countries
 * @property IsoCountryLanguage[] $isoCountryLanguages
 */
class IsoLanguage extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%iso_language}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['part2b', 'part2t', 'part1'], 'default', 'value' => null],
			[['iso639_3', 'ref_name', 'scope', 'language_type', 'level'], 'required'],
			[['iso639_3', 'part2b', 'part2t'], 'string', 'max' => 3],
			[['part1'], 'string', 'max' => 2],
			[['ref_name', 'level'], 'string', 'max' => 255],
			[['scope', 'language_type'], 'string', 'max' => 1],
			[['iso639_3'], 'unique'],
		];
	}

	/**
	 * {@inheritdoc}
	 */
	public function attributeLabels()
	{
		return [
			'iso639_3' => Yii::t('app', 'Iso639 3'),
			'part2b' => Yii::t('app', 'Part2b'),
			'part2t' => Yii::t('app', 'Part2t'),
			'part1' => Yii::t('app', 'Part1'),
			'ref_name' => Yii::t('app', 'Ref Name'),
			'scope' => Yii::t('app', 'Scope'),
			'language_type' => Yii::t('app', 'Language Type'),
			'level' => Yii::t('app', 'Level'),
		];
	}

	/**
	 * Gets query for [[Countries]].
	 *
	 * @return \yii\db\ActiveQuery|IsoCountryQuery
	 */
	public function getCountries()
	{
		return $this->hasMany(IsoCountry::class, ['alpha_2' => 'country_id'])->viaTable('p2_iso_country_language', ['iso639_3' => 'iso639_3']);
	}

	/**
	 * Gets query for [[IsoCountryLanguages]].
	 *
	 * @return \yii\db\ActiveQuery|IsoCountryLanguageQuery
	 */
	public function getIsoCountryLanguages()
	{
		return $this->hasMany(IsoCountryLanguage::class, ['iso639_3' => 'iso639_3']);
	}

	/**
	 * {@inheritdoc}
	 * @return IsoLanguageQuery the active query used by this AR class.
	 */
	public static function find()
	{
		return new IsoLanguageQuery(get_called_class());
	}

}
