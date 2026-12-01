<?php
/**
 * internal/models/php/IsoRegion.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\php;

use Yii;

/**
 * This is the model class for table "p2_iso_region".
 *
 * @property string $region_code
 * @property string|null $parent_region
 * @property string $region_name_en
 * @property string $region_name_fr
 * @property string $region_name_es
 * @property string $region_name_ru
 * @property string $region_name_zh
 * @property string $region_name_ar
 *
 * @property IsoCountry[] $isoCountries
 * @property IsoCountry[] $isoCountries0
 * @property IsoCountry[] $isoCountries1
 * @property IsoRegion[] $isoRegions
 * @property IsoRegion $parentRegion
 */
class IsoRegion
{
}
