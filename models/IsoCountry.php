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
