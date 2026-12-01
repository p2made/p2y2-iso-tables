<?php
/**
 * internal/models/IsoSearch.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * @internal Mutable search criteria;
 * the reference records remain immutable.
 */
abstract class IsoSearch extends Model
{
	protected const MODEL = '';
	private $values = [];
	private $prototype;

	public function init()
	{
		parent::init();
		$class = static::MODEL;
		$this->prototype = new $class();
	}

	public function attributes()
	{
		return $this->prototype->attributes();
	}

	public function attributeLabels()
	{
		return $this->prototype->attributeLabels();
	}

	public function rules()
	{
		return [[$this->attributes(), 'safe']];
	}

	public function __get($name)
	{
		if (in_array($name, $this->attributes(), true)) {
			return $this->values[$name] ?? null;
		}
		return parent::__get($name);
	}

	public function __set($name, $value)
	{
		if (in_array($name, $this->attributes(), true)) {
			$this->values[$name] = $value;
			return;
		}
		parent::__set($name, $value);
	}

	public function search($params, $formName = null)
	{
		$class = static::MODEL;
		$query = $class::find();
		$this->load($params, $formName);
		foreach ($this->values as $attribute => $value) {
			if (!is_scalar($value) && $value !== null) {
				$this->addError($attribute, \Yii::t('p2m/iso', 'Invalid search value.'));
				$query->emulateExecution();
				break;
			}
			if (in_array($attribute, ['suffix', 'marked_as_fund', 'minor_unit'], true)) {
				$query->andFilterWhere([$attribute => $value]);
			} else {
				$query->andFilterWhere(['like', $attribute, $value]);
			}
		}
		return new ActiveDataProvider([
			'query' => $query,
			'key' => $class::primaryKey()[0],
			'sort' => ['attributes' => $this->attributes()],
		]);
	}
}
