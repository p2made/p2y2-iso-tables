<?php
/**
 * internal/models/php/IsoCurrency.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\php;

use Yii;

/**
 * This is the model class for table "p2_iso_currency".
 *
 * @property string $iso4217
 * @property string $numeric
 * @property string $name_en
 * @property string|null $name_es
 * @property string|null $name_fr
 * @property string $symbol
 * @property int $suffix
 * @property int|null $minor_unit
 * @property int $marked_as_fund
 *
 * @property IsoCountry[] $countries
 * @property IsoCurrencyCountry[] $isoCurrencyCountries
 */
class IsoCurrency
{
}
