<?php
/**
 * internal/models/IsoQuery.php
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
use yii\base\Component;
use yii\db\QueryInterface;

/**
 * @internal Read-only query delegation
 * compatible with ActiveDataProvider.
 */
abstract class IsoQuery extends Component implements QueryInterface
{
	private $query;
	private $multiple = true;

	public function __construct(string $modelClass, ?QueryInterface $query = null, $config = [])
	{
		if ($query === null) {
			$class = DataResolver::resolve((new ReflectionClass($modelClass))->getShortName());
			if (!is_callable([$class, 'find'])) {
				throw new LogicException('The PHP ISO backend has not been implemented yet.');
			}
			$query = $class::find();
		}
		$this->query = $query;
		if ($query instanceof \yii\db\ActiveQueryInterface
			|| $query instanceof \p2m\iso\internal\models\php\ReferenceQuery) {
			$this->multiple = $query->multiple;
		}
		parent::__construct($config);
	}

	public function relatedRecords()
	{
		return $this->multiple ? $this->all() : $this->one();
	}

	public function __clone()
	{
		$this->query = clone $this->query;
	}

	public function all($db = null)
	{
		return IsoModel::wrap($this->query->all($db));
	}

	public function one($db = null)
	{
		return IsoModel::wrap($this->query->one($db));
	}

	public function count($q = '*', $db = null)
	{
		return $this->query->count($q, $db);
	}

	public function exists($db = null)
	{
		return $this->query->exists($db);
	}

	public function column($db = null)
	{
		return $this->query->column($db);
	}

	public function scalar($db = null)
	{
		return $this->query->scalar($db);
	}

	public function indexBy($column)
	{
		$this->query->indexBy($column);
		return $this;
	}

	public function where($condition)
	{
		$this->query->where($condition);
		return $this;
	}

	public function andWhere($condition)
	{
		$this->query->andWhere($condition);
		return $this;
	}

	public function orWhere($condition)
	{
		$this->query->orWhere($condition);
		return $this;
	}

	public function filterWhere(array $condition)
	{
		$this->query->filterWhere($condition);
		return $this;
	}

	public function andFilterWhere(array $condition)
	{
		$this->query->andFilterWhere($condition);
		return $this;
	}

	public function orFilterWhere(array $condition)
	{
		$this->query->orFilterWhere($condition);
		return $this;
	}

	public function orderBy($columns)
	{
		$this->query->orderBy($columns);
		return $this;
	}

	public function addOrderBy($columns)
	{
		$this->query->addOrderBy($columns);
		return $this;
	}

	public function limit($limit)
	{
		$this->query->limit($limit);
		return $this;
	}

	public function offset($offset)
	{
		$this->query->offset($offset);
		return $this;
	}

	public function emulateExecution($value = true)
	{
		$this->query->emulateExecution($value);
		return $this;
	}

	public function asArray($value = true)
	{
		$this->query->asArray($value);
		return $this;
	}

	public function select($columns, $option = null)
	{
		$this->query->select($columns, $option);
		return $this;
	}

	public function distinct($value = true)
	{
		$this->query->distinct($value);
		return $this;
	}
}
