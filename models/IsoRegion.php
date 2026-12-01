<?php
/**
 * models/IsoRegion.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\models;

/**
 * Public read-only IsoRegion record;
 * delegates to the selected backend.
 */

/**
 * This is the model class for table "p2_iso_region".
 *
 * @property-read string $id (alias on $region_code)
 * @property-read string $region_code
 * @property-read string|null $parent_region
 * @property-read string $region_name_en
 * @property-read string $region_name_fr
 * @property-read string $region_name_es
 * @property-read string $region_name_ru
 * @property-read string $region_name_zh
 * @property-read string $region_name_ar
 *
 * @property-read IsoCountry[] $isoCountries
 * @property-read IsoCountry[] $isoCountries0
 * @property-read IsoCountry[] $isoCountries1
 * @property-read IsoRegion[] $isoRegions
 * @property-read IsoRegion $parentRegion
 */
class IsoRegion extends \p2m\iso\internal\models\IsoModel
{
	public function getIsoCountries()
	{
		return $this->relation('isoCountries');
	}

	public function getIsoCountries0()
	{
		return $this->relation('isoCountries0');
	}

	public function getIsoCountries1()
	{
		return $this->relation('isoCountries1');
	}

	public function getIsoRegions()
	{
		return $this->relation('isoRegions');
	}

	public function getParentRegion()
	{
		return $this->relation('parentRegion');
	}
}
