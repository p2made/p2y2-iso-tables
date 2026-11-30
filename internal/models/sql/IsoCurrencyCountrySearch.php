<?php
/**
 * IsoCurrencyCountrySearch.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\sql;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\IsoCurrencyCountry;

/**
 * IsoCurrencyCountrySearch represents the model behind the search form of `common\models\IsoCurrencyCountry`.
 */
class IsoCurrencyCountrySearch extends IsoCurrencyCountry
{
	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['iso4217', 'country_id'], 'safe'],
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
		$query = IsoCurrencyCountry::find();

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
		$query->andFilterWhere(['like', 'iso4217', $this->iso4217])
			->andFilterWhere(['like', 'country_id', $this->country_id]);

		return $dataProvider;
	}
}
