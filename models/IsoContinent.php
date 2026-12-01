<?php
/**
 * models/IsoContinent.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\models;

/**
 * Public read-only IsoContinent record;
 * delegates to the selected backend.
 */

/**
 * This is the model class for table "p2_iso_continent".
 *
 * @property-read string $id (alias on $continent_code)
 * @property-read string $continent_code
 * @property-read string $continent_en
 * @property-read string $continent_fr
 * @property-read string $continent_es
 * @property-read string $continent_ru
 * @property-read string $continent_zh
 * @property-read string $continent_ar
 *
 * @property-read IsoCountry[] $isoCountries
 */
class IsoContinent extends \p2m\iso\internal\models\IsoModel
{
	public function getIsoCountries()
	{
		return $this->relation('isoCountries');
	}
}
