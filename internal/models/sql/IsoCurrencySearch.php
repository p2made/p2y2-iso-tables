<?php
/**
 * internal/models/sql/IsoCurrencySearch.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\sql;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\IsoCurrency;

/**
 * IsoCurrencySearch represents the model behind the search form of `common\models\IsoCurrency`.
 */
class IsoCurrencySearch extends IsoCurrency
{
	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['iso4217', 'numeric', 'name_en', 'name_es', 'name_fr', 'symbol'], 'safe'],
			[['suffix', 'minor_unit', 'marked_as_fund'], 'integer'],
		];
	}

	/**
	 * {@inheritdoc}
	 */
	public function scenarios()
	{
		// bypass scenarios() implementation in the parent class
		return Model::scenarios();
	}

	/**
	 * Creates data provider instance with search query applied
	 *
	 * @param array $params
	 * @param string|null $formName Form name to be used into `->load()` method.
	 *
	 * @return ActiveDataProvider
	 */
	public function search($params, $formName = null)
	{
		$query = IsoCurrency::find();

		// add conditions that should always apply here

		$dataProvider = new ActiveDataProvider([
			'query' => $query,
		]);

		$this->load($params, $formName);

		if (!$this->validate()) {
			// uncomment the following line if you do not want to return any records when validation fails
			// $query->where('0=1');
			return $dataProvider;
		}

		// grid filtering conditions
		$query->andFilterWhere([
			'suffix' => $this->suffix,
			'minor_unit' => $this->minor_unit,
			'marked_as_fund' => $this->marked_as_fund,
		]);

		$query->andFilterWhere(['like', 'iso4217', $this->iso4217])
			->andFilterWhere(['like', 'numeric', $this->numeric])
			->andFilterWhere(['like', 'name_en', $this->name_en])
			->andFilterWhere(['like', 'name_es', $this->name_es])
			->andFilterWhere(['like', 'name_fr', $this->name_fr])
			->andFilterWhere(['like', 'symbol', $this->symbol]);

		return $dataProvider;
	}
}
