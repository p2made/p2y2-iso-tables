<?php
/**
 * models/IsoCurrency.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\models;

/**
 * Public read-only IsoCurrency record;
 * delegates to the selected backend.
 */

/**
 * This is the model class for table "p2_iso_currency".
 *
 * @property-read string $id (alias on $iso4217)
 * @property-read string $iso4217
 * @property-read string $numeric
 * @property-read string $name_en
 * @property-read string|null $name_es
 * @property-read string|null $name_fr
 * @property-read string $symbol
 * @property-read int $suffix
 * @property-read int|null $minor_unit
 * @property-read int $marked_as_fund
 *
 * @property-read IsoCountry[] $countries
 */
class IsoCurrency extends \p2m\iso\internal\models\IsoModel
{
	public function getCountries()
	{
		return $this->relation('countries');
	}
}
