<?php
/**
 * internal/models/sql/IsoRegionQuery.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\internal\models\sql;

/**
 * This is the ActiveQuery class for [[IsoRegion]].
 *
 * @see IsoRegion
 */
class IsoRegionQuery extends \yii\db\ActiveQuery
{
	/*public function active()
	{
		return $this->andWhere('[[status]]=1');
	}*/

	/**
	 * {@inheritdoc}
	 * @return IsoRegion[]|array
	 */
	public function all($db = null)
	{
		return parent::all($db);
	}

	/**
	 * {@inheritdoc}
	 * @return IsoRegion|array|null
	 */
	public function one($db = null)
	{
		return parent::one($db);
	}
}
