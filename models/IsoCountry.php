<?php
/**
 * models/IsoCountry.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\models;

/**
 * Public read-only IsoCountry record;
 * delegates to the selected backend.
 */

/**
 * This is the model class for table "p2_iso_country".
 *
 * @property-read string $id (alias on $alpha_2)
 * @property-read string $alpha_3
 * @property-read string $alpha_2
 * @property-read string|null $numeric
 * @property-read string $name_en
 * @property-read string $name_fr
 * @property-read string $name_es
 * @property-read string $name_ru
 * @property-read string $name_zh
 * @property-read string $name_ar
 * @property-read string $continent_code
 * @property-read string|null $region_code
 * @property-read string|null $sub_region_code
 * @property-read string|null $intermediate_region_code
 *
 * @property-read IsoContinent $continentCode
 * @property-read IsoRegion $intermediateRegionCode
 * @property-read IsoCurrency[] $currencies
 * @property-read IsoLanguage[] $languages
 * @property-read IsoRegion $regionCode
 * @property-read IsoRegion $subRegionCode
 */
class IsoCountry extends \p2m\iso\internal\models\IsoModel
{
	public function getContinentCode()
	{
		return $this->relation('continentCode');
	}

	public function getIntermediateRegionCode()
	{
		return $this->relation('intermediateRegionCode');
	}

	public function getCurrencies()
	{
		return $this->relation('currencies');
	}

	public function getLanguages()
	{
		return $this->relation('languages');
	}

	public function getRegionCode()
	{
		return $this->relation('regionCode');
	}

	public function getSubRegionCode()
	{
		return $this->relation('subRegionCode');
	}
}
