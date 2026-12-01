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

class IsoContinent extends \p2m\iso\internal\models\IsoModel
{
	public function getIsoCountries()
	{
		return $this->relation('isoCountries');
	}
}
