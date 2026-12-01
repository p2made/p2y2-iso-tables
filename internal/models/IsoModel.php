<?php
/**
 * internal/models/IsoModel.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models;

use LogicException;
use ReflectionClass;
use p2m\iso\internal\helpers\DataResolver;
use yii\base\Model;
use yii\base\InvalidCallException;
use yii\db\ActiveRecord;

/**
 * @internal Shared read-only record facade.
 * No backend object is exposed.
 */
abstract class IsoModel extends Model
{
	use \p2m\iso\internal\models\PrimaryKeyAlias;

	private $record;

	public function __construct($config = [])
	{
		$class = DataResolver::resolve((new ReflectionClass(static::class))->getShortName());
		if (!is_subclass_of($class, Model::class)) {
			throw new LogicException('The PHP ISO backend has not been implemented yet.');
		}
		$this->record = new $class();
		parent::__construct($config);
	}

	public function attributes()
	{
		return $this->record->attributes();
	}

	public function attributeLabels()
	{
		return $this->record->attributeLabels();
	}

	public function __get($name)
	{
		if (in_array($name, $this->attributes(), true)) {
			return $this->record->$name;
		}
		$value = parent::__get($name);
		return $value instanceof IsoQuery ? $value->relatedRecords() : $value;
	}

	public function __set($name, $value)
	{
		if (in_array($name, $this->attributes(), true)) {
			throw new InvalidCallException('ISO reference records are read-only.');
		}
		parent::__set($name, $value);
	}

	public function __isset($name)
	{
		if (in_array($name, $this->attributes(), true)) {
			return isset($this->record->$name);
		}
		return parent::__isset($name);
	}

	public function __unset($name)
	{
		if (in_array($name, $this->attributes(), true)) {
			throw new InvalidCallException('ISO reference records are read-only.');
		}
		parent::__unset($name);
	}

	public static function find()
	{
		$class = static::class . 'Query';
		return new $class(static::class);
	}

	public static function findOne($condition)
	{
		if (!is_array($condition)) {
			$condition = [static::primaryKey()[0] => $condition];
		}
		return static::find()->where($condition)->one();
	}

	public static function findAll($condition)
	{
		if (!is_array($condition)) {
			$condition = [static::primaryKey()[0] => $condition];
		} elseif (array_is_list($condition)) {
			$condition = [static::primaryKey()[0] => $condition];
		}
		return static::find()->where($condition)->all();
	}

	public static function primaryKey()
	{
		$class = DataResolver::resolve((new ReflectionClass(static::class))->getShortName());
		if (!is_callable([$class, 'primaryKey'])) {
			throw new LogicException('The PHP ISO backend has not been implemented yet.');
		}
		return $class::primaryKey();
	}

	public function getPrimaryKey($asArray = false)
	{
		return $this->record->getPrimaryKey($asArray);
	}

	/** Wrap backend records, including related records, in their public classes. */
	public static function wrap($value)
	{
		if ($value instanceof ActiveRecord || $value instanceof \p2m\iso\internal\models\php\ReferenceRecord) {
			$name = (new ReflectionClass($value))->getShortName();
			$class = 'p2m\\iso\\models\\' . $name;
			if (!is_subclass_of($class, self::class)) {
				throw new LogicException('Unsupported ISO record: ' . $name);
			}
			$model = new $class();
			$model->record = $value;
			return $model;
		}
		if (is_array($value)) {
			return array_map([self::class, 'wrap'], $value);
		}
		return $value;
	}

	protected function relation(string $name)
	{
		$relation = $this->record->getRelation($name);
		$related = 'p2m\\iso\\models\\' . (new ReflectionClass($relation->modelClass))->getShortName();
		$query = $related . 'Query';
		return new $query($related, $relation);
	}
}
