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
