<?php
/**
 * internal/models/sql/IsoCountrySearch.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\sql;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\IsoCountry;

/**
 * IsoCountrySearch represents the model behind the search form of `common\models\IsoCountry`.
 */
class IsoCountrySearch extends IsoCountry
{
	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['alpha_3', 'alpha_2', 'numeric', 'name_en', 'name_fr', 'name_es', 'name_ru', 'name_zh', 'name_ar', 'continent_code', 'region_code', 'sub_region_code', 'intermediate_region_code'], 'safe'],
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
		$query = IsoCountry::find();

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
		$query->andFilterWhere(['like', 'alpha_3', $this->alpha_3])
			->andFilterWhere(['like', 'alpha_2', $this->alpha_2])
			->andFilterWhere(['like', 'numeric', $this->numeric])
			->andFilterWhere(['like', 'name_en', $this->name_en])
			->andFilterWhere(['like', 'name_fr', $this->name_fr])
			->andFilterWhere(['like', 'name_es', $this->name_es])
			->andFilterWhere(['like', 'name_ru', $this->name_ru])
			->andFilterWhere(['like', 'name_zh', $this->name_zh])
			->andFilterWhere(['like', 'name_ar', $this->name_ar])
			->andFilterWhere(['like', 'continent_code', $this->continent_code])
			->andFilterWhere(['like', 'region_code', $this->region_code])
			->andFilterWhere(['like', 'sub_region_code', $this->sub_region_code])
			->andFilterWhere(['like', 'intermediate_region_code', $this->intermediate_region_code]);

		return $dataProvider;
	}
}
