<?php
/**
 * models/IsoCurrencySearch.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\models;

/**
 * Public search criteria for IsoCurrency.
 */
class IsoCurrencySearch extends \p2m\iso\internal\models\IsoSearch
{
	protected const MODEL = IsoCurrency::class;
}
