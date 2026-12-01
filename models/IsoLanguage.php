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

/**
 * This is the model class for table "p2_iso_language".
 *
 * @property-read string $id (alias on $iso639_3)
 * @property-read string $iso639_3
 * @property-read string|null $part2b
 * @property-read string|null $part2t
 * @property-read string|null $part1
 * @property-read string $ref_name
 * @property-read string $scope
 * @property-read string $language_type
 * @property-read string $level
 *
 * @property-read IsoCountry[] $countries
 */
class IsoLanguage extends \p2m\iso\internal\models\IsoModel
{
	public function getCountries()
	{
		return $this->relation('countries');
	}
}
