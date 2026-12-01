<?php

namespace p2m\iso\internal\models\php;

use p2m\iso\internal\helpers\DataImportHelper;
use yii\base\InvalidCallException;
use yii\base\Model;

/** @internal Immutable record loaded from a bundled dataset. */
abstract class ReferenceRecord extends Model
{
	use \p2m\iso\internal\models\PrimaryKeyAlias;

	protected const DATASET = '';
	protected const PRIMARY_KEY = '';
	private $values = [];

	public static function rows(): array
	{
		return DataImportHelper::load(static::DATASET);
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
