<?php
/**
 * internal/helpers/DataImportHelper.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\helpers;

use InvalidArgumentException;
use RuntimeException;

/**
 * Loads the bundled PHP data arrays for the sample import migration.
 *
 * @internal Not part of the public API. Subject to change without notice.
 * @package p2made/p2y2-iso-tables
 */
abstract class DataImportHelper
{
	private const DATASETS = [
		'iso_continent',
		'iso_region',
		'iso_country',
		'iso_language',
		'iso_currency',
		'iso_country_language',
		'iso_currency_country',
	];

	/**
	 * Load a dataset by its table name, preserving the source array keys.
	 *
	 * @throws InvalidArgumentException if the dataset name is not supported.
	 * @throws RuntimeException if its file is missing or does not return data.
	 */
	public static function load(string $name): array
	{
		if (!in_array($name, self::DATASETS, true)) {
			throw new InvalidArgumentException('Unknown ISO dataset: ' . $name);
		}

		$file = dirname(__DIR__, 2) . '/data/' . $name . '.php';
		if (!is_file($file)) {
			throw new RuntimeException('ISO data file not found: ' . $file);
		}

		$rows = require $file;
		if (!is_array($rows) || !$rows) {
			throw new RuntimeException('Expected a non-empty data array: ' . $file);
		}

		return $rows;
	}
}
