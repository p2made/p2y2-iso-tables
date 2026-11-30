<?php
/**
 * internal/models/sql/IsoContinentQuery.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\sql;

/**
 * This is the ActiveQuery class for [[IsoContinent]].
 *
 * @see IsoContinent
 */
class IsoContinentQuery extends \yii\db\ActiveQuery
{
	/*public function active()
	{
		return $this->andWhere('[[status]]=1');
	}*/

	/**
	 * {@inheritdoc}
	 * @return IsoContinent[]|array
	 */
	public function all($db = null)
	{
		return parent::all($db);
	}

	/**
	 * {@inheritdoc}
	 * @return IsoContinent|array|null
	 */
	public function one($db = null)
	{
		return parent::one($db);
	}
}
