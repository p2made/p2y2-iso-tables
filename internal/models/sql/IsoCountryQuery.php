<?php
/**
 * internal/models/sql/IsoCountryQuery.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\sql;

/**
 * This is the ActiveQuery class for [[IsoCountry]].
 *
 * @see IsoCountry
 */
class IsoCountryQuery extends \yii\db\ActiveQuery
{
	/*public function active()
	{
		return $this->andWhere('[[status]]=1');
	}*/

	/**
	 * {@inheritdoc}
	 * @return IsoCountry[]|array
	 */
	public function all($db = null)
	{
		return parent::all($db);
	}

	/**
	 * {@inheritdoc}
	 * @return IsoCountry|array|null
	 */
	public function one($db = null)
	{
		return parent::one($db);
	}
}
