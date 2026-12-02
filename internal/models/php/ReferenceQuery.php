<?php

namespace p2m\iso\internal\models\php;

use yii\base\Component;
use yii\base\NotSupportedException;
use yii\db\QueryInterface;
use yii\db\QueryTrait;
use yii\helpers\ArrayHelper;

/**
 * @internal Array-backed subset of Yii query operations;
 * no SQL connection.
 */
final class ReferenceQuery extends Component implements QueryInterface
{
	use QueryTrait;

	public $modelClass;
	public $multiple = true;
	private $relationCondition;
	private $arrays = false;
	private $columns;
	private $unique = false;

	public function __construct(string $modelClass, $config = [])
	{
		$this->modelClass = $modelClass;
		parent::__construct($config);
	}

	/** Keep the parent link even when callers replace where() conditions. */
	public function forRelation(array $condition): self
	{
		$this->relationCondition = $condition;
		return $this;
	}

	public function asArray($value = true) { $this->arrays = $value; return $this; }
	public function distinct($value = true) { $this->unique = $value; return $this; }

	public function select($columns, $option = null)
	{
		if ($option !== null) {
			throw new NotSupportedException('SQL select options are unavailable for PHP data.');
		}
		$this->columns = is_string($columns) ? preg_split('/\s*,\s*/', trim($columns)) : $columns;
		return $this;
	}

	private function matches(array $row, $condition): bool
	{
		if ($condition === null || $condition === []) { return true; }
		if (!is_array($condition)) {
			throw new NotSupportedException('PHP data queries require array conditions.');
		}
		if (isset($condition[0])) {
			$operator = strtolower($condition[0]);
			$parts = array_slice($condition, 1);
			if ($operator === 'and' || $operator === 'or') {
				$results = array_map(fn($part) => $this->matches($row, $part), $parts);
				return $operator === 'and' ? !in_array(false, $results, true) : in_array(true, $results, true);
			}
			if ($operator === 'not') { return !$this->matches($row, $parts[0]); }
			if ($operator === 'like') {
				if (isset($condition[3])) {
					throw new NotSupportedException('Custom LIKE escaping is unavailable for PHP data.');
				}
				foreach ((array) $parts[1] as $needle) {
					if (mb_stripos((string) ($row[$parts[0]] ?? ''), (string) $needle, 0, 'UTF-8') === false) { return false; }
				}
				return true;
			}
			if ($operator === 'in' || $operator === 'not in') {
				$found = in_array($row[$parts[0]] ?? null, $parts[1], true);
				return $operator === 'in' ? $found : !$found;
			}
			throw new NotSupportedException('Unsupported PHP query operator: ' . $operator);
		}
		foreach ($condition as $column => $value) {
			$actual = $row[$column] ?? null;
			if (is_array($value) ? !in_array($actual, $value, true) : $actual !== $value) { return false; }
		}
		return true;
	}

	private function rows(bool $paginate = true): array
	{
		if ($this->emulateExecution) { return []; }
		$class = $this->modelClass;
		$rows = array_values(array_filter($class::rows(), fn($row) => $this->matches($row, $this->relationCondition) && $this->matches($row, $this->where)));
		if ($this->orderBy) {
			ArrayHelper::multisort($rows, array_keys($this->orderBy), array_values($this->orderBy));
		}
		if ($this->columns !== null && $this->columns !== ['*']) {
			$rows = array_map(function ($row) {
				$result = [];
				foreach ($this->columns as $alias => $column) {
					if (!is_string($column) || !array_key_exists($column, $row)) {
						throw new NotSupportedException('PHP select requires dataset column names.');
					}
					$result[is_int($alias) ? $column : $alias] = $row[$column];
				}
				return $result;
			}, $rows);
		}
		if ($this->unique) { $rows = array_values(array_unique($rows, SORT_REGULAR)); }
		return $paginate ? array_slice($rows, max(0, (int) $this->offset),
			$this->limit === null || $this->limit < 0 ? null : (int) $this->limit) : $rows;
	}

	public function all($db = null)
	{
		$class = $this->modelClass;
		$rows = $this->rows();
		$records = $this->arrays ? $rows : array_map([$class, 'fromRow'], $rows);
		if ($this->indexBy === null) { return $records; }
		$result = [];
		foreach ($records as $record) { $result[ArrayHelper::getValue($record, $this->indexBy)] = $record; }
		return $result;
	}

	public function one($db = null) { $rows = $this->all($db); return $rows ? reset($rows) : null; }
	public function count($q = '*', $db = null)
	{
		if ($q !== '*') { throw new NotSupportedException('PHP count supports only *.'); }
		return count($this->rows(false));
	}
	public function exists($db = null) { return (bool) $this->rows(); }
	public function column($db = null) { return array_map(fn($row) => reset($row), $this->rows()); }
	public function scalar($db = null) { $values = $this->column($db); return $values ? reset($values) : false; }
}
