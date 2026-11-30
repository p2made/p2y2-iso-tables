<?php
/**
 * internal/models/php/IsoCountry.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\php;

use Yii;

/**
 * This is the model class for table "p2_iso_country".
 *
 * @property string $alpha_3
 * @property string $alpha_2
 * @property string|null $numeric
 * @property string $name_en
 * @property string $name_fr
 * @property string $name_es
 * @property string $name_ru
 * @property string $name_zh
 * @property string $name_ar
 * @property string $continent_code
 * @property string|null $region_code
 * @property string|null $sub_region_code
 * @property string|null $intermediate_region_code
 *
 * @property IsoContinent $continentCode
 * @property IsoRegion $intermediateRegionCode
 * @property IsoCurrency[] $iso4217s
 * @property IsoLanguage[] $iso6393s
 * @property IsoCountryLanguage[] $isoCountryLanguages
 * @property IsoCurrencyCountry[] $isoCurrencyCountries
 * @property IsoRegion $regionCode
 * @property IsoRegion $subRegionCode
 */
class IsoCountry
{
}
