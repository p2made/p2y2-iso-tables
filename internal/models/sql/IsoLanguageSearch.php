<?php
/**
 * internal/models/sql/IsoLanguageSearch.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\sql;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\IsoLanguage;

/**
 * IsoLanguageSearch represents the model behind the search form of `common\models\IsoLanguage`.
 */
class IsoLanguageSearch extends IsoLanguage
{
	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['iso639_3', 'part2b', 'part2t', 'part1', 'ref_name', 'scope', 'language_type', 'level'], 'safe'],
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
		$query = IsoLanguage::find();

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
		$query->andFilterWhere(['like', 'iso639_3', $this->iso639_3])
			->andFilterWhere(['like', 'part2b', $this->part2b])
			->andFilterWhere(['like', 'part2t', $this->part2t])
			->andFilterWhere(['like', 'part1', $this->part1])
			->andFilterWhere(['like', 'ref_name', $this->ref_name])
			->andFilterWhere(['like', 'scope', $this->scope])
			->andFilterWhere(['like', 'language_type', $this->language_type])
			->andFilterWhere(['like', 'level', $this->level]);

		return $dataProvider;
	}
}
