<?php
/**
 * internal/models/php/IsoLanguage.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\php;

use Yii;

/**
 * This is the model class for table "p2_iso_language".
 *
 * @property string $iso639_3
 * @property string|null $part2b
 * @property string|null $part2t
 * @property string|null $part1
 * @property string $ref_name
 * @property string $scope
 * @property string $language_type
 * @property string $level
 *
 * @property IsoCountry[] $countries
 * @property IsoCountryLanguage[] $isoCountryLanguages
 */
class IsoLanguage
{
}
