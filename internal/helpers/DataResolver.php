<?php
/**
 * internal/helpers/DataResolver.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\helpers;

use InvalidArgumentException;
use Yii;
use yii\base\InvalidConfigException;
use yii\db\Connection;
use yii\db\Query;

/**
 * Selects one backend for the complete ISO dataset.
 *
 * @internal Not part of the public API. Subject to change without notice.
 */
abstract class DataResolver
{
	public const PHP = 'php';
	public const SQL = 'sql';

	private const MODELS = [
		'IsoContinent' => 'iso_continent',
		'IsoRegion' => 'iso_region',
		'IsoCountry' => 'iso_country',
		'IsoLanguage' => 'iso_language',
		'IsoCurrency' => 'iso_currency',
		'IsoCountryLanguage' => 'iso_country_language',
		'IsoCurrencyCountry' => 'iso_currency_country',
	];

	private static $application;
	private static $connection;
	private static $backend;

	/**
	 * Return the internal model or query class for a public facade to delegate to.
	 * Accepts short names such as IsoCountry and IsoCountryQuery.
	 */
	public static function resolve(string $name): string
	{
		$model = substr($name, -5) === 'Query' ? substr($name, 0, -5) : $name;
		if (!isset(self::MODELS[$model])) {
			throw new InvalidArgumentException('Unknown ISO model: ' . $name);
		}

		return 'p2m\\iso\\internal\\models\\' . self::backend() . '\\' . $name;
	}

	/**
	 * Use SQL only when every ISO table exists and contains data.
	 * This is an availability check, not a full data-integrity audit.
	 * Connection/configuration/query failures are deliberately not suppressed.
	 */
	public static function backend(): string
	{
		$app = Yii::$app;
		$db = $app !== null && $app->has('db') ? $app->get('db') : null;
		if ($db !== null && !$db instanceof Connection) {
			throw new InvalidConfigException('The db component must be a yii\\db\\Connection.');
		}

		if (self::$backend !== null && self::$application === $app && self::$connection === $db) {
			return self::$backend;
		}

		$backend = self::PHP;
		if ($db !== null) {
			$available = true;
			foreach (self::MODELS as $table) {
				$table = '{{%' . $table . '}}';
				// Refresh schema metadata when resolving, including after migrations.
				if ($db->getTableSchema($table, true) === null
					|| !(new Query())->from($table)->exists($db)) {
					$available = false;
					break;
				}
			}
			if ($available) {
				$backend = self::SQL;
			}
		}

		self::$application = $app;
		self::$connection = $db;
		self::$backend = $backend;

		return $backend;
	}

	/**
	 * Clear the selection after migrations/data changes within a running process.
	 * Ordinary web requests resolve once; long-running workers can reset explicitly.
	 */
	public static function reset(): void
	{
		self::$application = null;
		self::$connection = null;
		self::$backend = null;
	}
}
