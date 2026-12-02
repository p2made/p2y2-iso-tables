<?php
/**
 * internal/models/php/IsoCurrency.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\php;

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
 */
class IsoCurrency extends ReferenceRecord
{
	protected const DATASET = 'iso_currency';
	protected const PRIMARY_KEY = 'iso4217';

	public function attributeLabels()
	{
		return [
			'iso4217' => Yii::t('p2m/iso', 'Iso4217'),
			'numeric' => Yii::t('p2m/iso', 'Numeric'),
			'name_en' => Yii::t('p2m/iso', 'Name En'),
			'name_es' => Yii::t('p2m/iso', 'Name Es'),
			'name_fr' => Yii::t('p2m/iso', 'Name Fr'),
			'symbol' => Yii::t('p2m/iso', 'Symbol'),
			'suffix' => Yii::t('p2m/iso', 'Suffix'),
			'minor_unit' => Yii::t('p2m/iso', 'Minor Unit'),
			'marked_as_fund' => Yii::t('p2m/iso', 'Marked As Fund'),
		];
	}

	public function getCountries()
	{
		return $this->viaDataset(IsoCountry::class, 'iso_currency_country', 'iso4217', 'iso4217', 'country_id', 'alpha_2');
	}
}
