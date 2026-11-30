<?php
/**
 * internal/models/sql/IsoRegionSearch.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\sql;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\IsoRegion;

/**
 * IsoRegionSearch represents the model behind the search form of `common\models\IsoRegion`.
 */
class IsoRegionSearch extends IsoRegion
{
	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['region_code', 'parent_region', 'region_name_en', 'region_name_fr', 'region_name_es', 'region_name_ru', 'region_name_zh', 'region_name_ar'], 'safe'],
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
		$query = IsoRegion::find();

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
		$query->andFilterWhere(['like', 'region_code', $this->region_code])
			->andFilterWhere(['like', 'parent_region', $this->parent_region])
			->andFilterWhere(['like', 'region_name_en', $this->region_name_en])
			->andFilterWhere(['like', 'region_name_fr', $this->region_name_fr])
			->andFilterWhere(['like', 'region_name_es', $this->region_name_es])
			->andFilterWhere(['like', 'region_name_ru', $this->region_name_ru])
			->andFilterWhere(['like', 'region_name_zh', $this->region_name_zh])
			->andFilterWhere(['like', 'region_name_ar', $this->region_name_ar]);

		return $dataProvider;
	}
}
