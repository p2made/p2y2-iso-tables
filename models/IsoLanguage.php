<?php
/**
 * models/IsoLanguage.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\models;

/**
 * Public read-only IsoLanguage record;
 * delegates to the selected backend.
 */

class IsoLanguage extends \p2m\iso\internal\models\IsoModel
{
	public function getCountries()
	{
		return $this->relation('countries');
	}
}
