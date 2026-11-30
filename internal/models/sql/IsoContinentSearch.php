<?php
/**
 * internal/models/sql/IsoContinentSearch.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\sql;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\IsoContinent;

/**
 * IsoContinentSearch represents the model behind the search form of `common\models\IsoContinent`.
 */
class IsoContinentSearch extends IsoContinent
{
	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['continent_code', 'continent_en', 'continent_fr', 'continent_es', 'continent_ru', 'continent_zh', 'continent_ar'], 'safe'],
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
		$query = IsoContinent::find();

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
		$query->andFilterWhere(['like', 'continent_code', $this->continent_code])
			->andFilterWhere(['like', 'continent_en', $this->continent_en])
			->andFilterWhere(['like', 'continent_fr', $this->continent_fr])
			->andFilterWhere(['like', 'continent_es', $this->continent_es])
			->andFilterWhere(['like', 'continent_ru', $this->continent_ru])
			->andFilterWhere(['like', 'continent_zh', $this->continent_zh])
			->andFilterWhere(['like', 'continent_ar', $this->continent_ar]);

		return $dataProvider;
	}
}
