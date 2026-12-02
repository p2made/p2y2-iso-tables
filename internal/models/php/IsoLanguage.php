<?php
/**
 * internal/models/php/IsoLanguage.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\php;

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
 */
class IsoLanguage extends ReferenceRecord
{
	protected const DATASET = 'iso_language';
	protected const PRIMARY_KEY = 'iso639_3';

	public function attributeLabels()
	{
		return [
			'iso639_3' => Yii::t('p2m/iso', 'Iso639 3'),
			'part2b' => Yii::t('p2m/iso', 'Part2b'),
			'part2t' => Yii::t('p2m/iso', 'Part2t'),
			'part1' => Yii::t('p2m/iso', 'Part1'),
			'ref_name' => Yii::t('p2m/iso', 'Ref Name'),
			'scope' => Yii::t('p2m/iso', 'Scope'),
			'language_type' => Yii::t('p2m/iso', 'Language Type'),
			'level' => Yii::t('p2m/iso', 'Level'),
		];
	}

	public function getCountries()
	{
		return $this->viaDataset(IsoCountry::class, 'iso_country_language', 'iso639_3', 'iso639_3', 'country_id', 'alpha_2');
	}
}
