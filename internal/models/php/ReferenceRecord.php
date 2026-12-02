<?php

namespace p2m\iso\internal\models\php;

use p2m\iso\internal\helpers\DataImportHelper;
use yii\base\InvalidCallException;
use yii\base\Model;

/**
 * @internal Immutable record loaded from a bundled dataset.
 */
abstract class ReferenceRecord extends Model
{
	use \p2m\iso\internal\models\PrimaryKeyAlias;

	protected const DATASET = '';
	protected const PRIMARY_KEY = '';
	private $values = [];
	private static $datasets = [];

	public static function rows(): array
	{
		return self::dataset(static::DATASET);
	}

	private static function dataset(string $name): array
	{
		return self::$datasets[$name] ?? (self::$datasets[$name] = DataImportHelper::load($name));
	}

	/** Match the SQL relation interface consumed by the public facade. */
	public function getRelation($name): ReferenceQuery
	{
		$getter = 'get' . $name;
		if (!$this->hasMethod($getter)) {
			throw new \yii\base\InvalidArgumentException('Unknown ISO relation: ' . $name);
		}
		$query = $this->$getter();
		if (!$query instanceof ReferenceQuery) {
			throw new \yii\base\InvalidArgumentException('Not an ISO relation: ' . $name);
		}
		return $query;
	}

	protected function hasMany(string $class, array $link): ReferenceQuery
	{
		$condition = [];
		foreach ($link as $target => $source) {
			$value = $this->$source;
			// SQL NULL links never match records (including other NULL values).
			$condition[$target] = $value === null ? [] : $value;
		}
		return $class::find()->forRelation($condition);
	}

	protected function hasOne(string $class, array $link): ReferenceQuery
	{
		$query = $this->hasMany($class, $link);
		$query->multiple = false;
		return $query;
	}

	protected function viaDataset(string $class, string $dataset, string $sourceColumn,
		string $sourceAttribute, string $targetColumn, string $targetAttribute): ReferenceQuery
	{
		$value = $this->$sourceAttribute;
		$ids = [];
		if ($value !== null) {
			foreach (self::dataset($dataset) as $row) {
				if ($row[$sourceColumn] === $value) {
					$ids[] = $row[$targetColumn];
				}
			}
		}
		return $class::find()->forRelation([$targetAttribute => array_values(array_unique($ids))]);
	}

	public function __isset($name)
	{
		return in_array($name, $this->attributes(), true)
			? isset($this->values[$name]) : parent::__isset($name);
	}

	public static function primaryKey(): array
	{
		return [static::PRIMARY_KEY];
	}

	public static function find(): ReferenceQuery
	{
		return new ReferenceQuery(static::class);
	}

	public static function fromRow(array $row): self
	{
		$model = new static();
		$model->values = $row;
		return $model;
	}

	public function attributes(): array
	{
		$rows = static::rows();
		return array_keys(reset($rows));
	}

	public function getPrimaryKey($asArray = false)
	{
		$value = $this->values[static::PRIMARY_KEY] ?? null;
		return $asArray ? [static::PRIMARY_KEY => $value] : $value;
	}

	public function __get($name)
	{
		return in_array($name, $this->attributes(), true)
			? ($this->values[$name] ?? null) : parent::__get($name);
	}

	public function __set($name, $value)
	{
		if (in_array($name, $this->attributes(), true)) {
			throw new InvalidCallException('ISO reference records are read-only.');
		}
		parent::__set($name, $value);
	}

	public function __unset($name)
	{
		if (in_array($name, $this->attributes(), true)) {
			throw new InvalidCallException('ISO reference records are read-only.');
		}
		parent::__unset($name);
	}
}
